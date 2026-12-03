<?php
declare(strict_types=1);

$rootPath = dirname(__DIR__, 2);
$envPath = $rootPath . DIRECTORY_SEPARATOR . '.env';


if (!is_file($envPath)) {
    throw new RuntimeException(
        'Fichier .env adsent. Copiez .env.example vers .env et configurez-le.'
    );
}

$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $line) {
    $line = trim($line);

    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }

    $separator = strpos($line, '=');

    if ($separator === false) {
        continue;
    }

    $key = trim(substr($line, 0, $separator));
    $value = trim(substr($line, $separator + 1));

    if ($key === '') {
        continue;
    }

    if (
        strlen($value) >= 2 &&
        (($value[0] === '"' && str_ends_with($value, '"')) ||
        ($value[0] === "'" && str_ends_with($value, "'")))
    ) {
        $value = substr($value, 1, -1);
    }

    if (getenv($key) === false) {
        putenv($key . '=' . $value);
    }

    $_ENV[$key] = $value;
}

function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);

    return $value === false ? $default : $value;
}