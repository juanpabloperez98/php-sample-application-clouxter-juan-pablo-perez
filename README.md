# Item 2 - PHP Sample Application Containerization

This repository contains the **containerized version** of the PHP Sample Application using **Docker** and **Docker Compose**.  
The project has been extended to include:
- A PHP 7.4 + Apache container with Composer and required PHP extensions.  
- A MySQL database container with persistent volume.  
- Automatic installation of PHP dependencies via Composer.  
- Vendor Bootstrap assets copied into the container for proper styling.  
- A `Makefile` with helper commands (`restart-clean`, etc.).

---

## 📂 Contents
- `Dockerfile` → Defines the PHP 7.4 + Apache image and handles Composer + Bootstrap setup.  
- `docker-compose.yml` → Orchestrates the PHP application and MySQL database.  
- `.env.example` → Example environment variables file.  
- `.env` → Local environment variables (ignored in git).  
- `sql/` → Database initialization scripts (loaded automatically).  
- `web/` → Application public folder (DocumentRoot).  
- `Makefile` → Developer shortcuts for cleaning and restarting containers.

---

## 🚀 Requirements
Make sure the following are installed on your system:
- **Docker** >= 20.10  
- **Docker Compose** >= 1.29  
- **Make** (optional, for using the `Makefile` commands)

---

## ⚙️ Environment Variables
Before running the containers, simply copy the example environment file:

```bash
cp .env.example .env


▶️ Running the Application

1. Build and start containers

docker-compose up --build -d


This will:

Build the PHP 7.4 Apache container with Composer and Bootstrap.

Start the MySQL database container.

Run initialization scripts inside the database (sql/ folder).

2. Access the app

Open your browser at:

👉 http://localhost:8081

You should see the Twitter-style newcomer list styled with Bootstrap.

🛠 Development Workflow
Rebuild everything from scratch

We provide a Makefile shortcut to remove containers, images, volumes, and rebuild everything:

make restart-clean


This command is equivalent to:

docker-compose down -v && docker-compose up --build -d


View logs in real time

docker-compose logs -f app


📦 Container Details
PHP Application Container (php_app)

Based on php:7.4-apache.

Extensions: pdo, pdo_mysql, mysqli, zip.

Composer installed and runs composer install.

Apache DocumentRoot configured to /var/www/html/web.

Bootstrap copied from vendor/twbs/bootstrap into /web/css and /web/js.

Database Container (php_db)

Based on mysql:5.7.

Initializes schema and seed data from sql/ directory.

Persists data in the db_data Docker volume.


✅ Summary

This project demonstrates how to:

Containerize a legacy PHP 7.x application.

Use Docker Compose to orchestrate app + DB.

Integrate Composer and Bootstrap inside the container.

Provide a developer-friendly workflow with Makefile.