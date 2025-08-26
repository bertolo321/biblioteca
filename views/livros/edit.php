<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="card p-4">
  <h1 class="h5 mb-3">Editar livro</h1>
  <form method="post" action="<?= base_url('livros/update') ?>" class="row g-3">
    <input type="hidden" name="id" value="<?= $livro['id'] ?>">
    <div class="col-md-6"><label class="form-label">Título</label><input class="form-control" name="titulo" value="<?= e($livro['titulo']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Autor</label><input class="form-control" name="autor" value="<?= e($livro['autor'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Editora</label><input class="form-control" name="editora" value="<?= e($livro['editora'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Ano</label><input class="form-control" type="number" name="ano_publicacao" value="<?= e($livro['ano_publicacao'] ?? '') ?>"></div>

    <div class="col-md-3"><label class="form-label">Nº do livro</label><input class="form-control" name="numero_livro" value="<?= e($livro['numero_livro'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Edição</label><input class="form-control" name="edicao" value="<?= e($livro['edicao'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Gênero</label><input class="form-control" name="genero" value="<?= e($livro['genero'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Categoria</label><input class="form-control" name="categoria" value="<?= e($livro['categoria'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Data de aquisição</label><input class="form-control" type="date" name="data_aquisicao" value="<?= e($livro['data_aquisicao'] ?? '') ?>"></div>

    <div class="col-md-6"><label class="form-label">Exemplares Totais</label><input class="form-control" type="number" name="exemplares_totais" value="<?= $livro['exemplares_totais'] ?>" min="1"></div>
    <div class="col-md-6"><label class="form-label">Exemplares Disponíveis</label><input class="form-control" type="number" name="exemplares_disponiveis" value="<?= $livro['exemplares_disponiveis'] ?>" min="0"></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-outline-secondary" href="<?= base_url('livros') ?>">Voltar</a>
      <a class="btn btn-warning ms-auto" href="<?= base_url('livros/extraviar/'.$livro['id']) ?>">Marcar extraviado</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
