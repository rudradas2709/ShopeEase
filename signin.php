<?php
session_start();
include 'db.php'; // database connection

if (isset($_POST['login'])) {
    $name   = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);

    // ==== Special case for admin ====
    if ($name === "admin" && $mobile === "admin@123") {
        $_SESSION['admin'] = $name;
        echo "<script>alert('Admin login successful!'); window.location.href='admin_home.php';</script>";
        exit();
    }

    // ==== Normal user ====
    $sql = "SELECT * FROM users WHERE name='$name' AND mobile='$mobile' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Set session
        $_SESSION['user'] = $user['name'];

        echo "<script>alert('Login successful!'); window.location.href='user_home.php';</script>";
    } else {
        echo "<script>alert('Invalid name or mobile number. Please try again!'); window.history.back();</script>";
    }
}
?>
