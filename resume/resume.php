<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

$resume = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM resume_data WHERE user_id=$user_id"));
if (!$resume) {
    echo "No resume data found. <a href='dashboard.php'>Fill your details</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Resume</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: url('images/bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 700px;
            margin: 60px auto;
            background-color: rgba(255, 255, 255, 0.97);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 25px;
        }
        h2 {
            color: #34495e;
            margin-bottom: 8px;
        }
        p {
            line-height: 1.6;
            color: #444;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .actions a {
            text-decoration: none;
            background-color: #2980b9;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
        }
        .actions a.logout-btn {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($user['name']) ?></h1>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?> |
           <strong>Phone:</strong> <?= htmlspecialchars($resume['phone']) ?></p>
        <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($resume['address'])) ?></p>

        <div class="section">
            <h2>🎓 Education</h2>
            <p><?= nl2br(htmlspecialchars($resume['education'])) ?></p>
        </div>

        <div class="section">
            <h2>💼 Experience</h2>
            <p><?= nl2br(htmlspecialchars($resume['experience'])) ?></p>
        </div>

        <div class="section">
            <h2>🛠️ Skills</h2>
            <p><?= nl2br(htmlspecialchars($resume['skills'])) ?></p>
        </div>

        <div class="section">
            <h2>📂 Projects</h2>
            <p><?= nl2br(htmlspecialchars($resume['projects'])) ?></p>
        </div>

        <div class="actions">
            <a href="dashboard.php">✏️ Edit Resume</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>
