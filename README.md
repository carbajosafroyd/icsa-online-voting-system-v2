<!-- Improved compatibility of back to top link: See: https://github.com/othneildrew/Best-README-Template/pull/73 -->
<a id="readme-top"></a>

<!-- PROJECT SHIELDS -->
[![Contributors][contributors-shield]](#team)
[![Forks][forks-shield]](https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db/network/members)
[![Stargazers][stars-shield]](https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db/stargazers)
[![Issues][issues-shield]](https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db/issues)

<!-- PROJECT LOGO -->
<br />
<div align="center">
  <a href="https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db">
    <img src="public/images/icsalogo.png" alt="Logo" width="120" height="120">
  </a>

  <h3 align="center">ICSA Online Voting System</h3>

  <p align="center">
    A secure and dynamic online voting platform for the Institute of Computing Student Association (ICSA) at Davao del Norte State College.
    <br />
    <a href="https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db"><strong>Explore the repository »</strong></a>
    <br />
    <br />
    <a href="#usage">View Login Details</a>
    ·
    <a href="https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db/issues">Report Bug</a>
    ·
    <a href="https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db/issues">Request Feature</a>
  </p>
</div>

<!-- TABLE OF CONTENTS -->
<details>
  <summary>Table of Contents</summary>
  <ol>
    <li>
      <a href="#about-the-project">About The Project</a>
      <ul>
        <li><a href="#features">Features</a></li>
        <li><a href="#built-with">Built With</a></li>
      </ul>
    </li>
    <li>
      <a href="#getting-started">Getting Started</a>
      <ul>
        <li><a href="#prerequisites">Prerequisites</a></li>
        <li><a href="#installation">Installation</a></li>
      </ul>
    </li>
    <li><a href="#usage">Usage & Default Credentials</a></li>
    <li><a href="#troubleshooting">Common Issues & Troubleshooting</a></li>
    <li><a href="#project-structure">Project Structure</a></li>
    <li><a href="#team">Team</a></li>
  </ol>
</details>

<!-- ABOUT THE PROJECT -->
## About The Project

[![Product Name Screen Shot][product-screenshot]](https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db)

The ICSA Online Voting System is a comprehensive web application designed to facilitate secure, transparent, and efficient elections for the Institute of Computing Student Association. Built with a modern technology stack, it provides a seamless experience for administrators managing the elections, candidates presenting their platforms, and students casting their votes.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### ✨ Features

* **Three User Roles:**
  * **Admin:** Manage elections, positions, candidates, and voters. Full control over the election lifecycle.
  * **Voter:** Securely register, cast votes, and view live results.
  * **Candidate:** View personal profile, platform, and monitor election progress.
* **Security & Integrity:**
  * Strict "one vote per student per election" policy.
  * Secure password encryption and robust authentication.
* **Real-time Analytics:**
  * Live vote counting and instant result updates.
  * Dynamic charts and visual data representation using Chart.js.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Built With

This project leverages modern web development frameworks and libraries to ensure high performance and maintainability:

* [![Laravel][Laravel.com]][Laravel-url]
* [![Vue][Vue.js]][Vue-url]
* [![Tailwind][Tailwind.com]][Tailwind-url]
* [![Inertia][Inertia.js]][Inertia-url]
* [![MySQL][MySQL.com]][MySQL-url]
* [![TypeScript][TypeScript.com]][TypeScript-url]

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- GETTING STARTED -->
## Getting Started

To get a local copy of the project up and running, follow these simple steps.

### Prerequisites

Ensure you have the following installed on your local machine:
* **XAMPP 8.2+** (with PHP & MySQL)
* **Node.js 18+**
* **Composer 2+**

### Installation

1. **Clone the repository**
   Navigate to your `htdocs` directory and clone the project:
   ```sh
   cd C:\xampp\htdocs
   git clone https://github.com/carbajosafroyd/icsa-online-voting-system-optimized-db.git
   cd icsa-online-voting-system-optimized-db
   ```

2. **Install PHP and Node dependencies**
   ```sh
   composer install
   npm install
   ```

3. **Set up the environment variables**
   ```sh
   copy .env.example .env
   php artisan key:generate
   ```

4. **Configure Database Credentials**
   Open the `.env` file and update the database and mail settings:
   ```env
   DB_DATABASE=icsa_ovs_db
   DB_USERNAME=root
   DB_PASSWORD=

   MAIL_HOST=smtp.gmail.com
   MAIL_USERNAME=your-email@gmail.com
   MAIL_PASSWORD=your-app-password
   ```

5. **Initialize the Database**
   Create a database named `icsa_ovs_db` in phpMyAdmin, then run the migrations and seeders:
   ```sh
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

6. **Build assets and start the servers**
   First, build the frontend assets:
   ```sh
   npm run build
   ```
   Then, open **two terminals** to run the local development servers simultaneously:
   
   **Terminal 1 (Laravel Backend):**
   ```sh
   php artisan serve
   ```
   
   **Terminal 2 (Vite Frontend):**
   ```sh
   npm run dev
   ```

7. **Access the application**
   Open your browser and navigate to: `http://localhost:8000`

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- USAGE EXAMPLES -->
## Usage

Once the application is running, you can access the system using the following default credentials.

**Admin Account:**
* **Email:** `admin@dnsc.edu.ph`
* **Password:** `password`

**Preloaded Candidate Account:**
* **Email:** `demeterio.ethanmar@dnscedu.onmicrosoft.com`
* **Password:** `password`

**Preloaded Voter Account:**
* **Email:** `carbajosa.froyd@dnscedu.onmicrosoft.com`
* **Password:** `password`

*(Note: The database seeders provide multiple pre-registered accounts for testing. All preloaded accounts share the default password `password`. Other approved students can register via the `/register` route.)*

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- TROUBLESHOOTING -->
## 🐛 Common Issues & Troubleshooting

If you encounter any issues during setup or execution, refer to the solutions below:

* **"Vite manifest not found":** Run `npm run build` to generate the required assets.
* **"Access denied for database":** Double-check your database credentials in the `.env` file and ensure MySQL is actively running in XAMPP.
* **"Images not loading":** Ensure you have linked the storage directory by running `php artisan storage:link`.
* **"Port 8000 is already in use":** Start the Laravel server on a different port using `php artisan serve --port=8080`.
* **White screen on load:** Check your browser's developer console (F12) for errors, and ensure both `php artisan serve` and `npm run dev` are running concurrently.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- PROJECT STRUCTURE -->
## 📁 Project Structure

A brief overview of the project's architecture:

```text
app/
├── Http/Controllers/    # Backend logic and API endpoints
├── Models/              # Database models and relationships
├── Mail/                # Email templates and dispatchers

resources/
├── js/
│   ├── pages/           # Vue 3 pages (admin, voter, candidate views)
│   ├── components/      # Reusable UI components
│   └── layouts/         # Shared page layouts
├── views/               # Laravel Blade templates (e.g., app.blade.php)
└── css/                 # Global styling and Tailwind directives

database/
├── migrations/          # Database schema definitions
└── seeders/             # Sample data population scripts
```

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- TEAM -->
## 👥 Team

**ICSA OVS Team** - *Final Project - Institute of Computing, DNSC*

* **FROYD D. CARBAJOSA**
* **ETHAN MAR D. DEMETERIO**
* **JHON KYLE L. COLLADOS**
* **ED BERNARD A. LUZON**
* **ALFREDO A. SOCO**

  
 

<p align="right">(<a href="#readme-top">back to top</a>)</p>

<!-- MARKDOWN LINKS & IMAGES -->
<!-- https://www.markdownguide.org/basic-syntax/#reference-style-links -->
[contributors-shield]: https://img.shields.io/github/contributors/carbajosafroyd/icsa-online-voting-system-optimized-db.svg?style=for-the-badge&v=1
[forks-shield]: https://img.shields.io/github/forks/carbajosafroyd/icsa-online-voting-system-optimized-db.svg?style=for-the-badge&v=1
[stars-shield]: https://img.shields.io/github/stars/carbajosafroyd/icsa-online-voting-system-optimized-db.svg?style=for-the-badge&v=1
[issues-shield]: https://img.shields.io/github/issues/carbajosafroyd/icsa-online-voting-system-optimized-db.svg?style=for-the-badge&v=1

[Laravel.com]: https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white
[Laravel-url]: https://laravel.com
[Vue.js]: https://img.shields.io/badge/Vue.js-35495E?style=for-the-badge&logo=vuedotjs&logoColor=4FC08D
[Vue-url]: https://vuejs.org/
[Tailwind.com]: https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white
[Tailwind-url]: https://tailwindcss.com
[Inertia.js]: https://img.shields.io/badge/Inertia.js-9553E9?style=for-the-badge&logo=inertia&logoColor=white
[Inertia-url]: https://inertiajs.com
[MySQL.com]: https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white
[MySQL-url]: https://www.mysql.com/
[TypeScript.com]: https://img.shields.io/badge/TypeScript-007ACC?style=for-the-badge&logo=typescript&logoColor=white
[TypeScript-url]: https://www.typescriptlang.org/
[product-screenshot]: public/images/landingpage.png
