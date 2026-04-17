@echo off
setlocal

set "OPENSSL=C:\Program Files\OpenSSL-Win64\bin\openssl.exe"


if "%~1"=="" (
    echo Usage: enc ^<filename^> ^<yourname^>
    exit /b 1
)

if "%~2"=="" (
    echo Usage: enc ^<filename^> ^<yourname^>
    exit /b 1
)

set "FILE=%~1"
set "NAME=%~2"
set "KEYFILE=%NAME%key.hex"
set "ENCFILE=%FILE%.enc"
set "HASHFILE=%FILE%.sha256"

if not exist "%OPENSSL%" (
    echo Error: OpenSSL not found at:
    echo %OPENSSL%
    exit /b 1
)

if not exist "%FILE%" (
    echo Error: Input file "%FILE%" not found.
    exit /b 1
)



echo ===== Encryption Process Started =====

echo [1] Generating 32-byte shared secret key...
"%OPENSSL%" rand -hex 32 > "%KEYFILE%"
if errorlevel 1 (
    echo Error: Failed to generate key.
    exit /b 1
)
echo Key saved in: %KEYFILE%


echo [2] Encrypting file...
"%OPENSSL%" enc -aes-256-cbc -pbkdf2 -in "%FILE%" -out "%ENCFILE%" -pass file:"%KEYFILE%"
if errorlevel 1 (
    echo Error: Encryption failed.
    exit /b 1
)
echo Encrypted file created: %ENCFILE%


echo [3] Computing SHA-256 hash for original file...
"%OPENSSL%" dgst -sha256 -binary "%FILE%" > "%HASHFILE%"
if errorlevel 1 (
    echo Error: Hash generation failed.
    exit /b 1
)
echo Hash file created: %HASHFILE%


echo ===== Encryption Process Completed Successfully =====
endlocal