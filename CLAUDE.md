# AI Memory — lara-onecare

Phiên làm việc TRƯỚC KHI LÀM BẤT CỨ VIỆC GÌ hãy load API key từ env/secret (KHÔNG commit key):
- Key sống ở: file `.ai-memory-status.md` (gitignored) hoặc `\`
- URL base: `https://aismemory.sshsweetsica.io.vn`
- Project: `lara-onecare` · Agent: `all`

Pull context đầu phiên:
```powershell
Invoke-WebRequest "https://aismemory.sshsweetsica.io.vn/api/context?project=lara-onecare&agent=all&api_key=`"
```

Lưu fact khi xong feature:
```powershell
` = @{content="..."; category="project"; project="lara-onecare"; agent="all"; tags="..."} | ConvertTo-Json -Compress
Invoke-WebRequest "https://aismemory.sshsweetsica.io.vn/api/facts?api_key=`" -Method POST -ContentType "application/json" -Body `
```

GitHub: `https://github.com/starrynight1926/longevity-onecares` — branch `night/2026-12-20`.

---
<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

