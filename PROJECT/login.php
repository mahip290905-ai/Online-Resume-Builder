<!DOCTYPE html>
<html>
<head>
	<title>Login screen </title>
</head>
<body>
	<h2>Login</h2>
	<form action="login.php" method="POST">
	Username:<input type="text" name="uid" value=" " required><br>
	Password:<input type="password" name="password" required><br>
	<button type ="submit" name="submit">Login</button>
</form>
</body>
</html>

<?php
$conn=new mysqli('localhost','root','','resume_builder');
if($conn->connect_error){
	die("Connection failed:".$conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
        echo "Login successful. <a href='dashboard.php'>Go to Dashboard</a>";
    } else {
        echo "Invalid credentials.";
    }

    $stmt->close();
}

// Handle Logout
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['logout'])) {
    echo "You have been logged out.";
}
?>


<!-- Logout Button -->
<form method="post">
    <button type="submit" name="logout">Logout</button>
</form>