<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-info"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>

<div class="card p-4">
  <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Gerenciar livros</h1>
    <form class="d-flex" method="get" action="<?= base_url('livros/gerenciar') ?>">
      <input class="form-control me-2" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Buscar por título, autor, número, gênero, categoria">
      <button class="btn btn-outline-primary">Buscar</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Nº</th>
          <th>Título</th>
          <th>Autor</th>
          <th>Gênero</th>
          <th>Categoria</th>
          <th>Disp./Total</th>
          <th>Extraviados</th>
          <th class="text-nowrap">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($livros as $l): ?>
        <?php $disp=(int)$l['exemplares_disponiveis']; $tot=(int)$l['exemplares_totais']; $emprestados=max($tot-$disp,0); ?>
        <tr>
          <td><?= e($l['numero_livro'] ?? '') ?></td>
          <td><?= e($l['titulo']) ?></td>
          <td><?= e($l['autor'] ?? '') ?></td>
          <td><?= e($l['genero'] ?? '') ?></td>
          <td><?= e($l['categoria'] ?? '') ?></td>
          <td>
            <?php if ($disp<=0): ?><span class="badge bg-danger">0/<?= $tot ?> (Esgotado)</span>
            <?php else: ?><span class="badge bg-success"><?= $disp ?>/<?= $tot ?></span><?php endif; ?>
            <small class="text-muted ms-2">Emprestados: <?= $emprestados ?>/<?= $tot ?></small>
          </td>
          <td><span class="badge bg-secondary"><?= (int)($l['extraviados'] ?? 0) ?></span></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-primary" href="<?= base_url('livros/edit/'.$l['id']) ?>">Editar</a>
            <a class="btn btn-sm btn-outline-danger" href="<?= base_url('livros/delete/'.$l['id']) ?>" onclick="return confirm('Excluir este livro?')">Excluir</a>
            <a class="btn btn-sm btn-warning" href="<?= base_url('livros/extraviar/'.$l['id']) ?>">Extraviado</a>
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
          <a class="page-link" href="<?= base_url('livros/gerenciar') ?>?p=<?= $i ?>&q=<?= urlencode($_GET['q'] ?? '') ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
