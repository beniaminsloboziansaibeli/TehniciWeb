<?php
/**
 * Simple per-IP rate limiting, stored in data/rate-limits.json.
 * IP addresses are stored only as salted hashes.
 */

require_once __DIR__ . '/../config.php';

define('RATE_LIMIT_FILE', DATA_DIR . '/rate-limits.json');

function rate_limit_key(string $bucket): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    return $bucket . ':' . hash('sha256', $ip . '|' . __DIR__);
}

/**
 * Runs $callback on the hit list of this client under an exclusive lock and
 * saves what it returns. Old hits (outside $window seconds) are dropped first.
 */
function rate_limit_update(string $bucket, int $window, callable $callback): array
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    $handle = fopen(RATE_LIMIT_FILE, 'c+');
    if ($handle === false) {
        return [];
    }

    flock($handle, LOCK_EX);
    $all = json_decode((string) stream_get_contents($handle), true);
    $all = is_array($all) ? $all : [];

    $now = time();
    foreach ($all as $key => $hits) {
        $all[$key] = array_values(array_filter((array) $hits, fn($t) => $t > $now - 86400));
        if (!$all[$key]) {
            unset($all[$key]);
        }
    }

    $key = rate_limit_key($bucket);
    $hits = array_values(array_filter($all[$key] ?? [], fn($t) => $t > $now - $window));
    $hits = $callback($hits, $now);
    if ($hits) {
        $all[$key] = $hits;
    } else {
        unset($all[$key]);
    }

    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($all));
    flock($handle, LOCK_UN);
    fclose($handle);

    return $hits;
}

/** True if this client already used up $max attempts in the last $window seconds. */
function rate_limit_exceeded(string $bucket, int $max, int $window): bool
{
    return count(rate_limit_update($bucket, $window, fn($hits) => $hits)) >= $max;
}

/** Records one attempt for this client. */
function rate_limit_hit(string $bucket, int $window): void
{
    rate_limit_update($bucket, $window, function ($hits, $now) {
        $hits[] = $now;
        return $hits;
    });
}

/** Forgets this client's attempts (e.g. after a successful login). */
function rate_limit_reset(string $bucket): void
{
    rate_limit_update($bucket, 1, fn() => []);
}
