<?php
// read.php - Đọc chương
require 'config.php';

$storyId = isset($_GET['story_id']) ? (int)$_GET['story_id'] : 0;
if (!$storyId) die("Thiếu story_id");

// Lấy danh sách chương
$chapters = [];
$result = $conn->query("SELECT chapter_number FROM chapters WHERE story_id = $storyId ORDER BY chapter_number ASC");
while ($row = $result->fetch_assoc()) {
    $chapters[] = (float)$row['chapter_number'];
}
if (empty($chapters)) die("Truyện không có chương.");

// Lấy chương hiện tại
$current = isset($_GET['chapter']) ? (float)$_GET['chapter'] : ($chapters[0] ?? 0);
if (!in_array($current, $chapters)) $current = $chapters[0];

// Lấy thông tin chương
$stmt = $conn->prepare("SELECT s.title as story_title, c.title, c.content FROM chapters c JOIN stories s ON s.id = c.story_id WHERE c.story_id = ? AND c.chapter_number = ?");
$stmt->bind_param("id", $storyId, $current);
$stmt->execute();
$stmt->bind_result($storyTitle, $chapterTitle, $content);
$stmt->fetch();
$stmt->close();
$conn->close();

// Ghi cookie
setcookie("last_read_$storyId", $current, time() + 31536000, "/");

function prevChapter($chapters, $current) {
    for ($i = count($chapters) - 1; $i >= 0; $i--) {
        if ($chapters[$i] < $current) return $chapters[$i];
    }
    return $current;
}
function nextChapter($chapters, $current) {
    foreach ($chapters as $ch) {
        if ($ch > $current) return $ch;
    }
    return $current;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($chapterTitle ?: "Chương $current") ?> - <?= htmlspecialchars($storyTitle) ?></title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        h1 { text-align: center; }
        #controls, #bottomControls {
            margin: 20px 0;
            text-align: center;
        }
        select, button {
            font-size: 16px;
            padding: 6px 12px;
            margin: 5px;
        }
        pre {
            white-space: pre-wrap;
            background: #f4f4f4;
            padding: 20px;
            border-radius: 5px;
        }
        #backToTop {
            display: inline-block;
            margin-top: 10px;
            font-size: 14px;
            color: #007bff;
            cursor: pointer;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<h1><?= htmlspecialchars($chapterTitle ?: "Chương $current") ?></h1>
<h3 style="text-align:center; color:#555;">Thuộc truyện: <?= htmlspecialchars($storyTitle) ?></h3>

<div id="controls">
    <button onclick="goChapter(<?= json_encode(prevChapter($chapters, $current)) ?>)">← Chương trước</button>
    <button onclick="goChapter(<?= json_encode(nextChapter($chapters, $current)) ?>)">Chương tiếp →</button>
    <select id="chapterSelect" onchange="goChapter(this.value)">
        <?php foreach ($chapters as $ch): ?>
            <option value="<?= $ch ?>" <?= $ch == $current ? 'selected' : '' ?>>Chương <?= (float)$ch == (int)$ch ? (int)$ch : $ch ?></option>
        <?php endforeach; ?>
    </select>
</div>

<pre><?= htmlspecialchars($content ?: "Không tìm thấy nội dung.") ?></pre>

<div id="bottomControls">
    <button onclick="goChapter(<?= json_encode(prevChapter($chapters, $current)) ?>)">← Chương trước</button>
    <button onclick="goChapter(<?= json_encode(nextChapter($chapters, $current)) ?>)">Chương tiếp →</button>
    <select onchange="goChapter(this.value)">
        <?php foreach ($chapters as $ch): ?>
            <option value="<?= $ch ?>" <?= $ch == $current ? 'selected' : '' ?>>Chương <?= (float)$ch == (int)$ch ? (int)$ch : $ch ?></option>
        <?php endforeach; ?>
    </select>
    <div id="backToTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">⬆ Quay lại đầu trang</div>
</div>

<script>
    function goChapter(ch) {
        const url = new URL(window.location.href);
        url.searchParams.set('chapter', ch);
        window.location.href = url.toString();
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') goChapter(<?= json_encode(prevChapter($chapters, $current)) ?>);
        if (e.key === 'ArrowRight') goChapter(<?= json_encode(nextChapter($chapters, $current)) ?>);
    });
</script>
</body>
</html>
