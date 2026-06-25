# Articles Board (Maqolalar ro'yxati / Список статей)

---

## 🇺🇿 O'zbek tili

Ushbu loyiha PHP dasturchi lavozimi uchun topshirilgan test topshirig'i hisoblanadi. Loyiha maqolalarni boshqarish uchun mo'ljallangan bo'lib, maqola qo'shish, maqolalar ro'yxatini ko'rish, qidirish va o'chirish imkoniyatini beradi.

### Texnik stek
* **PHP**: 8.0 yoki undan yuqori versiya
* **Ma'lumotlar bazasi**: SQLite (sukut bo'yicha) yoki MySQL / MariaDB (sozlash orqali)
* **Dizayn**: Oddiy, toza va moslashuvchan light-dizayn (Simple Clean Light CSS)
* **Shrift**: Standart tizim shriftlari (Arial, sans-serif)

### Xavfsizlik
1. **SQL Injection**: `PDO` va `prepared statements` (parametrlar va so'rovlar to'liq ajratilgan).
2. **XSS**: Barcha foydalanuvchi ma'lumotlari ekranga chiqishdan oldin `htmlspecialchars()` funksiyasi orqali tozalanadi.
3. **CSRF**: Qo'shish va o'chirish amallari maxsus session tokenlari orqali himoyalangan.
4. **PRG pattern**: Sahifa yangilanganda formani qayta yuborilishining oldi olingan.

---

### O'rnatish va ishga tushirish

Loyiha qulaylik uchun sukut bo'yicha **SQLite** bilan ishlaydi. Bu hech qanday baza serverini o'rnatishni talab qilmaydi.

#### 1-variant: SQLite orqali (Eng oson yo'li)
1. Terminalda loyiha papkasiga o'ting va PHP serverini ishga tushiring:
   ```bash
   php -S localhost:8000
   ```
2. Brauzerda quyidagi manzilni oching:
   👉 **http://localhost:8000**
   *(Baza fayli `database.sqlite` va jadval avtomatik ravishda yaratiladi)*

#### 2-variant: MySQL / MariaDB orqali
1. MySQL da yangi baza yarating:
   ```sql
   CREATE DATABASE articles_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Loyiha ichidagi `db.sql` faylini bazaga import qiling.
3. `config.php` faylini ochib, boshidagi `DB_TYPE` konstantasini `'mysql'` ga o'zgartiring va ulanish parametrlarini yozing:
   ```php
   define('DB_TYPE', 'mysql');
   ```
4. PHP serverini ishga tushiring (`php -S localhost:8000`).

---

## 🇷🇺 Русский язык

Данный проект представляет собой тестовое задание для позиции PHP-разработчика. Проект предназначен для управления статьями и поддерживает добавление статей, просмотр списка, поиск по названию и удаление.

### Технический стек
* **PHP**: Версия 8.0 или выше
* **База данных**: SQLite (по умолчанию) или MySQL / MariaDB (опционально)
* **Дизайн**: Простой, аккуратный светлый интерфейс (Simple Clean Light CSS), полностью адаптивный
* **Шрифт**: Standart tizim shriftlari (Arial, sans-serif)

### Безопасность
1. **SQL Injection**: Работа с базой данных через `PDO` и подготовленные выражения (`prepared statements`).
2. **XSS**: Все данные экранируются с помощью `htmlspecialchars()`.
3. **CSRF**: Добавление и удаление защищены уникальными токенами безопасности.
4. **PRG Pattern**: Использование перенаправлений для предотвращения повторной отправки форм при обновлении страницы.

---

### Инструкция по установке и запуску

Для удобства проект по умолчанию настроен на использование встроенной базы данных **SQLite** (не требует установки и настройки СУБД).

#### Вариант 1: Запуск через SQLite (Самый простой способ)
1. В терминале перейдите в папку проекта и запустите встроенный веб-сервер PHP:
   ```bash
   php -S localhost:8000
   ```
2. Откройте в браузере адрес:
   👉 **http://localhost:8000**
   *(Файл базы данных `database.sqlite` и таблица создадутся автоматически)*

#### Вариант 2: Запуск через MySQL / MariaDB
1. Создайте базу данных в вашей СУБД MySQL:
   ```sql
   CREATE DATABASE articles_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Импортируйте структуру таблицы из файла `db.sql` в проекте.
3. Откройте файл `config.php` и в самом начале измените тип базы данных на `'mysql'`:
   ```php
   define('DB_TYPE', 'mysql');
   ```
4. Укажите ваши параметры подключения к MySQL (хост, порт, пользователь, пароль).
5. Запустите веб-сервер PHP (`php -S localhost:8000`).
