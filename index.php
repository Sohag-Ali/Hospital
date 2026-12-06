<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Hospital Management System</title>
</head>
<body>
    <h2>Welcome to Hospital Management System</h2>
    <p>Hello, <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>!</p>

    <a href="add_patient.php">Add Patient</a>
    <a href="patient_list.php">patient List</a>
    <a href="logout.php">Logout</a>
</body>
</html>