# Развертывание на InfinityFree

## 🚀 Пошаговая инструкция

### 1. Подготовка файлов для загрузки

**ВАЖНО:** Не загружайте папки `vendor`, `storage`, `node_modules` и файл `.env`!

Создайте архив со следующими файлами и папками:
- `app/`
- `bootstrap/`
- `config/`
- `database/`
- `public/`
- `resources/`
- `routes/`
- `composer.json`
- `composer.lock`
- `artisan`
- `vite.config.js`
- `package.json`

### 2. Загрузка на InfinityFree

1. Войдите в панель управления InfinityFree
2. Перейдите в "File Manager"
3. Загрузите архив в папку `htdocs`
4. Распакуйте архив

### 3. Настройка .env файла

Создайте файл `.env` в корне проекта (`htdocs`) со следующим содержимым:

```env
APP_NAME="Магазин"
APP_ENV=production
APP_KEY=base64:xaCWZDVpt0IyPzKGy1zOr1XjdD8G93KZyWxtq+cNPqs=
APP_DEBUG=false
APP_URL=https://myproject4444.infinityfreeapp.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=sql211.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_39820957_project_shop
DB_USERNAME=if0_39820957
DB_PASSWORD=gV43hRoEFrKdHm

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_APP_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

### 4. Установка зависимостей

В панели управления InfinityFree:
1. Перейдите в "Script Installer"
2. Установите Composer
3. Выполните команду:
```bash
composer install --optimize-autoloader --no-dev
```

### 5. Настройка базы данных

1. В панели управления перейдите в "MySQL Databases"
2. Убедитесь, что база данных `if0_39820957_project_shop` создана
3. Выполните миграции через phpMyAdmin или командную строку:
```sql
-- Создание таблиц (если не созданы автоматически)
-- Выполните SQL из файлов миграций в папке database/migrations/
```

### 6. Настройка прав доступа

Установите права доступа:
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 644 public
```

### 7. Очистка кэша

Создайте файл `clear_cache.php` в корне проекта:

```php
<?php
// Очистка кэша Laravel
if (file_exists('bootstrap/cache/config.php')) {
    unlink('bootstrap/cache/config.php');
}
if (file_exists('bootstrap/cache/routes.php')) {
    unlink('bootstrap/cache/routes.php');
}
if (file_exists('bootstrap/cache/views.php')) {
    unlink('bootstrap/cache/views.php');
}
echo "Кэш очищен!";
?>
```

### 8. Проверка работоспособности

1. Откройте сайт: `https://myproject4444.infinityfreeapp.com`
2. Проверьте главную страницу
3. Проверьте страницу входа: `/login`
4. Войдите в админку с учетными данными:
   - Email: `admin@example.com`
   - Пароль: `password123`

## 🔧 Решение проблем

### Ошибка 500
- Проверьте логи в `storage/logs/`
- Убедитесь в правильности настроек БД
- Проверьте права доступа

### База данных не подключается
- Проверьте правильность `DB_HOST` (должен быть `sql211.infinityfree.com`)
- Убедитесь, что база данных создана
- Проверьте логин и пароль

### Страница не загружается
- Убедитесь, что файл `.htaccess` загружен
- Проверьте, что `index.php` находится в корне `htdocs`
- Проверьте права доступа к файлам

## 📱 Проверка функционала

После успешного развертывания проверьте:

### Фронтенд:
- ✅ Шапка с голубой плашкой
- ✅ Навигация по категориям
- ✅ Сетка товаров (6 на страницу)
- ✅ Страница товара
- ✅ Модалка "В корзину"
- ✅ Адаптивность

### Админка:
- ✅ Авторизация
- ✅ Управление категориями
- ✅ Управление товарами
- ✅ Загрузка изображений
- ✅ Автогенерация slug

## 🎯 Финальные шаги

1. Удалите файл `clear_cache.php`
2. Удалите файл `setup.php` (если есть)
3. Проверьте работу всех страниц
4. Протестируйте админку

## 📞 Поддержка

При возникновении проблем:
1. Проверьте логи Laravel в `storage/logs/`
2. Убедитесь в соответствии требованиям InfinityFree
3. Проверьте версию PHP (требуется 8.2+)
4. Убедитесь в поддержке Composer на хостинге
