<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html><html lang="pt-br"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Biblioteca</title>
<base href="<?= rtrim(base_url(), '/') ?>/">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f6f7fb}.navbar-brand{font-weight:700}.card{border:none;border-radius:1rem;box-shadow:0 6px 24px rgba(0,0,0,.06)}</style>
</head><body>
<?php if (file_exists(__DIR__ . '/menu.php')) include __DIR__ . '/menu.php'; ?>
<?php include __DIR__ . '/navbar.php'; ?>
<main class="container py-4">

<!-- Bootstrap 5 JS (Bundle with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
