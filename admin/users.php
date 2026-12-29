
<?php
require_once __DIR__.'/../includes/bootstrap.php';
require_role('admin');

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    // Reset existing user password
    if (isset($_POST['reset_password'])) {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $new_password = (string)($_POST['new_password'] ?? '');

        if ($user_id <= 0 || strlen($new_password) < 8) {
            $err = 'Password must have at least 8 characters.';
        } else {
            $q = $pdo->prepare(
                "UPDATE users SET password_hash = ? 
                 WHERE user_id = ? AND role = 'collector'"
            );

            $q->execute([
                password_hash($new_password, PASSWORD_DEFAULT),
                $user_id
            ]);

            if ($q->rowCount() > 0) {
                flash('Collector password updated successfully.');
                header('Location: users.php');
                exit;
            } else {
                $err = 'Collector not found or password unchanged.';
            }
        }
    }

    // Create staff account
    else {
        $name = post_string('full_name');
        $email = strtolower(post_string('email'));
        $phone = post_string('phone');
        $address = post_string('address');
        $role = post_string('role');
        $pw = (string)($_POST['password'] ?? '');

        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !in_array($role, ['collector', 'admin'], true)
            || strlen($pw) < 8) {

            $err = 'Enter valid details. Password must have at least 8 characters.';

        } else {
            try {
                $q = $pdo->prepare(
                    'INSERT INTO users(full_name,email,phone,address,password_hash,role)
                     VALUES(?,?,?,?,?,?)'
                );

                $q->execute([
                    $name,
                    $email,
                    $phone,
                    $address,
                    password_hash($pw, PASSWORD_DEFAULT),
                    $role
                ]);

                flash(ucfirst($role).' account created.');
                header('Location: users.php');
                exit;

            } catch (PDOException $e) {
                $err = 'Could not create account. Email may already exist.';
            }
        }
    }
}

$users = $pdo->query(
    'SELECT user_id,full_name,email,phone,role,total_points,created_at
     FROM users ORDER BY created_at DESC'
)->fetchAll();

layout_start('User management');

if ($err) {
    echo '<div class="alert error">'.e($err).'</div>';
}
?>

<div class="split">

<form class="panel" method="post">
    <h2>Create staff account</h2>

    <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">

    <?php foreach([
        'full_name'=>'Full name',
        'email'=>'Email',
        'phone'=>'Phone',
        'address'=>'Address',
        'password'=>'Temporary password (8+ chars)'
    ] as $k=>$v): ?>

        <div class="field">
            <label><?=e($v)?></label>
            <input name="<?=$k?>"
                <?=$k==='email'?'type="email"':($k==='password'?'type="password"':'')?>
                required>
        </div>

    <?php endforeach; ?>

    <div class="field">
        <label>Role</label>
        <select name="role">
            <option value="collector">Collector</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button>Create account</button>
</form>


<div class="panel table-wrap">
    <h2>Registered users</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Role</th>
            <th>Points</th>
            <th>Password</th>
        </tr>

        <?php foreach($users as $u): ?>

        <tr>
            <td>
                <?=e($u['full_name'])?><br>
                <span class="small muted"><?=e($u['email'])?></span>
            </td>

            <td><?=e($u['role'])?></td>
            <td><?=$u['total_points']?></td>

            <td>
                <?php if($u['role'] === 'collector'): ?>

                <form method="post">
                    <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
                    <input type="hidden" name="user_id" value="<?=$u['user_id']?>">

                    <input type="password"
                           name="new_password"
                           placeholder="New password"
                           minlength="8"
                           required>

                    <button type="submit" name="reset_password">
                        Reset
                    </button>
                </form>

                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>
</div>

</div>

<?php layout_end(); ?>
