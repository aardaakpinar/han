<?php
declare(strict_types=1);

final class RateLimit
{
    /** Denemeyi sayar; pencere içinde sınır aşıldıysa false döner. */
    public static function attempt(string $key, int $max, int $seconds): bool
    {
        $k = hash('sha256', $key);
        $now = time();
        $pdo = Database::get();
        $pdo->prepare('DELETE FROM rate_limits WHERE reset_at <= ?')->execute([$now]);
        $pdo->prepare('INSERT INTO rate_limits (k, hits, reset_at) VALUES (?, 1, ?)
                       ON DUPLICATE KEY UPDATE hits = hits + 1')->execute([$k, $now + $seconds]);
        $stmt = $pdo->prepare('SELECT hits FROM rate_limits WHERE k = ?');
        $stmt->execute([$k]);
        return (int)$stmt->fetchColumn() <= $max;
    }

    public static function refund(string $key): void
    {
        Database::get()->prepare('UPDATE rate_limits SET hits = hits - 1 WHERE k = ? AND hits > 0')
            ->execute([hash('sha256', $key)]);
    }

    public static function clear(string $key): void
    {
        Database::get()->prepare('DELETE FROM rate_limits WHERE k = ?')->execute([hash('sha256', $key)]);
    }
}
