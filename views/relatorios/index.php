<?php
// === Preamble (antes de qualquer saída) ===
if (session_status()===PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/bootstrap.php'; // garante $pdo, helpers

// Cria tabela de blacklist se não existir
try {
  $pdo->exec("CREATE TABLE IF NOT EXISTS relatorio_blacklist (
    id INT NOT NULL AUTO_INCREMENT,
    tipo ENUM('aluno','livro') NOT NULL,
    entidade_id INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tipo_entidade (tipo, entidade_id),
    INDEX idx_rb_tipo (tipo),
    INDEX idx_rb_entidade (entidade_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Throwable $e) {
  // Se falhar, não interrompe a página; apenas registra
  // Para depurar: descomente a linha abaixo
  // die('Erro blacklist: ' . $e->getMessage());
}

// Handler de ações (remover/reincluir do Top 10)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['rb_action'])) {
  $tipo = $_POST['tipo'] ?? '';
  $id   = (int)($_POST['id'] ?? 0);
  if (in_array($tipo, ['aluno','livro']) && $id > 0) {
    try {
      if ($_POST['rb_action'] === 'add') {
        $st = $pdo->prepare("INSERT IGNORE INTO relatorio_blacklist (tipo, entidade_id) VALUES (?,?)");
        $st->execute([$tipo, $id]);
        $_SESSION['flash'] = ucfirst($tipo) . " removido do Top 10.";
      } elseif ($_POST['rb_action'] === 'remove') {
        $st = $pdo->prepare("DELETE FROM relatorio_blacklist WHERE tipo=? AND entidade_id=?");
        $st->execute([$tipo, $id]);
        $_SESSION['flash'] = ucfirst($tipo) . " reincluído nos relatórios.";
      }
    } catch (Throwable $e) {
      $_SESSION['flash'] = "Falha ao atualizar: " . $e->getMessage();
    }
  }
  // Redireciona para evitar reenvio de formulário
  header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . '?' . http_build_query($_GET));
  exit;
}

// Filtro do modo edição (0/1)
$edit = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

// Carrega blacklists para filtrar os arrays do controller
$rb_alunos = $pdo->query("SELECT entidade_id FROM relatorio_blacklist WHERE tipo='aluno'")->fetchAll(PDO::FETCH_COLUMN);
$rb_livros = $pdo->query("SELECT entidade_id FROM relatorio_blacklist WHERE tipo='livro'")->fetchAll(PDO::FETCH_COLUMN);

// Garante arrays
$atrasos       = isset($atrasos) ? $atrasos : [];
$top_leitores  = isset($top_leitores) ? $top_leitores : [];
$top_livros    = isset($top_livros) ? $top_livros : [];
$extraviados   = isset($extraviados) ? $extraviados : [];

// Filtra os tops conforme blacklist
if ($rb_alunos && $top_leitores) {
  $deny = array_flip(array_map('intval', $rb_alunos));
  $top_leitores = array_values(array_filter($top_leitores, function($r) use ($deny){
    $id = isset($r['id']) ? (int)$r['id'] : 0;
    return $id && !isset($deny[$id]);
  }));
}
if ($rb_livros && $top_livros) {
  $deny = array_flip(array_map('intval', $rb_livros));
  $top_livros = array_values(array_filter($top_livros, function($r) use ($deny){
    $id = isset($r['id']) ? (int)$r['id'] : 0;
    return $id && !isset($deny[$id]);
  }));
}
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h1 class="h4 m-0">Relatórios</h1>

  <div class="d-flex align-items-center gap-2">
    <ul class="nav nav-pills" id="relNav" role="tablist">
      <li class="nav-item" role="presentation">
        <a href="#" class="nav-link active" data-target="#atrasos" role="tab" aria-selected="true">Empréstimos em atraso</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#" class="nav-link" data-target="#topLeitores" role="tab" aria-selected="false">Top leitores</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#" class="nav-link" data-target="#topLivros" role="tab" aria-selected="false">Top livros</a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#" class="nav-link" data-target="#extraviados" role="tab" aria-selected="false">Livros extraviados</a>
      </li>
    </ul>

    <?php
      $self = strtok($_SERVER['REQUEST_URI'], '?');
      $qs = $_GET; $qs['edit'] = $edit ? 0 : 1;
      $edit_url = $self . '?' . http_build_query($qs);
    ?>
    <a class="btn btn-outline-secondary" href="<?= e($edit_url) ?>">
      <?= $edit ? 'Sair do modo editar' : 'Editar Top 10' ?>
    </a>
  </div>
</div>


      <!-- Botão Editar Top 10 -->
      <?php
        $self = strtok($_SERVER['REQUEST_URI'], '?');
        $qs = $_GET; $qs['edit'] = $edit ? 0 : 1;
        $edit_url = $self . '?' . http_build_query($qs);
      ?>
      <a class="btn btn-outline-secondary" href="<?= e($edit_url) ?>">
        <?= $edit ? 'Sair do modo editar' : 'Editar Top 10' ?>
      </a>
    </div>
  </div>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
  <?php endif; ?>

  <!-- Empréstimos em atraso -->
  <section id="atrasos" class="mb-4">
    <h2 class="h5">Empréstimos em atraso</h2>
    <?php if (!empty($atrasos)): ?>
      <div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>Aluno</th><th>CGM</th><th>Livro</th><th>Prevista</th><th>Dias atraso</th></tr></thead>
        <tbody>
          <?php foreach ($atrasos as $a): ?>
            <tr>
              <td><?= e($a['nome'] ?? '') ?></td>
              <td><?= e($a['cgm'] ?? '') ?></td>
              <td><?= e(($a['titulo'] ?? '') . (!empty($a['autor']) ? ' — '.$a['autor'] : '')) ?></td>
              <td><?= !empty($a['data_prevista_devolucao']) ? date('d/m/Y', strtotime($a['data_prevista_devolucao'])) : '-' ?></td>
              <td><?= (int)($a['dias_atraso'] ?? 0) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?>
      <p class="text-muted">Sem empréstimos em atraso.</p>
    <?php endif; ?>
  </section>

  <!-- Top leitores -->
  <section id="topLeitores" class="mb-4">
    <h2 class="h5">Top leitores</h2>
    <?php if (!empty($top_leitores)): ?>
      <div class="table-responsive"><table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th><th>Aluno</th><th>CGM</th><th>Empréstimos</th>
            <?php if ($edit): ?><th style="width:1%;white-space:nowrap;">Ações</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($top_leitores as $i => $t): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= e($t['nome'] ?? '') ?></td>
              <td><?= e($t['cgm'] ?? '') ?></td>
              <td><?= (int)($t['total'] ?? 0) ?></td>
              <?php if ($edit): ?>
                <td>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="rb_action" value="add">
                    <input type="hidden" name="tipo" value="aluno">
                    <input type="hidden" name="id" value="<?= (int)($t['id'] ?? 0) ?>">
                    <button class="btn btn-sm btn-outline-danger">Remover do Top 10</button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?>
      <p class="text-muted">Sem dados para Top leitores.</p>
    <?php endif; ?>

    <?php if ($edit): ?>
      <div class="mt-3">
        <h6>Reincluir leitores removidos</h6>
        <?php
          $ids = $pdo->query("SELECT entidade_id FROM relatorio_blacklist WHERE tipo='aluno' ORDER BY id DESC")->fetchAll(PDO::FETCH_COLUMN);
          if ($ids) {
            $in = implode(',', array_map('intval', $ids));
            $rows = $pdo->query("SELECT id, nome, cgm FROM alunos WHERE id IN ($in) ORDER BY nome")->fetchAll();
          } else { $rows = []; }
        ?>
        <div class="table-responsive"><table class="table table-sm align-middle">
          <thead><tr><th>ID</th><th>Aluno</th><th>CGM</th><th style="width:1%;white-space:nowrap;">Ação</th></tr></thead>
          <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="4" class="text-muted">Nenhum aluno na blacklist.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= e($r['nome']) ?></td>
              <td><?= e($r['cgm']) ?></td>
              <td>
                <form method="post" class="d-inline">
                  <input type="hidden" name="rb_action" value="remove">
                  <input type="hidden" name="tipo" value="aluno">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn btn-sm btn-outline-primary">Reincluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table></div>
      </div>
    <?php endif; ?>
  </section>

  <!-- Top livros -->
  <section id="topLivros" class="mb-4">
    <h2 class="h5">Top livros</h2>
    <?php if (!empty($top_livros)): ?>
      <div class="table-responsive"><table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th><th>Livro</th><th>Autor</th><th>Empréstimos</th>
            <?php if ($edit): ?><th style="width:1%;white-space:nowrap;">Ações</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($top_livros as $i => $t): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= e($t['titulo'] ?? '') ?></td>
              <td><?= e($t['autor'] ?? '') ?></td>
              <td><?= (int)($t['total'] ?? 0) ?></td>
              <?php if ($edit): ?>
                <td>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="rb_action" value="add">
                    <input type="hidden" name="tipo" value="livro">
                    <input type="hidden" name="id" value="<?= (int)($t['id'] ?? 0) ?>">
                    <button class="btn btn-sm btn-outline-danger">Remover do Top 10</button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?>
      <p class="text-muted">Sem dados para Top livros.</p>
    <?php endif; ?>

    <?php if ($edit): ?>
      <div class="mt-3">
        <h6>Reincluir livros removidos</h6>
        <?php
          $ids = $pdo->query("SELECT entidade_id FROM relatorio_blacklist WHERE tipo='livro' ORDER BY id DESC")->fetchAll(PDO::FETCH_COLUMN);
          if ($ids) {
            $in = implode(',', array_map('intval', $ids));
            $rows = $pdo->query("SELECT id, titulo, autor FROM livros WHERE id IN ($in) ORDER BY titulo")->fetchAll();
          } else { $rows = []; }
        ?>
        <div class="table-responsive"><table class="table table-sm align-middle">
          <thead><tr><th>ID</th><th>Livro</th><th>Autor</th><th style="width:1%;white-space:nowrap;">Ação</th></tr></thead>
          <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="4" class="text-muted">Nenhum livro na blacklist.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= e($r['titulo']) ?></td>
              <td><?= e($r['autor']) ?></td>
              <td>
                <form method="post" class="d-inline">
                  <input type="hidden" name="rb_action" value="remove">
                  <input type="hidden" name="tipo" value="livro">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn btn-sm btn-outline-primary">Reincluir</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table></div>
      </div>
    <?php endif; ?>
  </section>

  <!-- Livros extraviados -->
  <section id="extraviados" class="mb-2">
    <h2 class="h5">Livros extraviados</h2>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr>
          <th>Data</th><th>Nº</th><th>Livro</th><th>Aluno</th><th>CGM</th><th>Motivo</th>
        </tr></thead>
        <tbody>
          <?php if (!empty($extraviados)): foreach ($extraviados as $x): ?>
            <tr>
              <td><?= !empty($x['data_extravio']) ? date('d/m/Y', strtotime($x['data_extravio'])) : '-' ?></td>
              <td><?= e($x['numero_livro'] ?? '') ?></td>
              <td><?= e(($x['titulo'] ?? '') . (!empty($x['autor']) ? ' — '.$x['autor'] : '')) ?></td>
              <td><?= e($x['aluno'] ?? '') ?></td>
              <td><?= e($x['cgm'] ?? '') ?></td>
              <td><?= e($x['motivo'] ?? '') ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-muted">Nenhum extravio registrado.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<script>
(function(){
  function show(id){
    var ids = ['#atrasos','#topLeitores','#topLivros','#extraviados'];
    ids.forEach(function(sel){
      var el = document.querySelector(sel);
      if (!el) return;
      if (sel === id){ el.style.display = ''; } else { el.style.display = 'none'; }
    });
    var links = document.querySelectorAll('#relNav .nav-link');
    links.forEach(function(a){
      a.classList.toggle('active', a.getAttribute('data-target')===id);
    });
  }
  document.addEventListener('click', function(e){
    var a = e.target.closest('#relNav .nav-link');
    if (!a) return;
    e.preventDefault();
    var target = a.getAttribute('data-target');
    if (target){ show(target); }
  });
  // initial: show atrasos
  document.addEventListener('DOMContentLoaded', function(){ show('#atrasos'); });
})();
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>