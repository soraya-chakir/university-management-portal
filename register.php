<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel='stylesheet' href="css/main.css">
</head>
<body>
<section class="register">
    <div class="steps">
        <h3>HOW TO APPLY</h3>
        <h4>1.</h4>
        <h4>2.</h4>
        <h4>3.</h4>
        <h4>4.</h4>
        <h4>5.</h4>
    </div>
    <div class="form">
        <h1>registre</h1>
        <form action="register_post.php" method="post">
            <input type="text" name="first_name" id="first_name" placeholder="first_name"><br><br>
            <input type="text" name="last_name" id="last_name" placeholder="last_name"><br><br>
            <input type="email" name="email" id="email" placeholder="email"><br><br>
            <input type="password" name="password" id="password" placeholder="password">
            <h6>birthday:</h6>
            <input type="date" name="date_of_birth" id="date_of_birth" placeholder="date_of_birth"><br><br>
            <input type="submit" name="submit" value="register">
        </form>
        <h3>or</h3><br>
        <a id="login" href="login.php">log in</a><br><br><br>
        <a id="login" href="accueil.php">retourner à l'accueil</a>
    </div>
</section>
</body>
</html>