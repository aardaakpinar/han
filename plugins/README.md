# Eklenti yazmak

`plugins/<slug>/plugin.php` dosyası `name`, `description`, `version`, `boot` içeren bir dizi döndürür (örnek: `reading-time`). Admin panelindeki **Plugins** sekmesinden etkinleştirilir.

- `Plugins::on("head"|"nav", fn() => ...)`: HTML ekler.
- `Plugins::on("thread_meta", fn(array $thread) => ...)`: ilk mesajın üstüne ekler.
- `Plugins::on("post_html", fn(string $html) => ...)`: mesaj HTML’ini dönüştürür.
- `Plugins::addPage($route, $title, fn() => ...)`: yeni sayfa.
- `Plugins::asset($slug, "x.js")`: eklenti dosyasının adresi.

Dönen HTML olduğu gibi basılır: kullanıcı verisini `e()` ile kaçışlayın. CSP satır içi script/stili engeller.
