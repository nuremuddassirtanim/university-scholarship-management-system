<?php
// Top bar for every page after login. The page sets these before including this file:
//   $pageTitle  text for the browser tab
//   $menu       file name => text of each menu link
//   $userName, $userInfo  shown on the right side
//   $currentPage  optional: the menu link to mark, if the page has no link of its own
$currentPage = $currentPage ?? basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> | University Scholarship Management System</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/panel.css">
</head>

<body class="panel">
  <header class="topbar">
    <p class="topbar-logo">AIUB</p>
    <nav class="topbar-menu" aria-label="Main menu">
      <?php foreach ($menu as $file => $text): ?>
        <a href="<?= $file ?>" <?= $file === $currentPage ? 'aria-current="page"' : '' ?>><?= $text ?></a>
      <?php endforeach; ?>
    </nav>
    <p class="topbar-user">
      <strong><?= htmlspecialchars($userName) ?></strong>
      <span><?= htmlspecialchars($userInfo) ?></span>
    </p>
    <a class="logout" href="../index.php">Log out</a>
  </header>

  <main class="content">
