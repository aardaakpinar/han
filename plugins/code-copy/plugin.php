<?php
return [
    'name' => 'Copy code', 'version' => '1.0', 'description' => 'Adds a copy button to code blocks.',
    'boot' => static function (string $slug): void {
        Plugins::on('head', static fn (): string => '<script src="' . Plugins::asset($slug, 'copy.js') . '" defer></script>');
    },
];
