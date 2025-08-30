# Инструкция по развертыванию проекта

## 🚀 Размещение кода на GitHub

### 1. Создание репозитория
```bash
# Инициализация Git
git init

# Добавление файлов
git add .

# Первый коммит
git commit -m "Initial commit: Laravel e-commerce project"

# Добавление удаленного репозитория
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git

# Отправка на GitHub
git push -u origin main
```

### 2. Файлы для .gitignore
Убедитесь, что в `.gitignore` есть:
```
/vendor
/node_modules
/storage/*.key
.env
.env.backup
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
```

## 🌐 Размещение на хостинге

### Вариант 1: 000webhost (рекомендуется)

1. **Регистрация**: Зайдите на [000webhost.com](https://000webhost.com)
2. **Создание сайта**: Создайте новый бесплатный хостинг
3. **Загрузка файлов**: Загрузите все файлы проекта (кроме `vendor`, `storage`, `node_modules`)
4. **Настройка базы данных**: Создайте MySQL базу в панели управления
5. **Настройка .env**:
   ```env
   APP_NAME="Магазин"
   APP_ENV=production
   APP_KEY=base64:YOUR_GENERATED_KEY
   APP_DEBUG=false
   APP_URL=https://your-site.000webhostapp.com
   
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Выполнение команд** через панель управления:
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

### Вариант 2: InfinityFree

1. **Регистрация**: [infinityfree.net](https://infinityfree.net)
2. **Создание хостинга**: Аналогично 000webhost
3. **Настройка**: Те же шаги, что и выше

### Вариант 3: Heroku (для продвинутых)

1. **Установка Heroku CLI**
2. **Создание приложения**:
   ```bash
   heroku create your-app-name
   heroku addons:create heroku-postgresql:hobby-dev
   ```
3. **Настройка переменных**:
   ```bash
   heroku config:set APP_KEY=base64:YOUR_KEY
   heroku config:set APP_ENV=production
   ```
4. **Деплой**:
   ```bash
   git push heroku main
   heroku run php artisan migrate
   heroku run php artisan db:seed
   ```

## 🔧 Настройка после развертывания

### 1. Права доступа
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 644 public
```

### 2. Оптимизация для продакшена
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Проверка работоспособности
- Главная страница: `/`
- Каталог: `/catalog`
- Страница входа: `/login`
- Админка: `/admin` (после входа)

## 🔐 Доступ к админке

### Учетные данные по умолчанию:
- **Email**: `admin@example.com`
- **Пароль**: `password123`

### Изменение пароля:
1. Войдите в админку
2. Или измените в базе данных:
   ```sql
   UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
   WHERE email = 'admin@example.com';
   ```
   (пароль: `password`)

## 📱 Проверка функционала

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

## 🚨 Решение проблем

### Ошибка 500:
- Проверьте логи в `storage/logs/`
- Убедитесь в правильности настроек БД
- Проверьте права доступа

### Изображения не загружаются:
- Создайте папку `public/images/products/`
- Проверьте права на запись

### База данных:
- Убедитесь в правильности данных подключения
- Проверьте, что таблицы созданы (`php artisan migrate:status`)

## 📞 Поддержка

При возникновении проблем:
1. Проверьте логи Laravel
2. Убедитесь в соответствии требованиям хостинга
3. Проверьте версию PHP (требуется 8.2+)
4. Убедитесь в поддержке Composer на хостинге
