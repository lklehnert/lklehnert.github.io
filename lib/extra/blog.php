<?php

declare(strict_types=1);

function blog_articles(string $directory, string $blogUrl): array {
    $months = [
        'Januar'=>1, 'Februar'=>2, 'März'=>3, 'April'=>4, 'Mai'=>5, 'Juni'=>6,
        'Juli'=>7, 'August'=>8, 'September'=>9, 'Oktober'=>10, 'November'=>11, 'Dezember'=>12,
    ];

    $articles = [];
    foreach (glob($directory . '/*.html') ?: [] as $path) {
        $filename = basename($path);
        if ($filename === 'index.html') {
            continue;
        }

        $html = file_get_contents($path);
        if ($html === false
            || !preg_match('~<title>(.*?)</title>~isu', $html, $titleMatch)
            || !preg_match('~<body>(.*?)</body>~isu', $html, $bodyMatch)) {
            throw new RuntimeException("Unable to read rendered blog article {$path}");
        }

        preg_match_all('~<p\b[^>]*>(.*?)</p\s*>~isu', $bodyMatch[1], $paragraphs);
        if (!isset($paragraphs[1][0])) {
            throw new RuntimeException("Blog article {$path} has no publication date");
        }

        $dateText = trim(preg_replace('/\s+/u', ' ', html_entity_decode(
            strip_tags($paragraphs[1][0]),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        )));
        if (!preg_match('/^(\d{1,2})\.\s+(\p{L}+)\s+(\d{4})$/u', $dateText, $dateMatch)
            || !isset($months[$dateMatch[2]])) {
            throw new RuntimeException("Invalid publication date '{$dateText}' in {$path}");
        }

        $published = DateTimeImmutable::createFromFormat(
            '!Y-n-j',
            $dateMatch[3] . '-' . $months[$dateMatch[2]] . '-' . $dateMatch[1],
            new DateTimeZone('UTC')
        );
        if ($published === false) {
            throw new RuntimeException("Invalid publication date '{$dateText}' in {$path}");
        }

        $title = trim(preg_replace('/\s+/u', ' ', html_entity_decode(
            strip_tags($titleMatch[1]),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        )));
        $summarySource = $paragraphs[1][1] ?? $title;
        $summary = trim(preg_replace('/\s+/u', ' ', html_entity_decode(
            strip_tags($summarySource),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        )));
        $url = $blogUrl . rawurlencode($filename);
        $content = str_replace('href="#', 'href="' . $url . '#', trim($bodyMatch[1]));
        $content = preg_replace_callback(
            '~(<img\s+src=")(?![a-z][a-z\d+.-]*:|/|")~i',
            static fn(array $match): string => $match[1] . $blogUrl,
            $content
        );

        $articles[] = [
            'filename' => $filename,
            'title' => $title,
            'summary' => $summary,
            'content' => $content,
            'url' => $url,
            'published' => $published,
        ];
    }

    usort($articles, static function (array $left, array $right): int {
        $byDate = $right['published'] <=> $left['published'];
        return $byDate !== 0 ? $byDate : strcasecmp($right['filename'], $left['filename']);
    });

    return $articles;
}
