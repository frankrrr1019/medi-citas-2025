<?php
session_start();
require_once 'db.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');
$user_name = $_SESSION['user_name'];
// fetch appointments
$stmt = $pdo->query('SELECT a.id, p.name patient, a.date_time, a.reason FROM appointments a JOIN patients p ON a.patient_id = p.id ORDER BY a.date_time DESC');
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Citas</title><link rel="stylesheet" href="styles.css"></head><body>
  <main class="container">
    <h2>Bienvenido, <?=htmlspecialchars($user_name)?></h2>
    <p><a href="logout.php">Cerrar sesión</a></p>
    <h3>Programar nueva cita</h3>
    <form method="post" action="schedule_appointment.php" class="form">
      <select name="patient_id" class="input" required>
        <?php
        $ps = $pdo->query('SELECT id,name FROM patients')->fetchAll(PDO::FETCH_ASSOC);
        foreach($ps as $p) echo '<option value="'.htmlspecialchars($p['id']).'">'.htmlspecialchars($p['name']).'</option>';
        ?>
      </select>
      <input class="input" type="datetime-local" name="date_time" required>
      <input class="input" name="reason" placeholder="Motivo" required>
      <button class="btn" type="submit">Agendar</button>
    </form>
    <h3>Listado de citas</h3>
    <table class="table">
      <thead><tr><th>Paciente</th><th>Fecha y Hora</th><th>Motivo</th></tr></thead>
      <tbody>
        <?php foreach($appointments as $a): ?>
          <tr><td><?=htmlspecialchars($a['patient'])?></td><td><?=htmlspecialchars($a['date_time'])?></td><td><?=htmlspecialchars($a['reason'])?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body></html>
