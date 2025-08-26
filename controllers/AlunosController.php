<?php
require __DIR__ . '/../config/bootstrap.php';

$action = $_GET['action'] ?? null;
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;

/* CREATE (POST) */
if ($action==='create' && $_SERVER['REQUEST_METHOD']==='POST'){
  try {
    $nome=trim($_POST['nome'] ?? '');
    $email=trim($_POST['email'] ?? '');
    $cgm=trim($_POST['cgm'] ?? '');
    $turma_ano=trim($_POST['turma_ano'] ?? '');
    $turma_letra=strtoupper(trim($_POST['turma_letra'] ?? 'A'));
    if ($nome==='' || $cgm==='') throw new RuntimeException("Preencha nome e CGM.");
    $st=$pdo->prepare("INSERT INTO alunos (nome,email,cgm,turma_ano,turma_letra) VALUES (?,?,?,?,?)");
    $st->execute([$nome,$email,$cgm,$turma_ano,$turma_letra]);
    $_SESSION['flash']="Aluno cadastrado.";
  } catch (Throwable $e) {
    $_SESSION['flash']="Falha: ".$e->getMessage();
  }
  header("Location: " . base_url('alunos')); exit;
}

/* EDIT (GET/POST) */
if ($action==='edit'){
  $id=(int)($_GET['id'] ?? ($_GET[0] ?? 0)); // compat: /alunos/edit/{id} ou ?id=
  if ($_SERVER['REQUEST_METHOD']==='POST'){
    try{
      $nome=trim($_POST['nome'] ?? '');
      $email=trim($_POST['email'] ?? '');
      $cgm=trim($_POST['cgm'] ?? '');
      $turma_ano=trim($_POST['turma_ano'] ?? '');
      $turma_letra=strtoupper(trim($_POST['turma_letra'] ?? 'A'));
      $st=$pdo->prepare("UPDATE alunos SET nome=?, email=?, cgm=?, turma_ano=?, turma_letra=? WHERE id=?");
      $st->execute([$nome,$email,$cgm,$turma_ano,$turma_letra,$id]);
      $_SESSION['flash']="Aluno atualizado.";
    } catch (Throwable $e){
      $_SESSION['flash']="Falha: ".$e->getMessage();
    }
    header("Location: " . base_url('alunos')); exit;
  } else {
    $st=$pdo->prepare("SELECT * FROM alunos WHERE id=?");
    $st->execute([$id]);
    $aluno=$st->fetch();
    include __DIR__ . '/../views/alunos/edit.php'; exit;
  }
}

/* === NOVO: tela CREATE (GET) só formulário === */
if ($action==='create' && $_SERVER['REQUEST_METHOD']!=='POST'){
  include __DIR__ . '/../views/alunos/create.php'; exit;
}

/* === NOVO: listar por turma (GET) com normalização de ano === */
if ($action==='por_turma'){
  $anoReq = trim($_GET['ano'] ?? '');
  $letraReq = strtoupper(trim($_GET['letra'] ?? ''));
  // normaliza anos: aceita "6" ou "6º" -> "6º", etc.
  $map = ['6'=>'6º','7'=>'7º','8'=>'8º','9'=>'9º','1'=>'1º','2'=>'2º','3'=>'3º'];
  $anoDB = $anoReq;
  if (isset($map[$anoReq])) $anoDB = $map[$anoReq];
  // se veio já com º mantém
  if ($anoReq!=='' && substr($anoReq, -2)==='º') $anoDB = $anoReq;

  $alunos_por_turma = [];
  if ($anoDB !== '' && $letraReq !== '') {
    $st = $pdo->prepare("SELECT * FROM alunos WHERE turma_ano=? AND turma_letra=? ORDER BY nome ASC");
    $st->execute([$anoDB, $letraReq]);
    $alunos_por_turma = $st->fetchAll();
  }
  include __DIR__ . '/../views/alunos/por_turma.php'; exit;
}

/* DELETE */
if ($action==='delete'){
  $id=(int)($_GET['id'] ?? ($_GET[0] ?? 0));
  try{
    $pdo->prepare("DELETE FROM alunos WHERE id=?")->execute([$id]);
    $_SESSION['flash']="Aluno excluído.";
  } catch (Throwable $e){ $_SESSION['flash']="Falha: ".$e->getMessage(); }
  header("Location: " . base_url('alunos')); exit;
}

/* === LISTAR/GERENCIAR: só busca e tabela === */
$q=trim($_GET['q'] ?? '');
$where='1=1'; $args=[];
if ($q!==''){
  $where.=" AND (nome LIKE ? OR email LIKE ? OR cgm LIKE ?)";
  $args=array_fill(0,3,"%$q%");
}
$offset=($page-1)*$per_page;
$st=$pdo->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM alunos WHERE $where ORDER BY nome ASC LIMIT $offset,$per_page");
$st->execute($args);
$alunos=$st->fetchAll();
$total=(int)$pdo->query("SELECT FOUND_ROWS()")->fetchColumn();
include __DIR__ . '/../views/alunos/list.php';

if ($action === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  try {
    // 1) Verifica se há empréstimos em aberto para este aluno
    $st = $pdo->prepare("SELECT COUNT(*) FROM emprestimos WHERE aluno_id = ? AND status = 'aberto'");
    $st->execute([$id]);
    $abertos = (int)$st->fetchColumn();

    if ($abertos > 0) {
      $_SESSION['flash'] = "Não é possível excluir: o aluno possui {$abertos} empréstimo(s) em aberto.";
      redirect('alunos');
    }

    // 2) Se não há abertos, libera histórico de devolvidos (aluno_id=NULL)
    $pdo->prepare("UPDATE emprestimos SET aluno_id = NULL WHERE aluno_id = ? AND status <> 'aberto'")->execute([$id]);

    // 3) Exclui aluno
    $pdo->prepare("DELETE FROM alunos WHERE id = ?")->execute([$id]);
    $_SESSION['flash'] = "Aluno excluído.";
  } catch (Throwable $e) {
    $_SESSION['flash'] = "Erro ao excluir aluno: " . $e->getMessage();
  }
  redirect('alunos');
}