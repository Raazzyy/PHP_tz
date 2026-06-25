# Articles Board (Maqolalar ro'yxati / Список статей)

---

## 🇺🇿 O'zbek tili

Ushbu loyiha PHP dasturchi lavozimi uchun topshirilgan test topshirig'i hisoblanadi. Loyiha maqolalarni boshqarish uchun mo'ljallangan bo'lib, maqola qo'shish, maqolalar ro'yxatini ko'rish, qidirish va o'chirish imkoniyatini beradi.

### Asosiy talablar va texnologiyalar
* **PHP**: 8.0 yoki undan yuqori versiya
* **Ma'lumotlar bazasi**: SQLite (avtomatik sozlash) va MySQL / MariaDB (ixtiyoriy)
* **Dizayn**: Oddiy va toza yorug' interfeys (Simple Clean Light CSS), to'liq moslashuvchan (Responsive)
* **Shrift**: Standart tizim shriftlari (Arial, sans-serif)

### Xavfsizlik va Arxitektura
1. **SQL Injection'dan himoya**: Ma'lumotlar bazasi bilan ishlashda `PDO` kutubxonasidan va `prepared statements` (tayyorlangan so'rovlar) dan foydalanildi. SQL so'rovlari va foydalanuvchi ma'lumotlari to'liq ajratilgan.
2. **XSS (Cross-Site Scripting) hujumlaridan himoya**: Foydalanuvchi kiritgan har qanday ma'lumot ekranga chiqarilishidan oldin `htmlspecialchars()` funksiyasi yordamida xavfsiz holatga keltiriladi.
3. **CSRF (Cross-Site Request Forgery) hujumlaridan himoya**: Maqola qo'shish va o'chirish amallarini himoya qilish uchun maxsus session asosidagi CSRF xavfsizlik tokenlari joriy etilgan.
4. **Post-Redirect-Get (PRG) Pattern**: Forma yuborilgandan so'ng, sahifani yangilashda (refresh) ma'lumotlarning qayta yuborilishini (double submit) oldini olish uchun yo'naltirish (redirect) tizimidan foydalanilgan.

### O'rnatish va ishga tushirish yo'riqnomasi

Loyihada sukut bo'yicha (by default) **SQLite** yoqilgan. Bu ma'lumotlar bazasi serverini o'rnatish va ishga tushirish ehtiyojini yo'qotadi (baza avtomatik ravishda faylda yaratiladi).

#### 1-variant: SQLite orqali ishga tushirish (Tavsiya etiladi - sozlashsiz)
1. Terminalda loyiha papkasiga o'ting va PHP o'rnatilgan serverni ishga tushiring:
   ```bash
   php -S localhost:8000
   ```
2. Brauzerda `http://localhost:8000` manziliga kiring. Ma'lumotlar bazasi fayli (`database.sqlite`) va jadval avtomatik ravishda yaratiladi.

#### 2-variant: MySQL / MariaDB orqali ishga tushirish
1. **Ma'lumotlar bazasini import qilish**:
   * MySQL serveringizda yangi ma'lumotlar bazasi yarating:
     ```sql
     CREATE DATABASE articles_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
   * Loyiha tarkibidagi `db.sql` faylini ushbu bazaga import qiling.
2. **Sozlamalar (`config.php`)**:
   * `config.php` faylini ochib, boshidagi `DB_TYPE` konstantasini `'mysql'` ga o'zgartiring:
     ```php
     define('DB_TYPE', 'mysql');
     ```
   * MySQL ulanish parametrlarini (host, port, user, password) o'z tizimingizga moslang.
3. **Ishga tushirish**:
   * O'rnatilgan serverni ishga tushiring (`php -S localhost:8000`) yoki loyihani XAMPP/Laragon virtual xostiga joylashtiring.

---

## 🇷🇺 Русский язык

Данный проект представляет собой тестовое задание для позиции PHP-разработчика. Проект предназначен для управления статьями и поддерживает добавление статей, просмотр списка, поиск по названию и удаление.

### Основные требования и стек
* **PHP**: Версия 8.0 или выше
* **База данных**: SQLite (работает "из коробки") и MySQL / MariaDB (опционально)
* **Дизайн**: Простой и аккуратный светлый интерфейс (Simple Clean Light CSS), полностью адаптивный
* **Шрифт**: Стандартные системные шрифты (Arial, sans-serif)

### Безопасность и архитектурные решения
1. **Защита от SQL-инъекций**: Работа с базой данных реализована через `PDO` с использованием `prepared statements` (подготовленных выражений). Параметры запросов полностью отделены от SQL-кода.
2. **Защита от XSS (Cross-Site Scripting)**: Все выводимые на странице данные экранируются с помощью функции `htmlspecialchars()` с флагами `ENT_QUOTES` и кодировкой `UTF-8`.
3. **Защита от CSRF (Cross-Site Request Forgery)**: Операции добавления и удаления защищены уникальными токенами безопасности на основе сессий.
4. **Шаблон Post-Redirect-Get (PRG)**: После успешной отправки POST-запроса происходит перенаправление (redirect) пользователя. Это предотвращает повторную отправку формы при обновлении страницы.

### Инструкция по установке и запуску

По умолчанию проект настроен на использование встроенной базы данных **SQLite**, что позволяет запустить приложение мгновенно без настройки СУБД.

#### Вариант 1: Запуск через SQLite (Рекомендуется - без настройки СУБД)
1. В терминале перейдите в папку проекта и запустите встроенный веб-сервер PHP:
   ```bash
   php -S localhost:8000
   ```
2. Откройте в браузере адрес `http://localhost:8000`. Файл базы данных (`database.sqlite`) и таблица создадутся автоматически при первом обращении.

#### Вариант 2: Запуск через MySQL / MariaDB
1. **Импорт базы данных**:
   * Создайте базу данных в вашей СУБД MySQL:
     ```sql
     CREATE DATABASE articles_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
   * После этого импортируйте структуру таблицы из файла `db.sql` в проекте.
2. **Настройка подключения к БД (`config.php`)**:
   * Откройте файл `config.php` и в самом начале измените тип базы данных на `'mysql'`:
     ```php
     define('DB_TYPE', 'mysql');
     ```
   * Укажите параметры подключения к вашей базе данных MySQL (хост, порт, пользователь, пароль).
3. **Запуск проекта**:
   * Запустите веб-сервер (`php -S localhost:8000`) или настройте проект в локальной среде разработки вроде XAMPP/Laragon.
