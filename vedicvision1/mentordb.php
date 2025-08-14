<?php
// Database connection
$servername = "localhost";
$username = "root"; // change to your DB username
$password = "";     // change to your DB password
$dbname = "campusfit"; // change to your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form only if POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $areas_of_expertise = $_POST['areas_of_expertise'] ?? '';
    $experience_certifications = $_POST['experience_certifications'] ?? '';

    // Password validations
    if (strlen($password) < 8) {
        die("Password must be at least 8 characters.");
    }
    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Hash password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO mentors (full_name, email, password, confirm_password, areas_of_expertise, experience_certifications) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssssss", 
        $full_name, 
        $email, 
        $hashed_password, 
        $hashed_password, // storing hash in confirm_password field too (matches table design)
        $areas_of_expertise, 
        $experience_certifications
    );

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        if ($conn->errno === 1062) { // Duplicate email error
            echo "Error: Email already exists.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
}

$conn->close();
?>

