<?php
require __DIR__ . '/../config/bootstrap.php';

$action   = $_GET['action'] ?? 'list';
$per_page = 10;

/**
 * EXTRAVIAR (GET/POST) — com aluno que extraviou
 */
if ($action === 'extraviar') {
  $id = (int)($_GET['id'] ?? 0);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motivo   = trim($_POST['motivo'] ?? '');
    $aluno_id = (int)($_POST['aluno_id'] ?? 0);

    $pdo->beginTransaction();
    try {
      // 1) Registra log do extravio (com aluno) — requer migration abaixo
      $pdo->prepare("INSERT INTO livros_extravios (livro_id, aluno_id, motivo, data_extravio) VALUES (?, ?, ?, CURDATE())")
          ->execute([$id, $aluno_id ?: null, $motivo !== '' ? $motivo : null]);

      // 2) Se existir empréstimo ABERTO deste livro para este aluno, encerra
      if ($aluno_id) {
        $pdo->prepare("UPDATE emprestimos 
                          SET status='devolvido', data_devolucao=CURDATE() 
                        WHERE livro_id=? AND aluno_id=? AND status='aberto'")
            ->execute([$id, $aluno_id]);
      }

      // 3) Ajusta estoque (não negativos) e incrementa extraviados
      $st = $pdo->prepare("SELECT exemplares_totais, exemplares_disponiveis FROM livros WHERE id=? FOR UPDATE");
      $st->execute([$id]); 
      $row = $st->fetch();
      if ($row) {
        $tot        = max(0, (int)$row['exemplares_totais'] - 1);
        $disp_atual = (int)$row['exemplares_disponiveis'];
        $disp       = $disp_atual > 0 ? $disp_atual - 1 : 0;
        if ($disp > $tot) $disp = $tot;
        $pdo->prepare("UPDATE livros 
                       SET exemplares_totais=?, exemplares_disponiveis=?, extraviados=extraviados+1 
                       WHERE id=?")
            ->execute([$tot, $disp, $id]);
      }

      $pdo->commit();
      $_SESSION['flash'] = "Extravio registrado com sucesso.";
    } catch (Throwable $e) {
      $pdo->rollBack();
      $_SESSION['flash'] = "Falha ao registrar extravio: " . $e->getMessage();
    }
    redirect('livros/gerenciar');
  } else {
    // Carrega livro
    $st = $pdo->prepare("SELECT * FROM livros WHERE id=?"); 
    $st->execute([$id]); 
    $livro = $st->fetch();
    if (!$livro) { $_SESSION['flash'] = "Livro não encontrado."; redirect('livros/gerenciar'); }

    // Lista empréstimos abertos deste livro (para seleção direta do aluno certo)
    $st2 = $pdo->prepare("SELECT e.aluno_id, a.nome, a.cgm, e.data_emprestimo
                            FROM emprestimos e 
                            JOIN alunos a ON a.id=e.aluno_id
                           WHERE e.livro_id=? AND e.status='aberto'
                           ORDER BY e.data_emprestimo DESC");
    $st2->execute([$id]);
    $emprestimos_abertos = $st2->fetchAll();

    // Fallback: se não houver abertos, lista geral (atenção a volume; ok para escolas pequenas)
    if (empty($emprestimos_abertos)) {
      $alunos_todos = $pdo->query("SELECT id, nome, cgm FROM alunos ORDER BY nome")->fetchAll();
    } else {
      $alunos_todos = [];
    }

    include __DIR__ . '/../views/livros/extraviar.php';
    exit;
  }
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
