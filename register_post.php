<?php
include('db.php');
if(isset($_POST['submit']) && !empty($_POST['first_name']) && !empty($_POST['last_name']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['date_of_birth'])){
    $first_name=mysqli_real_escape_string($conn,stripcslashes(strtolower($_POST['first_name'])));
    $last_name=mysqli_real_escape_string($conn, stripcslashes(strtolower($_POST['last_name'])));
    $email      = mysqli_real_escape_string($conn, stripcslashes($_POST['email']));
    $password=stripcslashes($_POST['password']);
    $date_of_birth = mysqli_real_escape_string($conn, stripcslashes($_POST['date_of_birth']));

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (first_name, last_name, email, password, date_of_birth) 
            VALUES ('$first_name', '$last_name', '$email', '$hashed_password', '$date_of_birth')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php?success=1");
        exit();
    } else {
        echo "registration error " . mysqli_error($conn);
    }


}


?>