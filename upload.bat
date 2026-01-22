@echo off
REM Проверяем, что передан аргумент
if "%~1"=="" (
    echo Usage: upload.bat ^<folder_path^>
    exit /b 1
)

set FOLDER=%~1
set URL=http://127.0.0.1:8000/api/files

REM Проверяем, существует ли папка
if not exist "%FOLDER%" (
    echo Folder "%FOLDER%" does not exist!
    exit /b 1
)

for %%f in ("%FOLDER%\*") do (
    REM Проверяем, что это файл, а не папка
    if not exist "%%f\" (
        echo Uploading %%f
        curl.exe -F "file=@%%f" %URL%
    )
)