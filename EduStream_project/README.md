#  EduStream – Setup Guide

EduStream is an online learning platform built with:  
- **Backend:** PHP + MySQL + JWT  
- **Frontend:** React + Vite + TailwindCSS  

This guide will help you set up the project step by step.

---

##  Prerequisites

Make sure you have installed:

- [Node.js](https://nodejs.org/) (v16 or above)  
- [npm](https://www.npmjs.com/) (comes with Node.js)  
- [PHP](https://www.php.net/) (v8.0 or above)  
- [Composer](https://getcomposer.org/) (latest)  
- [MySQL](https://dev.mysql.com/downloads/)  

---

##  Project Structure

```
EduStream/
│
├── backend/       # PHP backend
├── frontend/      # React + Vite frontend
├── docs/          # Documentation
└── README.md      # This file
```

---

##  Backend Setup (PHP + MySQL)

1. Open terminal and go to backend folder:
   ```bash
   cd EduStream/backend
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Edit `.env` file and update your database settings:
   ```env
   DB_HOST=127.0.0.1
   DB_DATABASE=edustream
   DB_USERNAME=root
   DB_PASSWORD=
   JWT_SECRET=your_jwt_secret_here
   ```

5. Create a new MySQL database:
   ```sql
   CREATE DATABASE edustream;
   ```

6. Create required tables:
   ```sql
   CREATE TABLE users (
     id INT AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(100),
     email VARCHAR(100) UNIQUE,
     password VARCHAR(255)
   );

   CREATE TABLE courses (
     id INT AUTO_INCREMENT PRIMARY KEY,
     title VARCHAR(150),
     description TEXT,
     price DECIMAL(10,2)
   );

   CREATE TABLE orders (
     id INT AUTO_INCREMENT PRIMARY KEY,
     user_id INT,
     course_id INT,
     status VARCHAR(20),
     FOREIGN KEY (user_id) REFERENCES users(id),
     FOREIGN KEY (course_id) REFERENCES courses(id)
   );
   ```

7. Start backend server:
   ```bash
   php -S localhost:8000 -t src/routes
   ```
   Your API is now running at **http://localhost:8000/api**

---

##  Frontend Setup (React + Vite + Tailwind)

1. Open a new terminal and go to frontend folder:
   ```bash
   cd EduStream/frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start development server:
   ```bash
   npm run dev
   ```

4. Open the app in your browser:
   ```
   http://localhost:5173
   ```

---

##  Test the Flow

1. Register a user at **http://localhost:5173/register**  
2. Login with your email & password at **http://localhost:5173/login**  
3. Browse courses at **http://localhost:5173/courses**  
4. Add orders (API will create entries in MySQL)

---

##  Extra Notes

- Change `baseURL` in `frontend/src/api.js` if your backend runs on another port.  
- You can style pages using TailwindCSS in `frontend/src/styles/index.css`.  
- API documentation is inside `docs/API_Documentation.md`.

---

That’s it! Now you can run EduStream locally   
