<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 m-0">Cadastrar aluno</h1>
    <div>
      <a class="btn btn-outline-secondary" href="<?= base_url('alunos') ?>">Listar/gerenciar</a>
      <a class="btn btn-outline-primary" href="<?= base_url('alunos?action=por_turma') ?>">Listar por turma</a>
    </div>
  </div>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
  <?php endif; ?>

  <?php $anos = ['6º','7º','8º','9º','1º','2º','3º']; ?>
  <form class="row g-2" method="post" action="<?= base_url('alunos/create') ?>">
    <div class="col-md-3"><input class="form-control" name="nome" placeholder="Nome" required></div>
    <div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="E-mail"></div>
    <div class="col-md-2"><input class="form-control" name="cgm" pattern="\d*" placeholder="CGM (somente números)" required></div>
    <div class="col-md-2">
      <select class="form-select" name="turma_ano" required>
        <option value="">Ano...</option>
        <?php foreach ($anos as $val): ?>
          <option value="<?= $val ?>"><?= $val ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select class="form-select" name="turma_letra" required>
        <option value="">Turma...</option>
        <?php foreach (['A','B','C','D','E'] as $letra): ?>
          <option value="<?= $letra ?>"><?= $letra ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Cadastrar</button>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>