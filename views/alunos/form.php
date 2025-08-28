<?php
if(session_status()===PHP_SESSION_NONE)session_start();
require_once __DIR__.'/../../config/bootstrap.php';
$aluno=$aluno??null;$id=$aluno['id']??($_GET['id']??null);$nome=$aluno['nome']??($_POST['nome']??'');$email=$aluno['email']??($_POST['email']??'');
$serie=(string)($aluno['serie']??($_POST['serie']??''));$turma=strtoupper((string)($aluno['turma']??($_POST['turma']??'A')));
$modalidade=$aluno['modalidade']??($_POST['modalidade']??'');$cgm=$aluno['cgm']??($_POST['cgm']??'');
include __DIR__.'/../includes/header.php';?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0"><?= $id?'Editar aluno':'Cadastrar aluno' ?></h2>
    <a class="btn btn-outline-secondary" href="<?= base_url('alunos') ?>">Voltar</a>
  </div>
  <?php if(!empty($_SESSION['flash'])): ?><div class="alert alert-warning"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>
  <form method="post" action="<?= base_url('alunos') ?>?action=<?= $id?'update':'create' ?>">
    <?php if($id): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nome</label><input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>" required></div>
      <div class="col-md-6"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required></div>
      <div class="col-md-3"><label class="form-label">Série</label>
        <select name="serie" id="serie" class="form-select" required>
          <option value="">Selecione...</option>
          <?php foreach(['6','7','8','9','1','2','3'] as $s): ?>
            <option value="<?= $s ?>" <?= $serie===$s?'selected':'' ?>><?= $s ?>º</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Turma</label>
        <select name="turma" id="turma" class="form-select" required>
          <?php foreach(['A','B','C','D','E','F','G','H'] as $t): ?>
            <option value="<?= $t ?>" <?= $turma===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6" id="grpModalidade" style="display:none;">
        <label class="form-label d-block">Modalidade <small class="text-muted">(obrigatório para 1º, 2º e 3º)</small></label>
        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="modalidade" id="modNEM" value="NEM" <?= $modalidade==='NEM'?'checked':'' ?>><label class="form-check-label" for="modNEM">NEM</label></div>
        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="modalidade" id="modTEC" value="TEC" <?= $modalidade==='TEC'?'checked':'' ?>><label class="form-check-label" for="modTEC">TEC</label></div>
      </div>
      <div class="col-md-6"><label class="form-label">CGM</label><input type="text" name="cgm" class="form-control" value="<?= htmlspecialchars($cgm) ?>" required></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary" type="submit"><?= $id?'Salvar':'Cadastrar' ?></button><a class="btn btn-secondary" href="<?= base_url('alunos') ?>">Cancelar</a></div>
  </form>
</div>
<script>
(function(){function n(v){return (v||'').toString().replace(/\D+/g,'');}
function t(){var s=n(document.getElementById('serie').value);var g=document.getElementById('grpModalidade');var r=document.querySelectorAll('input[name="modalidade"]');
if(s==='1'||s==='2'||s==='3'){g.style.display='';r.forEach(function(x){x.setAttribute('required','required');});}else{g.style.display='none';r.forEach(function(x){x.removeAttribute('required');x.checked=false;});}}
document.getElementById('serie').addEventListener('change',t);t();})();</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
