# Развертывание на GitHub

## 🚀 Шаги для размещения кода

### 1. Инициализация Git
```bash
git init
git add .
git commit -m "Initial commit: Laravel e-commerce project"
```

### 2. Создание репозитория на GitHub
- Создайте новый репозиторий на GitHub
- Не инициализируйте с README, .gitignore или лицензией

### 3. Подключение и отправка
```bash
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git
git branch -M main
git push -u origin main
```

## 📁 Файлы для .gitignore

Убедитесь, что в `.gitignore` есть:
```
/vendor
/node_modules
/storage/*.key
.env
.env.backup
.phpunit.result.cache
```

## 🔐 Предоставление доступа

1. В настройках репозитория перейдите в "Manage access"
2. Нажмите "Add people"
3. Введите email или username для предоставления доступа на просмотр

## 📋 Что проверяется

- Умение работать с Git
- Структура проекта
- Качество кода
- Архитектура решения
