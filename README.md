# Secret Santa Game - PHP OOP Solution

## Overview

This project is a PHP Object-Oriented Programming (OOP) based solution for the Secret Santa coding challenge.

The application reads employee data from a CSV file, generates Secret Santa assignments based on specific business rules, and produces an output CSV file containing the generated assignments.

The solution is designed using clean architecture principles, modular design, proper separation of concerns, and follows coding best practices.

---

# Features

- Object-Oriented Design (OOP)
- Modular and Maintainable Code
- CSV File Processing
- Previous Year Assignment Validation
- Randomized Secret Santa Assignment
- Exception Handling
- PHPUnit Test Support
- PSR-4 Autoloading using Composer
- XAMPP Compatible

---

# Business Rules

The application follows the below rules:

1. An employee cannot select themselves.
2. An employee cannot get the same secret child as previous year.
3. Every employee gets exactly one secret child.
4. Every secret child is assigned only once.

---

# Technologies Used

| Technology | Purpose |
|-----------|----------|
| PHP | Backend Programming |
| Composer | Dependency Management |
| PHPUnit | Unit Testing |
| CSV | Data Storage |
| XAMPP | Local Development Environment |

---

# Project Structure

```text
secret-santa/
│
├── src/
│   ├── Entity/
│   │   └── Employee.php
│   │
│   ├── Service/
│   │   ├── CsvReader.php
│   │   ├── CsvWriter.php
│   │   └── SecretSantaAssigner.php
│   │
│   └── Exception/
│
├── tests/
│   └── SecretSantaAssignerTest.php
│
├── input/
│   ├── employees.csv
│   └── previous_assignments.csv
│
├── output/
│   └── secret_santa_result.csv
│
├── vendor/
├── composer.json
├── index.php
└── README.md