<?php
require 'session_config.php';
require 'connect.php';
require 'functions.php';   // header.php needs e()

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/header.php';
?>

  <div class="page-layout one-col">
    <main>
      <section class="section">
        <h2>Login</h2>
        <?php if ($error): ?>
          <p class="errors"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post" class="resource-form">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="50" placeholder="Username">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Password">

          <div class="form-actions">
            <button type="submit">Login</button>
          </div>
        </form>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
