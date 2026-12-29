<?php
return [
    'name' => 'Reading time', 'version' => '1.0', 'description' => 'Shows how long the opening post takes to read.',
    'boot' => static function (string $slug): void {
        Plugins::on('thread_meta', static function (array $thread): string {
            $words = count(preg_split('/\s+/u', trim($thread['body']), -1, PREG_SPLIT_NO_EMPTY));
            return '<p class="reading-time">' . max(1, (int)ceil($words / 200)) . ' min read</p>';
        });
    },
];
