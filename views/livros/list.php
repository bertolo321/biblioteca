<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-info"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>

<div class="card p-4">
  <h1 class="h4 mb-3">Cadastrar livro</h1>

  <form class="mb-4" method="post" action="<?= base_url('livros/create') ?>">
    <div class="mb-3">
      <input class="form-control" name="numero_livro" placeholder="Número do livro (ex.: N-001)" autocomplete="off">
    </div>
    <div class="mb-3">
      <input class="form-control" name="titulo" placeholder="Título do livro" required>
    </div>
    <div class="mb-3">
      <input class="form-control" name="autor" placeholder="Autor (opcional)">
    </div>
    <div class="mb-3">
      <input class="form-control" name="editora" placeholder="Editora (opcional)">
    </div>
    <div class="mb-3">
      <input class="form-control" type="number" name="ano_publicacao" placeholder="Ano de publicação (ex.: 2024)" min="0" step="1">
    </div>
    <div class="mb-3">
      <input class="form-control" name="edicao" placeholder="Edição (ex.: 2ª)">
    </div>
    <div class="mb-3">
      <input class="form-control" name="genero" placeholder="Gênero (ex.: Ficção, Didático...)">
    </div>
    <div class="mb-3">
      <input class="form-control" name="categoria" placeholder="Categoria (ex.: Romance, Matemática...)">
    </div>
    <div class="mb-3">
      <input class="form-control" type="date" name="data_aquisicao" placeholder="Data de aquisição">
    </div>
    <div class="mb-3">
      <input class="form-control" type="number" name="exemplares_totais" placeholder="Quantidade de exemplares" min="1" value="1" required>
    </div>
    <div class="d-grid">
      <button class="btn btn-success">Salvar livro</button>
    </div>
  </form>

  <div class="alert alert-secondary">
    Para <strong>editar, excluir ou marcar extraviado</strong>, acesse: 
    <a class="alert-link" href="<?= base_url('livros/gerenciar') ?>">Livros → Gerenciar</a> (menu).
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
