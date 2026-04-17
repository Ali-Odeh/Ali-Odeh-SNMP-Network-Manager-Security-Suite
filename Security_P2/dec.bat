@echo off
setlocal

 
set "OPENSSL=C:\Program Files\OpenSSL-Win64\bin\openssl.exe"
 

if "%~1"=="" (
    echo Usage: dec ^<filename^> ^<yourname^>
    exit /b 1
)

if "%~2"=="" (
    echo Usage: dec ^<filename^> ^<yourname^>
    exit /b 1
)

 
set "FILE=%~1"
set "NAME=%~2"
set "KEYFILE=%NAME%key.hex"
set "ENCFILE=%FILE%.enc"
set "DECFILE=%FILE%.dec"
set "HASHFILE=%FILE%.sha256"
set "DECHASHFILE=%FILE%.dec.sha256"

 
if not exist "%OPENSSL%" (
    echo Error: OpenSSL not found at:
    echo %OPENSSL%
    exit /b 1
)

 
if not exist "%ENCFILE%" (
    echo Error: Encrypted file "%ENCFILE%" not found.
    exit /b 1
)

if not exist "%KEYFILE%" (
    echo Error: Key file "%KEYFILE%" not found.
    exit /b 1
)

if not exist "%FILE%" (
    echo Error: Original file "%FILE%" not found.
    exit /b 1
)

if not exist "%HASHFILE%" (
    echo Error: Original hash file "%HASHFILE%" not found.
    exit /b 1
)



echo ===== Decryption Process Started =====

echo [1] Decrypting file...
"%OPENSSL%" enc -d -aes-256-cbc -pbkdf2 -in "%ENCFILE%" -out "%DECFILE%" -pass file:"%KEYFILE%"
if errorlevel 1 (
    echo Error: Decryption failed.
    exit /b 1
)
echo Decrypted file created: %DECFILE%


echo [2] Comparing original file with decrypted file...
FC /B "%FILE%" "%DECFILE%"
if errorlevel 1 (
    echo Files are different.
) else (
    echo Files are identical.
)


echo [3] Computing SHA-256 hash for decrypted file...
"%OPENSSL%" dgst -sha256 -binary "%DECFILE%" > "%DECHASHFILE%"
if errorlevel 1 (
    echo Error: Decrypted hash generation failed.
    exit /b 1
)
echo Decrypted hash file created: %DECHASHFILE%


echo [4] Comparing original hash with decrypted hash...
FC /B "%HASHFILE%" "%DECHASHFILE%"
if errorlevel 1 (
    echo Hash files are different. Integrity check failed.
) else (
    echo Hash files are identical. Integrity verified.
)


echo ===== Decryption Process Completed =====
endlocal