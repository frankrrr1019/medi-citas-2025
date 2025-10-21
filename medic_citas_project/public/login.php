<?php
session_start();
require_once 'db.php';
$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, role, password FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: appointments.php');
        exit;
    } else {
        $message = 'Credenciales incorrectas.';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="styles.css"></head><body>
  <main class="container">
    <h2>Iniciar sesión</h2>
    <?php if($message): ?><p style="color:red"><?=htmlspecialchars($message)?></p><?php endif; ?>
    <form method="post" class="form">
      <input class="input" name="email" placeholder="Correo" required>
      <input class="input" name="password" type="password" placeholder="Contraseña" required>
      <button class="btn" type="submit">Entrar</button>
    </form>
    <p><a href="register_patient.php">Registrar paciente</a></p>
  </main>
</body></html>
