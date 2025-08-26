<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Buscar GSM do aluno</h1>
  <form class="row g-2 mb-3" method="get" action="<?= base_url('buscar_gsm') ?>">
    <div class="col-md-8"><input class="form-control" name="nome" placeholder="Digite o nome do aluno" value="<?= e($nome ?? '') ?>" required></div>
    <div class="col-md-4 d-grid"><button class="btn btn-primary">Buscar</button></div>
  </form>
  <?php if (($nome ?? '') !== ''): ?>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead><tr><th>Nome</th><th>GSM</th><th>Turma</th></tr></thead>
        <tbody><?php foreach ($resultados as $r): ?><tr><td><?= e($r['nome']) ?></td><td><?= e($r['gsm']) ?></td><td><?= e($r['turma_ano']) ?><?= e($r['turma_letra']) ?></td></tr><?php endforeach; ?></tbody>
      </table>
    </div>
    <?php if (empty($resultados)): ?><div class="alert alert-warning">Nenhum aluno encontrado.</div><?php endif; ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
