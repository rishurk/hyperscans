<?php
    require_once __DIR__ . '/../includes/db.php';
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $pw = $_POST['password'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
        if (strlen($pw) < 6) $errors[] = 'Password too short';
        if (empty($errors)) {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $stmt->bind_param('sss', $name, $email, $hash);
            if ($stmt->execute()) header('Location: login.php'); else $errors[] = 'Could not register';
        }
    }
?>
<!doctype html>
<html>
<body>
<div class="container"><h3>
		Register</h3><?php if ($errors) echo '<div style="color:red">' . implode('<br>', $errors) . '</div>'; ?>
	<form method='post'>
		<input name='name' placeholder='Name' required><br>
		<input name='email' placeholder='Email' required><br>
		<input name='password' type='password' placeholder='Password' required><br>
		<button>Register</button>
	</form>
</div>
</body>
</html>
<X></X>