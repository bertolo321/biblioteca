<?php
if (session_status()===PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/bootstrap.php';

// $livros, $ordenacaoAtual ('titulo'|'autor'), $modoImpressao (bool)
if (!$modoImpressao) {
  include __DIR__ . '/../includes/header.php';
} else {
  ?><!doctype html><html><head><meta charset="utf-8"><title>Relatório de Livros</title>
  <style>
    @media print { .no-print{display:none!important} table{width:100%%;border-collapse:collapse} th,td{border:1px solid #333;padding:6px;font-size:12px} }
    table{width:100%%;border-collapse:collapse} th,td{border:1px solid #ddd;padding:8px} thead th{background:#f2f2f2}
  </style></head><body><?php
}
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h2 class="mb-0">Relatório de Livros</h2>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="/biblioteca/public/relatorios">Voltar</a>
      <a class="btn btn-primary" href="<?= base_url('relatorios/livros') ?>?sort=<?= urlencode($ordenacaoAtual) ?>&print=1" target="_blank">Imprimir</a>
    </div>
      <a class="btn btn-outline-primary" href="<?= base_url('relatorios/livros_csv') ?>?sort=<?= urlencode($ordenacaoAtual) ?>">Exportar CSV</a>
    </div>
  </div>
  <div class="row no-print">
    <div class="col-md-6 mb-3">
      <form method="get" action="<?= base_url('relatorios/livros') ?>" class="d-inline-flex align-items-center gap-2">
        <label class="form-label mb-0">Ordenar por:</label>
        <select name="sort" class="form-select me-2" style="min-width:180px" onchange="this.form.submit()">
          <option value="titulo" <?= $ordenacaoAtual==='titulo'?'selected':'' ?>>Ordem alfabética (Título)</option>
          <option value="autor"  <?= $ordenacaoAtual==='autor'?'selected':''  ?>>Autor</option>
        </select>
        <noscript><button class="btn btn-outline-primary">Atualizar</button></noscript>
      </form>
    </div>
      <a class="btn btn-outline-primary" href="<?= base_url('relatorios/livros_csv') ?>?sort=<?= urlencode($ordenacaoAtual) ?>">Exportar CSV</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
      <thead><tr>
        <th style="width:90px">Nº</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Gênero</th>
        <th>Categoria</th>
        <th style="width:90px">Ano</th>
        <th style="width:100px">Tot.</th>
        <th style="width:100px">Disp.</th>
      </tr></thead>
      <tbody>
      <?php if (!empty($livros)): foreach ($livros as $l): ?>
        <tr>
          <td><?= htmlspecialchars($l['numero_livro'] ?? '') ?></td>
          <td><?= htmlspecialchars($l['titulo'] ?? '') ?></td>
          <td><?= htmlspecialchars($l['autor'] ?? '') ?></td>
          <td><?= htmlspecialchars($l['genero'] ?? '') ?></td>
          <td><?= htmlspecialchars($l['categoria'] ?? '') ?></td>
          <td><?= htmlspecialchars($l['ano_publicacao'] ?? '') ?></td>
          <td><?= (int)($l['exemplares_totais'] ?? 0) ?></td>
          <td><?= (int)($l['exemplares_disponiveis'] ?? 0) ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="8" class="text-muted">Nenhum livro encontrado.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if (!$modoImpressao) { include __DIR__ . '/../includes/footer.php'; } else { ?>
<script>window.addEventListener('load', function(){ window.print(); });</script></body></html>
<?php } ?>
