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
    <title>Document</title>
    <link rel="stylesheet" href="css/about.css">
</head>
<body>
    <section class="about">
        <h1>about our university:</h1>
        <p class="p-about">Welcome to the University of Morocco, a premier institution dedicated to academic excellence, cutting-edge research, and the holistic development of future leaders. Founded in 1975, our university has grown into a vibrant intellectual hub located in the heart of Morocco, bringing together a diverse community of students, educators, and researchers united by a passion for discovery and innovation.
At the University of Morocco, we believe that higher education should bridge the gap between theoretical knowledge and real-world application. Our comprehensive range of undergraduate, Master’s, and doctoral programs is designed to equip students with critical thinking skills, practical expertise, and the adaptability needed to thrive in a rapidly evolving global landscape. Guided by distinguished faculty members who are leaders in their respective fields, our students are encouraged to question, innovate, and push the boundaries of traditional learning.
Beyond the classroom, we foster an inclusive and dynamic campus environment that supports personal growth, cultural exchange, and community engagement. Through state-of-the-art laboratories, modern libraries, entrepreneurship incubators, and strong partnerships with leading industries and international institutions, we provide our graduates with the tools and global network necessary to make a meaningful impact both locally and globally.
Whether you are beginning your academic journey or advancing your expertise through postgraduate studies, the University of Morocco is committed to empowering you to achieve your highest ambitions and shape a better future.</p>
        <h1>our programmes:</h1>
        <table border="1">
            <tr><th>degree level</th><th>Available Programmes</th><th>Duration</th><th>Faculty</th></tr>
            <tr>
                <td rowspan="6">Bachelor</td>
                <td>Computer Science & Software Engineering</td>
                <td>3 Years</td>
                <td rowspan="3">Faculty of Sciences and Techniques (FST)</td>
            </tr>
            <tr>
                <td>Electrical Engineering</td>
                <td>3 Years</td>
            </tr>
            <tr>
                <td>Mechanical Engineering</td>
                <td>3 Years</td>
            </tr>
            <tr>
                <td>Economics & Business Management</td>
                <td>3 Years</td>
                <td rowspan="2">Faculty of Economics and Management</td>
            </tr>
            <tr>
            <td>Business Administration & Management</td>
            <td>3 Years</td>
            </tr>
            <tr>
                <td>Literature, Languages & Humanities</td>
                <td>3 Years</td>
                <td>Faculty of Letters and Human Sciences (FLSH)</td>
            </tr>
            <tr>
                <td rowspan="4">Master</td>
                <td>Big Data Analytics & Artificial Intelligence</td>
                <td>2 Years</td>
                <td rowspan="2">Faculty of Sciences and Techniques (FST)</td>
            </tr>
            <tr>
                <td>Industrial Automation & Embedded Systems</td>
                <td>2 Years</td>
            </tr>
            <tr>
                <td>Cyberspace Security & Cloud Computing</td>
                <td>2 Years</td>
                <td rowspan="2">National School of Applied Sciences (ENSA)</td>
            </tr>
            <tr>
                <td>Mechanical Engineering & Industrial Innovation</td>
                <td>2 Years</td>
            </tr>
            <tr>
                <td rowspan="4">Doctorat</td>
                <td>Artificial Intelligence, Big Data & Cybersecurity</td>
                <td>4 years</td>
                <td rowspan="3">Faculty of Sciences and Techniques (FST)</td>
            </tr>
            <tr>
                <td>Electrical Engineering, Renewable Energies & Smart Grids</td>
                <td>4 years</td>
            </tr>
            <tr>
                <td>Mechanical Engineering, Materials & Industrial Systems</td>
                <td>4 years</td>
            </tr>
            <tr>
                <td>Languages, Literature, Culture & Communication</td>
                <td>4 years</td>
                <td>Faculty of Letters and Human Sciences (FLSH)</td>
            </tr>
        </table>
    </section>
</body>
</html>