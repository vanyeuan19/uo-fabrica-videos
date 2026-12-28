@echo off
title UltraOfertas - apagar el trabajo de la laptop
echo.> "C:\UltraOfertas-3050\PARAR"
schtasks /Delete /TN "UltraOfertas 3050" /F
echo.
echo Listo. Termina el cuadro que esta dibujando y se detiene. Lo hecho se conserva.
echo Para volver a encenderla, abre encender-laptop.bat
pause
