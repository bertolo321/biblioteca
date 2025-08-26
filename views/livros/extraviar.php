<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Marcar livro como extraviado</h1>
  <?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-info"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>
  <div class="mb-2"><strong>Livro:</strong> <?= e($livro['titulo']) ?> (ID <?= (int)$livro['id'] ?>)</div>
  <div class="mb-2"><strong>Disponíveis / Totais:</strong> <?= (int)$livro['exemplares_disponiveis'] ?>/<?= (int)$livro['exemplares_totais'] ?></div>

  <form method="post" action="<?= base_url('livros/extraviar/'.$livro['id']) ?>" class="row g-3">
    <div class="col-12">
      <label class="form-label">Motivo do extravio (opcional)</label>
      <textarea class="form-control" name="motivo" rows="3" placeholder="Ex.: perda definitiva, dano irreparável, etc."></textarea>
    </div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-warning">Confirmar extravio e reduzir estoque</button>
      <a class="btn btn-outline-secondary" href="<?= base_url('livros') ?>">Cancelar</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
