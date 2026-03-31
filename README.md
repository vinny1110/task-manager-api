# 📝 Task Manager REST API (Core PHP)

A fully RESTful Task Manager API built using Core PHP and MySQL.  
This project supports complete CRUD operations and follows a clean MVC-like structure with routing.

---

## 🚀 Features

- ✅ Create Task (POST)
- ✅ Get All Tasks (GET)
- ✅ Get Single Task (GET by ID)
- ✅ Update Task (PUT)
- ✅ Delete Task (DELETE)
- ✅ JSON Responses
- ✅ Proper HTTP Status Codes
- ✅ Clean URL routing using `.htaccess`

---

## 🗂️ Project Structure
task-manager-api/
│
├── config/
│ └── database.php
├── controllers/
│ └── TaskController.php
├── core/
│ └── Router.php
├── models/
│ └── Task.php
├── .htaccess
└── index.php

---

## 🛠️ Tech Stack

- PHP (Core PHP)
- MySQL
- Apache (XAMPP)
- Postman (for testing)

---

## ⚙️ Setup Instructions

1. Clone the repository:git clone https://github.com/your-username/task-manager-api.git

2. Move project to:C:\xampp\htdocs\


3. Start XAMPP:
- Apache ✅
- MySQL ✅

4. Create Database:task_manager


5. Create Table:
```sql
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

6.RUN API:http://localhost/task-manager-api/tasks
<img width="872" height="848" alt="Screenshot 2026-03-31 145454" src="https://github.com/user-attachments/assets/dc08bc96-2375-46c1-83c7-8ead0729bafb" />
<img width="379" height="282" alt="image" src="https://github.com/user-attachments/assets/dc22aba7-5989-4d18-9f8c-3aaf9fd4acd3" />
💡 Key Concepts Used
REST API Architecture
MVC-like structure
Routing in Core PHP
PDO for database connection
Error handling with HTTP status codes

