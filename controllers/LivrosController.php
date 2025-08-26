<?php
require __DIR__ . '/../config/bootstrap.php';

$action   = $_GET['action'] ?? 'list';
$per_page = 10;

/**
 * EXTRAVIAR (GET/POST) — com aluno que extraviou
 */
if ($action === 'extraviar') {
  if (session_status()===PHP_SESSION_NONE) session_start();
  $id = (int)($_GET['id'] ?? 0);
  if ($id <= 0) { $_SESSION['flash'] = "Livro inválido."; redirect('livros'); }

  // Carrega livro
  $st = $pdo->prepare("SELECT id, titulo, autor, numero_livro, exemplares_totais, exemplares_disponiveis FROM livros WHERE id=?");
  $st->execute([$id]);
  $livro = $st->fetch();
  if (!$livro) { $_SESSION['flash'] = "Livro não encontrado."; redirect('livros'); }

  // Tenta pré-preencher com empréstimo aberto do livro
  $prefill = ['aluno_id'=>null,'nome'=>null,'cgm'=>null,'data_extravio'=>date('Y-m-d')];
  /* PREFILL OVERRIDES VIA GET */
  if (isset($_GET['aluno_id']) && (int)$_GET['aluno_id']>0) { $prefill['aluno_id']=(int)$_GET['aluno_id']; }
  if (isset($_GET['cgm']) && $_GET['cgm']!=='') { $prefill['cgm']=$_GET['cgm']; }

  $s = $pdo->prepare("SELECT a.id AS aluno_id, a.nome, a.cgm
                        FROM emprestimos e
                        JOIN alunos a ON a.id = e.aluno_id
                       WHERE e.livro_id = ? AND e.status='aberto'
                       ORDER BY e.id DESC LIMIT 1");
  $s->execute([$id]);
  if ($row = $s->fetch()) {
    $prefill['aluno_id'] = (int)$row['aluno_id'];
    $prefill['nome']     = $row['nome'];
    $prefill['cgm']      = $row['cgm'];
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motivo = trim($_POST['motivo'] ?? '');
    $data_extravio = trim($_POST['data_extravio'] ?? '');
    if ($data_extravio === '') $data_extravio = date('Y-m-d');

    // Resolve aluno: prioridade para aluno_id enviado; senão tenta pelo CGM informado
    $aluno_id = (int)($_POST['aluno_id'] ?? 0);
    $cgm_in = trim($_POST['cgm'] ?? '');
    if ($aluno_id <= 0 && $cgm_in !== '') {
      $cgm_digits = preg_replace('/\D+/', '', $cgm_in);
      if ($cgm_digits !== '') {
        $qs = $pdo->prepare("SELECT id FROM alunos WHERE REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(cgm,''),' ',''),'.',''),'-',''),'(',''),')','') = ? LIMIT 1");
        $qs->execute([$cgm_digits]);
        $aluno_id = (int)($qs->fetchColumn() ?: 0);
      }
    }
    if ($aluno_id <= 0) $aluno_id = null; // opcional

    try {
      $pdo->beginTransaction();

      // 1) registra extravio com data informada
      $ins = $pdo->prepare("INSERT INTO livros_extravios (livro_id, aluno_id, motivo, data_extravio) VALUES (?, ?, ?, ?)");
      $ins->execute([$id, $aluno_id, $motivo !== '' ? $motivo : null, $data_extravio]);

      // 2) fecha empréstimo aberto desse livro/aluno (se houver)
      if ($aluno_id) {
        $pdo->prepare("UPDATE emprestimos SET status='devolvido', data_devolucao = ? WHERE status='aberto' AND livro_id=? AND aluno_id=?")
            ->execute([$data_extravio, $id, $aluno_id]);
      } else {
        $pdo->prepare("UPDATE emprestimos SET status='devolvido', data_devolucao = ? WHERE status='aberto' AND livro_id=?")
            ->execute([$data_extravio, $id]);
      }

      // 3) ajusta estoque: -1 total e -1 disponível
      $pdo->prepare("UPDATE livros
                        SET exemplares_totais      = GREATEST(0, exemplares_totais - 1),
                            exemplares_disponiveis = GREATEST(0, exemplares_disponiveis - 1),
                            extraviados            = extraviados + 1
                      WHERE id=?")->execute([$id]);

      $pdo->commit();
      $_SESSION['flash'] = "Extravio registrado com sucesso.";
      redirect('livros');
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      $_SESSION['flash'] = "Falha ao registrar extravio: " . $e->getMessage();
    }
  }

  include __DIR__ . '/../views/livros/extraviar.php';
  return;
}

/**
 * CREATE
 */
if ($action==='create' && $_SERVER['REQUEST_METHOD']==='POST'){
  $tot = (int)($_POST['exemplares_totais'] ?: 1);
  $ano = isset($_POST['ano_publicacao']) && $_POST['ano_publicacao']!=='' ? (int)$_POST['ano_publicacao'] : null;
  $data_aq = ($_POST['data_aquisicao'] ?? '') !== '' ? $_POST['data_aquisicao'] : null;

  $pdo->prepare("INSERT INTO livros 
        (titulo,autor,editora,ano_publicacao,exemplares_totais,exemplares_disponiveis,
         numero_livro,edicao,genero,categoria,data_aquisicao)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)")
      ->execute([
        $_POST['titulo'], $_POST['autor'] ?: null, $_POST['editora'] ?: null, $ano,
        $tot, $tot,
        $_POST['numero_livro'] ?: null, $_POST['edicao'] ?: null, $_POST['genero'] ?: null, $_POST['categoria'] ?: null, $data_aq
      ]);
  $_SESSION['flash']="Livro cadastrado."; 
  redirect('livros');
}

/**
 * EDIT (GET)
 */
if ($action==='edit'){
  $id=(int)($_GET['id'] ?? 0);
  $st=$pdo->prepare("SELECT * FROM livros WHERE id=?"); 
  $st->execute([$id]); 
  $livro=$st->fetch();
  if(!$livro){ $_SESSION['flash']="Livro não encontrado."; redirect('livros/gerenciar'); }
  include __DIR__ . '/../views/livros/edit.php'; 
  exit;
}

/**
 * UPDATE (POST)
 */
if ($action==='update' && $_SERVER['REQUEST_METHOD']==='POST'){
  $ano = isset($_POST['ano_publicacao']) && $_POST['ano_publicacao']!=='' ? (int)$_POST['ano_publicacao'] : null;
  $data_aq = ($_POST['data_aquisicao'] ?? '') !== '' ? $_POST['data_aquisicao'] : null;
  $pdo->prepare("UPDATE livros SET 
        titulo=?, autor=?, editora=?, ano_publicacao=?, exemplares_totais=?, exemplares_disponiveis=?,
        numero_livro=?, edicao=?, genero=?, categoria=?, data_aquisicao=?
        WHERE id=?")
      ->execute([
        $_POST['titulo'], $_POST['autor'] ?: null, $_POST['editora'] ?: null, $ano,
        (int)$_POST['exemplares_totais'], (int)$_POST['exemplares_disponiveis'],
        $_POST['numero_livro'] ?: null, $_POST['edicao'] ?: null, $_POST['genero'] ?: null, $_POST['categoria'] ?: null, $data_aq,
        (int)$_POST['id']
      ]);
  $_SESSION['flash']="Livro atualizado."; 
  redirect('livros/gerenciar');
}

/**
 * DELETE — com diagnóstico quando houver vínculos
 */
if ($action==='delete'){
  $id = (int)($_GET['id'] ?? 0);
  try {
    // Bloqueia apenas se houver EMPRÉSTIMO ATIVO
    $stAtivos = $pdo->prepare("SELECT COUNT(*) FROM emprestimos WHERE livro_id=? AND status='emprestado'");
    $stAtivos->execute([$id]);
    $ativos = (int)$stAtivos->fetchColumn();

    if ($ativos > 0) {
      $_SESSION['flash'] = "Exclusão bloqueada: há " . $ativos . " empréstimo(s) ATIVO(s) para este livro.";
    } else {
      // Com FK ON DELETE SET NULL, o histórico será preservado
      $pdo->prepare("DELETE FROM livros WHERE id=?")->execute([$id]);
      $_SESSION['flash']="Livro excluído.";
    }
  } catch (Throwable $e) {
    $_SESSION['flash']="Erro ao excluir: " . $e->getMessage();
  }
  redirect('livros/gerenciar');
}


/**
 * DETALHES (ficha completa sem ID) — permanece igual
 */
if ($action === 'detalhes') {
  $q = trim($_GET['q'] ?? '');
  $params = []; $where = "";
  if ($q !== '') {
    $where = "WHERE titulo LIKE ? OR autor LIKE ? OR editora LIKE ? OR numero_livro LIKE ? OR genero LIKE ? OR categoria LIKE ?";
    $like = '%'.$q.'%'; $params = [$like,$like,$like,$like,$like,$like];
  }
  $st = $pdo->prepare("SELECT 
      numero_livro, titulo, autor, editora, ano_publicacao, edicao, genero, categoria, data_aquisicao,
      exemplares_totais, exemplares_disponiveis, extraviados
    FROM livros $where ORDER BY titulo ASC");
  $st->execute($params);
  $fichas = $st->fetchAll();
  include __DIR__ . '/../views/livros/detalhes.php';
  exit;
}

/**
 * GERENCIAR (lista + buscar + ações)
 */
if ($action === 'gerenciar') {
  $q=trim($_GET['q']??''); 
  $page=max(1,(int)($_GET['p']??1)); 
  $offset=($page-1)*$per_page; 
  $params=[]; 
  $where="";
  if ($q!==''){ 
    $where="WHERE titulo LIKE ? OR autor LIKE ? OR numero_livro LIKE ? OR genero LIKE ? OR categoria LIKE ?"; 
    $like="%$q%"; 
    $params=[$like,$like,$like,$like,$like]; 
  }
  $total=$pdo->prepare("SELECT COUNT(*) c FROM livros $where"); 
  $total->execute($params); 
  $total=(int)($total->fetch()['c'] ?? 0);

  $st=$pdo->prepare("SELECT * FROM livros $where ORDER BY id DESC LIMIT $per_page OFFSET $offset"); 
  $st->execute($params); 
  $livros=$st->fetchAll();

  include __DIR__ . '/../views/livros/gerenciar.php';
  exit;
}

/**
 * LIST padrão — sua página de cadastro
 */
$q=trim($_GET['q']??''); 
$page=max(1,(int)($_GET['p']??1)); 
$offset=($page-1)*$per_page; 
$params=[]; 
$where="";
if ($q!==''){ 
  $where="WHERE titulo LIKE ? OR autor LIKE ? OR numero_livro LIKE ? OR genero LIKE ? OR categoria LIKE ?"; 
  $like="%$q%"; 
  $params=[$like,$like,$like,$like,$like]; 
}
$total=$pdo->prepare("SELECT COUNT(*) c FROM livros $where"); 
$total->execute($params); 
$total=(int)($total->fetch()['c'] ?? 0);

$st=$pdo->prepare("SELECT * FROM livros $where ORDER BY id DESC LIMIT $per_page OFFSET $offset"); 
$st->execute($params); 
$livros=$st->fetchAll();

include __DIR__ . '/../views/livros/list.php';
