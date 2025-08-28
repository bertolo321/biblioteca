<?php
require_once __DIR__ . '/../config/bootstrap.php';
$action = $_GET['action'] ?? '';
function post($k,$d=null){return isset($_POST[$k])?trim($_POST[$k]):$d;}
function valida_turma_local($t){$t=strtoupper((string)$t);$p=['A','B','C','D','E','F','G','H'];return in_array($t,$p,true)?$t:null;}
function serie_norm_local($s){$n=preg_replace('/\D+/','',(string)$s);return $n!==''?$n:(string)$s;}
function precisa_modalidade_local($s){$s=serie_norm_local($s);return in_array($s,['1','2','3'],true);}
function serie_valida_local($s){$s=serie_norm_local($s);return in_array($s,['6','7','8','9','1','2','3'],true);}
if($action==='create' && $_SERVER['REQUEST_METHOD']==='GET'){include __DIR__.'/../views/alunos/form.php';exit;}
if($action==='create' && $_SERVER['REQUEST_METHOD']==='POST'){
  $nome=post('nome');$serie=serie_norm_local(post('serie'));$turma=valida_turma_local(post('turma'));
  $cgm=post('cgm');$email=post('email');$modalidade=post('modalidade');
  if(!$nome||!$serie||!$turma||!$cgm||!$email){if(session_status()===PHP_SESSION_NONE)session_start();$_SESSION['flash']='Preencha todos os campos (incluindo e-mail).';include __DIR__.'/../views/alunos/form.php';exit;}
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)){if(session_status()===PHP_SESSION_NONE)session_start();$_SESSION['flash']='Informe um e-mail válido.';include __DIR__.'/../views/alunos/form.php';exit;}
  if(!serie_valida_local($serie)){if(session_status()===PHP_SESSION_NONE)session_start();$_SESSION['flash']='Série inválida.';include __DIR__.'/../views/alunos/form.php';exit;}
  if(precisa_modalidade_local($serie)){if(!in_array($modalidade,['NEM','TEC'],true)){if(session_status()===PHP_SESSION_NONE)session_start();$_SESSION['flash']='Selecione NEM ou TEC para 1º, 2º e 3º.';include __DIR__.'/../views/alunos/form.php';exit;}}else{$modalidade=null;}
  $stmt=$pdo->prepare("INSERT INTO alunos (nome,email,serie,turma,cgm,modalidade) VALUES (?,?,?,?,?,?)");$stmt->execute([$nome,$email,$serie,$turma,$cgm,$modalidade]);redirect('alunos');
}
if($action==='update' && $_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['id']??0);$nome=post('nome');$serie=serie_norm_local(post('serie'));$turma=valida_turma_local(post('turma'));
  $cgm=post('cgm');$email=post('email');$modalidade=post('modalidade');
  $stmt=$pdo->prepare("UPDATE alunos SET nome=?,email=?,serie=?,turma=?,cgm=?,modalidade=? WHERE id=?");$stmt->execute([$nome,$email,$serie,$turma,$cgm,$modalidade,$id]);redirect('alunos');
}
if($action==='delete' && $_SERVER['REQUEST_METHOD']==='POST'){$id=(int)($_POST['id']??0);if($id>0){$stmt=$pdo->prepare("DELETE FROM alunos WHERE id=?");$stmt->execute([$id]);}redirect('alunos');}
if($action==='por_turma'){
  $serie=isset($_GET['serie'])?serie_norm_local($_GET['serie']):'';$turma=isset($_GET['turma'])?valida_turma_local($_GET['turma']):'';$modalidade=$_GET['modalidade']??'';
  $params=[];$where=[];if($serie!==''&&serie_valida_local($serie)){$where[]="serie = ?";$params[]=$serie;}if($turma!==null&&$turma!==''){$where[]="turma = ?";$params[]=$turma;}
  if($modalidade!==''&&in_array($modalidade,['NEM','TEC'],true)){$where[]="modalidade = ?";$params[]=$modalidade;}
  $sql="SELECT id,nome,email,serie,turma,cgm,modalidade FROM alunos";if(!empty($where)){$sql.=" WHERE ".implode(" AND ",$where);} $sql.=" ORDER BY nome ASC";
  $stmt=$pdo->prepare($sql);$stmt->execute($params);$alunos_filtrados=$stmt->fetchAll();$filtros=['serie'=>$serie,'turma'=>$turma,'modalidade'=>$modalidade,'print'=>(int)($_GET['print']??0)===1];
  include __DIR__.'/../views/alunos/por_turma.php';exit;
}
if($action==='edit'){$id=(int)($_GET['id']??0);$stmt=$pdo->prepare("SELECT * FROM alunos WHERE id=?");$stmt->execute([$id]);$aluno=$stmt->fetch();include __DIR__.'/../views/alunos/form.php';exit;}
include __DIR__.'/../views/alunos/list.php';
