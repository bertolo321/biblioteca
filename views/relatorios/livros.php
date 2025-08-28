<?php
// biblioteca/views/relatorios/livros.php (com estilo no modo print)
if (session_status()===PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/bootstrap.php';

$ordenacaoAtual = isset($ordenacaoAtual)
  ? $ordenacaoAtual
  : ((isset($_GET['sort']) && in_array($_GET['sort'], ['titulo','autor'], true)) ? $_GET['sort'] : 'titulo');

$modoImpressao = isset($modoImpressao)
  ? (bool)$modoImpressao
  : (isset($_GET['print']) && (int)$_GET['print']===1);

if (!isset($livros) || !is_array($livros)) {
  try {
    $orderBy = ($ordenacaoAtual === 'autor') ? 'autor ASC, titulo ASC' : 'titulo ASC';
    $stmt = $pdo->query("SELECT numero_livro, titulo, autor, genero, categoria, ano_publicacao,
                                exemplares_totais, exemplares_disponiveis
                         FROM livros
                         ORDER BY " . $orderBy);
    $livros = $stmt ? $stmt->fetchAll() : [];
  } catch (Throwable $e) {
    $livros = [];
  }
}

if (!$modoImpressao) {
  include __DIR__ . '/../includes/header.php';
} else {
  ?><!doctype html><html lang="pt-br"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Relatório de Livros</title>
    <!-- Bootstrap CSS CDN para estilizar no modo impressão -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      @media print {
        .no-print{display:none!important}
        .page-title { margin-bottom: 12px; }
      }
      .autor-bloco{margin-top:24px; page-break-inside: avoid;}
      .autor-titulo{font-weight:700;text-align:center;margin:6px 0 12px 0;font-size:18px;}
      .autor-tabela{width:100%;border-collapse:collapse;margin-bottom:6px;}
      .autor-tabela th,.autor-tabela td{border:1px solid #333;padding:6px;font-size:12px;}
      .autor-tabela thead th{background:#f2f2f2;}
      table{width:100%;border-collapse:collapse}
      th,td{border:1px solid #ddd;padding:8px}
      thead th{background:#f2f2f2}
      .report-header{border-bottom:1px solid #ddd;margin-bottom:12px;padding-bottom:8px;}
      .small-muted{font-size:12px;color:#666;}
    </style>
  </head><body class="p-3">
    <div class="report-header d-flex justify-content-between align-items-end no-print">
      <div>
        <h1 class="h4 page-title mb-1">Relatório de Livros</h1>
        <div class="small-muted">Ordenação: <?= htmlspecialchars($ordenacaoAtual) ?> • Data: <?= date('d/m/Y') ?></div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-sm btn-secondary" href="<?= base_url('relatorios') ?>">Voltar</a>
        <button class="btn btn-sm btn-primary" onclick="window.print()">Imprimir</button>
      </div>
    </div>
  <?php
}
?>

<div class="container-fluid <?= $modoImpressao ? '' : 'py-4' ?>">
<?php if ($ordenacaoAtual === 'autor' && $modoImpressao): ?>
  <?php
    $autorAtual = null;
    $buffer = [];
    $flush_autor = function($autor, $registros) {
      if ($autor === null || empty($registros)) return;
      ?>
      <div class="autor-bloco">
        <div class="autor-titulo"><?= htmlspecialchars($autor ?: 'Autor desconhecido') ?></div>
        <table class="autor-tabela">
          <thead>
            <tr>
              <th style="width:80px">Nº</th>
              <th>Título</th>
              <th style="width:22%">Gênero</th>
              <th style="width:22%">Categoria</th>
              <th style="width:70px">Ano</th>
              <th style="width:70px">Tot.</th>
              <th style="width:70px">Disp.</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($registros as $l): ?>
              <tr>
                <td><?= htmlspecialchars($l['numero_livro'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['titulo'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['genero'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['categoria'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['ano_publicacao'] ?? '') ?></td>
                <td><?= (int)($l['exemplares_totais'] ?? 0) ?></td>
                <td><?= (int)($l['exemplares_disponiveis'] ?? 0) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="small-muted">Total de livros do autor: <?= count($registros) ?></div>
      </div>
      <?php
    };

    foreach ($livros as $l):
      $autor = $l['autor'] ?? 'Autor desconhecido';
      if ($autorAtual !== $autor) {
        $flush_autor($autorAtual, $buffer);
        $autorAtual = $autor;
        $buffer = [];
      }
      $buffer[] = $l;
    endforeach;
    $flush_autor($autorAtual, $buffer);
  ?>
<?php else: ?>
  <div class="d-flex justify-content-between align-items-center mb-3 <?= $modoImpressao ? 'no-print' : '' ?>">
    <h2 class="mb-0">Relatório de Livros</h2>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= base_url('relatorios') ?>">Voltar</a>
      <a class="btn btn-primary" href="<?= base_url('relatorios/livros') ?>?sort=<?= urlencode($ordenacaoAtual) ?>&print=1" target="_blank">Imprimir</a>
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
<?php endif; ?>
</div>

<?php
if (!$modoImpressao) {
  include __DIR__ . '/../includes/footer.php';
} else {
  ?><script>
    window.addEventListener('load', function(){ setTimeout(function(){ window.print(); }, 300); });
  </script></body></html><?php
}
?>
