<?php
require_once dirname(__DIR__).'/config/database.php';
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return ($GLOBALS['base_url'] ?? '') . '/' . ltrim($path,'/'); }
function setting(string $key, string $default=''): string {
    try { $q=db()->prepare('SELECT value FROM settings WHERE key=:k'); $q->execute(['k'=>$key]); return (string)($q->fetchColumn() ?: $default); } catch(Throwable $e) { return $default; }
}
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid form token. Refresh and try again.'); } }
function admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if(!admin()){ header('Location: '.url('admin/login.php')); exit; } }
function flash(string $msg, string $type='success'): void { $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function show_flash(): void { if(!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="notice '.e($f['type']).'">'.e($f['msg']).'</div>'; unset($_SESSION['flash']); } }
function excerpt(string $s,int $n=140): string { return mb_strlen($s)>$n ? mb_substr($s,0,$n).'…' : $s; }
function slugify(string $s): string { $s=strtolower(trim($s)); $s=preg_replace('/[^a-z0-9]+/','-',$s); return trim($s,'-') ?: 'item'; }
