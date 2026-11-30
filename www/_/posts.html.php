<?php

require_once __DIR__ . "/../../lib/index.php";

$posts = [
    'If you can’t explain something in simple terms, you don’t understand it' => [
        'url' => 'https://kottke.org/17/06/if-you-cant-explain-something-in-simple-terms-you-dont-understand-it',
        'date' => '2017-06-15',
        'snapshotUrl' => 'https://web.archive.org/web/20261124014658/https://kottke.org/17/06/if-you-cant-explain-something-in-simple-terms-you-dont-understand-it',
    ],
    'Writing as a thinking tool' => [
        'url' => 'https://muratbuffalo.blogspot.com/2026/11/writing-as-thinking-tool.html',
        'date' => '2026-11-07',
        'snapshotUrl' => 'https://web.archive.org/web/20261108161237/https://muratbuffalo.blogspot.com/2026/11/writing-as-thinking-tool.html',
    ],
    'I Don’t Want to Read What You Didn’t Write' => [
        'url' => 'https://blog.colinbreck.com/i-dont-want-to-read-what-you-didnt-write/',
        'date' => '2026-09-20',
        'snapshotUrl' => 'https://web.archive.org/web/20260921132746/https://blog.colinbreck.com/i-dont-want-to-read-what-you-didnt-write/',
    ],
    'Spymarks, not Watermarks' => [
        'url' => 'https://brand.io/article/spymarks/',
        'date' => '2026-09-21',
        'snapshotUrl' => 'https://web.archive.org/web/20260922101922/https://brand.io/article/spymarks/',
    ],
    'Attention is all you have' => [
        'url' => 'https://alicegg.tech/2026/09/21/attention',
        'date' => '2026-09-21',
        'snapshotUrl' => 'https://web.archive.org/web/20260922053220/https://alicegg.tech/2026/09/21/attention',
    ],
];

uksort($posts, static function (string $leftTitle, string $rightTitle) use ($posts): int {
    $dateOrder = strcmp($posts[$rightTitle]['date'], $posts[$leftTitle]['date']);

    return $dateOrder !== 0
        ? $dateOrder
        : strcasecmp($leftTitle, $rightTitle);
});

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved (Blog) Posts</title>

    <link rel="stylesheet" href="../style.css">

    <style>
        .post-list th,
        .post-list td {
            padding: 0.25rem 1rem 0.25rem 0;
        }

        .post-list time,
        .post-archive-link {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <h1>Saved (Blog) Posts</h1>
    <p>
        This page is an archive of (blog) posts I consider(ed) to be interesting and wanted
        to keep track of. Of course, this is primarily for me, myself and I but <i>you</i>
        may find something interesting as well in this list.
    </p>

    <table class="post-list">
        <thead>
            <tr>
                <th>Date</th>
                <th>Post</th>
                <th>Archive</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $title => $post): ?>
                <tr>
                    <td>
                        <time datetime="<?= h($post['date']) ?>">
                            <?= h($post['date']) ?>
                        </time>
                    </td>
                    <td>
                        <a
                            href="<?= h($post['url']) ?>"
                            rel="noopener noreferrer"
                        ><?= h($title) ?></a>
                    </td>
                    <td>
                        <a
                            class="post-archive-link"
                            href="<?= h($post['snapshotUrl']) ?>"
                            rel="noopener noreferrer"
                        >Snapshot</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
