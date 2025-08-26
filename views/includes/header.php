<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!function_exists('e')) { function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); } }
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Biblioteca</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background:#f7f7fb; }
    .card{ border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
  </style>
</head>
<body>
<?php
// Navbar (se existir no projeto)
$navbarFile = __DIR__ . '/../../includes/navbar.php';
if (file_exists($navbarFile)) { include $navbarFile; }
?>
<div class="container my-4">
