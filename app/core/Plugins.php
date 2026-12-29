<?php
declare(strict_types=1);

/**
 * Küçük eklenti sistemi.
 * Her eklenti plugins/<slug>/plugin.php dosyasıdır ve
 * ['name', 'description', 'version', 'boot' => callable(string $slug)] döndürür.
 */
final class Plugins
{
    private static array $hooks = [];
    private static array $pages = [];
    private static array $all = [];

    public static function boot(string $dir): void
    {
        $enabled = self::enabled();
        foreach (glob($dir . '/*/plugin.php') ?: [] as $file) {
            $slug = basename(dirname($file));
            if (!preg_match('/^[a-z0-9-]{1,64}$/', $slug)) {
                continue;
            }
            try {
                // Kapalı eklentinin de adı okunur; yalnızca etkin olanın boot'u çalışır.
                $meta = require $file;
                self::$all[$slug] = $meta + ['enabled' => in_array($slug, $enabled, true)];
                if (self::$all[$slug]['enabled']) {
                    $meta['boot']($slug);
                }
            } catch (Throwable $e) {
                error_log("Plugin $slug: " . $e->getMessage());
            }
        }
    }

    private static function enabled(): array
    {
        return Database::get()->query('SELECT slug FROM plugins')->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function all(): array
    {
        return self::$all;
    }

    public static function setEnabled(string $slug, bool $on): void
    {
        if (!isset(self::$all[$slug])) {
            return;
        }
        $sql = $on ? 'INSERT IGNORE INTO plugins (slug) VALUES (?)' : 'DELETE FROM plugins WHERE slug = ?';
        Database::get()->prepare($sql)->execute([$slug]);
    }

    public static function on(string $hook, callable $fn): void
    {
        self::$hooks[$hook][] = $fn;
    }

    /** Action hook: dönen HTML parçalarını birleştirir. Kaçışlama eklentinin sorumluluğudur. */
    public static function render(string $hook, mixed ...$args): string
    {
        $out = '';
        foreach (self::$hooks[$hook] ?? [] as $fn) {
            try {
                $out .= (string)$fn(...$args);
            } catch (Throwable $e) {
                error_log("Hook $hook: " . $e->getMessage());
            }
        }
        return $out;
    }

    /** Filter hook: değeri sırayla dönüştürür; hata veren eklenti atlanır. */
    public static function filter(string $hook, string $value): string
    {
        foreach (self::$hooks[$hook] ?? [] as $fn) {
            try {
                $value = (string)$fn($value);
            } catch (Throwable $e) {
                error_log("Hook $hook: " . $e->getMessage());
            }
        }
        return $value;
    }

    public static function addPage(string $route, string $title, callable $render): void
    {
        self::$pages[$route] = ['title' => $title, 'render' => $render];
    }

    public static function page(string $route): ?array
    {
        return self::$pages[$route] ?? null;
    }

    public static function asset(string $slug, string $file): string
    {
        return e(url('plugins/' . $slug . '/' . $file));
    }
}
