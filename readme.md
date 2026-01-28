# 📚 BooksMagazine

BooksMagazine is a simple demo web application built with **Laravel** and **Docker**.  
The project demonstrates how to run a full PHP application **entirely inside Docker**, without relying on system-installed PHP or MySQL.

The application allows users to view and add books through a clean and user-friendly interface.  
Sample data is included using Laravel seeders, so the project is usable immediately after setup.

---

## ✨ Features

- 📖 View a list of books
- ➕ Add new books via a simple UI
- 🧪 Pre-filled sample data (seeders)
- 🐳 Fully Dockerized setup
- 🔒 No interference with host PHP or MySQL
- 🎨 Clean Blade-based interface

---

## 🛠 Technologies Used

### Backend
- **Laravel** — modern PHP framework with MVC architecture  
- **PHP 8.2 (PHP-FPM)** — fast and reliable runtime  
- **MySQL 8** — relational database

### Frontend
- **Blade Templates** — Laravel’s native templating engine  
- **HTML5 & CSS3** — lightweight and framework-free UI

### Infrastructure
- **Docker** — isolated development environment  
- **Docker Compose** — multi-container orchestration  
- **Nginx** — web server  
- **Composer** — PHP dependency manager  

---

## 🐳 Docker Architecture

Nginx → PHP-FPM (Laravel) → MySQL  

Each service runs in its own container and communicates through Docker’s internal network.

- Host PHP untouched  
- Host MySQL untouched  
- Predictable and reproducible environment  

---

## 🎯 Project Purpose

This project is ideal for:
- Learning Laravel with Docker
- Understanding clean MVC structure
- Practicing Docker-based PHP development
- Avoiding system dependency conflicts

---

## 🔮 Possible Enhancements

- ✏️ Edit & delete books  
- 🔍 Search and filtering  
- 🔐 Authentication  
- 🌐 REST API  
- 🎨 Tailwind or Bootstrap UI  
- 🐘 phpMyAdmin container  

---

## 📌 Hashtags

#Laravel #PHP #Docker #DockerCompose #MySQL #Nginx #Blade  
#WebDevelopment #Backend #FullStack #OpenSource #LearningProject
