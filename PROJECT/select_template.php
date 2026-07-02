<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Resume Template</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        .template {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 10px;
        }
        .template img {
            width: 80%;
            max-width: 300px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }
        .template img:hover {
            transform: scale(1.05);
        }
        .template button {
            margin-top: 10px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .template button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Select a Resume Template</h2>
        <form action="select_template.php" method="POST">
            <div class="template">
                <img src="chronological_resume.png" alt="Chronological Resume">
                <button type="submit" name="template" value="chronological">Select Chronological Resume</button>
            </div>
            <div class="template">
                <img src="cv_resume.png" alt="CV Resume">
                <button type="submit" name="template" value="cv">Select CV Resume</button>
            </div>
            <div class="template">
                <img src="infographic_resume.png" alt="Infographic Resume">
                <button type="submit" name="template" value="infographic">Select Infographic Resume</button>
            </div>
        </form>
    </div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_template = $_POST['template'];

    switch ($selected_template) {
        case 'chronological':
            header("Location: chronological_resume.php");
            break;
        case 'cv':
            header("Location: cv_resume.php");
            break;
        case 'infographic':
            header("Location: infographic_resume.php");
            break;
        default:
            echo "<p style='color:red;'>Invalid selection</p>";
            break;
    }
    exit;
}
?>
</body>
</html>