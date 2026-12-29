<?php
return [
    'name' => 'Trending', 'version' => '1.0', 'description' => 'A page of the most replied threads of the last 7 days.',
    'boot' => static function (string $slug): void {
        Plugins::on('nav', static fn (): string => '<a class="icon-btn" href="' . e(url('trending')) . '" title="Trending" aria-label="Trending"><i data-lucide="flame"></i></a>');
        Plugins::addPage('trending', 'Trending this week', static function (): string {
            $stmt = Database::get()->prepare(
                'SELECT t.id, t.title, COUNT(p.id) AS replies FROM threads t
                 JOIN posts p ON p.thread_id = t.id AND p.created_at >= ?
                 GROUP BY t.id, t.title ORDER BY replies DESC, t.id DESC LIMIT 20'
            );
            $stmt->execute([time() - 7 * 86400]);
            $out = '';
            foreach ($stmt->fetchAll() as $t) {
                $out .= '<li><a href="' . e(url('thread/' . (int)$t['id'])) . '">' . e($t['title']) . '</a><span>' . (int)$t['replies'] . ' new</span></li>';
            }
            return $out === '' ? '<p>No replies in the last 7 days.</p>' : '<ul class="plugin-list">' . $out . '</ul>';
        });
    },
];
