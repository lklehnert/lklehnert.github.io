<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/index.php';
require_once __DIR__ . '/../../lib/extra/blog.php';

$articles = blog_articles(__DIR__, './');

?><!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>

    <link rel="stylesheet" href="../style.css">
    <link rel="alternate" type="application/rss+xml" title="Blog" href="rss.xml">

    <style>
        .post-list th,
        .post-list td {
            padding: 0.5rem 1rem 0.5rem 0;
        }

        .post-list time {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <h1>Blog</h1>
    <p>
        Naja, ich geb auch mal hier und da meinen Senf mit dazu. Muss man sich nicht durchlesen, kann man aber. Ich will zumindest versuchen, immer mehrere Themen zusammenzubringen, sodass man auf jeden Fall etwas mitnimmt (man sich schließlich nicht überall auskennen). Aber Achtung: „Senf dazugeben“ bedeutet natürlich, dass es hier Meinungen zu sehen gibt, denen man selbst vielleicht gar nicht zustimmt.
    </p>
    
    <p>
        Wenn jemand Fan ist (ich denke nicht, dass es das gibt), dann kann man gerne meinen <a href="rss.xml">RSS-Feed</a> abonnieren.
    </p>

    <table class="post-list">
        <thead>
            <tr>
                <th scope="col">Datum</th>
                <th scope="col">Beitrag</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td>
                        <time datetime="<?= h($article['published']->format('Y-m-d')) ?>">
                            <?= h($article['published']->format('Y-m-d')) ?>
                        </time>
                    </td>
                    <td><a href="<?= h($article['url']) ?>"><?= h($article['title']) ?></a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
