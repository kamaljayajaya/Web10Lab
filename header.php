<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Lab10Web') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">Lab10Web <span>PHP OOP & Modular</span></div>
</header>
<div class="layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="content">
