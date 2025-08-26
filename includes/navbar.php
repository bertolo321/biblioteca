<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('dashboard') ?>">Colégio Estadual Cívico-Militar Vereador Luiz Zanchim</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Início</a></li>

        <!-- Alunos: agora como dropdown -->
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

        <!-- Mantém os demais itens existentes -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="livrosDrop" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Livros
          </a>
          <ul class="dropdown-menu" aria-labelledby="livrosDrop">
            <li><a class="dropdown-item" href="<?= base_url('livros') ?>">Cadastrar</a></li>
            <li><a class="dropdown-item" href="<?= base_url('livros/gerenciar') ?>">Listar/gerenciar</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="<?= base_url('emprestimos') ?>">Empréstimos</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('buscar_cgm') ?>">Buscar CGM</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('relatorios') ?>">Relatórios</a></li>
      </ul>

      <!-- Espaço à direita (se desejar adicionar algo no futuro) -->
      <div class="d-flex"></div>
    </div>
  </div>
</nav>
