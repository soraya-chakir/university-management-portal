<?php
session_start();
include('db.php');
include('header.php')
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Université page</title>
    <link rel="stylesheet" href="css/accueil.css">
</head>
<body>
    <section class="campus">
        <h1>our campus</h1>
        <div class="our_campus">
        <div class="library">
            <h3>library</h3>
            <img src="images/library.png" alt="">
            </div>
            <div class="cafeteria">
            <h3>cafeteria</h3>
            <img src="images/cafeteria.png" alt="">
            </div>
            <div class="classes">
            <h3>classes</h3>
            <img src="images/amphi.jpg" alt="">
            </div>
            <div class="laboratory">
            <h3>laboratory</h3>
            <img src="images/laboratory.jpg" alt="">
            </div>
        </div>
    </section>
        <section class="school-actuality">
        <h1>Latest Updates</h1>
        <div class="actuality">
    <?php
    $requete="SELECT * FROM actuality ORDER BY id DESC ";
    $result=mysqli_query($conn,$requete);
    if($result && mysqli_num_rows($result)){
        while($row=mysqli_fetch_array($result)){
    ?>
    <div class="ajout_actuality">
        <div class="title">
        <?php echo htmlspecialchars($row['title']);?>
        </div>
        <div class="date_ajout">
        <?php echo htmlspecialchars($row['created_at']);?>
        </div>
        <div class="image">
        <a href=""><img src="images/<?php echo htmlspecialchars($row['image']);?>" alt=""></a>
        </div>
        <div class="description">
        <?php echo htmlspecialchars($row['description']);?>
        </div>
    </div>
    <?php }}  ?>
        
        </div>
    </section>
</body>
</html>