# UltraOfertas - trabajador de la laptop 3050. Toma los pedidos de la carpeta pedidos, uno por uno, y los dibuja con Blender.
# Solo usa su propia carpeta. No entra a internet. Lo despierta el Programador de tareas cada 5 minutos; si ya esta trabajando, no hace nada.
# Para detenerlo: crear un archivo llamado PARAR en la carpeta (apagar-laptop.bat lo hace).
param([string]$D = 'C:\UltraOfertas-3050', [string]$Blender = '', [int]$Vigila = 15, [int]$MinutosTrabado = 45)
$ErrorActionPreference = 'Stop'
if (-not $Blender) { $Blender = Join-Path $D 'blender-5.3.1-windows-x64\blender.exe' }
$Esc = Join-Path $D 'escena'; $Ped = Join-Path $D 'pedidos'; $Tra = Join-Path $D 'trabajos'; $Hec = Join-Path $D 'hechos'; $Fal = Join-Path $D 'fallidos'
$Avance = Join-Path $D 'avance.txt'; $Bit = Join-Path $D 'bitacora.txt'; $Parar = Join-Path $D 'PARAR'
foreach ($x in $Ped, $Tra, $Hec, $Fal) { New-Item -ItemType Directory -Force $x | Out-Null }
$utf = New-Object System.Text.UTF8Encoding $false
function Apunta($t) { [IO.File]::AppendAllText($Bit, (Get-Date -Format 'yyyy-MM-dd HH:mm:ss') + '  ' + $t + "`r`n", $utf) }
function Estado($t) { try { [IO.File]::WriteAllText($Avance, (Get-Date -Format 'yyyy-MM-dd HH:mm:ss') + "`r`nestado: " + $t + "`r`n", $utf) } catch { } }
function Entero($v, $a, $b, $n) { $i = 0; if (-not [int]::TryParse([string]$v, [ref]$i) -or $i -lt $a -or $i -gt $b) { throw "El dato $n no es valido." }; return $i }
function Huella($f) { return (Get-FileHash -LiteralPath $f -Algorithm SHA256).Hash.ToLower() }
function Completo($f) { # una imagen PNG buena termina con IEND
  try { $s = [IO.File]::OpenRead($f); try { if ($s.Length -lt 100) { return $false }; [void]$s.Seek(-8, 'End'); $b = New-Object byte[] 8; [void]$s.Read($b, 0, 8); return ($b[0] -eq 73 -and $b[1] -eq 69 -and $b[2] -eq 78 -and $b[3] -eq 68) } finally { $s.Dispose() } } catch { return $false }
}
function Corre($lista, $registro, $carpeta) { # un Blender a la vez; si pasa mucho sin avanzar, lo cierra
  $p = Start-Process -FilePath $Blender -ArgumentList $lista -NoNewWindow -PassThru -RedirectStandardOutput $registro -RedirectStandardError ($registro + '.err')
  $null = $p.Handle; $ultimo = Get-Date
  while (-not $p.WaitForExit($Vigila * 1000)) {
    $m = $null
    foreach ($f in @($Avance, $registro)) { if (Test-Path -LiteralPath $f) { $q = (Get-Item -LiteralPath $f).LastWriteTime; if ($null -eq $m -or $q -gt $m) { $m = $q } } }
    if ($m -and $m -gt $ultimo) { $ultimo = $m }
    if (((Get-Date) - $ultimo).TotalMinutes -gt $MinutosTrabado) { Apunta 'Blender no avanzaba: lo cerre.'; $p.Kill(); [void]$p.WaitForExit(20000); break }
  }
}
$nuevo = $false; $mx = New-Object System.Threading.Mutex($false, 'UltraOfertas3050')
try { $nuevo = $mx.WaitOne(0) } catch [System.Threading.AbandonedMutexException] { $nuevo = $true }
if (-not $nuevo) { exit 0 }
try {
  if (Test-Path -LiteralPath $Parar) { Estado 'detenido (existe el archivo PARAR)'; exit 0 }
  while (-not (Test-Path -LiteralPath $Parar)) {
    $j = Get-ChildItem -LiteralPath $Ped -Filter '*.json' | Sort-Object Name | Select-Object -First 1
    if (-not $j) { Estado 'sin pedidos, esperando'; break }
    $id = $j.BaseName; $dir = Join-Path $Tra $id; $int = Join-Path $dir 'intentos.txt'
    try {
      if ($id -notmatch '^[a-z0-9][a-z0-9-]{0,50}$') { throw 'Nombre de pedido no valido.' }
      $o = [IO.File]::ReadAllText($j.FullName) | ConvertFrom-Json
      if ($o.escena -notmatch '^escena[a-z0-9_-]{1,40}\.py$') { throw 'Nombre de escena no valido.' }
      $desde = Entero $o.desde 0 99999 'desde'; $hasta = Entero $o.hasta 1 100000 'hasta'; $paso = Entero $o.paso 1 1000 'paso'
      $escala = Entero $o.escala 5 100 'escala'; $mu = Entero $o.muestras 1 1024 'muestras'; $fps = Entero $o.fps 1 60 'fps'
      foreach ($h in $o.huellas.PSObject.Properties) {
        if ($h.Name -notmatch '^[a-z0-9_-]{1,50}\.py$') { throw 'Nombre de archivo no valido en las huellas.' }
        $a = Join-Path $Esc $h.Name; if (-not (Test-Path -LiteralPath $a)) { throw ('Falta ' + $h.Name) }
        if ((Huella $a) -ne $h.Value) { throw ('La huella de ' + $h.Name + ' no coincide.') }
      }
      foreach ($n in $o.escena, 'base.py', 'gpu.py', 'unir.py') { if (-not $o.huellas.$n) { throw "El pedido no trae la huella de $n" } }
    } catch { Apunta ("$id no se hizo: " + $_.Exception.Message); Move-Item -LiteralPath $j.FullName (Join-Path $Fal $j.Name) -Force; continue }
    New-Item -ItemType Directory -Force $dir | Out-Null; $cu = Join-Path $dir 'cuadros'; New-Item -ItemType Directory -Force $cu | Out-Null
    $u = Get-ChildItem -LiteralPath $cu -Filter '*.png' | Sort-Object LastWriteTime | Select-Object -Last 2
    foreach ($x in $u) { if (-not (Completo $x.FullName)) { Remove-Item -LiteralPath $x.FullName } }
    $total = 0; $sig = -1
    for ($f = $desde; $f -lt $hasta; $f += $paso) { $total++; if ($sig -lt 0 -and -not (Test-Path -LiteralPath (Join-Path $cu ('{0:00000}.png' -f $f)))) { $sig = $f } }
    if ($sig -ge 0) {
      $antes = @(Get-ChildItem -LiteralPath $cu -Filter '*.png').Count
      Apunta "$id empieza en el cuadro $sig ($antes de $total hechos)"
      $env:UO_AVANCE = $Avance; $env:UO_ID = "$id, $total cuadros en total"
      Corre @('-b', '--factory-startup', '-P', (Join-Path $Esc 'gpu.py'), '--', $Esc, $o.escena, $cu, $sig, $hasta, $paso, $escala, $mu) (Join-Path $dir 'registro.txt') $cu
      if (Test-Path -LiteralPath $Parar) { Apunta "$id en pausa por el archivo PARAR"; break }
      $ya = @(Get-ChildItem -LiteralPath $cu -Filter '*.png').Count; Apunta "$id lleva $ya de $total cuadros"
      if ($ya -le $antes) {
        $k = 1; if (Test-Path -LiteralPath $int) { $k = 1 + [int]([IO.File]::ReadAllText($int)) }; [IO.File]::WriteAllText($int, "$k", $utf)
        if ($k -ge 3) { Apunta "$id fallo 3 veces: lo aparto"; Move-Item -LiteralPath $j.FullName (Join-Path $Fal $j.Name) -Force } else { Start-Sleep -Seconds 20 }
      } elseif (Test-Path -LiteralPath $int) { Remove-Item -LiteralPath $int }
      continue
    }
    $mp = Join-Path $dir ($id + '-limpio.mp4'); if (Test-Path -LiteralPath $mp) { Remove-Item -LiteralPath $mp }
    Estado "uniendo $id"
    Corre @('-b', '--factory-startup', '-P', (Join-Path $Esc 'unir.py'), '--', $cu, $mp, $fps) (Join-Path $dir 'registro-unir.txt') $dir
    if ((Test-Path -LiteralPath $mp) -and (Get-Item -LiteralPath $mp).Length -gt 1000) { Move-Item -LiteralPath $j.FullName (Join-Path $Hec $j.Name) -Force; Apunta "$id TERMINADO: $total cuadros y su video" }
    else { Apunta "$id tiene sus cuadros, pero no se pudo unir el video"; Move-Item -LiteralPath $j.FullName (Join-Path $Fal $j.Name) -Force }
  }
} catch { Apunta ('ERROR: ' + $_.Exception.Message) } finally { $mx.ReleaseMutex() }
