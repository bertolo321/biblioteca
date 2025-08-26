<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Editar aluno</h1>
  <form method="post" action="<?= base_url('alunos/update') ?>" class="row g-3">
    <input type="hidden" name="id" value="<?= $aluno['id'] ?>">
    <div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= e($aluno['nome']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" value="<?= e($aluno['email']) ?>"></div>
    <div class="col-md-4"><label class="form-label">CGM (somente números)</label><input class="form-control" name="cgm" inputmode="numeric" pattern="\d*" value="<?= e($aluno['cgm']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Ano</label>
      <select class="form-select" name="turma_ano"><?php foreach (['6º','7º','8º','9º','1º','2º','3º'] as $ano): ?><option <?= $aluno['turma_ano']==$ano?'selected':'' ?>><?= $ano ?></option><?php endforeach; ?></select>
    </div>
    <div class="col-md-4"><label class="form-label">Turma</label>
      <select class="form-select" name="turma_letra"><?php foreach (['A','B','C','D','E'] as $letra): ?><option <?= $aluno['turma_letra']==$letra?'selected':'' ?>><?= $letra ?></option><?php endforeach; ?></select>
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-outline-secondary" href="<?= base_url('alunos') ?>">Voltar</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
