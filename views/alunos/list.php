<?php
if(session_status()===PHP_SESSION_NONE)session_start();
require_once __DIR__.'/../../config/bootstrap.php';
try{$rs=$pdo->query("SELECT id,nome,email,serie,turma,cgm,modalidade FROM alunos ORDER BY nome ASC");$alunos=$rs?$rs->fetchAll():[];}catch(Throwable $e){$alunos=[];}
include __DIR__.'/../includes/header.php';?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Alunos</h2>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= base_url('dashboard') ?>">Voltar</a>
      <a class="btn btn-primary" href="<?= base_url('alunos') ?>?action=create">Cadastrar aluno</a>
    </div>
  </div>
  <?php if(!empty($_SESSION['flash'])): ?><div class="alert alert-info"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>
  <div class="table-responsive">
    <table class="table table-striped table-sm align-middle">
      <thead><tr><th>Nome</th><th>E-mail</th><th style="width:80px">Série</th><th style="width:100px">Turma</th><th style="width:120px">Modalidade</th><th style="width:140px">CGM</th><th style="width:220px">Ações</th></tr></thead>
      <tbody>
      <?php if(!empty($alunos)): foreach($alunos as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['nome']) ?></td>
          <td><?= htmlspecialchars($a['email']??'') ?></td>
          <td><?= htmlspecialchars($a['serie']) ?>º</td>
          <td><?= htmlspecialchars($a['turma']) ?></td>
          <td><?= htmlspecialchars($a['modalidade']??'-') ?></td>
          <td><?= htmlspecialchars($a['cgm']) ?></td>
          <td class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="<?= base_url('alunos') ?>?action=edit&id=<?= (int)$a['id'] ?>">Editar</a>
            <form method="post" action="<?= base_url('alunos') ?>?action=delete" onsubmit="return confirm('Tem certeza que deseja excluir este aluno?');">
              <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
              <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-muted">Nenhum aluno cadastrado.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
