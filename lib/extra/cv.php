<?php

function cv_data(): array
{
    static $data = null;

    if ($data === null) {
        $data = json_decode(file_get_contents(__DIR__ . '/cv.json'), true);

        if (!is_array($data)) {
            throw new RuntimeException('Invalid cv.json');
        }
    }

    return $data;
}

function cv_html(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cv_labels(string $language): array
{
    return match ($language) {
        'en' => [
            'path' => 'cv.html',
            'title' => 'CV',
            'heading' => 'Curriculum Vitae',
            'description' => 'Basic CV of %s.',
            'birthYear' => 'Year of birth',
            'location' => 'Location',
            'email' => 'Email',
            'work' => 'Work',
            'education' => 'Education',
            'links' => 'Links',
            'current' => 'Current',
        ],
        'de' => [
            'path' => 'cv.de.html',
            'title' => 'Lebenslauf',
            'heading' => 'Lebenslauf',
            'description' => 'Lebenslauf von %s.',
            'birthYear' => 'Geburtsjahr',
            'location' => 'Wohnort',
            'email' => 'E-Mail',
            'work' => 'Berufserfahrung',
            'education' => 'Ausbildung',
            'links' => 'Links',
            'current' => 'Heute',
        ],
        default => throw new InvalidArgumentException('Unsupported CV language: ' . $language),
    };
}

function cv_localized(array $entry, string $key, string $language): string
{
    return $entry[$key . '_' . $language] ?? $entry[$key];
}

function cv_month_label(string $date, string $language = 'en'): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m', $date);

    if (!$parsed) {
        return $date;
    }

    if ($language === 'de') {
        $months = ['Jan.', 'Feb.', 'März', 'Apr.', 'Mai', 'Juni', 'Juli', 'Aug.', 'Sept.', 'Okt.', 'Nov.', 'Dez.'];
        return $months[(int)$parsed->format('n') - 1] . ' ' . $parsed->format('Y');
    }

    return $parsed->format('M Y');
}

function cv_date_label(array $entry, string $language = 'en'): string
{
    if (isset($entry['date'])) {
        return cv_month_label($entry['date'], $language);
    }

    $start = cv_month_label($entry['startDate'], $language);
    $end = empty($entry['endDate']) ? cv_labels($language)['current'] : cv_month_label($entry['endDate'], $language);

    return $start . ' - ' . $end;
}

function cv_link_href(array $link): string
{
    return $link['href'] ?? $link['url'];
}

function cv_same_as_urls(array $cv): array
{
    return array_values(array_map(
        fn($link) => $link['url'],
        array_filter($cv['links'], fn($link) => !empty($link['sameAs']))
    ));
}

function cv_org_schema(array $org): array
{
    $schema = [
        '@type' => $org['type'] ?? 'Organization',
        'name' => $org['name'],
    ];

    if (!empty($org['url'])) {
        $schema['url'] = $org['url'];
    }

    if (!empty($org['sameAs'])) {
        $schema['sameAs'] = $org['sameAs'];
    }

    return $schema;
}

function cv_place_schema(array $location): array
{
    return [
        '@type' => 'Place',
        'name' => $location['label'],
    ];
}

function cv_current_education(array $cv): ?array
{
    foreach ($cv['education'] as $education) {
        if (isset($education['startDate']) && empty($education['endDate'])) {
            return $education;
        }
    }

    return null;
}

function cv_profile_affiliations(array $cv): array
{
    $affiliations = array_map('cv_org_schema', $cv['affiliations'] ?? []);

    if (count($affiliations) === 0) {
        $currentEducation = cv_current_education($cv);

        if ($currentEducation !== null) {
            $affiliations[] = cv_org_schema($currentEducation['institution']);
        }
    }

    return $affiliations;
}

function cv_occupation_schema(array $work): array
{
    $occupation = [
        '@type' => ['Occupation', 'Role'],
        'name' => $work['title'],
        'startDate' => $work['startDate'],
        'memberOf' => cv_org_schema($work['organization']),
        'occupationLocation' => cv_place_schema($work['location']),
    ];

    if (!empty($work['roleName'])) {
        $occupation['roleName'] = $work['roleName'];
    } elseif (!empty($work['role'])) {
        $occupation['roleName'] = $work['title'] . ' ' . $work['role'];
    }

    if (!empty($work['endDate'])) {
        $occupation['endDate'] = $work['endDate'];
    }

    return $occupation;
}

function cv_profile_page_schema(): array
{
    $cv = cv_data();
    $personData = $cv['person'];
    $affiliations = cv_profile_affiliations($cv);

    $person = [
        '@type' => 'Person',
        '@id' => $personData['url'] . '#person',
        'name' => $personData['name'],
        'birthDate' => $personData['birthDate'],
        'url' => $personData['url'],
        'description' => $personData['description'],
        'sameAs' => cv_same_as_urls($cv),
        'hasOccupation' => array_map('cv_occupation_schema', $cv['work']),
        'homeLocation' => cv_place_schema($personData['location']),
    ];

    if (count($affiliations) > 0) {
        $person['affiliation'] = $affiliations;
    }

    return [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        '@id' => $personData['url'] . '#profile',
        'url' => $personData['url'],
        'name' => 'Personal Homepage of ' . $personData['name'],
        'mainEntity' => $person,
    ];
}