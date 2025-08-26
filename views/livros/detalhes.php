<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Ficha completa dos livros</h1>
    <form class="d-flex" method="get" action="<?= base_url('livros/detalhes') ?>">
      <input class="form-control me-2" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Buscar por título, autor, número, gênero, categoria, editora">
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
          <th>Editora</th>
          <th>Edição</th>
          <th>Ano</th>
          <th>Gênero</th>
          <th>Categoria</th>
          <th>Data aquisição</th>
          <th>Disp./Total</th>
          <th>Extraviados</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($fichas as $l): ?>
        <?php $disp=(int)($l['exemplares_disponiveis'] ?? 0); $tot=(int)($l['exemplares_totais'] ?? 0); ?>
        <tr>
          <td><?= e($l['numero_livro'] ?? '') ?></td>
          <td><?= e($l['titulo'] ?? '') ?></td>
          <td><?= e($l['autor'] ?? '') ?></td>
          <td><?= e($l['editora'] ?? '') ?></td>
          <td><?= e($l['edicao'] ?? '') ?></td>
          <td><?= e($l['ano_publicacao'] ?? '') ?></td>
          <td><?= e($l['genero'] ?? '') ?></td>
          <td><?= e($l['categoria'] ?? '') ?></td>
          <td><?= !empty($l['data_aquisicao']) ? date('d/m/Y', strtotime($l['data_aquisicao'])) : '-' ?></td>
          <td>
            <?php if ($tot>0): ?>
              <span class="badge <?= $disp>0?'bg-success':'bg-danger' ?>"><?= $disp ?>/<?= $tot ?></span>
            <?php else: ?>-
            <?php endif; ?>
          </td>
          <td><span class="badge bg-secondary"><?= (int)($l['extraviados'] ?? 0) ?></span></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('livros') ?>">Abrir na lista</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
