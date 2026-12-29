<?php 
require_once __DIR__.'/includes/bootstrap.php';
if (!empty($_SESSION['user'])) redirect_dashboard();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf();
    $name=post_string('full_name'); $email=strtolower(post_string('email')); $phone=post_string('phone'); $address=post_string('address'); $pw=(string)($_POST['password']??''); $confirm=(string)($_POST['confirm_password']??'');
    if (!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$phone||!$address||strlen($pw)<8||$pw!==$confirm) $error='Please complete all fields. Passwords must match and contain at least 8 characters.';
    else { $q=$pdo->prepare('SELECT user_id FROM users WHERE email=?');$q->execute([$email]);
        if($q->fetch()) $error='This email is already registered.';
        else { $q=$pdo->prepare("INSERT INTO users(full_name,email,phone,address,password_hash,role) VALUES(?,?,?,?,?,'resident')");$q->execute([$name,$email,$phone,$address,password_hash($pw,PASSWORD_DEFAULT)]);flash('Registration successful. Please sign in.');header('Location: login.php');exit; }
    }
}
layout_start('Create a resident account'); if($error) echo '<div class="alert error">'.e($error).'</div>'; ?>
<form class="panel form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="field"><label>Full name</label><input name="full_name" required maxlength="100"></div>
<div class="field"><label>Email</label><input type="email" name="email" required maxlength="100"></div>
<div class="field"><label>Phone</label><input name="phone" required maxlength="15"></div>
<div class="field"><label>Address</label><textarea name="address" required maxlength="255"></textarea></div>
<div class="field"><label>Password (minimum 8 characters)</label><input type="password" name="password" required minlength="8"></div>
<div class="field"><label>Confirm password</label><input type="password" name="confirm_password" required minlength="8"></div>
<button>Create account</button> <a class="btn secondary" href="login.php">I already have an account</a></form>
<?php layout_end(); ?>
