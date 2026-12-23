<?php
require 'session_config.php';
require 'connect.php';
require 'functions.php';   // header.php needs e()

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/header.php';
?>

  <div class="page-layout one-col">
    <main>
      <section class="section">
        <h2>Register</h2>
        <?php if ($error): ?>
          <p class="errors"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post" class="resource-form">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="50" placeholder="Username">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password">

          <div class="form-actions">
            <button type="submit">Register</button>
          </div>
        </form>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
