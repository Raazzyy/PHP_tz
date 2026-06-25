<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$dbError = null;
$pdo = null;

// Подключение к базе данных
try {
    $pdo = getDbConnection();
} catch (PDOException $e) {
    $dbError = "Ma'lumotlar bazasiga ulanib bo'lmadi. Iltimos, config.php sozlamalarini tekshiring. / Не удалось подключиться к базе данных. Пожалуйста, проверьте настройки в config.php.";
}

// Добавление статьи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo !== null) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    // Проверка CSRF-токена
    if (!validateCsrfToken($csrfToken)) {
        setFlashMessage('error', "Xavfsizlik kaliti mos kelmadi! / Неверный CSRF-токен безопасности!");
        header("Location: index.php");
        exit;
    }

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');

    // Валидация входных данных
    if ($title === '' || $author === '') {
        setFlashMessage('error', "Barcha maydonlarni to'ldirish majburiy! / Заполнение всех полей обязательно!");
    } elseif (mb_strlen($title) > 255) {
        setFlashMessage('error', "Maqola nomi 255 ta belgidan oshmasligi kerak! / Название статьи не должно превышать 255 символов!");
    } elseif (mb_strlen($author) > 100) {
        setFlashMessage('error', "Muallif ismi 100 ta belgidan oshmasligi kerak! / Имя автора не должно превышать 100 символов!");
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO articles (title, author) VALUES (:title, :author)");
            $stmt->execute([
                'title' => $title,
                'author' => $author
            ]);
            setFlashMessage('success', "Maqola muvaffaqiyatli saqlandi! / Статья успешно сохранена!");
        } catch (PDOException $e) {
            setFlashMessage('error', "Xatolik yuz berdi: / Произошла ошибка: " . $e->getMessage());
        }
    }

    header("Location: index.php");
    exit;
}

// Удаление статьи
if (isset($_GET['action']) && $_GET['action'] === 'delete' && $pdo !== null) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $csrfToken = $_GET['csrf_token'] ?? '';

    // Валидация ID и CSRF-токена
    if ($id === false || $id === null) {
        setFlashMessage('error', "Maqola ID si noto'g'ri! / Неверный ID статьи!");
    } elseif (!validateCsrfToken($csrfToken)) {
        setFlashMessage('error', "Xavfsizlik kaliti yaroqsiz! / Неверный токен безопасности!");
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
            $stmt->execute(['id' => $id]);
            setFlashMessage('success', "Maqola muvaffaqiyatli o'chirildi! / Статья успешно удалена!");
        } catch (PDOException $e) {
            setFlashMessage('error', "O'chirishda xatolik yuz berdi: / Ошибка при удалении: " . $e->getMessage());
        }
    }

    header("Location: index.php");
    exit;
}

// Получение списка статей (с поиском)
$articles = [];
$searchQuery = trim($_GET['search'] ?? '');

