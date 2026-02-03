<?php
include 'db.php'; // database connection

if (isset($_POST['register'])) {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $dob    = trim($_POST['dob']);

    // Insert data
    $sql = "INSERT INTO users (name, email, mobile, dob) 
            VALUES ('$name', '$email', '$mobile', '$dob')";

    if (mysqli_query($conn, $sql)) {
        // Signup success → reload same page with signin popup open
        echo "<script>
                alert('Signup successful! Please login now.');
                window.location.href='index.php?signin=1';
              </script>";
    } else {
        echo "<script>
                alert('Error: Could not register. Please try again.');
                window.history.back();
              </script>";
    }
}
?>
