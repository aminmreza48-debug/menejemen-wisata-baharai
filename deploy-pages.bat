@echo off
title BahariGIS - Deploy ke GitHub Pages
color 0a

REM Pastikan working directory selalu di folder file .bat ini berada
cd /d "%~dp0"

echo ==============================================================
echo    BahariGIS -- Otomatisasi Deploy ke GitHub Pages
echo    Manajemen Web GIS (Semester 5)
echo ==============================================================
echo.

REM Deteksi lokasi PHP
set PHP_BIN=
if exist "C:\xampp\php\php.exe" (
    set "PHP_BIN=C:\xampp\php\php.exe"
) else (
    where php >nul 2>&1
    if %errorlevel% equ 0 (
        set "PHP_BIN=php"
    )
)

if "%PHP_BIN%"=="" (
    echo [ERROR] PHP tidak ditemukan!
    pause
    exit /b 1
)

echo [1/3] Mengekspor database ke data JSON statis dan HTML...
"%PHP_BIN%" scripts/export_static.php
if %errorlevel% neq 0 (
    echo [ERROR] Gagal mengekspor data statis!
    pause
    exit /b 1
)

echo.
echo [2/3] Menyiapkan commit Git...
git add .
git commit -m "chore(pages): perbarui data spasial dan halaman statis"

echo.
echo [3/3] Melakukan push ke GitHub origin main...
git push origin main
if %errorlevel% equ 0 (
    echo.
    echo ==============================================================
    echo [SUKSES] Deploy berhasil dikirim ke GitHub!
    echo URL Demo: https://aminmreza48-debug.github.io/menejemen-wisata-baharai/
    echo ==============================================================
) else (
    echo [WARN] Push mengalami kendala atau tidak ada perubahan baru.
)

echo.
pause
