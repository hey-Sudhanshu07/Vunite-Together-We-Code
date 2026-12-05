<div align="center">

# Vunite — Together We Code

**A full-stack collaborative community coding forum built to help developers discuss technical topics, ask questions, and solve programming problems together.**

![NIELIT A Level](https://img.shields.io/badge/NIELIT-'A'_Level_Project-0ea5e9?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

[Live Demo](https://vunite.infinityfreeapp.com) • [Report Issue](https://github.com/sudhanshu-tripathi/Vunite-Together-We-Code/issues)

</div>

---

## Project Overview

| Attribute | Details |
| :--- | :--- |
| **Project Title** | Vunite (*Together We Code*) |
| **Developer** | Sudhanshu Tripathi |
| **Program** | NIELIT 'A' Level Project |
| **Tech Stack** | PHP, MySQL, JavaScript, HTML5, CSS3, Bootstrap |
| **Database Dump** | `forum_data.sql` |

---

## Project Case Study

### Brief
Built **Vunite** ("Together We Code"), a full-stack community forum web application using PHP, MySQL, JavaScript, HTML, CSS, and Bootstrap where developers can collaborate, discuss technical topics, and help each other.

### Problem
Moving a local XAMPP-based PHP/MySQL application to a live shared hosting environment introduced deployment roadblocks—including server configuration and database connection issues, missing partial files on upload, lingering `/Vunite/` subdirectory paths, and relative redirect paths (`header("Location: ...")`) inside `partials/` scripts causing `404 Not Found` errors after login, logout, and form submissions.

### Impact
Ensured reliable live access and seamless user flows across authentication, session handling, and form redirects, giving visitors a working live demo alongside the complete NIELIT 'A' Level project submission.

### Solution
Updated database credentials for live hosting, verified complete directory uploads (`partials/`), globally cleaned hardcoded `/Vunite/` paths, and standardized root-relative redirects (`/index.php...`) so post-action navigation lands cleanly without broken routes.

---

## Key Features

- **User Authentication:** Complete signup, login, session management, and secure logout workflows.
- **Developer Discussions:** Create threads, browse categories, and collaborate on coding queries.
- **Profile Management:** Users can view and update their profile details seamlessly.
- **Responsive Design:** Built with Bootstrap and custom CSS for smooth desktop and mobile browsing.

---

## Repository Structure

```text
Vunite-Together-We-Code/
├── index.php
├── login-register.php
├── change_profile.php
├── partials/
│   ├── _nav.php
│   ├── _handleLogin.php
│   ├── _handleSignup.php
│   ├── _handleProfileChange.php
│   └── logout.php
├── database/
│   └── forum_data.sql
└── assets/
    ├── css/
    ├── js/
    └── images/
