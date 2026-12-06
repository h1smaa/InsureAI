<?php

// Выполняется один раз из start.bat и безопасен при повторном запуске.
chdir(__DIR__);

if (PHP_VERSION_ID < 80200 || !extension_loaded('pdo_sqlite') || !extension_loaded('mbstring')) {
    fwrite(STDERR, "PHP 8.2+ with pdo_sqlite and mbstring is required.\n");
    exit(1);
}

if (!is_file('.env') && !copy('.env.example', '.env')) {
    exit(1);
}

if (!is_file('database/database.sqlite') && !touch('database/database.sqlite')) {
    exit(1);
}

$env = file_get_contents('.env');
if ($env === false) {
    exit(1);
}

if (!preg_match('/^APP_KEY=[^\s]+/m', $env)) {
    passthru(escapeshellarg(PHP_BINARY).' artisan key:generate --force', $status);
    if ($status !== 0) {
        exit($status);
    }
}

passthru(escapeshellarg(PHP_BINARY).' artisan migrate --seed --force', $status);
exit($status);
