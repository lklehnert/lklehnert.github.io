<?php
require_once __DIR__."/../../lib/index.php";
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>

    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php dirlisting(__DIR__, [
        'includeTitle' => true,
        'descriptions' => [
            '~^posts.html$~i' => 'Saved (blog) posts',
        ],
        'exclude' => [
            '~^index.html$~i',
            '~^_~i',
            '~^cv~i',
        ],
    ]) ?>
</body>
</html>