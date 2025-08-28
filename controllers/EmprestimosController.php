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
