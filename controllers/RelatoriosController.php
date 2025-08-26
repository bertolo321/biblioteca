<?php
// controllers/RelatoriosController.php — substituto robusto
require __DIR__ . '/../config/bootstrap.php';

try {
  // Empréstimos em atraso (somente emprestados e vencidos)
  $sqlAtrasos = "SELECT e.id, a.nome, a.cgm, l.titulo, l.autor,
                        e.data_prevista_devolucao,
                        DATEDIFF(CURDATE(), e.data_prevista_devolucao) AS dias_atraso
                 FROM emprestimos e
                 JOIN alunos a ON a.id = e.aluno_id
                 JOIN livros l ON l.id = e.livro_id
                 WHERE e.status = 'emprestado'
                   AND e.data_prevista_devolucao < CURDATE()
                 ORDER BY dias_atraso DESC, a.nome ASC";
  $atrasos = $pdo->query($sqlAtrasos)->fetchAll();

  // Top leitores (conta todos os empréstimos)
  $sqlTopLeitores = "SELECT a.id, a.nome, a.cgm, COUNT(*) AS total
                     FROM emprestimos e
                     JOIN alunos a ON a.id = e.aluno_id
                     GROUP BY a.id, a.nome, a.cgm
                     ORDER BY total DESC, a.nome ASC
                     LIMIT 10";
  $top_leitores = $pdo->query($sqlTopLeitores)->fetchAll();

  // Top livros (conta todos os empréstimos)
  $sqlTopLivros = "SELECT l.id, l.titulo, l.autor, COUNT(*) AS total
                   FROM emprestimos e
                   JOIN livros l ON l.id = e.livro_id
                   GROUP BY l.id, l.titulo, l.autor
                   ORDER BY total DESC, l.titulo ASC
                   LIMIT 10";
  $top_livros = $pdo->query($sqlTopLivros)->fetchAll();

  // Livros extraviados + aluno (se houver) + livro
  $sqlExtraviados = "SELECT le.data_extravio, le.motivo,
                            a.nome AS aluno, a.cgm,
                            l.titulo, l.autor,
                            NULL AS numero_livro
                     FROM livros_extravios le
                     LEFT JOIN alunos a ON a.id = le.aluno_id
                     LEFT JOIN livros l ON l.id = le.livro_id
                     ORDER BY le.data_extravio DESC, l.titulo ASC";
  $extraviados = $pdo->query($sqlExtraviados)->fetchAll();

} catch (Throwable $e) {
  if (session_status()===PHP_SESSION_NONE) session_start();
  $_SESSION['flash'] = 'Erro ao montar relatórios: ' . $e->getMessage();
  $atrasos = $top_leitores = $top_livros = $extraviados = [];
}

// --- Página de Relatório: Livros (ordenar por título ou autor) ---
if ($action === 'livros') {
  $sort = strtolower(trim($_GET['sort'] ?? 'titulo'));
  $sort = in_array($sort, ['titulo','autor'], true) ? $sort : 'titulo';
  $print = isset($_GET['print']) ? (int)$_GET['print'] : 0;

  try {
    $sql = "SELECT id, numero_livro, titulo, autor, genero, categoria, ano_publicacao, exemplares_totais, exemplares_disponiveis
            FROM livros
            ORDER BY " . ($sort === 'autor' ? "autor ASC, titulo ASC" : "titulo ASC");
    $stmt = $pdo->query($sql);
    $livros = $stmt ? $stmt->fetchAll() : [];
  } catch (Throwable $e) {
    if (session_status()===PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = 'Erro ao carregar relatório de livros: ' . $e->getMessage();
    $livros = [];
  }

  $ordenacaoAtual = $sort; // 'titulo' ou 'autor'
  $modoImpressao = $print === 1;
  include __DIR__ . '/../views/relatorios/livros.php';
  exit;
}

include __DIR__ . '/../views/relatorios/index.php';