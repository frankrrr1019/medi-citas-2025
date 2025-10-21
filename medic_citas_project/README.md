Proyecto: Sistema de Citas Médicas (HTML/CSS/JS + PHP + MySQL)
Fecha de generación: 2025-10-17 02:04 UTC

Contenido:
- public/: Archivos públicos (index.php, login.php, register_patient.php, appointments.php, styles.css, config.php, db.php, schedule_appointment.php)
- db_setup.sql: Script para crear la base de datos y tablas.
- README.md: Este archivo.

Instrucciones de instalación local (XAMPP):
1. Instala XAMPP (https://www.apachefriends.org).
2. Copia la carpeta 'public' dentro de htdocs, por ejemplo C:\xampp\htdocs\medic_citas (o /opt/lampp/htdocs/medic_citas en Linux).
3. Abre phpMyAdmin (http://localhost/phpmyadmin) y ejecuta el script db_setup.sql para crear la base de datos.
   - Nota: El script no crea un admin por seguridad. Después de crear la DB, cree un usuario admin con:
     <?php
       $hash = password_hash('admin123', PASSWORD_DEFAULT);
       // INSERT INTO users (name,email,password,role) VALUES ('Administrador','admin@local.test','<built-in function hash>', 'admin');
     ?>
4. Configura config.php si tus credenciales MySQL son diferentes.
5. Accede a http://localhost/medic_citas/ y registra un paciente o usa admin.

Pruebas recomendadas:
- Registro de paciente.
- Inicio de sesión.
- Agendar una cita y verificar listado.
- Cerrar sesión.

Nota: El proyecto está preparado como ejemplo educativo; no es producción. Mejora la validación, control de sesiones, manejo de roles y seguridad antes de usar en entorno real.
