# Contact Manager

A web-based contact management application built with **PHP and Symfony**. It allows users to organize contacts, manage groups, search records, and export contact data to CSV.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-7.4-black?logo=symfony)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)
![Doctrine](https://img.shields.io/badge/ORM-Doctrine-orange)
![Status](https://img.shields.io/badge/Status-Development-blue)

## Overview

Contact Manager is a CRUD-based web application developed to practice modern PHP development using the Symfony framework.

The application provides a centralized interface for managing personal and professional contacts, organizing them into groups, and exporting contact information.

## Features

- **Contact Management:** Create, view, edit, and delete contacts.
- **Search:** Find contacts by name.
- **Group Management:** Create and manage contact groups.
- **Contact Organization:** Organize contacts into groups.
- **CSV Export:** Export contact information into CSV files.
- **Data Validation:** Validate submitted information.
- **Database Management:** Persist application data using Doctrine ORM and MySQL.
- **User Interface:** Responsive interface built with Twig and CSS.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend programming |
| Symfony 7.4 | PHP web framework |
| MySQL | Relational database |
| Doctrine ORM | Database interaction |
| Twig | Template engine |
| Symfony Forms | Form handling |
| HTML5 | Page structure |
| CSS3 | Interface styling |
| Git & GitHub | Version control |

## Project Structure

```text
contact_manager/
│
├── assets/
├── config/
├── migrations/
├── public/
│   └── index.php
│
├── src/
│   ├── Controller/
│   ├── Entity/
│   ├── Form/
│   └── Repository/
│
├── templates/
│   ├── base.html.twig
│   ├── contact/
│   └── contact_group/
│
├── .env
├── .gitignore
├── composer.json
├── composer.lock
└── README.md
```

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/ouzerdaabdelhaq/symfony-contact-manager.git
```

### 2. Navigate to the project directory

```bash
cd symfony-contact-manager
```

### 3. Install dependencies

```bash
composer install
```

### 4. Configure the database

Create a MySQL database named `contact_manager`.

Configure your database connection in `.env.local`:

```dotenv
DATABASE_URL="mysql://YOUR_USER:YOUR_PASSWORD@127.0.0.1:3306/contact_manager?serverVersion=YOUR_MYSQL_VERSION&charset=utf8mb4"
```

Replace the example credentials and MySQL version with your local configuration.

### 5. Run database migrations

```bash
php bin/console doctrine:migrations:migrate
```

### 6. Start the Symfony development server

```bash
symfony server:start
```

Alternatively, use:

```bash
php -S 127.0.0.1:8000 -t public
```

Open the application:

http://127.0.0.1:8000

## Screenshots

Screenshots of the application will be added here.

### Contacts Dashboard

![Contacts Dashboard](docs/screenshots/contacts-dashboard.png)

### Contact Management

![Contact Management](docs/screenshots/contact-management.png)

### Groups Management

![Groups Management](docs/screenshots/groups-management.png)

## Learning Objectives

This project helped me practice:

- Building web applications with Symfony.
- Implementing CRUD operations.
- Working with Doctrine ORM and MySQL.
- Handling forms and server-side validation.
- Organizing application logic using MVC architecture.
- Managing source code with Git and GitHub.
- Implementing search and CSV data export.

## Future Improvements

- User authentication and authorization.
- Improved contact filtering and sorting.
- Automated application tests.
- Additional export formats.
- Enhanced interface and user experience.

## Author

**Abdelhaq Ouzerda**

Software Engineering Graduate | AI & Data Science Enthusiast

- GitHub: [@ouzerdaabdelhaq](https://github.com/ouzerdaabdelhaq)
- LinkedIn: www.linkedin.com/in/abdelhaq-ouzerda

---

⭐ If you find this project interesting, feel free to explore the source code and follow its development.