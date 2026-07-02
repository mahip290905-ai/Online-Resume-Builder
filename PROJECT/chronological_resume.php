<!DOCTYPE html>
<html>
<head>
    <title>Chronological Resume</title>
</head>
<body>
    <h2>Chronological Resume Form</h2>
    <form action="chronological_resume.php" method="POST">
        <h3>Personal Information</h3>
        Name: <input type="text" name="name" required><br>
        Email: <input type="email" name="email" required><br>
        Phone: <input type="text" name="phone" required><br>

        <h3>Work Experience</h3>
        Company: <input type="text" name="company" required><br>
        Job Title: <input type="text" name="job_title" required><br>
        Start Date: <input type="date" name="start_date" required><br>
        End Date: <input type="date" name="end_date"><br>
        Responsibilities: <textarea name="responsibilities" required></textarea><br>

        <h3>Education</h3>
        Institution: <input type="text" name="institution" required><br>
        Degree: <input type="text" name="degree" required><br>
        Field of Study: <input type="text" name="field_of_study"><br>
        Start Date: <input type="date" name="edu_start_date" required><br>
        End Date: <input type="date" name="edu_end_date"><br>

        <button type="submit">Save Resume</button>
    </form>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "resume_builder");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO resume (uid, name, email, phone, company, job_title, start_date, end_date, responsibilities, institution, degree, field_of_study, edu_start_date, edu_end_date) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $uid = 'example_user'; // Assume logged-in user

    $stmt->bind_param("ssssssssssssss", 
        $uid, $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['company'], $_POST['job_title'],
        $_POST['start_date'], $_POST['end_date'], $_POST['responsibilities'], $_POST['institution'], 
        $_POST['degree'], $_POST['field_of_study'], $_POST['edu_start_date'], $_POST['edu_end_date']
    );

    if ($stmt->execute()) {
        echo "Resume saved successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>