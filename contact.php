<?php
include("db.php");
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/contact.css">
</head>
<body>
    <section class="contact">
        <h1>Contact Us:</h1>
        <div class="all_about_contact">
            <div class="infos_contact">
                <p><strong>Address</strong>Campus Universitaire, Morocco</p>
                <p><strong>Email:</strong>contact@university-morocco.ma</p>
                <p><strong>tel:</strong>+212 5 00 00 00 00</p>
                <p><strong>Hours:</strong>Mon – Fri, 08:30 – 16:30</p>
            </div><br><br>
            <form class="contact-form" action="" method="post">
                <p><strong>Have a question about admissions, programs, or scholarships? Send us a message.</strong></p>
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Your full name" required><br>

                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required><br>

                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="Admission / Scholarship / General" required><br>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea><br>

                <button type="submit" name="send">Send Message</button>
            </form>
        </div>
    </section>

</body>
</html>