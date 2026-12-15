<?php
session_start();
include('db.php');
include('header.php')
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - University Portal</title>
    <link rel="stylesheet" href="css/main.css?v=6">
</head>
<body>

<section class="register">
    <div class="steps">
        <h3>STUDENT PORTAL ACCESS</h3>
        <h4>1. Enter the email address you used during registration.</h4>
        <h4>2. Type your account password carefully.</h4>
        <h4>3. Access your dashboard to view available scholarships (Government, University, AMCI).</h4>
        <h4>4. Complete your application file and upload required documents.</h4>
        <h4>5. Track your application status and university announcements.</h4>
    </div>

    <div class="form">
        <h1>Log In</h1>
        <form action="login_post.php" method="post">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <input type="submit" name="login" value="Log in">
        </form>

        <h3>or</h3>
        <a class="btn-link" href="register.php">Create an account (Register)</a><br>
        <a class="btn-link" href="accueil.php">Retourner à l'accueil</a>
    </div>
</section>

</body>
</html>