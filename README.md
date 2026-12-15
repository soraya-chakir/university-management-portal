# University & Scholarships Management Portal

A full-stack web application designed to manage university information, academic faculties, and student scholarship programs (including government, university president, and AMCI scholarships).

## Features

- **University & Faculties Overview:** Detailed presentation of academic departments, programs, and institutional information.
- **Scholarship Management:** Dedicated sections and application workflows for various student scholarship tracks (Moroccan Government, University President, and AMCI scholarships).
- **User Authentication:** Secure student registration (`register.php`) and login (`login.php`) system.
- **Contact & Support:** Integrated contact interface (`contact.php`) for student inquiries and assistance.
- **Database Integration:** Dynamic data storage and retrieval powered by MySQL (`scholarship_db.sql`).

## Tech Stack

- **Frontend:** HTML5, CSS3
- **Backend:** PHP
- **Database:** MySQL
- **Local Server Environment:** XAMPP (Apache & MySQL)

## Project Structure

```text
university-management-portal/
├── css/                  # Stylesheets (accueil.css, main.css, etc.)
├── images/               # Visual assets and icons
├── about.php             # About the university & platform
├── accueil.php           # Home page
├── amci.php              # AMCI scholarship details
├── contact.php           # Contact form page
├── db.php                # Database connection configuration
├── government-sch.php    # Moroccan government scholarships page
├── header.php            # Reusable navigation header component
├── login.php             # User login page
├── login_post.php        # Login form processing script
├── presedent-sch.php     # University president scholarships page
├── register.php          # User registration page
├── register_post.php     # Registration form processing script
├── scholarships.php      # Main scholarships overview page
├── schools.php           # University faculties and schools directory
├── traitement.php        # Form and data processing script
└── scholarship_db.sql    # MySQL database schema and initial data
