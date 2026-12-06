@echo off
setlocal
cd /d "%~dp0" || exit /b 1
where php >nul 2>&1 || (
    echo Install PHP 8.2+ and add it to PATH. See README.md.
    goto :failed
)
php -r "exit(PHP_VERSION_ID >= 80200 && extension_loaded('pdo_sqlite') && extension_loaded('mbstring') ? 0 : 1);" || (
    echo PHP 8.2+ with pdo_sqlite and mbstring is required. See README.md.
    goto :failed
)
if not exist vendor\autoload.php (
    where composer >nul 2>&1 || (
        echo Install Composer and add it to PATH. See README.md.
        goto :failed
    )
    call composer install --no-dev --prefer-dist --no-interaction || goto :failed
)
php setup-local.php || goto :failed
echo Open http://127.0.0.1:8080 in your browser. Stop with Ctrl+C.
php artisan serve --host=127.0.0.1 --port=8080
exit /b %errorlevel%

:failed
echo Startup failed. See messages above.
pause
exit /b 1
