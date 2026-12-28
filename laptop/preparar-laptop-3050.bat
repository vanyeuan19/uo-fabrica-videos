@echo off
title UltraOfertas - preparar laptop 3050
powershell -NoProfile -Command "iex ((Get-Content -Raw -LiteralPath '%~f0') -split ('#INICIO'+'#'))[-1]"
pause
exit /b
#INICIO#
$ErrorActionPreference = 'Stop'; $ProgressPreference = 'SilentlyContinue'
$D = 'C:\UltraOfertas-3050'; $R = "$D\RESULTADO.txt"; $W = 'https://raw.githubusercontent.com/vanyeuan19/uo-fabrica-videos/9687c4a1e428473aaa2075256d711964f309d78c'
function Di($t) { Write-Host $t; Add-Content -Path $R -Value $t -Encoding UTF8 }
try {
  [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
  New-Item -ItemType Directory -Force "$D\escena" | Out-Null; New-Item -ItemType Directory -Force "$D\prueba" | Out-Null
  Set-Content -Path $R -Value ("Prueba de la laptop, " + (Get-Date -Format 'yyyy-MM-dd HH:mm')) -Encoding UTF8
  Di ('Equipo: ' + $env:COMPUTERNAME)
  try { Di ('Tarjeta: ' + ((& nvidia-smi --query-gpu=name,driver_version,memory.total,memory.used --format=csv,noheader) -join ' ')) } catch { Di 'Tarjeta: no contesta nvidia-smi. Falta el controlador de NVIDIA.' }
  $m = Get-CimInstance Win32_OperatingSystem; Di ('Memoria libre: ' + [math]::Round($m.FreePhysicalMemory/1MB,1) + ' GB de ' + [math]::Round($m.TotalVisibleMemorySize/1MB,1) + ' GB')
  powercfg /change standby-timeout-ac 0; powercfg /change hibernate-timeout-ac 0; Di 'Conectada a la corriente ya no se duerme sola.'
  $F = @(@('laptop/gpu.py','gpu.py','5238895fbe3c317d1925b618b93437a15105e653b68a144afc4e72a12e319f6e'), @('historias3d/realista/base.py','base.py','7eb16cef6f4d6394fee30bfb74fce21a6a8df4ddc7d82a2ea7b6d0cb011c5861'), @('historias3d/realista/escena510.py','escena510.py','111bf102a8b2cfba90cf98339f3ff130d43086b6435130ae1bc6ef593dbeaab1'))
  foreach ($x in $F) { $o = "$D\escena\" + $x[1]; Invoke-WebRequest "$W/$($x[0])" -OutFile $o -UseBasicParsing; if ((Get-FileHash $o -Algorithm SHA256).Hash.ToLower() -ne $x[2]) { throw ('El archivo ' + $x[1] + ' no llego completo. Vuelve a intentarlo.') } }
  $V = 'blender-5.3.1-windows-x64'; $X = "$D\$V\blender.exe"
  if (-not (Test-Path $X)) {
    $U = 'https://download.blender.org/release/Blender5.3'; Write-Host 'Bajando Blender de su pagina oficial. Pesa varios cientos de MB, puede tardar unos minutos...'
    $s = (Invoke-WebRequest "$U/blender-5.3.1.sha256" -UseBasicParsing).Content; if ($s -is [byte[]]) { $s = [Text.Encoding]::ASCII.GetString($s) }
    $l = ($s -split "`n" | Where-Object { $_ -match "$V\.zip" } | Select-Object -First 1); if (-not $l) { throw 'No encontre la huella oficial de Blender.' }
    (New-Object Net.WebClient).DownloadFile("$U/$V.zip", "$D\$V.zip")
    if ((Get-FileHash "$D\$V.zip" -Algorithm SHA256).Hash.ToLower() -ne ($l.Trim() -split '\s+')[0].ToLower()) { Remove-Item "$D\$V.zip"; throw 'Blender no llego completo. Vuelve a intentarlo.' }
    Write-Host 'Descomprimiendo...'; Expand-Archive "$D\$V.zip" $D -Force; Remove-Item "$D\$V.zip"
  }
  Di 'Blender 5.3.1 listo.'; Write-Host 'Dibujando 3 cuadros de prueba. La primera vez tarda mas. No cierres esta ventana...'
  Remove-Item "$D\prueba\*.png" -ErrorAction SilentlyContinue
  $ErrorActionPreference = 'Continue'
  $a = & $X -b --factory-startup -P "$D\escena\gpu.py" -- "$D\escena" escena510.py "$D\prueba" 48 249 100 80 56 2>&1 | ForEach-Object { "$_" }
  $a | Set-Content "$D\prueba\registro.txt" -Encoding UTF8
  $a | Where-Object { $_ -match '^(EQUIPO|CUADRO)|Error|out of memory' } | Select-Object -First 15 | ForEach-Object { Di $_ }
  $n = @(Get-ChildItem "$D\prueba\*.png" -ErrorAction SilentlyContinue).Count; Di ("Imagenes hechas: $n de 3")
  if ($n) { Invoke-Item ((Get-ChildItem "$D\prueba\*.png")[-1].FullName) }
} catch { try { Di ('ERROR: ' + $_.Exception.Message) } catch { Write-Host $_ } }
Write-Host ''; Write-Host '====== TERMINO. Manda foto de esta ventana a Claude. ======'; Get-Content $R -ErrorAction SilentlyContinue
