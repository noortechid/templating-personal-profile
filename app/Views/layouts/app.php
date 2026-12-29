<?php
$escape = static fn ($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#f8eef2">

    <meta
        name="description"
        content="<?= $escape($profile['short_bio'] ?? '') ?>"
    >

    <title>
        <?= $escape($profile['brand_name'] ?? 'NOOR') ?>
        — Software Developer
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="sakura-background">

    <?= $content ?? '' ?>

    <script src="/assets/js/main.js" defer></script>

</body>
</html>
