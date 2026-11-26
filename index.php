<?php
$me = require __DIR__ . '/profile.php';
$projects = require __DIR__ . '/projects.php';
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Rows of the "student record". Empty optional values are skipped.
$details = array_filter([
    'Full name'      => $me['name'],
    'School'         => $me['school'],
    'Program'        => $me['program'],
    'Year level'     => $me['year'],
    'Student number' => $me['student_no'],
    'Email'          => $me['email'],
    'Phone'          => $me['phone'],
    'Address'        => $me['address'],
    'Birthday'       => $me['birthday'],
], fn ($value) => $value !== '');

$links = array_filter(
    ['GitHub' => $me['github'], 'Facebook' => $me['facebook']],
    fn ($url) => preg_match('#^https?://#i', $url)
);
$hasPhoto = is_file(__DIR__ . '/' . $me['photo']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($me['name']) ?> | Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;900&family=IBM+Plex+Mono:wght@400;600&family=IBM+Plex+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="topbar">
    <a class="brand" href="#top"><?= e($me['initials']) ?></a>
    <ul>
        <li><a href="#about">Student Record</a></li>
        <li><a href="#projects">Case Files</a></li>
        <li><a href="#skills">Toolkit</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<header class="hero" id="top">
    <div class="hero-text">
        <p class="kicker"><?= e($me['school']) ?> &middot; <?= e($me['program']) ?> &middot; <?= e($me['year']) ?></p>
        <h1><span><?= e($me['first']) ?></span><span class="outline"><?= e($me['last']) ?></span></h1>
        <p class="lead"></p>
        <a class="cta" href="#projects">Open my 5 case files</a>
    </div>

    <figure class="id-card" aria-label="Student identification card">
        <div class="slot"></div>
        <div class="id-head"><strong><?= e($me['school']) ?></strong><span>STUDENT</span></div>
        <div class="id-photo">
            <?php if ($hasPhoto): ?>
                <img src="<?= e($me['photo']) ?>" alt="Photo of <?= e($me['name']) ?>">
            <?php else: ?>
                <span><?= e($me['initials']) ?></span>
            <?php endif; ?>
        </div>
        <figcaption>
            <b><?= e($me['name']) ?></b>
            <?= e($me['program']) ?><br><?= e($me['year']) ?>
        </figcaption>
        <div class="barcode" aria-hidden="true"></div>
    </figure>
</header>

<section id="about" class="about">
    <h2>Student Record</h2>
    <div class="about-grid">
        <p class="bio"><?= e($me['bio']) ?></p>
        <dl class="record">
            <?php foreach ($details as $label => $value): ?>
                <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<section id="projects" class="cabinet">
    <h2>Compiled Projects</h2>
    <p class="section-note">Five case files, each classified by the kind of record it keeps. Pick a tab, then run the system.</p>

    <div class="tabs" role="tablist" aria-label="Case files">
        <?php foreach ($projects as $p): ?>
            <button type="button" role="tab" class="tab c<?= $p['n'] ?>" id="tab-<?= $p['n'] ?>" aria-controls="case-<?= $p['n'] ?>">
                <small><?= e($p['class']) ?></small>
                <?= e($p['tab']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <?php foreach ($projects as $p): ?>
    <article class="folder c<?= $p['n'] ?>" id="case-<?= $p['n'] ?>" role="tabpanel" aria-labelledby="tab-<?= $p['n'] ?>">
        <div class="folder-main">
            <p class="stamp">Case <?= $p['n'] ?> &middot; <?= e($p['class']) ?></p>
            <h3><?= e($p['title']) ?></h3>
            <h4>The problem</h4>
            <p><?= e($p['problem']) ?></p>
            <h4>The rule it enforces</h4>
            <p><?= e($p['rule']) ?></p>
            <div class="actions">
                <a class="run" href="<?= e($p['folder']) ?>/index.php">&#9654; Run system</a>
                <a href="<?= e($p['folder']) ?>/create.php">Add a record</a>
            </div>
        </div>
        <div class="schema">
            <p class="schema-db"><?= e($p['db']) ?></p>
            <table>
                <caption>Table: <?= e($p['table']) ?></caption>
                <tr><td>id</td><td>key</td></tr>
                <?php foreach ($p['fields'] as $field): ?>
                    <tr><td><?= e($field) ?></td><td></td></tr>
                <?php endforeach; ?>
            </table>
            <p class="ops">Create &middot; List &middot; View &middot; Edit &middot; Delete</p>
        </div>
    </article>
    <?php endforeach; ?>
</section>

<section id="skills" class="skills">
    <h2>Toolkit Used in These Projects</h2>
    <ul>
        <li><b>HTML</b><span>Labeled forms and readable record tables.</span></li>
        <li><b>CSS</b><span>Layout that works on desktop and phone.</span></li>
        <li><b>PHP</b><span>Server-side validation and page logic.</span></li>
        <li><b>MySQL</b><span>One database and table per system.</span></li>
        <li><b>PDO</b><span>Prepared statements for safe queries.</span></li>
        <li><b>JavaScript</b><span>The case-file tabs on this page.</span></li>
    </ul>
</section>

<footer id="contact">
    <h2>Contact</h2>
    <?php if ($me['email'] !== ''): ?>
        <p><a href="mailto:<?= e($me['email']) ?>"><?= e($me['email']) ?></a></p>
    <?php endif; ?>
    <?php if ($me['phone'] !== ''): ?>
        <p><?= e($me['phone']) ?></p>
    <?php endif; ?>
    <?php foreach ($links as $label => $url): ?>
        <p><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></p>
    <?php endforeach; ?>
    <?php if ($me['email'] === '' && $me['phone'] === '' && !$links): ?>
        <p>Find me at <?= e($me['school']) ?>, <?= e($me['program']) ?>, <?= e($me['year']) ?>.</p>
    <?php endif; ?>
    <p class="fine">&copy; <?= date('Y') ?> <?= e($me['name']) ?> </p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
