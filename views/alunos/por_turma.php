<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 m-0">Alunos por turma</h1>
    <div>
      <a class="btn btn-outline-secondary" href="<?= base_url('alunos') ?>">Listar/gerenciar</a>
      <a class="btn btn-outline-primary" href="<?= base_url('alunos?action=create') ?>">Cadastrar aluno</a>
    </div>
  </div>

  <?php $anos = ['6º','7º','8º','9º','1º','2º','3º']; ?>
  <form class="row g-2 mb-3" method="get" action="<?= base_url('alunos') ?>">
    <input type="hidden" name="action" value="por_turma">
    <div class="col-md-2">
      <select class="form-select" name="ano" required>
        <option value="">Ano...</option>
        <?php foreach ($anos as $label): ?>
          <option value="<?= $label ?>" <?= (($_GET['ano']??'')==$label)?'selected':'' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select class="form-select" name="letra" required>
        <option value="">Turma...</option>
        <?php foreach (['A','B','C','D','E'] as $letra): ?>
          <option value="<?= $letra ?>" <?= (($_GET['letra']??'')==$letra)?'selected':'' ?>><?= $letra ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary">Listar</button>
    </div>
  </form>

  <?php if (!empty($alunos_por_turma)): ?>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr>
          <th>#</th><th>Nome</th><th>E-mail</th><th>CGM</th><th>Ano</th><th>Turma</th>
          <th style="width:1%;white-space:nowrap;">Ações</th>
        </tr></thead>
        <tbody>
        <?php foreach ($alunos_por_turma as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= e($a['nome'] ?? '') ?></td>
            <td><?= e($a['email'] ?? '') ?></td>
            <td><?= e($a['cgm'] ?? '') ?></td>
            <td><?= e($a['turma_ano'] ?? '') ?></td>
            <td><?= e($a['turma_letra'] ?? '') ?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="<?= base_url('alunos/edit/'.($a['id'] ?? 0)) ?>">Editar</a>
              <a class="btn btn-sm btn-outline-danger" href="<?= base_url('alunos/delete/'.($a['id'] ?? 0)) ?>" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php elseif (isset($_GET['ano'], $_GET['letra'])): ?>
    <p class="text-muted">Nenhum aluno encontrado para a turma selecionada.</p>
  <?php else: ?>
    <p class="text-muted">Selecione o ano e a turma para listar os alunos.</p>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>