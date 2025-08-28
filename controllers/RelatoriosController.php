<?php
// biblioteca/controllers/RelatoriosController.php
require_once __DIR__ . '/../config/bootstrap.php';

$action = $_GET['action'] ?? '';

function get_param(string $key, $default=null) {
  return array_key_exists($key, $_GET) ? $_GET[$key] : $default;
}

// -------- Relatório de Livros (lista/ordenação/impressão) --------
if ($action === 'livros') {
  $sort  = strtolower((string) get_param('sort', 'titulo'));
  $sort  = in_array($sort, ['titulo','autor'], true) ? $sort : 'titulo';
  $print = (int) get_param('print', 0);

  try {
    $orderBy = ($sort === 'autor') ? "autor ASC, titulo ASC" : "titulo ASC";
    $sql = "SELECT numero_livro, titulo, autor, genero, categoria, ano_publicacao,
                   exemplares_totais, exemplares_disponiveis
            FROM livros
            ORDER BY {$orderBy}";
    $stmt = $pdo->query($sql);
    $livros = $stmt ? $stmt->fetchAll() : [];
  } catch (Throwable $e) {
    if (session_status()===PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = 'Erro ao carregar relatório de livros: ' . $e->getMessage();
    $livros = [];
  }

  $ordenacaoAtual = $sort;
  $modoImpressao  = ($print === 1);
  include __DIR__ . '/../views/relatorios/livros.php';
  exit;
}

// -------- CSV: Relatório de Livros --------
if ($action === 'livros_csv') {
  $sort = strtolower((string) get_param('sort', 'titulo'));
  $sort = in_array($sort, ['titulo','autor'], true) ? $sort : 'titulo';
  $orderBy = ($sort === 'autor') ? "autor ASC, titulo ASC" : "titulo ASC";

  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=relatorio_livros_' . $sort . '.csv');

  $out = fopen('php://output', 'w');
  // BOM UTF-8 para Excel/Windows
  fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
  fputcsv($out, ['Numero','Titulo','Autor','Genero','Categoria','Ano','Total','Disponiveis']);

  try {
    $sql = "SELECT numero_livro, titulo, autor, genero, categoria, ano_publicacao,
                   exemplares_totais, exemplares_disponiveis
            FROM livros
            ORDER BY {$orderBy}";
    $rs = $pdo->query($sql);
    if ($rs) {
      foreach ($rs as $r) {
        fputcsv($out, [
          $r['numero_livro'] ?? '',
          $r['titulo'] ?? '',
          $r['autor'] ?? '',
          $r['genero'] ?? '',
          $r['categoria'] ?? '',
          $r['ano_publicacao'] ?? '',
          (int)($r['exemplares_totais'] ?? 0),
          (int)($r['exemplares_disponiveis'] ?? 0),
        ]);
      }
    }
  } catch (Throwable $e) { /* silencia erros na exportação */ }
  fclose($out);
  exit;
}

// Default: index de relatórios
include __DIR__ . '/../views/relatorios/index.php';
