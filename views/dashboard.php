<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="row g-3">
  <div class="col-md-3"><div class="card p-4"><div class="text-muted">Alunos</div><div class="fs-3 fw-bold"><?= $totAlunos ?></div></div></div>
  <div class="col-md-3"><div class="card p-4"><div class="text-muted">Livros</div><div class="fs-3 fw-bold"><?= $totLivros ?></div></div></div>
  <div class="col-md-3"><div class="card p-4"><div class="text-muted">Empréstimos em aberto</div><div class="fs-3 fw-bold"><?= $totEmpAbertos ?></div></div></div>
  <div class="col-md-3"><div class="card p-4"><div class="text-muted">Atrasos</div><div class="fs-3 fw-bold"><?= $atrasos ?></div></div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
