# College Event Registration System

A web-based College Event Registration System that allows students to register for different college events. This project also focuses on using **Docker and Docker Compose** to containerize the web application and MySQL database.

## 🚀 Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Apache
- Docker
- Docker Compose

## ✨ Features

- Student event registration form.
- Collects student details and event information.
- Stores registration data in a MySQL database.
- Automatically creates the registration table if it doesn't exist.
- Displays registration confirmation with a unique registration ID.
- Persistent database storage using Docker volumes.

## 🐳 Docker Implementation

Docker is used to containerize the application and database.

- **Web Service:** PHP 8.3 with Apache.
- **Database Service:** MySQL 8.0.
- **Docker Compose:** Manages both services.
- **Container Networking:** Enables communication between PHP and MySQL containers.
- **Docker Volumes:** Preserve database records even after containers are stopped or recreated.

## 📂 Project Structure

```text
College-Event-Registration/
│
├── index.html
├── style.css
├── script.js
├── register.php
├── database.sql
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## ⚙️ How to Run the Project

### Prerequisites

- Docker Desktop
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/ashutosh-telangre-2007/Collage_Events_project.git
```

### 2. Navigate to Project Directory

```bash
cd College_Events_project
```

### 3. Build and Start Containers

```bash
docker compose up --build -d
```

### 4. Access the Application

Open your browser:

```text
http://localhost:8080
```

### 5. Stop the Containers

```bash
docker compose down
```

## 🗄️ Database Configuration

- Database: `COLLEGE_EVENT`
- Database Server: MySQL 8.0
- Internal MySQL Port: `3306`
- Host Port: `3606`
- Persistent Storage: Docker Named Volume (`mysql_data`)

The registration table is created automatically by the PHP application if it does not already exist.

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- Writing Dockerfiles.
- Building and running Docker images and containers.
- Managing multiple services using Docker Compose.
- Connecting PHP applications with MySQL containers.
- Understanding Docker networking.
- Managing persistent database storage using Docker volumes.

## 👨‍💻 Author

**Ashutosh Telangre**

Learning, Building, and Exploring Docker & Data Engineering.
