<?php
// Simple home page that redirects to appointments list if logged in
session_start();
if(isset($_SESSION['user_id'])){
    header('Location: appointments.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Sistema de Citas Médicas - Inicio</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container">
    <h1>Sistema de Citas Médicas</h1>
    <p>Bienvenido. Accede con tus credenciales o regístrate como paciente.</p>
    <div class="actions">
      <a class="btn" href="login.php">Iniciar sesión</a>
      <a class="btn outline" href="register_patient.php">Registro Paciente</a>
    </div>
  </main>
</body>
</html>
