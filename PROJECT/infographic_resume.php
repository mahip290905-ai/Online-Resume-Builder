<!DOCTYPE html>
<html>
<head>
    <title>Infographic Resume</title>
    <style>
        .infographic-section {
            background-color: #f2f2f2;
            padding: 15px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h2>Infographic Resume Form</h2>
    <form action="infographic_resume.php" method="POST">
        <h3>Personal Information</h3>
        Name: <input type="text" name="name" value=" " required><br>
        Job Title: <input type="text" name="job_title" required><br>

        <h3>Skills (Enter Skill Levels)</h3>
        Skill :<input type="text" name="skill" value=" "> <br>
        
        <h3>Experience Timeline</h3>
        Year: <input type="text" name="year_1"> Position: <input type="text" name="position_1"><br>

        <button type="submit">Save Infographic Resume</button>
    </form>
</body>
</html>

<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'resume_builder');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Ensure session variable exists
if (!isset($_SESSION['uid'])) {
    die('Error: User not logged in.');
}
$uid = $_SESSION['uid'];

// Validate POST data
$name = isset($_POST['name']) ? $_POST['name'] : '';
$job_title = isset($_POST['job_title']) ? $_POST['job_title'] : '';
$skill = isset($_POST['skill']) ? $_POST['skill'] : '';
$experience = isset($_POST['experience']) ? $_POST['experience'] : '';
$education = isset($_POST['education']) ? $_POST['education'] : '';

// Prevent SQL injection
$name = $conn->real_escape_string($name);
$job_title = $conn->real_escape_string($job_title);
$skill = $conn->real_escape_string($skill);
$experience = $conn->real_escape_string($experience);
$education = $conn->real_escape_string($education);

// Correct SQL Query
$sql = "INSERT INTO infographic_resume (uid, name, job_title, skill, experience, education) 
        VALUES ('$uid', '$name', '$job_title', '$skill', '$experience', '$education')";

if ($conn->query($sql) === TRUE) {
    echo "Resume saved successfully. <a href='generate_infographic_pdf.php?id=" . $conn->insert_id . "'>Download PDF</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>