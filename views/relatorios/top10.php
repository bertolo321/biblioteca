<?php
// Espera: $registros, $tipoAtual, $edit, $pdo
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Relatórios — Top 10</h2>
    <div>
      <form method="get" action="/relatorios/top10" class="d-inline-flex">
        <input type="hidden" name="edit" value="<?= (int)$edit ?>">
        <select name="tipo" class="form-select me-2" style="min-width:160px" onchange="this.form.submit()">
          <option value="livro" <?= $tipoAtual==='livro'?'selected':'' ?>>Livros</option>
          <option value="aluno" <?= $tipoAtual==='aluno'?'selected':'' ?>>Alunos</option>
        </select>
      </form>
      <a class="btn btn-outline-secondary" href="/relatorios/top10?tipo=<?= htmlspecialchars($tipoAtual) ?>&edit=<?= $edit?0:1 ?>">
        <?= $edit ? 'Sair do modo editar' : 'Editar' ?>
      </a>
    </div>
  </div>

  <?php if(!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= $tipoAtual==='livro' ? 'Título do Livro' : 'Nome do Aluno' ?></th>
          <th>Qtd Empréstimos</th>
          <?php if ($edit): ?><th style="width: 220px;">Ações</th><?php endif; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($registros as $i => $r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($tipoAtual==='livro' ? ($r['titulo'] ?? '') : ($r['nome'] ?? '')) ?></td>
            <td><?= (int)($r['qtd'] ?? 0) ?></td>
            <?php if ($edit): ?>
              <td>
                <form method="post" action="/relatorios/blacklist-add" class="d-inline">
                  <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipoAtual) ?>">
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Remover do Top 10</button>
                </form>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($edit): ?>
    <div class="mt-4">
      <h5>Reincluir removidos (Blacklist)</h5>
      <p class="text-muted">Itens marcados como removidos podem ser reincluídos aqui.</p>
      <?php
        $stRB = $pdo->prepare("SELECT entidade_id FROM relatorio_blacklist WHERE tipo=? ORDER BY id DESC LIMIT 100");
        $stRB->execute([$tipoAtual]);
        $ids = $stRB->fetchAll(PDO::FETCH_COLUMN);
        $rs = [];
        if ($ids) {
          $in = implode(',', array_map('intval', $ids));
          if ($tipoAtual==='livro') {
            $rs = $pdo->query("SELECT id, titulo AS nome FROM livros WHERE id IN ($in) ORDER BY titulo ASC")->fetchAll(PDO::FETCH_ASSOC);
          } else {
            $rs = $pdo->query("SELECT id, nome FROM alunos WHERE id IN ($in) ORDER BY nome ASC")->fetchAll(PDO::FETCH_ASSOC);
          }
        }
      ?>
      <table class="table table-sm align-middle">
        <thead><tr><th>ID</th><th><?= $tipoAtual==='livro' ? 'Livro' : 'Aluno' ?></th><th style="width:160px;">Ação</th></tr></thead>
        <tbody>
        <?php if (!$rs): ?>
          <tr><td colspan="3" class="text-muted">Nenhum item na blacklist.</td></tr>
        <?php else: foreach ($rs as $row): ?>
          <tr>
            <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['nome']) ?></td>
            <td>
              <form method="post" action="/relatorios/blacklist-remove" class="d-inline">
                <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipoAtual) ?>">
                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                <button class="btn btn-sm btn-outline-primary">Reincluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>