# Seyir · Ekip Rapor

Yerel Git depolarının günlük ve haftalık değişikliklerini izleyen Laravel ve Filament paneli. Projelerin commit geçmişini, ekip notlarını ve gönderilmiş raporları tek yerde gösterir. Raporlar SQLite kuyruğunda hazırlanır. İsteğe bağlı olarak yerel Ollama modeli kod, test ve görev kaydı farklarını Türkçe özetler.

## macOS üzerinde kurulum

PHP 8.3 veya üstü, Composer, Git ve SQLite desteği gerekir. Proje klasöründe çalıştırın:

```sh
cp ayarlar.ornek.json ayarlar.json
touch rapor.sqlite3
cd laravel
cp .env.example .env
composer install
php artisan key:generate --force
php artisan migrate --force
php artisan filament:assets
cd ..
./laravel/bin/panel
```

[Paneli aç](http://127.0.0.1:8765/). Sonraki açılışlarda **Paneli Aç.command** dosyasını da kullanabilirsiniz. Başlatıcı web sunucusunu, rapor işçilerini ve proje izleyicisini birlikte çalıştırır.

**Proje ekle** ile bir veya daha fazla yerel Git klasörü seçin. Her projenin kendi adresi ve altında bir `/raporlar` sayfası vardır. Haftalık rapor, İstanbul saatine göre seçilen haftanın pazartesisinden bitiş tarihine kadarki kayıtları kapsar. Commit edilmemiş çalışmalar için tarihli ekip notu ekleyebilirsiniz. Gönderilmiş raporlar `/arsiv` adresinde listelenir.

## Yerel ayarlar

`ayarlar.json` içinde yerel model için `ollama_model`, e-posta için SMTP ve alıcı alanları ayarlanabilir. SMTP parolasını `RAPOR_SMTP_PAROLA` ortam değişkeninden verin. Outlook düğmesi düzenlenen raporu Outlook Web'de açar. İsteğe bağlı `report_greeting` alanı raporun hitabını, `jira_boards` nesnesi ise proje adına karşılık gelen Jira bağlantısını belirler.

## Zamanlama

macOS üzerinde isteğe bağlı `python3 zamanlama.py` komutu günlük ve haftalık LaunchAgent görevlerini kurar. Günlük görev önceki günün ekip raporunu hazırlar ve SMTP ayarlarıyla gönderir. Cuma görevi haftalık taslak oluşturur. Kaldırmak için `python3 zamanlama.py --remove` kullanın.
