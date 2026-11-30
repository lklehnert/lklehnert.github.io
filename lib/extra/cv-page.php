<?php

require_once __DIR__ . "/../index.php";
require_once __DIR__ . "/cv.php";

$labels = cv_labels($cvLanguage);
$cv = cv_data();
$person = $cv['person'];
$cvUrl = rtrim(getenv('SITE_URL') ?: 'https://lehnert.dev', '/') . '/_/';

?><!DOCTYPE html>
<html lang="<?= cv_html($cvLanguage) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#fff" />
    <link rel="canonical" href="<?= cv_html($cvUrl . $labels['path']) ?>" />
    <link rel="alternate" hreflang="en" href="<?= cv_html($cvUrl . 'cv.html') ?>" />
    <link rel="alternate" hreflang="de" href="<?= cv_html($cvUrl . 'cv.de.html') ?>" />

    <title><?= cv_html($labels['title']) ?> - <?= cv_html($person['name']) ?></title>
    <meta name="description" content="<?= cv_html(sprintf($labels['description'], $person['name'])) ?>">

    <link rel="stylesheet" href="../style.css" />

    <style>
        .page-title {
            margin-block-end: 0;
        }

        .page-subtitle {
            margin-block-start: 0;
            margin-bottom: 1rem;
        }

        .section {
            margin-top: 1rem;
        }

        .section h2 {
            border-bottom: 2px solid #111;
            padding-bottom: 0.25rem;
            width: 100%;
            margin-block-end: 0.4em;
        }

        table {
            width: 100%;
        }

        .summary td {
            padding: 0 0.75rem 0 0;
        }

        .summary td:first-child {
            width: 9rem;
            color: #555;
        }

        .timeline td {
            border-top: 1px solid #ddd;
            padding: 0.5rem 0.75rem 0.5rem 0;
        }

        .timeline tr:first-child td {
            border-top: 0;
        }

        .timeline td:first-child {
            width: 12rem;
            color: #555;
            white-space: nowrap;
        }

        .item-title {
            font-weight: 700;
        }

        .item-meta {
            color: #555;
        }

        .links {
            width: auto;
        }

        .links td {
            padding: 0.25rem 0.7rem 0.25rem 0;
        }

        @media screen and (max-width: 650px) {
            body {
                padding: 16px;
            }

            .timeline td,
            .summary td,
            .links td {
                display: block;
                width: 100% !important;
            }

            .timeline td:first-child {
                padding-bottom: 0;
            }
        }

        @media print {
            footer {
                display: none;
            }
        }

        @page {
            size: A4;
        }
    </style>
</head>

<body>
    <header>
        <h1 class="page-title"><?= cv_html($labels['heading']) ?></h1>
        <h3 class="page-subtitle"><?= cv_html($person['name']) ?></h3>

        <table class="summary">
            <tbody>
                <tr>
                    <td><?= cv_html($labels['birthYear']) ?></td>
                    <td><?= cv_html($person['birthDate']) ?></td>
                </tr>
                <tr>
                    <td><?= cv_html($labels['location']) ?></td>
                    <td><?= cv_html(cv_localized($person['location'], 'label', $cvLanguage)) ?></td>
                </tr>
                <tr>
                    <td><?= cv_html($labels['email']) ?></td>
                    <td><a href="mailto:<?= cv_html($person['email']) ?>"><?= cv_html($person['email']) ?></a></td>
                </tr>
            </tbody>
        </table>
    </header>

    <section class="section">
        <h2><?= cv_html($labels['work']) ?></h2>

        <table class="timeline">
            <tbody>
                <?php foreach ($cv['work'] as $work): ?>
                    <tr>
                        <td><?= cv_html(cv_date_label($work, $cvLanguage)) ?></td>
                        <td>
                            <div class="item-title"><?= cv_html(cv_localized($work, 'title', $cvLanguage)) ?></div>
                            <div>
                                <a href="<?= cv_html($work['organization']['url']) ?>"><?= cv_html($work['organization']['name']) ?></a><?php if (!empty($work['role'])): ?> · <?= cv_html(cv_localized($work, 'role', $cvLanguage)) ?><?php endif; ?>
                            </div>
                            <div class="item-meta"><?= cv_html(cv_localized($work['location'], 'label', $cvLanguage)) ?></div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2><?= cv_html($labels['education']) ?></h2>

        <table class="timeline">
            <tbody>
                <?php foreach ($cv['education'] as $education): ?>
                    <tr>
                        <td><?= cv_html(cv_date_label($education, $cvLanguage)) ?></td>
                        <td>
                            <div class="item-title"><?= cv_html(cv_localized($education, 'title', $cvLanguage)) ?></div>
                            <div>
                                <?php if (!empty($education['institution']['url'])): ?><a href="<?= cv_html($education['institution']['url']) ?>"><?= cv_html($education['institution']['name']) ?></a><?php else: ?><?= cv_html($education['institution']['name']) ?><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2><?= cv_html($labels['links']) ?></h2>

        <table class="links">
            <tbody>
                <tr>
                    <?php foreach (array_filter($cv['links'], fn($link) => $link['label'] !== 'Instagram') as $link): ?>
                        <td><a href="<?= cv_html(cv_link_href($link)) ?>"><?= cv_html($link['label']) ?></a></td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </section>
</body>

</html>
