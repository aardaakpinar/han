<?php
declare(strict_types=1);

final class Bookmark
{
    public static function has(int $userId, int $threadId): bool
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM bookmarks WHERE user_id = ? AND thread_id = ?');
        $stmt->execute([$userId, $threadId]);
        return (bool)$stmt->fetchColumn();
    }

    public static function set(int $userId, int $threadId, bool $saved): void
    {
        $pdo = Database::get();
        if ($saved) {
            $pdo->prepare('INSERT IGNORE INTO bookmarks (user_id, thread_id, created_at) VALUES (?, ?, ?)')
                ->execute([$userId, $threadId, time()]);
        } else {
            $pdo->prepare('DELETE FROM bookmarks WHERE user_id = ? AND thread_id = ?')
                ->execute([$userId, $threadId]);
        }
    }
}
