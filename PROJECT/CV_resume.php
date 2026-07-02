<!DOCTYPE html>
<html>
<head>
    <title>CV Resume</title>
</head>
<body>
    <h2>CV Resume Form</h2>
    <form action="cv_resume.php" method="POST">
        <h3>Personal Details</h3>
        Name: <input type="text" name="name" required><br>
        Address: <textarea name="address" required></textarea><br>
        Email: <input type="email" name="email" required><br>
        Phone: <input type="text" name="phone" required><br>

        <h3>Skills</h3>
        <textarea name="skills" placeholder="List your skills" required></textarea><br>

        <h3>Work Experience</h3>
        <textarea name="experience" placeholder="Describe your work experience" required></textarea><br>

        <h3>Education</h3>
        <textarea name="education" placeholder="List your education details" required></textarea><br>

        <button type="submit">Save CV</button>
    </form>
</body>
</html>

<?php
session_start();  // Start the session

// Database Connection
$conn = new mysqli("localhost", "root", "", "resume_builder");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    die("Error: User not logged in.");
}

$username = $_SESSION['username']; 

// Validate and fetch form inputs
$name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : "";
$address = isset($_POST['address']) ? $conn->real_escape_string($_POST['address']) : "";
$email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : "";
$phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : "";
$skills = isset($_POST['skills']) ? $conn->real_escape_string($_POST['skills']) : "";
$experience = isset($_POST['experience']) ? $conn->real_escape_string($_POST['experience']) : "";
$education = isset($_POST['education']) ? $conn->real_escape_string($_POST['education']) : "";

// Check if required fields are provided
if (empty($name) || empty($email) || empty($phone)) {
    die("Error: Required fields are missing.");
}

// Use prepared statements to avoid SQL injection
$stmt = $conn->prepare("INSERT INTO cv_resume (username, name, address, email, phone, skills, experience, education) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $username, $name, $address, $email, $phone, $skills, $experience, $education);

if ($stmt->execute()) {
    echo "Resume saved successfully! <a href='generate_cv_pdf.php?id=" . $conn->insert_id . "'>Download PDF</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>