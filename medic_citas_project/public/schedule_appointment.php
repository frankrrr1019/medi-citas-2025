<?php
require_once 'db.php';
if($_SERVER['REQUEST_METHOD']!=='POST') header('Location: appointments.php');
$patient_id = $_POST['patient_id'];
$date_time = $_POST['date_time'];
$reason = $_POST['reason'];
$stmt = $pdo->prepare('INSERT INTO appointments (patient_id,date_time,reason) VALUES (?,?,?)');
$stmt->execute([$patient_id,$date_time,$reason]);
header('Location: appointments.php');
