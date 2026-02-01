# Fix PHP PATH Priority

@echo off
echo ====================================
echo Fixing PHP PATH Priority
echo ====================================
echo.
echo Current situation:
echo - XAMPP PHP 8.2.12 is in C:\xampp\php (prioritized)
echo - New PHP 8.5.0 is in C:\tools\php85
echo.
echo This script will move C:\tools\php85 BEFORE C:\xampp\php in your PATH
echo.
pause

powershell -Command "& {$env:Path = ($env:Path -split ';' | Where-Object { $_ -ne 'C:\tools\php85' }) -join ';'; [Environment]::SetEnvironmentVariable('Path', 'C:\tools\php85;' + $env:Path, 'Machine')}"

echo.
echo ====================================
echo PATH updated! 
echo Please close and reopen your terminal
echo ====================================
echo.
pause
