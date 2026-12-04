<?php
require_once __DIR__.'/includes/functions.php';
try {
    $count=(int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if($count>0){exit('An admin already exists. For security, delete install.php.');}
    $message='';
    if($_SERVER['REQUEST_METHOD']==='POST'){
        csrf_check(); $email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$password=$_POST['password']??'';
        if(!$email || strlen($password)<12){$message='Enter a valid email and a password with at least 12 characters.';}
        else{$q=db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(:n,:e,:p)');$q->execute(['n'=>trim($_POST['name']??'Club Admin'),'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT)]);exit('Admin created. Delete install.php now, then sign in at /admin/login.php');}
    }
} catch(Throwable $e){http_response_code(500);exit('Database connection/schema error: '.e($e->getMessage()));}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>SYC setup</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="login-page"><form class="form-card login-card" method="post"><span class="eyebrow">ONE-TIME SETUP</span><h1>Create club admin</h1><?php if(!empty($message)): ?><div class="notice error"><?=e($message)?></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Admin name<input name="name" required value="Club Admin"></label><label>Email<input type="email" name="email" required></label><label>Password (minimum 12 characters)<input type="password" name="password" minlength="12" required></label><button class="btn">Create admin account</button></form></body></html>
