<?php
require __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD']==='GET'){
  $nome = trim($_GET['nome'] ?? '');
  $resultado = null;
  if ($nome !== ''){
    $st = $pdo->prepare("SELECT id,nome,cgm,email,turma_ano,turma_letra FROM alunos WHERE nome LIKE ? ORDER BY nome LIMIT 20");
    $st->execute(['%'.$nome.'%']); $resultado = $st->fetchAll();
  }
  include __DIR__ . '/../views/buscar_cgm.php';
  exit;
}
