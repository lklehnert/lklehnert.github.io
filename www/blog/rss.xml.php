<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/extra/blog.php';

$baseUrl = rtrim(getenv('SITE_URL') ?: 'https://lehnert.dev', '/');
$blogUrl = $baseUrl . '/blog/';
$feedUrl = $blogUrl . 'rss.xml';

$xml = static fn(string $value): string =>
    htmlspecialchars($value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$articles = blog_articles(__DIR__, $blogUrl);

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<rss version="2.0"
     xmlns:atom="http://www.w3.org/2005/Atom"
     xmlns:content="http://purl.org/rss/1.0/modules/content/">
<channel>
    <title>lehnert.dev Blog</title>
    <link><?= $xml($blogUrl) ?></link>
    <atom:link href="<?= $xml($feedUrl) ?>" rel="self" type="application/rss+xml" />
<?php if ($articles): ?>
    <lastBuildDate><?= $xml($articles[0]['published']->format(DATE_RSS)) ?></lastBuildDate>
<?php endif; ?>
<?php foreach ($articles as $article): ?>
    <item>
        <title><?= $xml($article['title']) ?></title>
        <link><?= $xml($article['url']) ?></link>
        <guid isPermaLink="true"><?= $xml($article['url']) ?></guid>
        <pubDate><?= $xml($article['published']->format(DATE_RSS)) ?></pubDate>
        <description><?= $xml($article['summary']) ?></description>
        <content:encoded><![CDATA[<?= str_replace(']]>', ']]]]><![CDATA[>', $article['content']) ?>]]></content:encoded>
    </item>
<?php endforeach; ?>
</channel>
</rss>
