<?php
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculties & Schools</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #ffffff;
            color: #111111;
            margin: 0;
        }
        .domaine-block {
            margin-bottom: 45px;
            padding: 40px 20px;
        }
        .domaine-title {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 20px 0;
            color: #111111;
        }
        .faculty-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .faculty-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f3f3f3;
            padding: 16px 22px;
            color: #141414;
            font-weight: 600;
            font-size: 15px;
            transition: background-color 0.2s ease;
        }
        .faculty-item:hover {
            background-color: #e7e7e7;
        }
        .arrow-icon {
            color: #9a9a9a;
            font-size: 18px;
            line-height: 1;
        }
    </style>
</head>
<body>

<div class="container">
    <section class="domaine-block">
        <h2 class="domaine-title">Sciences, Ingénierie &amp; Technologie</h2>
        <div class="faculty-list">
            <div class="faculty-item">
                <span>Faculté des Sciences et Techniques de Béni Mellal (FSTBM)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>Faculté des Sciences et Techniques de Khénifra (FSTK)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Nationale des Sciences Appliquées de Béni Mellal (ENSABM)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Supérieure de Technologie de Béni Mellal (ESTBM)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Supérieure de Technologie de Fkih Ben Salah (ESTFBS)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Supérieure de Technologie d'Azilal (ESTA)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Supérieure de Technologie de Khénifra (ESTK)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
        </div>
    </section>

    <section class="domaine-block">
        <h2 class="domaine-title">Économie, Gestion &amp; Sciences Humaines</h2>
        <div class="faculty-list">
            <div class="faculty-item">
                <span>École Nationale de Commerce et de Gestion de Béni Mellal (ENCG)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>Faculté des Lettres et des Sciences Humaines de Béni Mellal (FLSH)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>Faculté Polydisciplinaire de Béni Mellal (FPBM)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>Faculté Polydisciplinaire de Khouribga (FPK)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
            <div class="faculty-item">
                <span>École Supérieure d'Éducation et de Formation de Béni Mellal (ESEF)</span>
                <span class="arrow-icon">&#8599;</span>
            </div>
        </div>
    </section>
</div>
</body>
</html>