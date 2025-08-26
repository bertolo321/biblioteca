<?php
require __DIR__ . '/../config/bootstrap.php';
$action = $_GET['action'] ?? 'list'; 
$per_page=10;

function cgm_clean($v){ $v=preg_replace('/\D+/', '', $v ?? ''); return $v === '' ? null : $v; }
function livroDisponivel(PDO $pdo,$livro_id){ $st=$pdo->prepare("SELECT exemplares_disponiveis FROM livros WHERE id=?"); $st->execute([$livro_id]); return (int)$st->fetchColumn() > 0; }

if ($action==='create' && $_SERVER['REQUEST_METHOD']==='POST'){
  $cgm=cgm_clean($_POST['cgm'] ?? ''); $aluno=null;
  if ($cgm){
    $sqlAluno = "SELECT * FROM alunos WHERE REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(cgm,''),'(',''),')',''),'-',''),' ','') = ? LIMIT 1";
    $s=$pdo->prepare($sqlAluno); $s->execute([$cgm]); $aluno=$s->fetch();
  }
  if (!$aluno){ $_SESSION['flash']="Aluno não encontrado com esse CGM."; redirect('emprestimos?tab=novo'); }
  $livro_id=(int)$_POST['livro_id']; if (!livroDisponivel($pdo,$livro_id)){ $_SESSION['flash']="Livro sem exemplares disponíveis."; redirect('emprestimos?tab=novo'); }
  $pdo->prepare("INSERT INTO emprestimos (aluno_id,livro_id,data_emprestimo,data_prevista_devolucao,status,renovacoes) VALUES (?,?,?,?, 'aberto', 0)")
      ->execute([$aluno['id'], $livro_id, $_POST['data_emprestimo'], $_POST['data_prevista_devolucao']]);
  $pdo->prepare("UPDATE livros SET exemplares_disponiveis=exemplares_disponiveis-1 WHERE id=?")->execute([$livro_id]);
  $_SESSION['flash']="Empréstimo registrado."; redirect('emprestimos');
}

if ($action==='devolver'){
  $id=(int)$_GET['id']; $st=$pdo->prepare("SELECT * FROM emprestimos WHERE id=?"); $st->execute([$id]); $e=$st->fetch();
  if ($e && $e['status']==='aberto'){
    $pdo->prepare("UPDATE emprestimos SET status='devolvido', data_devolucao=CURDATE() WHERE id=?")->execute([$id]);
    $pdo->prepare("UPDATE livros SET exemplares_disponiveis=exemplares_disponiveis+1 WHERE id=?")->execute([$e['livro_id']]);
    $_SESSION['flash']="Devolução registrado(a).";
  }
  redirect('emprestimos');
}

if ($action==='delete'){
  $id=(int)$_GET['id'];
  $pdo->prepare("DELETE FROM emprestimos WHERE id=? AND status='devolvido'")->execute([$id]);
  $_SESSION['flash']="Empréstimo excluído."; redirect('emprestimos');
}

if ($action==='renovar'){
  $id=(int)$_GET['id'];
  $sql="SELECT e.*, a.nome AS aluno, a.cgm, l.titulo AS livro FROM emprestimos e 
        JOIN alunos a ON a.id=e.aluno_id JOIN livros l ON l.id=e.livro_id WHERE e.id=?";
  $st=$pdo->prepare($sql); $st->execute([$id]); $e=$st->fetch();
  if(!$e){ $_SESSION['flash']="Empréstimo não encontrado."; redirect('emprestimos'); }
  if($e['status']!=='aberto'){ $_SESSION['flash']="Somente empréstimos em aberto podem ser renovados."; redirect('emprestimos'); }
  include __DIR__ . '/../views/emprestimos/renovar.php'; exit;
}

if ($action==='do_renovar' && $_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)$_POST['id']; $nova=$_POST['nova_prevista'];
  $st=$pdo->prepare("SELECT data_prevista_devolucao,status FROM emprestimos WHERE id=?"); $st->execute([$id]); $row=$st->fetch();
  if(!$row){ $_SESSION['flash']="Empréstimo não encontrado."; redirect('emprestimos'); }
  if($row['status']!=='aberto'){ $_SESSION['flash']="Somente empréstimos em aberto podem ser renovados."; redirect('emprestimos'); }
  if(strtotime($nova) <= strtotime($row['data_prevista_devolucao'])){ $_SESSION['flash']="A nova data precisa ser maior que a atual."; redirect('emprestimos/renovar/'.$id); }
  $pdo->prepare("UPDATE emprestimos SET data_prevista_devolucao=?, renovacoes=COALESCE(renovacoes,0)+1 WHERE id=?")->execute([$nova,$id]);
  $_SESSION['flash']="Empréstimo renovado para ".date('d/m/Y', strtotime($nova)).".";
  redirect('emprestimos');
}

