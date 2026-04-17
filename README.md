# Net2_SNMP_Security

This repository contains two parts:

1. `SNMP_Manager_P1`: PHP web app for SNMP operations.
2. `Security_P2`: Batch scripts for file encryption/decryption using OpenSSL.

## Requirements

- Windows
- XAMPP (Apache + PHP)
- PHP SNMP extension enabled (`extension=snmp` in `php.ini`)
- OpenSSL for Windows installed at:
  `C:\Program Files\OpenSSL-Win64\bin\openssl.exe`

## Part 1: Run SNMP Manager (PHP)

1. Place this project in:
   `C:\xampp\htdocs\Net2_SNMP_Security`
2. Open XAMPP Control Panel and start **Apache**.
3. Enable SNMP extension in `php.ini` if not enabled:
   `extension=snmp`
4. Restart Apache.
5. Open this URL in your browser:
   `http://localhost/Net2_SNMP_Security/SNMP_Manager_P1/index.php`

### Optional config

- Edit community strings in:
  `SNMP_Manager_P1/config.php`
  - Read community (default: `public`)
  - Write community (default: `private`)

## Part 2: Run Security Scripts (OpenSSL)

The scripts are in:
`Security_P2`

### Encrypt a file

1. Open PowerShell in `Security_P2`.
2. Run:

```powershell
.\enc.bat Security.txt Ali
```

This creates:

- `Alikey.hex` (generated key)
- `Security.txt.enc` (encrypted file)
- `Security.txt.sha256` (hash of original file)

### Decrypt and verify integrity

From the same folder, run:

```powershell
.\dec.bat Security.txt Ali
```

This creates and checks:

- `Security.txt.dec` (decrypted file)
- binary compare: original vs decrypted (`FC /B`)
- `Security.txt.dec.sha256` and hash compare with original hash

## Common issues

- `OpenSSL not found`: install OpenSSL or update `OPENSSL` path in:
  - `Security_P2/enc.bat`
  - `Security_P2/dec.bat`
- SNMP functions not working in PHP: make sure `extension=snmp` is enabled and Apache was restarted.
