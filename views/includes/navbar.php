<?php
// biblioteca/views/includes/navbar.php — adiciona link "Relatório de Livros"
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="<?= base_url('dashboard') ?>">Biblioteca</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('alunos') ?>">Alunos</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('livros') ?>">Livros</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('emprestimos') ?>">Empréstimos</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('relatorios') ?>">Relatórios</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('relatorios/livros') ?>?sort=titulo">Relatório de Livros</a></li>
      </ul>
      <div class="d-flex gap-2">
        <a class="btn btn-sm btn-outline-light" href="<?= base_url('dashboard') ?>">Dashboard</a>
      </div>
    </div>
  </div>
</nav>
