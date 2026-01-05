<?php
// index.php - Trang danh sách truyện
require 'config.php';

// Lấy danh sách truyện
$result = $conn->query("SELECT id, title FROM stories ORDER BY title ASC");
$stories = [];
while ($row = $result->fetch_assoc()) {
    $stories[] = $row;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Truyện chữ</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        h1 { text-align: center; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        a { text-decoration: none; color: #007bff; }
        small { color: #888; font-size: 90%; }
    </style>
</head>
<body>
<h1>Danh sách truyện</h1>
<ul>
    <?php foreach ($stories as $story):
        $storyId = $story['id'];
        $title = htmlspecialchars($story['title']);
        $cookieKey = "last_read_$storyId";
        $lastChapter = $_COOKIE[$cookieKey] ?? null;
        ?>
        <li>
            <a href="read.php?story_id=<?= $storyId ?>">
                <?= $title ?>
            </a>
            <?php if ($lastChapter): ?>
                <small>&rarr; Tiếp tục chương <?= rtrim(rtrim($lastChapter, '0'), '.') ?></small>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>
