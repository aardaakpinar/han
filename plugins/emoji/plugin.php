<?php
return [
    'name' => 'Emoji shortcodes', 'version' => '1.0', 'description' => 'Turns :smile:, :fire:, :+1: and more into emoji.',
    'boot' => static function (string $slug): void {
        Plugins::on('post_html', static function (string $html): string {
            $map = [':smile:' => '😄', ':joy:' => '😂', ':fire:' => '🔥', ':heart:' => '❤️', ':+1:' => '👍', ':tada:' => '🎉', ':eyes:' => '👀', ':rocket:' => '🚀'];
            // Kod blokları ve HTML etiketleri değiştirilmez.
            $parts = preg_split('#(<pre\b.*?</pre>|<code\b.*?</code>|<[^>]+>)#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($parts as $i => $part) {
                if ($i % 2 === 0) {
                    $parts[$i] = strtr($part, $map);
                }
            }
            return implode('', $parts);
        });
    },
];
