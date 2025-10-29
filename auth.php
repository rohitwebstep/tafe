<?php

if (isset($_SESSION['email']) && isset($_SESSION['name'])) {
    $email = $_SESSION['email'];
    $name = $_SESSION['name'];

    $email = mysqli_real_escape_string($con, $email);
    $name = mysqli_real_escape_string($con, $name);

    $query = "SELECT * FROM `admin` WHERE `email`='$email' AND `name`='$name'";
    $result = mysqli_query($con, $query);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
        } else {
            header('Location: login.php');
            exit();
        }
    } else {
        header('Location: login.php');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
?>
