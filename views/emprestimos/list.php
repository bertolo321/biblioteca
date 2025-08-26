<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-warning"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>
<div class="card p-4">
  <ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link <?= ($_GET['tab'] ?? '')!=='novo'?'active':'' ?>" href="<?= base_url('emprestimos') ?>">Lista</a></li>
    <li class="nav-item"><a class="nav-link <?= ($_GET['tab'] ?? '')==='novo'?'active':'' ?>" href="<?= base_url('emprestimos?tab=novo') ?>">Novo Empréstimo</a></li>
  </ul>

  <?php if (($_GET['tab'] ?? '')==='novo'): ?>
  <form class="row g-3" method="post" action="<?= base_url('emprestimos/create') ?>">
    <div class="col-md-4">
      <label class="form-label">CGM do aluno</label>
      <input id="cgmInput" class="form-control" name="cgm" inputmode="numeric" pattern="\d*" required
             value="<?= e($_GET['cgm'] ?? '') ?>">
      <div class="form-text">Você pode vir da tela de <em>Buscar CGM</em>; o campo vem preenchido automaticamente.</div>
    </div>

    <div class="col-md-4">
      <label class="form-label">Livro</label>
      <select class="form-select js-livros" name="livro_id" id="livroSelect" required>
        <option value="">Digite para buscar...</option>
        <?php foreach ($livros as $l): ?>
          <option value="<?= $l['id'] ?>" <?= ($l['exemplares_disponiveis'] ?? 0)<=0?'disabled':'' ?>>
            <?= e($l['titulo']) ?>
            <?php if (!empty($l['autor'])): ?> — <?= e($l['autor']) ?><?php endif; ?>
            <?= ($l['exemplares_disponiveis'] ?? 0)<=0 ? '(Sem estoque)' : '(Disp. '.(int)$l['exemplares_disponiveis'].')' ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="form-text">Digite parte do título/autor para filtrar.</div>
    </div>

    <div class="col-md-2"><label class="form-label">Data Empréstimo</label><input class="form-control" type="date" name="data_emprestimo" value="<?= date('Y-m-d') ?>" required></div>
    <div class="col-md-2"><label class="form-label">Data Prevista</label><input class="form-control" type="date" name="data_prevista_devolucao" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required></div>
    <div class="col-12 d-grid d-md-flex gap-2">
      <button class="btn btn-success">Confirmar Empréstimo</button>
      <a class="btn btn-outline-secondary" href="<?= base_url('emprestimos') ?>">Cancelar</a>
    </div>
  </form>

  <!-- jQuery + Select2 para busca dentro do <select> -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script>
    (function(){
      const cgm = document.getElementById('cgmInput');
      const sel = document.getElementById('livroSelect');

      $(document).ready(function(){
        $('.js-livros').select2({
          width: '100%',
          placeholder: 'Digite para buscar...',
          language: {
            noResults: function(){ return 'Nenhum resultado'; }
          }
        });

        // foco: se já veio CGM, foca no select2, senão no CGM
        if (cgm.value.trim() !== '') {
          $('.js-livros').select2('open');
        } else {
          cgm.focus();
        }
      });
    })();
  </script>

  <?php else: ?>
    <form class="d-flex mb-3" method="get" action="<?= base_url('emprestimos') ?>">
      <input class="form-control me-2" name="q" value="<?= e($q ?? '') ?>" placeholder="Filtrar por aluno, CGM, livro ou status">
      <button class="btn btn-outline-primary">Buscar</button>
    </form>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>Aluno</th><th>CGM</th><th>Livro</th><th>Empréstimo</th><th>Prevista</th><th>Devolução</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($itens as $e): ?>
          <tr>
            <td><?= e($e['aluno']) ?></td>
            <td><?= e($e['cgm']) ?></td>
            <td><?= e($e['livro']) ?></td>
            <td><?= date('d/m/Y', strtotime($e['data_emprestimo'])) ?></td>
            <td><?= date('d/m/Y', strtotime($e['data_prevista_devolucao'])) ?></td>
            <td><?= $e['data_devolucao'] ? date('d/m/Y', strtotime($e['data_devolucao'])) : '-' ?></td>
            <td>
              <?php if ($e['status']==='aberto' && strtotime($e['data_prevista_devolucao']) < strtotime(date('Y-m-d'))): ?>
                <span class="badge bg-danger">atrasado</span>
              <?php else: ?>
                <span class="badge <?= $e['status']==='aberto'?'bg-warning text-dark':'bg-success' ?>"><?= e($e['status']) ?></span>
              <?php endif; ?>
            </td>
            <td class="text-nowrap">
              <?php if ($e['status']==='aberto'): ?>
                <a class="btn btn-sm btn-secondary" href="<?= base_url('emprestimos/renovar/'.$e['id']) ?>">Renovar</a>
                <a class="btn btn-sm btn-primary" href="<?= base_url('emprestimos/devolver/'.$e['id']) ?>">Devolver</a>
              <?php else: ?>
                <a class="btn btn-sm btn-outline-danger" href="<?= base_url('emprestimos/delete/'.$e['id']) ?>" onclick="return confirm('Excluir este empréstimo devolvido?')">Excluir</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

<!-- Botão Extraviar será mostrado quando houver $row['livro_id'] -->
