<?php
return [
    'name' => 'Emoji shortcodes', 'version' => '1.1', 'description' => 'Turns :smile:, :fire:, :+1: and more into emoji, with suggestions while typing.',
    'boot' => static function (string $slug): void {
        $map = [
            ':smile:' => '😄',
            ':joy:' => '😂',
            ':fire:' => '🔥',
            ':heart:' => '❤️',
            ':+1:' => '👍',
            ':tada:' => '🎉',
            ':eyes:' => '👀',
            ':rocket:' => '🚀',
            ':grin:' => '😁',
            ':laughing:' => '😆',
            ':rofl:' => '🤣',
            ':wink:' => '😉',
            ':blush:' => '😊',
            ':heart_eyes:' => '😍',
            ':kissing_heart:' => '😘',
            ':thinking:' => '🤔',
            ':thinking_face:' => '🤔',
            ':neutral_face:' => '😐',
            ':expressionless:' => '😑',
            ':unamused:' => '😒',
            ':sunglasses:' => '😎',
            ':sob:' => '😭',
            ':cry:' => '😢',
            ':angry:' => '😠',
            ':rage:' => '😡',
            ':scream:' => '😱',
            ':fearful:' => '😨',
            ':sleeping:' => '😴',
            ':yum:' => '😋',
            ':zany_face:' => '🤪',
            ':skull:' => '💀',
            ':clown:' => '🤡',
            ':poop:' => '💩',
            ':ghost:' => '👻',
            ':thumbsup:' => '👍',
            ':-1:' => '👎',
            ':thumbsdown:' => '👎',
            ':ok_hand:' => '👌',
            ':clap:' => '👏',
            ':wave:' => '👋',
            ':pray:' => '🙏',
            ':muscle:' => '💪',
            ':fist:' => '✊',
            ':handshake:' => '🤝',
            ':point_up:' => '☝️',
            ':point_down:' => '👇',
            ':middle_finger:' => '🖕',
            ':v:' => '✌️',
            ':writing_hand:' => '✍️',
            ':orange_heart:' => '🧡',
            ':yellow_heart:' => '💛',
            ':green_heart:' => '💚',
            ':blue_heart:' => '💙',
            ':purple_heart:' => '💜',
            ':black_heart:' => '🖤',
            ':white_heart:' => '🤍',
            ':broken_heart:' => '💔',
            ':two_hearts:' => '💕',
            ':sparkling_heart:' => '💖',
            ':star:' => '⭐',
            ':star2:' => '🌟',
            ':sparkles:' => '✨',
            ':100:' => '💯',
            ':check:' => '✔️',
            ':white_check_mark:' => '✅',
            ':x:' => '❌',
            ':warning:' => '⚠️',
            ':question:' => '❓',
            ':exclamation:' => '❗',
            ':zap:' => '⚡',
            ':boom:' => '💥',
            ':confetti_ball:' => '🎊',
            ':gift:' => '🎁',
            ':crown:' => '👑',
            ':trophy:' => '🏆',
            ':medal:' => '🏅',
            ':dog:' => '🐶',
            ':cat:' => '🐱',
            ':mouse:' => '🐭',
            ':rabbit:' => '🐰',
            ':fox:' => '🦊',
            ':bear:' => '🐻',
            ':panda:' => '🐼',
            ':lion:' => '🦁',
            ':tiger:' => '🐯',
            ':monkey:' => '🐵',
            ':unicorn:' => '🦄',
            ':bee:' => '🐝',
            ':butterfly:' => '🦋',
            ':snake:' => '🐍',
            ':turtle:' => '🐢',
            ':fish:' => '🐟',
        ];

        // CSP satır içi script'e izin vermediği için liste meta etiketiyle taşınır.
        Plugins::on('head', static fn (): string =>
            '<meta name="emoji-map" content="' . e(json_encode($map)) . '">'
            . '<link rel="stylesheet" href="' . Plugins::asset($slug, 'suggest.css') . '">'
            . '<script src="' . Plugins::asset($slug, 'suggest.js') . '" defer></script>');

        Plugins::on('post_html', static function (string $html) use ($map): string {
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
