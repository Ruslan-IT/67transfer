#!/bin/bash
set -e

echo "🚀 Деплой начался..."

# --- Git ---
echo "📦 Обновление кода..."
git pull origin master

# --- PHP (Laravel) ---
echo "⚙️ Установка зависимостей..."
/opt/php83/bin/php  composer.phar install --no-dev --optimize-autoloader

# --- Очистка старого кеша ---
echo "🧹 Очистка кеша..."
/opt/php83/bin/php artisan optimize:clear

# --- Production кеш (ВАЖНО) ---
echo "⚡ Кеширование..."
/opt/php83/bin/php artisan cache:clear        # Очистить общий кэш
/opt/php83/bin/php artisan config:clear       # Очистить кеш конфигураций
/opt/php83/bin/php artisan route:clear        # Очистить кеш маршрутов
/opt/php83/bin/php artisan view:clear         # Очистить кеш Blade шаблонов
/opt/php83/bin/php artisan event:clear        # Очистить кеш событий (если используется)

# --- Storage links (public + public_html for shared hosting) ---
echo "🔗 Символические ссылки storage..."
mkdir -p storage/app/public storage/app/private/livewire-tmp storage/framework/{cache,sessions,views} bootstrap/cache
/opt/php83/bin/php artisan storage:link --force || true

# If public_html is a real docroot (not symlink to public), ensure /storage works there.
if [ -d public_html ] && [ ! -L public_html ]; then
  if [ -L public_html/storage ] || [ ! -e public_html/storage ]; then
    rm -f public_html/storage
    ln -s "$(pwd)/storage/app/public" public_html/storage
    echo "🔗 public_html/storage → storage/app/public"
  fi
fi

# --- Frontend (Vite + React) ---
echo "🎨 Сборка фронта не выполняется ........"


echo "✅ Деплой завершён"


#sh deploy_server.sh


