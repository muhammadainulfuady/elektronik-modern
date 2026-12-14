#!/bin/sh
set -e

mkdir -p storage/app/public/products \
  storage/app/public/categories \
  storage/app/public/payments \
  storage/app/public/receipts \
  storage/app/public/refunds \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

rm -rf public/storage
php artisan storage:link --force || true

PORT_NUM="${PORT:-8000}"
sed -i -E "s/^Listen [0-9]+/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf
sed -i -E "s/:[0-9]+>/:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf

echo "Menunggu koneksi MySQL..."
i=0
until php -r 'try { $host = getenv("DB_HOST") ?: "127.0.0.1"; $port = getenv("DB_PORT") ?: "3306"; $db = getenv("DB_DATABASE") ?: "railway"; $user = getenv("DB_USERNAME") ?: "root"; $pass = getenv("DB_PASSWORD") ?: ""; new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass); exit(0); } catch (Throwable $e) { exit(1); }' 2>/dev/null; do
  i=$((i + 1))
  if [ "$i" -ge 15 ]; then
    echo "Peringatan: pemeriksaan MySQL timeout, tetap melanjutkan migrate..."
    break
  fi
  sleep 2
done

php artisan migrate --force

USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ]; then
  echo "Database masih kosong, menjalankan seeder master + demo..."
  php artisan db:seed --force
else
  echo "Data sudah tersedia ($USER_COUNT users), memastikan aset produk, kategori & struk demo tersedia..."
  php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); Database\Seeders\DemoSeeder::ensureCatalogAssets(); Database\Seeders\DemoSeeder::ensureReceiptImages();'
fi

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

php artisan optimize:clear || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

a2dismod mpm_event mpm_worker >/dev/null 2>&1 || true
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod mpm_prefork >/dev/null 2>&1 || true

echo "Menjalankan Apache pada port ${PORT_NUM}..."
exec apache2-foreground