if ($pdo !== null && $dbError === null) {
    try {
        if ($searchQuery !== '') {
            // Поиск по названию
            $stmt = $pdo->prepare("SELECT * FROM articles WHERE title LIKE :search ORDER BY created_at DESC");
            $stmt->execute(['search' => '%' . $searchQuery . '%']);
            $articles = $stmt->fetchAll();
        } else {
            $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
            $articles = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $dbError = "Ma'lumotlarni o'qishda xatolik yuz berdi: / Ошибка при получении данных: " . $e->getMessage();
    }
}

// Инициализация токенов и сообщений для страницы
$flash = getFlashMessage();
$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maqolalar ro'yxati / Список статей</title>
    
    <style>
        body {
            background-color: #f3f4f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        header {
            margin-bottom: 25px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 15px;
        }

        header h1 {
            margin: 0;
            color: #111827;
            font-size: 24px;
        }

        header p {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }

        .alert-error {
            background-color: #fee2e2;
            border-color: #f87171;
            color: #991b1b;
        }

        .columns-layout {
            display: flex;
            gap: 25px;
        }

        .column-form {
            flex: 1;
            min-width: 280px;
        }

        .column-list {
            flex: 2;
        }

        @media (max-width: 768px) {
            .columns-layout {
                flex-direction: column;
            }
        }

        .form-card, .list-card {
            border: 1px solid #e5e7eb;
            padding: 20px;
            border-radius: 6px;
            background-color: #ffffff;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
            font-size: 13px;
            color: #4b5563;
        }

        .input-control {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 13px;
        }

        .input-control:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            border: 1px solid transparent;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            box-sizing: border-box;
        }

        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-primary:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
        }

        .search-box {
            margin-bottom: 15px;
            display: flex;
            gap: 8px;
        }

        .search-box .input-control {
            flex-grow: 1;
        }

        .search-box .btn {
            white-space: nowrap;
        }

        .btn-search {
            background-color: #4b5563;
            color: #ffffff;
        }

        .btn-search:hover {
            background-color: #374151;
        }

        .btn-reset {
            background-color: #e5e7eb;
            color: #374151;
            border-color: #d1d5db;
        }

        .btn-reset:hover {
            background-color: #d1d5db;
        }

        .articles-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .articles-table th, .articles-table td {
            border: 1px solid #e5e7eb;
            padding: 8px 10px;
            text-align: left;
        }

        .articles-table th {
            background-color: #f9fafb;
            color: #4b5563;
            font-weight: bold;
        }

        .articles-table tr:hover {
            background-color: #f9fafb;
        }

        .article-title {
            font-weight: bold;
            color: #111827;
        }

        .article-date {
            color: #6b7280;
            font-size: 12px;
        }

        .btn-delete {
            display: inline-block;
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .btn-delete:hover {
            background-color: #fca5a5;
            color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            border: 1px dashed #d1d5db;
            border-radius: 4px;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    
    <header>
        <h1>Articles Board</h1>
        <p>
            Maqolalar ro'yxati va qidiruv tizimi / Список статей и поиск
        </p>
    </header>

    <?php if ($dbError !== null): ?>
        <div class="alert alert-error">
            <strong>Xatolik / Ошибка:</strong> <?= esc($dbError) ?>
        </div>
    <?php endif; ?>

    <?php if ($flash !== null): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= esc($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="columns-layout">
        
        <div class="column-form">
            <div class="form-card">
                <h2>Maqola Qo'shish / Добавить</h2>
                
                <form action="index.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= esc($csrfToken) ?>">
                    
                    <div class="form-group">
                        <label for="title">Maqola nomi / Название статьи</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            class="input-control" 
                            placeholder="Masalan: PHP dasturlash tili..." 
                            required 
                            maxlength="255"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Muallif / Автор</label>
                        <input 
                            type="text" 
                            id="author" 
                            name="author" 
                            class="input-control" 
                            placeholder="Masalan: Ali Valiyev..." 
                            required 
                            maxlength="100"
                        >
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="margin-top: 10px;" <?= $pdo === null ? 'disabled' : '' ?>>
                        Saqlash / Сохранить
                    </button>
                </form>
            </div>
        </div>

        <div class="column-list">
            <div class="list-card">
                <h2>Maqolalar / Статьи</h2>

                <form action="index.php" method="GET" class="search-box">
                    <input 
                        type="text" 
                        name="search" 
                        class="input-control" 
                        placeholder="Qidirish... / Поиск..." 
                        value="<?= esc($searchQuery) ?>"
                        maxlength="100"
                    >
                    <button type="submit" class="btn btn-search">
                        Qidirish / Найти
                    </button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="index.php" class="btn btn-reset">
                            Tozalash / Сбросить
                        </a>
                    <?php endif; ?>
                </form>

                <?php if (!empty($articles)): ?>
                    <table class="articles-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th>Maqola nomi / Название</th>
                                <th>Muallif / Автор</th>
                                <th>Qo'shilgan sana / Дата</th>
                                <th style="text-align: center; width: 100px;">Amal / Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td><?= esc((string)$article['id']) ?></td>
                                    <td>
                                        <span class="article-title"><?= esc($article['title']) ?></span>
                                    </td>
                                    <td><?= esc($article['author']) ?></td>
                                    <td>
                                        <span class="article-date">
                                            <?= esc(date('d.m.Y H:i', strtotime($article['created_at']))) ?>
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <a 
                                            href="index.php?action=delete&id=<?= esc((string)$article['id']) ?>&csrf_token=<?= esc($csrfToken) ?>" 
                                            class="btn-delete"
                                            onclick="return confirm('Haqiqatdan ham ushbu maqolani o\'chirmoqchimisiz? / Вы действительно хотите удалить эту статью?');"
                                        >
                                            O'chirish / Удалить
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <?php if ($searchQuery !== ''): ?>
                            <p>Qidiruv bo'yicha maqola topilmadi. / По запросу ничего не найдено.</p>
                        <?php else: ?>
                            <p>Maqolalar mavjud emas. / Статьи отсутствуют.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    
    <footer>
        &copy; <?= date('Y') ?> &bull; PHP &amp; MySQL Test topshirig'i. Barcha huquqlar himoyalangan.
    </footer>

</div>

</body>
</html>
