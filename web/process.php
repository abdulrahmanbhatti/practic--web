<?php
// Database connection details
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "university_db";

// Connection banana
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check karna
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Jab form submit ho
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];

    // SQL Query data insert karne ke liye
    $sql = "INSERT INTO users (username, email) VALUES ('$user', '$email')";

    if (mysqli_query($conn, $sql)) {
        echo "<h1>Success!</h1>";
        echo "<p>Data SQL Database mein save ho gaya hai.</p>";
        echo "<a href='index.html'>Wapas jayein</a>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>