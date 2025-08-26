<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/biblioteca/public">Colégio Estadual Cívico-Militar Vereador Luiz Zanchim</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="relatorioDropdown" role="button" data-bs-toggle="dropdown">
            Relatórios
          </a>
          <ul class="dropdown-menu" aria-labelledby="relatorioDropdown">
            <li><a class="dropdown-item" href="/biblioteca/public/relatorios">Geral</a></li>
            <li><a class="dropdown-item" href="/biblioteca/public/relatorios/extraviados">Livros Extraviados</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="alunoDropdown" role="button" data-bs-toggle="dropdown">Alunos</a>
  <ul class="dropdown-menu" aria-labelledby="alunoDropdown">
    <li><a class="dropdown-item" href="/biblioteca/public/alunos?action=create">Cadastrar aluno</a></li>
    <li><a class="dropdown-item" href="/biblioteca/public/alunos?action=por_turma">Listar aluno por turma</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="/biblioteca/public/alunos">Listar/gerenciar</a></li>
  </ul>
</li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/public/livros">Cadastrar Livro</a></li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/public/livros/gerenciar">Gerenciar Livros</a></li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/public/emprestimos">Empréstimos</a></li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/public/buscar_cgm">Buscar CGM</a></li>
      
<li><a class="dropdown-item" href="/biblioteca/public/relatorios/livros?sort=titulo">Relatório de Livros</a></li>
</ul>
    </div>
  </div>
</nav>