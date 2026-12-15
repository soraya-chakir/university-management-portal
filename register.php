
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel='stylesheet' href="css/main.css">
</head>
<body>
<?php 
include('header.php')
?>
<section class="register">
    <div class="steps">
        <h3>HOW TO APPLY</h3>
        <h4>1.Create your student account using a valid personal email address.</h4>
        <h4>2.Log in to access the university portal and available scholarship programs.</h4>
        <h4>3. Choose the scholarship track that matches your profile (Government, University, or AMCI).</h4>
        <h4>4.Fill out the application form accurately and verify all required details.</h4>
        <h4>5.Submit your application before the deadline and track your status online.</h4>
    </div>
    <div class="form">
        <h1>registre</h1>
        <form action="register_post.php" method="post">
            <div class="nom_prenom">
            <input type="text" name="first_name" id="first_name" placeholder="first_name">
            <input type="text" name="last_name" id="last_name" placeholder="last_name">
            </div>
            <div class="email_password">
            <input type="email" name="email" id="email" placeholder="email">
            <input type="password" name="password" id="password" placeholder="password">
            </div>
            <h6>birthday:</h6>
            <input type="date" name="date_of_birth" id="date_of_birth" placeholder="date_of_birth"><br><br>
            <input type="submit" name="submit" value="register">
        </form>
        <h3>or</h3><br>
        <a id="login" href="login.php">log in</a><br>
        <a id="login" href="accueil.php">retourner à l'accueil</a>
    </div>
</section>
</body>
</html>