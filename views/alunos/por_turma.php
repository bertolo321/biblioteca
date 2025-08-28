<?php
if(session_status()===PHP_SESSION_NONE)session_start();
require_once __DIR__.'/../../config/bootstrap.php';
$serie=$filtros['serie']??'';$turma=$filtros['turma']??'';$modalidade=$filtros['modalidade']??'';$print=!empty($filtros['print']);
if(!$print){include __DIR__.'/../includes/header.php';} else {?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>@media print{.no-print{display:none!important}}</style></head><body class="p-3"><?php } ?>
<div class="container <?= $print?'':'py-4' ?>">
  <div class="d-flex justify-content-between align-items-center mb-3 <?= $print?'no-print':'' ?>">
    <h2 class="mb-0">Listar alunos por turma</h2>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= base_url('alunos') ?>">Voltar</a>
      <?php if(!empty($alunos_filtrados)): ?>
        <a class="btn btn-outline-primary" href="<?= base_url('alunos') ?>?action=por_turma&serie=<?= urlencode($serie) ?>&turma=<?= urlencode($turma) ?>&modalidade=<?= urlencode($modalidade) ?>&export=csv">Exportar CSV</a>
        <a class="btn btn-primary" target="_blank" href="<?= base_url('alunos') ?>?action=por_turma&serie=<?= urlencode($serie) ?>&turma=<?= urlencode($turma) ?>&modalidade=<?= urlencode($modalidade) ?>&print=1">Imprimir</a>
      <?php endif; ?>
    </div>
  </div>
  <form method="get" action="<?= base_url('alunos') ?>" class="<?= $print?'no-print':'' ?>">
    <input type="hidden" name="action" value="por_turma">
    <div class="row g-2 mb-3">
      <div class="col-md-3"><label class="form-label">Série</label>
        <select name="serie" class="form-select">
          <option value="">Todas</option>
          <?php foreach(['6','7','8','9','1','2','3'] as $s): ?>
            <option value="<?= $s ?>" <?= $serie===$s?'selected':'' ?>><?= $s ?>º</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Turma</label>
        <select name="turma" class="form-select">
          <option value="">Todas</option>
          <?php foreach(['A','B','C','D','E','F','G','H'] as $t): ?>
            <option value="<?= $t ?>" <?= $turma===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label">Modalidade</label>
        <select name="modalidade" class="form-select">
          <option value="">Todas</option>
          <option value="NEM" <?= $modalidade==='NEM'?'selected':'' ?>>NEM</option>
          <option value="TEC" <?= $modalidade==='TEC'?'selected':'' ?>>TEC</option>
        </select>
      </div>
      <div class="col-md-3 d-flex align-items-end"><button class="btn btn-success w-100" type="submit">Filtrar</button></div>
    </div>
  </form>
  <div class="table-responsive">
    <table class="table table-striped table-sm align-middle">
      <thead><tr><th>Nome</th><th>E-mail</th><th style="width:80px">Série</th><th style="width:100px">Turma</th><th style="width:120px">Modalidade</th><th style="width:140px">CGM</th></tr></thead>
      <tbody>
        <?php if(!empty($alunos_filtrados)): foreach($alunos_filtrados as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['nome']) ?></td>
            <td><?= htmlspecialchars($a['email']??'') ?></td>
            <td><?= htmlspecialchars($a['serie']) ?>º</td>
            <td><?= htmlspecialchars($a['turma']) ?></td>
            <td><?= htmlspecialchars($a['modalidade']??'-') ?></td>
            <td><?= htmlspecialchars($a['cgm']) ?></td>
          </tr>
        <?php endforeach; else: ?>
          <tr><td colspan="6" class="text-muted">Selecione filtros e clique em Filtrar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if($print){?><script>window.addEventListener('load',function(){setTimeout(function(){window.print();},300);});</script></body></html><?php } else { include __DIR__.'/../includes/footer.php'; } ?>
