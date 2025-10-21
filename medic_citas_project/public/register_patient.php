<?php
require_once 'db.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; $email = $_POST['email']; $phone = $_POST['phone']; $password = $_POST['password'];
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO patients (name,email,phone) VALUES (?,?,?)');
    $stmt->execute([$name,$email,$phone]);
    // create user account for patient
    $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)')->execute([$name,$email,$hashed,'patient']);
    $message = 'Registro creado. Puedes iniciar sesión.';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Registro Paciente</title><link rel="stylesheet" href="styles.css"></head><body>
  <main class="container">
    <h2>Registro Paciente</h2>
    <?php if($message): ?><p style="color:green"><?=htmlspecialchars($message)?></p><?php endif; ?>
    <form method="post" class="form">
      <input class="input" name="name" placeholder="Nombre completo" required>
      <input class="input" name="email" placeholder="Correo" required>
      <input class="input" name="phone" placeholder="Teléfono" required>
      <input class="input" name="password" type="password" placeholder="Contraseña" required>
      <button class="btn" type="submit">Registrar</button>
    </form>
    <p><a href="index.php">Volver</a></p>
  </main>
</body></html>
