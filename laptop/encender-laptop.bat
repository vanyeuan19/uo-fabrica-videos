@echo off
title UltraOfertas - encender el trabajo de la laptop
powershell -NoProfile -Command "iex ((Get-Content -Raw -LiteralPath '%~f0') -split ('#INICIO'+'#'))[-1]"
pause
exit /b
#INICIO#
# Crea la tarea de Windows "UltraOfertas 3050", que cada 5 minutos despierta a trabajador.ps1. No baja nada de internet ni pide permisos de administrador.
$D = 'C:\UltraOfertas-3050'; $N = 'UltraOfertas 3050'; $W = "$D\trabajador.ps1"; $A = "$D\avance.txt"
function Prueba($seg) { $t = Get-Date; Start-ScheduledTask -TaskName $N; for ($i = 0; $i -lt $seg; $i += 3) { Start-Sleep 3; if ((Test-Path $A) -and (Get-Item $A).LastWriteTime -gt $t) { return $true } }; return $false }
try {
  $ErrorActionPreference = 'Stop'
  foreach ($x in $W, "$D\escena\gpu.py", "$D\escena\unir.py", "$D\blender-5.3.1-windows-x64\blender.exe") { if (-not (Test-Path $x)) { throw "Falta $x. Avisa a Claude." } }
  if (Test-Path "$D\PARAR") { Remove-Item "$D\PARAR" }
  powercfg /change standby-timeout-ac 0; powercfg /change hibernate-timeout-ac 0
  $ps = '-NoProfile -ExecutionPolicy Bypass -WindowStyle Hidden -File "' + $W + '"'
  $disp = New-ScheduledTaskTrigger -Once -At (Get-Date).AddMinutes(2) -RepetitionInterval (New-TimeSpan -Minutes 5)
  $quien = New-ScheduledTaskPrincipal -UserId ([Security.Principal.WindowsIdentity]::GetCurrent().Name) -LogonType Interactive -RunLevel Limited
  $como = New-ScheduledTaskSettingsSet -MultipleInstances IgnoreNew -ExecutionTimeLimit ([TimeSpan]::Zero) -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable
  Register-ScheduledTask -TaskName $N -Trigger $disp -Principal $quien -Settings $como -Action (New-ScheduledTaskAction -Execute 'conhost.exe' -Argument "--headless powershell.exe $ps" -WorkingDirectory $D) -Force | Out-Null
  Write-Host 'Encendiendo. Tarda hasta un minuto y medio...'
  if (-not (Prueba 90)) {
    Register-ScheduledTask -TaskName $N -Trigger $disp -Principal $quien -Settings $como -Action (New-ScheduledTaskAction -Execute 'powershell.exe' -Argument $ps -WorkingDirectory $D) -Force | Out-Null
    if (-not (Prueba 90)) { throw 'La tarea quedo creada, pero el trabajador no contesta.' }
  }
  $m = Get-CimInstance Win32_OperatingSystem
  Write-Host ''; Write-Host '====== LISTO: la laptop ya trabaja sola. ======' -ForegroundColor Green
  Write-Host ('Memoria libre: ' + [math]::Round($m.FreePhysicalMemory/1MB,1) + ' GB'); Get-Content $A
  Write-Host 'Puedes cerrar esta ventana. Deja la laptop conectada, con la tapa abierta y tu sesion iniciada.'
} catch { Write-Host ('NO QUEDO: ' + $_.Exception.Message) -ForegroundColor Red; Write-Host 'Manda foto de esta ventana a Claude.' }
