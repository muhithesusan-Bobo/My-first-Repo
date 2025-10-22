<?php
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, lastname, username, email, phone, password)
            VALUES ('$firstname', '$lastname', '$username', '$email', '$phone', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Account created successfully! Redirecting to login...'); 
              window.location='login.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>