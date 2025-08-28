<?php
function base_url(string $path = ''): string {
  $base = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
  if ($base === '' || $base === '.') $base = '/';
  return rtrim($base, '/') . '/' . ltrim($path, '/');
}
function redirect(string $path = ''): void {
  header("Location: " . base_url($path));
  exit;
}
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
