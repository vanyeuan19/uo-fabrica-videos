@echo off
title UltraOfertas - probar voces en la laptop 3050
powershell -NoProfile -Command "iex ((Get-Content -Raw -LiteralPath '%~f0') -split ('#INICIO'+'#'))[-1]"
pause
exit /b
#INICIO#
# Mide cuanto tarda la tarjeta en crear voces. Todo queda en C:\UltraOfertas-3050\voces. No sube ni publica nada.
$ErrorActionPreference = 'Stop'; $ProgressPreference = 'SilentlyContinue'
$B = 'C:\UltraOfertas-3050'; $D = "$B\voces"; $R = "$D\RESULTADO-VOCES.txt"; $pause = $false
New-Item -ItemType Directory -Force "$D\sale" | Out-Null
function Di($t) { Write-Host $t; Add-Content -Path $R -Value $t -Encoding UTF8 }
function Corre($paso, $lista) { Write-Host ''; Write-Host "== $paso" -ForegroundColor Cyan; & "$D\uv.exe" @lista; if ($LASTEXITCODE -ne 0) { throw "Se detuvo en: $paso" } }
try {
  [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
  Set-Content -Path $R -Value ('Prueba de voces, ' + (Get-Date -Format 'yyyy-MM-dd HH:mm')) -Encoding UTF8
  $m = Get-CimInstance Win32_OperatingSystem; Di ('Memoria libre: ' + [math]::Round($m.FreePhysicalMemory/1MB,1) + ' GB de ' + [math]::Round($m.TotalVisibleMemorySize/1MB,1) + ' GB')
  $l = [math]::Round((Get-PSDrive C).Free/1GB); Di "Disco libre: $l GB"; if ($l -lt 25) { throw 'Hacen falta 25 GB libres en el disco.' }
  if (-not (Test-Path "$B\PARAR")) { Set-Content "$B\PARAR" 'voces'; $pause = $true }   # los videos hacen pausa mientras tanto
  for ($i = 0; $i -lt 40 -and (Get-Process blender -ErrorAction SilentlyContinue); $i++) { if ($i -eq 0) { Write-Host 'Esperando a que Blender termine su cuadro...' }; Start-Sleep 10 }
  if (Get-Process blender -ErrorAction SilentlyContinue) { throw 'Blender sigue abierto. Cierralo y vuelve a intentarlo.' }
  if (-not (Test-Path "$D\uv.exe")) {
    $z = "$D\uv.zip"; Invoke-WebRequest 'https://files.pythonhosted.org/packages/bf/58/06a44d31faa6c149eb8ff52b5f8788a1a7ab49a99600d648c49c96d0f53d/uv-0.14.0-py3-none-win_amd64.whl' -OutFile $z -UseBasicParsing
    if ((Get-FileHash $z -Algorithm SHA256).Hash.ToLower() -ne 'bf2aa77b0798ddc74520593c4a89f37deca603761eec08a792587a934f42ecb3') { Remove-Item $z; throw 'El instalador no llego completo. Vuelve a intentarlo.' }
    Expand-Archive $z "$D\uvtmp" -Force; Move-Item (Get-ChildItem "$D\uvtmp" -Recurse -Filter uv.exe | Select-Object -First 1).FullName "$D\uv.exe" -Force; Remove-Item $z; Remove-Item "$D\uvtmp" -Recurse
  }
  $p = "$D\voces_prueba.py"; Invoke-WebRequest 'https://raw.githubusercontent.com/vanyeuan19/uo-fabrica-videos/4d458ceab0b300807fa3eb7670107334dda5c168/laptop/voces_prueba.py' -OutFile $p -UseBasicParsing
  if ((Get-FileHash $p -Algorithm SHA256).Hash.ToLower() -ne '9c62f7a62def0106581e44e0051139abdafc3d56526b00effb057bf03accd2e8') { throw 'La prueba no llego completa. Vuelve a intentarlo.' }
  $env:UV_CACHE_DIR = "$D\cache"; $env:UV_PYTHON_INSTALL_DIR = "$D\python"; $env:HF_HOME = "$D\modelos"; $env:HF_HUB_DISABLE_SYMLINKS_WARNING = '1'; $env:PYTHONUTF8 = '1'; $env:VIRTUAL_ENV = "$D\env"
  Write-Host 'La primera vez baja unos 12 GB. Puede tardar de 20 minutos a mas de una hora. No cierres esta ventana.' -ForegroundColor Yellow
  if (-not (Test-Path "$D\env\Scripts\python.exe")) { Corre 'Preparar Python' @('venv', '--managed-python', '--python', '3.12', "$D\env") }
  Corre 'Bajar lo de la tarjeta' @('pip', 'install', '--python', "$D\env\Scripts\python.exe", 'torch==2.8.0', 'torchaudio==2.8.0', '--index-url', 'https://download.pytorch.org/whl/cu126')
  Corre 'Bajar el programa de voces' @('pip', 'install', '--python', "$D\env\Scripts\python.exe", 'qwen-tts==0.1.1')
  Write-Host ''; Write-Host '== Creando 5 voces de prueba' -ForegroundColor Cyan; $ErrorActionPreference = 'Continue'
  & "$D\env\Scripts\python.exe" $p "$D\sale" 2>&1 | ForEach-Object { "$_" } | Tee-Object -FilePath "$D\registro.txt" | ForEach-Object { if ($_ -like 'PRUEBA*') { Di $_ } elseif ($_ -match 'Error|%') { Write-Host $_ } }
  if (Test-Path "$D\sale\nueva1.wav") { Invoke-Item "$D\sale" }
} catch { Di ('ERROR: ' + $_.Exception.Message) } finally { if ($pause) { Remove-Item "$B\PARAR" -ErrorAction SilentlyContinue } }
Write-Host ''; Write-Host '====== TERMINO. Manda foto de esta ventana a Claude. ======' -ForegroundColor Green; Get-Content $R
