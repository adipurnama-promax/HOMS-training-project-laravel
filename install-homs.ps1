$ErrorActionPreference = "Stop"

Write-Host "HOMS installer untuk Windows / Laravel 12" -ForegroundColor Green
$appName = Read-Host "Nama folder aplikasi (default: homs-app)"
if ([string]::IsNullOrWhiteSpace($appName)) { $appName = "homs-app" }

composer create-project laravel/laravel $appName "^12.0"
if ($LASTEXITCODE -ne 0) { throw "Gagal membuat Laravel 12. Periksa Composer dan koneksi internet." }

$target = Join-Path (Get-Location) $appName
$overlay = Join-Path $PSScriptRoot "overlay"
Copy-Item -Path (Join-Path $overlay "*") -Destination $target -Recurse -Force

Write-Host "\nSource code HOMS berhasil disalin ke $target" -ForegroundColor Green
Write-Host "Berikutnya: edit file .env pada folder aplikasi dan isi HOMS_ADMIN_EMAIL serta HOMS_ADMIN_PASSWORD."
Write-Host "Lalu jalankan: cd $appName; php artisan key:generate; php artisan migrate --seed; php artisan storage:link; php artisan serve"
Write-Host "Jangan gunakan password contoh pada server publik."
