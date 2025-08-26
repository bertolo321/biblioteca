<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="alunoDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    Alunos
  </a>
  <ul class="dropdown-menu" aria-labelledby="alunoDropdown">
    <li><a class="dropdown-item" href="<?= base_url('alunos?action=create') ?>">Cadastrar aluno</a></li>
    <li><a class="dropdown-item" href="<?= base_url('alunos?action=por_turma') ?>">Listar aluno por turma</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="<?= base_url('alunos') ?>">Listar/gerenciar</a></li>
  </ul>
</li>