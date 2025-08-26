<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Buscar CGM do aluno</h1>
  <form class="d-flex gap-2 mb-3" method="get" action="<?= base_url('buscar_cgm') ?>">
    <input class="form-control" name="nome" placeholder="Digite o nome do aluno" value="<?= e($_GET['nome'] ?? '') ?>" required>
    <button class="btn btn-primary">Buscar</button>
  </form>
  <?php if (isset($resultado)): ?>
    <?php if ($resultado): ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead><tr><th>Nome</th><th>CGM</th><th>E-mail</th><th>Turma</th></tr></thead>
          <tbody>
            <?php foreach ($resultado as $r): ?>
              <tr>
                <td><?= e($r['nome']) ?></td>
                <td>
                  <a href="<?= base_url('emprestimos?tab=novo&cgm='.urlencode($r['cgm'])) ?>" class="link-primary" title="Abrir Novo Empréstimo para este aluno">
                    <strong><?= e($r['cgm']) ?></strong>
                  </a>
                </td>
                <td><?= e($r['email']) ?></td>
                <td><?= e($r['turma_ano']) ?><?= e($r['turma_letra']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="form-text">Dica: clique no <strong>CGM</strong> para abrir a tela de <em>Novo Empréstimo</em> já com o CGM preenchido.</div>
    <?php else: ?>
      <div class="alert alert-warning">Nenhum aluno encontrado com esse nome.</div>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