$q=trim($_GET['q']??''); $page=max(1,(int)($_GET['p']??1)); $offset=($page-1)*$per_page; $params=[]; $where="";
if ($q!==''){
  $qDigits=preg_replace('/\D+/', '', $q);
  if ($qDigits!==''){
    $where="WHERE e.status LIKE ? OR a.nome LIKE ? OR l.titulo LIKE ? OR REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(a.cgm,''),'(',''),')',''),'-',''),' ','') LIKE ?";
    $like="%$q%"; $likeDigits="%$qDigits%"; $params=[$like,$like,$like,$likeDigits];
  } else {
    $where="WHERE e.status LIKE ? OR a.nome LIKE ? OR l.titulo LIKE ? OR a.cgm LIKE ?"; $like="%$q%"; $params=[$like,$like,$like,$like];
  }
}
$total=$pdo->prepare("SELECT COUNT(*) c FROM emprestimos e JOIN alunos a ON a.id=e.aluno_id JOIN livros l ON l.id=e.livro_id $where"); $total->execute($params); $total=(int)($total->fetch()['c'] ?? 0);
$st=$pdo->prepare("SELECT e.*, a.nome AS aluno, a.cgm, l.titulo AS livro, l.exemplares_totais, l.exemplares_disponiveis, COALESCE(e.renovacoes,0) AS renovacoes
FROM emprestimos e JOIN alunos a ON a.id=e.aluno_id JOIN livros l ON l.id=e.livro_id $where ORDER BY e.id DESC LIMIT $per_page OFFSET $offset");
$st->execute($params); $itens=$st->fetchAll();
$livros=$pdo->query("SELECT id, titulo, autor, exemplares_disponiveis FROM livros ORDER BY titulo")->fetchAll();
include __DIR__ . '/../views/emprestimos/list.php';


/**
 * DEVOLVER EMPRÉSTIMO
 * ROTA: /emprestimos?action=devolver&id=123
 * Efeito: status -> 'devolvido', data_devolucao=CURDATE(), +1 em exemplares_disponiveis do livro
 */
if (($action ?? '') === 'devolver') {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id > 0) {
    try {
      $pdo->beginTransaction();
      // Descobre livro do empréstimo
      $st = $pdo->prepare("SELECT livro_id FROM emprestimos WHERE id=? FOR UPDATE");
      $st->execute([$id]);
      $livro_id = (int)($st->fetchColumn() ?: 0);

      // Marca como devolvido (somente se aberto)
      $st = $pdo->prepare("UPDATE emprestimos SET status='devolvido', data_devolucao=CURDATE() WHERE id=? AND status='aberto'");
      $st->execute([$id]);

      // Se houver livro, devolve 1 exemplar ao estoque
      if ($livro_id > 0) {
        $st = $pdo->prepare("UPDATE livros SET exemplares_disponiveis = GREATEST(0, exemplares_disponiveis + 1) WHERE id=?");
        $st->execute([$livro_id]);
      }

      $pdo->commit();
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      // silencioso, mas poderia registrar log
    }
  }
  header("Location: /biblioteca/public/emprestimos");
  exit;
}

/**
 * CRIAR EMPRÉSTIMO (POST)
 * ROTA: /emprestimos?action=criar (POST)
 * Campos esperados: aluno_id, livro_id, data_prevista_devolucao (YYYY-MM-DD)
 */
if (($action ?? '') === 'criar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $aluno_id = (int)($_POST['aluno_id'] ?? 0);
  $livro_id = (int)($_POST['livro_id'] ?? 0);
  $data_prevista = trim($_POST['data_prevista_devolucao'] ?? '');

  if ($aluno_id > 0 && $livro_id > 0 && $data_prevista !== '') {
    try {
      $pdo->beginTransaction();
      // Verifica disponibilidade
      $st = $pdo->prepare("SELECT exemplares_disponiveis FROM livros WHERE id=? FOR UPDATE");
      $st->execute([$livro_id]);
      $disp = (int)($st->fetchColumn() ?: 0);
      if ($disp <= 0) { throw new Exception("Sem disponibilidade"); }

      // Insere empréstimo
      $st = $pdo->prepare("INSERT INTO emprestimos (aluno_id, livro_id, data_emprestimo, data_prevista_devolucao, status) VALUES (?,?,CURDATE(),?, 'aberto')");
      $st->execute([$aluno_id, $livro_id, $data_prevista]);

      // Baixa estoque
      $st = $pdo->prepare("UPDATE livros SET exemplares_disponiveis = GREATEST(0, exemplares_disponiveis - 1) WHERE id=?");
      $st->execute([$livro_id]);

      $pdo->commit();
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
    }
  }
  header("Location: /biblioteca/public/emprestimos");
  exit;
}
/**
 * EXTRAVIAR A PARTIR DO EMPRÉSTIMO
 * ROTA: /emprestimos?action=extraviar&id=EMP_ID
 * Redireciona para /livros/extraviar/{livro_id} já com aluno/cgm preenchidos
 */
if (($action ?? '') === 'extraviar') {
  if (session_status()===PHP_SESSION_NONE) session_start();
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id <= 0) { $_SESSION['flash'] = "Empréstimo inválido."; header("Location: /biblioteca/public/emprestimos"); exit; }
  $st = $pdo->prepare("SELECT e.id, e.livro_id, e.aluno_id, a.cgm FROM emprestimos e JOIN alunos a ON a.id=e.aluno_id WHERE e.id=?");
  $st->execute([$id]);
  $row = $st->fetch();
  if (!$row) { $_SESSION['flash'] = "Empréstimo não encontrado."; header("Location: /biblioteca/public/emprestimos"); exit; }
  $livro_id = (int)($row['livro_id'] ?? 0);
  if ($livro_id <= 0) { $_SESSION['flash'] = "Este empréstimo não está vinculado a um livro."; header("Location: /biblioteca/public/emprestimos"); exit; }
  $aluno_id = (int)$row['aluno_id'];
  $cgm = (string)($row['cgm'] ?? '');
  $qs = http_build_query(['aluno_id' => $aluno_id, 'cgm' => $cgm]);
  header("Location: /biblioteca/public/livros/extraviar/" . $livro_id . "?" . $qs);
  exit;
}

?>