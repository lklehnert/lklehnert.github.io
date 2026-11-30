<?php

require_once __DIR__ . '/../../lib/index.php';

?><!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skriptsammlung</title>

    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>Skriptsammlung</h1>

    <?php dirlisting(__DIR__, [
        'exclude' => [
            '~^index.html$~i',
        ],
    ]) ?>
</body>
</html>