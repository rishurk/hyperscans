<?php
    require_once __DIR__ . '/../includes/db.php';
    session_start();
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $pw = $_POST['password'];
        $stmt = $conn->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($pw, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        } else $err = 'Invalid credentials';
    }
?>
<!doctype html>
<html>
<body>
<div class="container"><h3>Login</h3>
    <?php if ($err) echo '<div style="color:red">' . $err . '</div>'; ?>
	<form method='post'>
		<input name='email' placeholder='Email' required><br>
		<input name='password' type='password' placeholder='Password' required><br>
		<button>Login</button>
	</form>
</div>
</body>
</html>
