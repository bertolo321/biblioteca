<?php
require __DIR__ . '/../config/bootstrap.php';
$nome=trim($_GET['nome']??''); $resultados=[];
if ($nome!==''){
  $st=$pdo->prepare("SELECT nome,gsm,turma_ano,turma_letra FROM alunos WHERE nome LIKE ? ORDER BY nome");
  $st->execute(['%'.$nome.'%']);
  $resultados=$st->fetchAll();
}
include __DIR__ . '/../views/busca_gsm.php';
