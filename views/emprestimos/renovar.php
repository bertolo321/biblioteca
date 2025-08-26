<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Renovar Empréstimo</h1>
  <div class="mb-3">
    <div><strong>Aluno:</strong> <?= e($e['aluno']) ?> (CGM: <?= e($e['cgm']) ?>)</div>
    <div><strong>Livro:</strong> <?= e($e['livro']) ?></div>
    <div><strong>Data prevista atual:</strong> <?= date('d/m/Y', strtotime($e['data_prevista_devolucao'])) ?></div>
  </div>
  <form class="row g-3" method="post" action="<?= base_url('emprestimos/do_renovar') ?>">
    <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
    <div class="col-md-4">
      <label class="form-label">Nova data prevista</label>
      <input class="form-control" type="date" name="nova_prevista"
             value="<?= date('Y-m-d', max(strtotime($e['data_prevista_devolucao'].' +7 days'), strtotime('tomorrow'))) ?>"
             required>
      <div class="form-text">Sugestão: +7 dias (deve ser maior que a atual).</div>
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Confirmar Renovação</button>
      <a class="btn btn-outline-secondary" href="<?= base_url('emprestimos') ?>">Cancelar</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
