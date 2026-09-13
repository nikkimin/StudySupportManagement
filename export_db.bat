@echo off
chcp 65001 >nul
echo [Database] Dang tien hanh xuat du lieu tu englishcenter_db...

set "MYSQLDUMP=D:\xampp\mysql\bin\mysqldump.exe"
if not exist "%MYSQLDUMP%" set "MYSQLDUMP=C:\xampp\mysql\bin\mysqldump.exe"

if not exist "%MYSQLDUMP%" (
    echo [Loi] Khong tim thay mysqldump.exe trong D:\xampp hoac C:\xampp!
    pause
    exit /b 1
)

"%MYSQLDUMP%" -u root --default-character-set=utf8mb4 --single-transaction --routines --triggers englishcenter_db --result-file="database\englishcenter_db.sql"

if %ERRORLEVEL% equ 0 (
    echo [Thanh cong] Da xuat database vao database\englishcenter_db.sql thanh cong!
) else (
    echo [That bai] Khong the ket noi MySQL. Vui long kiem tra XAMPP MySQL da bat chua.
)

pause
