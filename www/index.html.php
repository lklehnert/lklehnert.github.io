<?php

require_once __DIR__ . "/../lib/index.php";

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Homepage of Ludwig Lehnert</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>
        Hey, I'm <u>Ludwig</u>.
    </h1>

    <p>
        I study computer science at <a target="_blank" href="https://fau.de">FAU Erlangen</a>.
    </p>

    <p>
        I work at <?= a("https://stuck-lehnert.de") ?>our family business</a>
        and at <?= a("https://sys.cs.fau.de") ?>faui4</a> as a student assistant.
    </p>

    <p>
        I like skiing and have a interest in football (though I don't play it anymore).
        <br>
        I am a (passive) member of <?= a("https://www.tv-eibach03.de/") ?>TV Eibach 03</a>,
        <?= a("https://www.djk-eibach.de/") ?>DJK Eibach</a>
        and <?= a("https://www.alpenverein-erlangen.de/") ?>DAV Erlangen</a>.
    </p>

    <p>
        You can find my
        <?= a("https://en.wikipedia.org/wiki/Pretty_Good_Privacy") ?>OpenPGP</a> key
        <?= a("https://keys.openpgp.org/search?q=ludwig%40lehnert.dev") ?>here</a>.

        My (personal) matrix handle is <?= a("https://matrix.to/#/@huanbock:4d2.org") ?>@huanbock:4d2.org</a>.
        <br>
        I also use <?= a("https://github.com/lehlud") ?>GitHub</a> and <?= a("https://codeberg.org/lehlud") ?>CodeBerg</a>.
    </p>

    <p>
        Before contacting me, note that my first name is <i>Ludwig</i> and my last name is <i>Lehnert</i>.
        I'm writing this because people who don't know me regularly get this wrong, as <i>Ludwig</i> is also a
        <?= a("https://en.wikipedia.org/wiki/List_of_the_most_common_surnames_in_Germany") ?>common german surname</a>,
        while <i>Lehnert</i> is not a german first name but phonetically similar to actual ones like <i>Lennart</i>.
        The local <?= a("https://en.wikipedia.org/wiki/International_Phonetic_Alphabet") ?>IPA</a> of my name would
        be [<?= a("_static/ipa.mp3") ?>lʊdvɪç ˈleːnɐd</a>].
    </p>

    <?php dirlisting(__DIR__, [
        'descriptions' => [
            '~^blog$~i' => 'Blog posts (mainly opinions)',
            '~^other$~i' => 'Uncategorized stuff',
            '~^skripte$~i' => 'Skriptsammlung (DE)',
            '~^links.html$~i' => 'Linksammlung (DE)',
            '~^privacy.html$~i' => 'Privacy Policy',
            '~^papers.html$~i' => 'Lists of interesting papers',
        ],
        'exclude' => [
            '~^_~i',
            '~^index.html$~i',
            '~thesis.pdf$~i',
            '~presentation.pdf$~i',
            '~^robots.txt$~i',
            '~^style.css$~i',
        ],
    ]) ?>

    <p>
        This website is (obviously) inspired by <?= a("https://motherfuckingwebsite.com/") ?>this</a> motherfucking website.
        You should check it out!
    </p>

    <footer>
        <?php foreach (glob(__DIR__.'/_img/88x31/*.gif') as $gif): ?>
            <img src="_img/88x31/<?= htmlspecialchars(basename($gif)) ?>" width="88" height="31" alt="" loading="lazy" fetchpriority="low">
        <?php endforeach; ?>
    </footer>
</body>
</html>
