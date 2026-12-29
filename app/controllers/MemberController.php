<?php
declare(strict_types=1);

/** Üye dizini: katkıya göre sıralı (konu + cevap). */
final class MemberController extends Controller
{
    public function index(): array
    {
        $members = Database::get()->query('
            SELECT u.username, u.role, u.created_at,
                   (SELECT COUNT(*) FROM threads t WHERE t.user_id = u.id) AS threads,
                   (SELECT COUNT(*) FROM posts p WHERE p.user_id = u.id) AS replies
            FROM users u
            ORDER BY threads + replies DESC, u.created_at ASC
            LIMIT 100
        ')->fetchAll();

        return ['user' => $this->currentUser(), 'members' => $members];
    }
}
