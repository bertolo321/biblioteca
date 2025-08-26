<?php
// Front controller com roteamento simples
require __DIR__ . '/../config/bootstrap.php';

$uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uriPath = trim($uriPath, '/');
$publicBase = trim(dirname($_SERVER['SCRIPT_NAME']), '/'); // ex.: biblioteca/public
if ($publicBase !== '' && str_starts_with($uriPath, $publicBase)) {
  $uriPath = trim(substr($uriPath, strlen($publicBase)), '/');
}
$uriPath = preg_replace('#^public/?#', '', $uriPath); // segurança extra

// normaliza: '' => dashboard
if ($uriPath === '' || $uriPath === 'index.php') { $uriPath = 'dashboard'; }

// aceita padrão controller/acao/param
$parts = explode('/', $uriPath);
$controller = $parts[0] ?? 'dashboard';
$action = $parts[1] ?? null;
$param  = $parts[2] ?? null;
if (isset($_GET['action']) && !$action) $action = $_GET['action'];

switch ($controller) {
  case 'dashboard':
    require __DIR__ . '/../controllers/DashboardController.php';
    break;
  case 'alunos':
    $_GET['action'] = $action ?? 'list';
    if ($param !== null) $_GET['id'] = $param;
    require __DIR__ . '/../controllers/AlunosController.php';
    break;
  case 'livros':
    $_GET['action'] = $action ?? 'list';
    if ($param !== null) $_GET['id'] = $param;
    require __DIR__ . '/../controllers/LivrosController.php';
    break;
  case 'emprestimos':
    $_GET['action'] = $action ?? 'list';
    if ($param !== null) $_GET['id'] = $param;
    require __DIR__ . '/../controllers/EmprestimosController.php';
    break;
  case 'relatorios':
    require __DIR__ . '/../controllers/RelatoriosController.php';
    break;
  case 'buscar_cgm':
    // rota direta para busca de CGM
    require __DIR__ . '/../controllers/BuscarCGMController.php';
    break;
  default:
    // fallback: dashboard
    require __DIR__ . '/../controllers/DashboardController.php';
    break;
}
