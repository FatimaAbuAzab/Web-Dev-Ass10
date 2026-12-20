<?php
$people = [
    [
        'name'      => 'Zaid Haddad',
        'role'      => 'Developer',
        'skills'    => ['PHP', 'Laravel', 'REST APIs'],
        'image_url' => 'https://mockmind-api.uifaces.co/content/human/80.jpg',
    ],
    [
        'name'      => 'Salma Mansour',
        'role'      => 'Designer',
        'skills'    => ['Figma', 'Wireframes', 'Design Systems'],
        'image_url' => 'https://mockmind-api.uifaces.co/content/human/220.jpg',
    ],
    [
        'name'      => 'Fadi Hassan',
        'role'      => 'Manager',
        'skills'    => ['Scrum', 'Jira', 'Roadmaps'],
        'image_url' => 'https://mockmind-api.uifaces.co/content/human/177.jpg',
    ],
    [
        'name'      => 'Reem Saleh',
        'role'      => 'Analyst',
        'skills'    => ['SQL', 'Power BI', 'Dashboards'],
        'image_url' => 'https://mockmind-api.uifaces.co/content/human/137.jpg',
    ],
    [
        'name'      => 'Hala Darwish',
        'role'      => 'Tester',
        'skills'    => ['Manual Testing', 'Postman', 'Git'],
        'image_url' => 'https://mockmind-api.uifaces.co/content/human/147.jpg',
    ],
];

function getCardColor(string $role): string
{
    return match ($role) {
        'Developer' => '#7c4dff',
        'Designer'  => '#ff4081',
        'Manager'   => '#00bfa5',
        'Analyst'   => '#ff6d00',
        'Tester'    => '#2979ff',
        default     => '#757575',
    };
}

function renderCard(array $person): string
{
    $name     = htmlspecialchars($person['name'], ENT_QUOTES, 'UTF-8');
    $role     = htmlspecialchars($person['role'], ENT_QUOTES, 'UTF-8');
    $imageUrl = htmlspecialchars($person['image_url'], ENT_QUOTES, 'UTF-8');
    $color    = getCardColor($person['role']);
    $skills   = htmlspecialchars(implode(', ', $person['skills']), ENT_QUOTES, 'UTF-8');

    return <<<HTML
    <article class="card" style="--role-color: {$color};">
        <img class="avatar" src="{$imageUrl}" alt="{$name}">
        <h2 class="name">{$name}</h2>
        <span class="badge">{$role}</span>
        <p class="skills"><strong>Skills:</strong> {$skills}</p>
    </article>
    HTML;
}

$totalPeople = count($people);
$currentDate = date('F j, Y');

$searchQuery = trim((string) ($_GET['search'] ?? ''));
$filteredPeople = $people;

if ($searchQuery !== '') {
    $terms = preg_split('/[\s,]+/', $searchQuery, -1, PREG_SPLIT_NO_EMPTY);

    $filteredPeople = array_filter($people, function (array $person) use ($terms): bool {
        foreach ($terms as $term) {
            if (stripos($person['name'], $term) !== false) {
                return true;
            }
        }
        return false;
    });
}

$filteredCount = count($filteredPeople);
$safeSearch = htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --accent: #0f766e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 32px 20px 60px;
        }
        .container { max-width: 1020px; margin: 0 auto; }
        header {
            border-bottom: 2px solid var(--border);
            padding-bottom: 14px;
            margin-bottom: 24px;
        }
        h1 { margin: 0 0 6px; font-size: 1.75rem; color: var(--accent); }
        .subtitle { margin: 0; color: var(--muted); font-size: 0.95rem; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .stat-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .stat-label { font-size: 0.85rem; color: var(--muted); margin-bottom: 6px; }
        .stat-value { font-size: 1.35rem; font-weight: 700; color: var(--accent); }
        .stat-sub { margin-top: 4px; font-size: 0.85rem; color: var(--muted); }
        .search-form { display: flex; gap: 10px; margin-bottom: 26px; }
        .search-input {
            flex: 1;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            font-size: 1rem;
        }
        .search-btn {
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .reset-link {
            display: inline-flex;
            align-items: center;
            padding: 0 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--muted);
            text-decoration: none;
            font-size: 0.92rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }
        @media (max-width: 860px) { .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 5px solid var(--role-color);
            border-radius: 16px;
            padding: 24px 18px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        .avatar {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--role-color);
            margin-bottom: 12px;
            background: #f8fafc;
        }
        .name { margin: 0 0 8px; font-size: 1.15rem; }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--role-color) 14%, transparent);
            color: var(--role-color);
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .skills { margin: 0; font-size: 0.92rem; color: var(--muted); }
        .skills strong { color: var(--text); }
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            background: var(--surface);
            border: 1px dashed var(--border);
            border-radius: 14px;
            padding: 36px 20px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <main class="container">
        <header>
            <h1>Task 01 - Profile Card Generator</h1>
        </header>

        <section class="stats" aria-label="Statistics">
            <div class="stat-box">
                <div class="stat-label">Total People</div>
                <div class="stat-value"><?= $totalPeople ?></div>
                <?php if ($searchQuery !== ''): ?>
                    <div class="stat-sub">Showing <?= $filteredCount ?> of <?= $totalPeople ?></div>
                <?php endif; ?>
            </div>
            <div class="stat-box">
                <div class="stat-label">Current Date</div>
                <div class="stat-value"><?= $currentDate ?></div>
            </div>
        </section>

        <form class="search-form" method="GET" action="">
            <input
                class="search-input"
                type="text"
                name="search"
                value="<?= $safeSearch ?>"
                placeholder="Search by name (e.g. Zaid, Salma)..."
            >
            <button class="search-btn" type="submit">Search</button>
            <?php if ($searchQuery !== ''): ?>
                <a class="reset-link" href="task-01-cards.php">Reset</a>
            <?php endif; ?>
        </form>

        <section class="grid">
            <?php if ($filteredCount === 0): ?>
                <div class="empty">No matching profiles found for "<?= $safeSearch ?>".</div>
            <?php else: ?>
                <?php foreach ($filteredPeople as $person): ?>
                    <?= renderCard($person) ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>