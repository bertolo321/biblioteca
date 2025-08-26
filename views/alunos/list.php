<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 m-0">Alunos</h1>
    <a class="btn btn-primary" href="<?= base_url('alunos?action=create') ?>">Cadastrar aluno</a>
  </div>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
  <?php endif; ?>

  <!-- Busca simples -->
  <div class="mb-3">
    <form class="d-flex" method="get" action="<?= base_url('alunos') ?>">
      <input class="form-control me-2" name="q" value="<?= e($q ?? '') ?>" placeholder="Buscar por nome, e-mail ou CGM">
      <button class="btn btn-outline-primary">Buscar</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead><tr><th>Nome</th><th>CGM</th><th>E-mail</th><th>Turma</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($alunos as $a): ?>
        <tr>
          <td><?= e($a['nome']) ?></td>
          <td><?= e($a['cgm']) ?></td>
          <td><?= e($a['email']) ?></td>
          <td><?= e($a['turma_ano']) ?><?= e($a['turma_letra']) ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-primary" href="<?= base_url('alunos/edit/'.$a['id']) ?>">Editar</a>
            <a class="btn btn-sm btn-outline-danger" href="<?= base_url('alunos/delete/'.$a['id']) ?>" onclick="return confirm('Excluir?')">Excluir</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php $pages=(int)ceil(($total ?? 0)/$per_page); if($pages>1): ?>
    <nav><ul class="pagination">
      <?php for($i=1;$i<=$pages;$i++): ?>
        <li class="page-item <?= $i==$page?'active':'' ?>">
          <a class="page-link" href="<?= base_url('alunos?page='.$i) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>