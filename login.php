<?php
require_once __DIR__.'/includes/bootstrap.php';
if (!empty($_SESSION['user'])) redirect_dashboard();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=strtolower(post_string('email'));$pw=(string)($_POST['password']??'');$q=$pdo->prepare('SELECT user_id,full_name,email,password_hash,role,total_points FROM users WHERE email=?');$q->execute([$email]);$u=$q->fetch();
 if($u&&password_verify($pw,$u['password_hash'])){session_regenerate_id(true);unset($u['password_hash']);$_SESSION['user']=$u;redirect_dashboard();}else $error='Invalid email or password.';
}
layout_start('Welcome back');if($error)echo '<div class="alert error">'.e($error).'</div>';?>
<form class="panel form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Password</label><input type="password" name="password" required></div><button>Sign in</button><p class="small muted">New resident? <a href="register.php">Create an account</a></p></form>
<?php layout_end();?>
