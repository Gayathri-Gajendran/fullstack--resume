<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];
    $projects = $_POST['projects'];

    // Check if resume already exists
    $check = mysqli_query($conn, "SELECT * FROM resume_data WHERE user_id=$user_id");
    if (mysqli_num_rows($check) > 0) {
        // Update existing
        $sql = "UPDATE resume_data SET 
            phone='$phone', address='$address', education='$education', 
            experience='$experience', skills='$skills', projects='$projects'
            WHERE user_id=$user_id";
    } else {
        // Insert new
        $sql = "INSERT INTO resume_data (user_id, phone, address, education, experience, skills, projects)
                VALUES ($user_id, '$phone', '$address', '$education', '$experience', '$skills', '$projects')";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: resume.php");
        exit;
    } else {
        $error = "Something went wrong!";
    }
}

// Fetch old data if available
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM resume_data WHERE user_id=$user_id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resume Dashboard</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <div class="form-box">
    <h2>Enter Your Resume Details</h2>
  <form method="post" class="resume-form">
    <label for="phone"> Phone Number</label>
    <input type="text" name="phone" id="phone" placeholder="Phone" required value="<?= $data['phone'] ?? '' ?>"><br>

    <label for="address"> Address</label>
    <textarea name="address" id="address" placeholder="Address" required><?= $data['address'] ?? '' ?></textarea><br>

    <label for="education"> Education</label>
    <textarea name="education" id="education" placeholder="Education Details" required><?= $data['education'] ?? '' ?></textarea><br>

    <label for="experience"> Experience</label>
    <textarea name="experience" id="experience" placeholder="Experience Details"><?= $data['experience'] ?? '' ?></textarea><br>

    <label for="skills">Skills</label>
    <textarea name="skills" id="skills" placeholder="Skills" required><?= $data['skills'] ?? '' ?></textarea><br>

    <label for="projects"> Projects</label>
    <textarea name="projects" id="projects" placeholder="Projects"><?= $data['projects'] ?? '' ?></textarea><br>

    <button type="submit">Save & Preview</button>
</form>

</div>
    <?php if (isset($error)) echo "<p>$error</p>"; ?>
    <br><a href="logout.php">Logout</a>
</body>
</html>
