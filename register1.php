<?php
include 'db_config.php'; // include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    // Hash password for security
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // SQL query
    $sql = "INSERT INTO users (name, email, pass) VALUES ('$name', '$email', '$hashed_pass')";

    if ($conn->query($sql) === TRUE) {
        // Success popup + redirect using JavaScript
        echo "<script>
                alert('Registration successful! ');
                window.location.href = 'login.html';
              </script>";
    } else {
        // Error popup
        echo "<script>
                alert('Error: " . addslashes($conn->error) . "');
                window.history.back();
              </script>";
    }

    $conn->close();
}
?>
