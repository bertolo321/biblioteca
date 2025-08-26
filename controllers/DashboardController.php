<?php
require __DIR__ . '/../config/bootstrap.php';

// Totais principais
$totAlunos = (int)$pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$totLivros = (int)$pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();

// Empréstimos abertos
$totEmpAbertos = (int)$pdo->query("SELECT COUNT(*) FROM emprestimos WHERE status='aberto'")->fetchColumn();

// Atrasos: somente empréstimos abertos com data_prevista_devolucao anterior a hoje
$atrasos = (int)$pdo->query("
    SELECT COUNT(*)
      FROM emprestimos
     WHERE status='aberto' 
       AND data_prevista_devolucao < CURDATE()
")->fetchColumn();

include __DIR__ . '/../views/dashboard.php';
