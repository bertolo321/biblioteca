<?php
function base_url(string $path = ''): string {
  // Garante prefixo base sempre em /public/
  $script = str_replace('\\','/', $_SERVER['SCRIPT_NAME'] ?? '/');
  $prefix = '/';

  // Caso típico: já vindo de /public/index.php
  if (strpos($script, '/public/') !== false) {
    $prefix = substr($script, 0, strpos($script, '/public/')) . '/public/';
  } else {
    // Se estiver em /views/... ou outro lugar, tenta detectar /biblioteca e fixar /biblioteca/public/
    if (preg_match('#^(/.*?/biblioteca)(?:/|$)#i', $script, $m)) {
      $prefix = rtrim($m[1], '/') . '/public/';
    } else {
      // Fallback: assume que /public está um nível abaixo da raiz detectada
      $dir = rtrim(str_replace('\\','/', dirname($script)), '/');
      $prefix = rtrim(preg_replace('#/views.*$#i', '', $dir), '/') . '/public/';
    }
  }

  return rtrim($prefix, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path = ''): void {
  header("Location: " . base_url($path));
  exit;
}

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
