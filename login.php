<?php
session_start();
require_once 'db.php';

if (!empty($_SESSION['user_id'])) {
	header('Location: index.php');
	exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';

	if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
		$error = 'সঠিক ইমেইল ও পাসওয়ার্ড লিখুন।';
	} else {
		$stmt = mysqli_prepare($conn, 'SELECT id, name, password_hash FROM users WHERE email = ?');
		mysqli_stmt_bind_param($stmt, 's', $email);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$user = mysqli_fetch_assoc($result);
		mysqli_stmt_close($stmt);

		if ($user && password_verify($password, $user['password_hash'])) {
			session_regenerate_id(true);
			$_SESSION['user_id'] = $user['id'];
			$_SESSION['user_name'] = $user['name'];
			header('Location: index.php');
			exit;
		}

		$error = 'ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।';
	}
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>লগইন | Hospital Management</title>
	<style>
		* { box-sizing: border-box; }
		body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #eaf3f0; color: #183b35; font-family: "Nirmala UI", "Noto Sans Bengali", sans-serif; }
		main { width: min(100%, 430px); padding: 36px; background: #fff; border: 1px solid #d6e5df; border-radius: 10px; box-shadow: 0 18px 50px #173c3214; }
		.mark { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 9px; background: #d8efe8; color: #08785e; font-size: 24px; }
		h1 { margin: 20px 0 6px; font-size: 26px; }
		.intro { margin: 0 0 26px; color: #607670; }
		label { display: block; margin: 16px 0 7px; font-size: 14px; font-weight: 600; }
		input { width: 100%; padding: 12px 13px; border: 1px solid #c9d8d2; border-radius: 6px; font: inherit; }
		input:focus { outline: 2px solid #83cbb4; border-color: #16866c; }
		.password-row { display: flex; gap: 8px; }
		.password-row input { flex: 1; min-width: 0; }
		.toggle { padding: 0 12px; border: 1px solid #c9d8d2; border-radius: 6px; background: #f7faf8; color: #31574e; cursor: pointer; }
		.submit { width: 100%; margin-top: 24px; padding: 12px; border: 0; border-radius: 6px; background: #08785e; color: white; font: inherit; font-weight: 700; cursor: pointer; }
		.submit:hover { background: #06634e; }
		.error { padding: 10px 12px; border-radius: 6px; background: #fff0ed; color: #a13627; font-size: 14px; }
		.signup { margin: 20px 0 0; text-align: center; color: #607670; font-size: 14px; }
		a { color: #08785e; font-weight: 600; }
		@media (max-width: 480px) { main { padding: 26px 22px; } }
	</style>
</head>
<body>
	<main>
		<div class="mark" aria-hidden="true">+</div>
		<h1>স্বাগতম</h1>
		<p class="intro">আপনার অ্যাকাউন্টে লগইন করুন</p>
		<?php if ($error !== ''): ?>
			<p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
		<?php endif; ?>
		<form method="post" action="login.php">
			<label for="email">ইমেইল</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required>

			<label for="password">পাসওয়ার্ড</label>
			<div class="password-row">
				<input type="password" id="password" name="password" autocomplete="current-password" required>
				<button class="toggle" type="button" data-toggle-password="password" aria-label="পাসওয়ার্ড দেখান">দেখুন</button>
			</div>

			<button class="submit" type="submit">লগইন</button>
		</form>
		<p class="signup">অ্যাকাউন্ট নেই? <a href="register.php">নতুন অ্যাকাউন্ট তৈরি করুন</a></p>
	</main>
	<script>
		document.querySelectorAll('[data-toggle-password]').forEach((button) => {
			button.addEventListener('click', () => {
				const input = document.getElementById(button.dataset.togglePassword);
				const showing = input.type === 'password';
				input.type = showing ? 'text' : 'password';
				button.textContent = showing ? 'লুকান' : 'দেখুন';
				button.setAttribute('aria-label', showing ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখান');
			});
		});
	</script>
</body>
</html>
