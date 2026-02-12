# Todo API – Laravel Backend
---

## 📌 Features

- Create Todo items
- Get Todo list
- Export Todo list to Excel
- Provide aggregated chart data (status, priority, assignee)
- SQLite database

---

## 🛠 Tech Stack

- PHP 8.1+
- Laravel 10+
- SQLite
- Laravel Excel (`maatwebsite/excel`)

---

## 🚀 Getting Started (Run Locally)

### 1. Clone the Repository

### 2. Install Dependencies
```bash
composer install
```


### 3. Environment Setup
Copy environment file:
```bash
cp .env.example .env
```
Generate application key:
```bash
php artisan key:generate
```

### 4. Database Setup (SQLite)
Create SQLite database file:
```bash
touch database/database.sqlite
Edit .env file:

DB_CONNECTION=sqlite
```

### 5. Run Database Migration
```bash
php artisan migrate
```

### 6. Run the Application
```bash
php artisan serve
```
The API will be available at:
```bash
http://127.0.0.1:8000
```

### 7. API Collection

[API Collection](TODO-API-(laravel).postman_collection.json)
