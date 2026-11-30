<?php

function dirlisting(
    string $dir = __DIR__,
    array $options = []
): void {
    /*
     * $dir = filesystem directory to list
     *
     * Options:
     *
     *   includeTitle        => bool
     *   includeLastModified => bool
     *   reverseOrder        => bool
     *   requestPath         => string|null
     *   descriptions        => array<string, string>
     *   exclude             => array<string>
     *
     * "descriptions" maps regular expressions to description strings.
     * The first matching expression wins.
     *
     * "exclude" is a list of regular expressions. Any matching filename
     * or directory name is omitted from the listing.
     *
     * "reverseOrder" sorts names descending while keeping directories
     * before files.
     *
     * Example:
     *
     * dirlisting(__DIR__ . '/downloads', [
     *     'includeTitle'        => true,
     *     'includeLastModified' => true,
     *     'reverseOrder'        => true,
     *     'requestPath'         => '/downloads/',
     *     'descriptions'        => [
     *         '~\.pdf$~i'          => 'PDF document',
     *         '~^README(?:\.|$)~i' => 'Documentation',
     *         '~\.zip$~i'          => 'ZIP archive',
     *     ],
     *     'exclude' => [
     *         '~^private$~i',
     *         '~\.bak$~i',
     *         '~^temp-~i',
     *     ],
     * ]);
     */

    $options += [
        'includeTitle'        => false,
        'includeLastModified' => false,
        'reverseOrder'        => false,
        'requestPath'         => null,
        'descriptions'        => [],
        'exclude'             => [],
    ];

    $includeTitle        = (bool)$options['includeTitle'];
    $includeLastModified = (bool)$options['includeLastModified'];
    $reverseOrder        = (bool)$options['reverseOrder'];
    $requestPath         = $options['requestPath'];
    $relativeLinks       = $requestPath === null;
    $descriptions        = (array)$options['descriptions'];
    $exclude             = (array)$options['exclude'];

    $h = static fn(string $value): string =>
        htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    /*
     * If no public path was supplied, assume we're listing the directory
     * containing the current PHP script.
     */
    if ($requestPath === null) {
        $script = parse_url(
            $_SERVER['SCRIPT_NAME'] ?? '/',
            PHP_URL_PATH
        ) ?: '/';

        $requestPath = dirname($script);
    }

    $requestPath = '/' . trim($requestPath, '/');

    if ($requestPath !== '/') {
        $requestPath .= '/';
    }

    /*
     * Apache-style human-readable file size.
     */
    $formatSize = static function (int $bytes): string {
        if ($bytes < 1024) {
            return (string)$bytes;
        }

        $units = ['K', 'M', 'G', 'T'];
        $value = $bytes / 1024;

        foreach ($units as $unit) {
            if ($value < 1024 || $unit === 'T') {
                return $value < 10
                    ? number_format($value, 1) . $unit
                    : number_format($value, 0) . $unit;
            }

            $value /= 1024;
        }

        return (string)$bytes;
    };

    /*
     * Render bundled Apache icons when enabled for the build.
     */
    $iconPath = getenv('APACHE_DIRLISTING_ICONS') === 'true'
        ? str_repeat('../', substr_count($requestPath, '/') - 1) . '_static/apache-icons/'
        : null;
    $renderType = static function (string $icon, string $label) use ($iconPath, $h): string {
        if ($iconPath === null) {
            return $h($label);
        }

        return '<img src="' . $h($iconPath . $icon) . '" width="20" height="22" alt="' . $h($label) . '">';
    };

    $typeFor = static function (string $name, bool $isDir): array {
        if ($isDir) {
            return ['folder.gif', '[DIR]'];
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return match ($ext) {
            'txt', 'md', 'log', 'csv',
            'html', 'htm', 'css', 'js',
            'json', 'xml'
                => ['text.gif', '[TXT]'],

            'php', 'cgi', 'pl', 'py', 'sh'
                => ['script.gif', ''],

            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'
                => ['image2.gif', '[IMG]'],

            'zip', 'gz', 'tgz', 'bz2', 'xz', '7z', 'rar'
                => ['compressed.gif', '[CMP]'],

            'tar'
                => ['tar.gif', ''],

            'pdf'
                => ['pdf.gif', '[PDF]'],

            'mp3', 'wav', 'ogg', 'flac'
                => ['sound2.gif', '[SND]'],

            'mp4', 'webm', 'avi', 'mov', 'mkv'
                => ['movie.gif', '[VID]'],

            'exe', 'bin', 'iso'
                => ['binary.gif', ''],

            default => ['unknown.gif', ''],
        };
    };

    /*
     * Apache AddDescription-style description lookup.
     *
     * Patterns are regular expressions and are tested in array order.
     * The first matching pattern wins.
     */
    $descriptionFor = static function (
        string $name,
        array $descriptions
    ): string {
        foreach ($descriptions as $regex => $description) {
            if (@preg_match($regex, $name) === 1) {
                return (string)$description;
            }
        }

        return '';
    };

    /*
     * Determine whether an entry should be excluded.
     *
     * Patterns are regular expressions and are tested against the
     * filename/directory name without a trailing slash.
     */
    $isExcluded = static function (
        string $name,
        array $exclude
    ): bool {
        foreach ($exclude as $regex) {
            if (@preg_match((string)$regex, $name) === 1) {
                return true;
            }
        }

        return false;
    };

    /*
     * Read directory.
     */
    $entries = [];

    $names = scandir($dir);

    if ($names === false) {
        echo '<p>Unable to read directory.</p>';
        return;
    }

    foreach ($names as $name) {
        if (
            $name === '.' ||
            $name === '..' ||
            str_starts_with($name, '.') ||
            $isExcluded($name, $exclude)
        ) {
            continue;
        }

        $path = $dir . DIRECTORY_SEPARATOR . $name;

        $isDir = is_dir($path);

        $entries[] = [
            'name'        => $name,
            'dir'         => $isDir,
            'mtime'       => @filemtime($path) ?: 0,
            'size'        => $isDir ? null : (@filesize($path) ?: 0),
            'description' => $descriptionFor($name, $descriptions),
        ];
    }

    $includeDescriptions = false;

    foreach ($entries as $entry) {
        if (trim($entry['description']) !== '') {
            $includeDescriptions = true;
            break;
        }
    }

    /*
     * Directories first, then alphabetical.
     */
    usort(
        $entries,
        static function (array $a, array $b) use ($reverseOrder): int {
            if ($a['dir'] !== $b['dir']) {
                return $a['dir'] ? -1 : 1;
            }

            $comparison = strcasecmp($a['name'], $b['name']);

            return $reverseOrder ? -$comparison : $comparison;
        }
    );

    /*
     * Relative links also work when the site is deployed under a URL prefix.
     */
    $parentPath = $relativeLinks ? '../' : rtrim(dirname(rtrim($requestPath, '/')), '/') . '/';
    $entryPath = $relativeLinks ? './' : $requestPath;

    /*
     * Minimal CSS only for table alignment.
     * No font, font size, link color, heading style, or icon sizing.
     */
    ?>
    <style>
        .autoindex table {
            border-collapse: collapse;
        }

        .autoindex th,
        .autoindex td {
            padding: 0 1em 0 0;
            text-align: left;
        }

        .autoindex .size {
            text-align: right;
        }
    </style>

    <div class="autoindex">

        <?php if ($includeTitle): ?>
            <h1>Index of <?= $h($requestPath) ?></h1>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th scope="col" aria-label="Type"></th>
                    <th>Name</th>
                    <?php if ($includeLastModified): ?>
                        <th>Last modified</th>
                    <?php endif; ?>
                    <th class="size">Size</th>
                    <?php if ($includeDescriptions): ?>
                        <th>Description</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

            <?php if ($requestPath !== '/'): ?>
                <tr>
                    <td><?= $renderType('back.gif', '') ?></td>

                    <td>
                        <a href="<?= $h($parentPath) ?>">
                            Parent Directory
                        </a>
                    </td>

                    <?php if ($includeLastModified): ?>
                        <td></td>
                    <?php endif; ?>
                    <td class="size">-</td>
                    <?php if ($includeDescriptions): ?>
                        <td></td>
                    <?php endif; ?>
                </tr>
            <?php endif; ?>

            <?php foreach ($entries as $entry): ?>
                <?php
                $name = $entry['name'];

                $displayName =
                    $name . ($entry['dir'] ? '/' : '');

                $href =
                    $entryPath .
                    rawurlencode($name) .
                    ($entry['dir'] ? '/' : '');
                ?>

                <tr>
                    <td><?= $renderType(...$typeFor($name, $entry['dir'])) ?></td>

                    <td>
                        <a href="<?= $h($href) ?>">
                            <?= $h($displayName) ?>
                        </a>
                    </td>

                    <?php if ($includeLastModified): ?>
                        <td>
                            <?php if ($entry['mtime']): ?>
                                <?= $h(date(
                                    'Y-m-d H:i',
                                    $entry['mtime']
                                )) ?>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>

                    <td class="size">
                        <?= $entry['dir']
                            ? '-'
                            : $h($formatSize($entry['size'])) ?>
                    </td>

                    <?php if ($includeDescriptions): ?>
                        <td>
                            <?= $h($entry['description']) ?>
                        </td>
                    <?php endif; ?>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    </div>
    <?php
}
