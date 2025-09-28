# Task Module – Laravel Project

## Overview
This project demonstrates a **Task Module** built with Laravel where you can **insert multiple tasks at once** using a repeater form (without page reload).  
Tasks are validated before saving, and optimized bulk insert is used for better performance.  

**Deliverables Completed**  
- Multiple data append & validation  
- Bulk insert (optimized, no looped insert)  
- API + Web implementation  
- Error handling (422 validation response)  
- API Docs (Postman/Swagger ready)  
- Video demonstration  

---

## Setup Instructions

### 1. Clone the Repository
```bash
git clone https://github.com/NiazAhmedNayeem/backbencher_studio_laravel_developer_task.git
cd backbencher_studio_laravel_developer_task
```

### 2. Install Dependencies
```bash
composer install
npm install && npm run dev
```

### 3. Configure Environment
Copy `.env.example` to `.env` and update:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=backbencher_studio
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migration
```bash
php artisan migrate
```

### 5. Run Project
```bash
php artisan serve
```
App will run at:  
- http://127.0.0.1:8000  

---

## Architecture

- **Frontend:** Blade template + jQuery + Bootstrap  
- **Backend:** Laravel 12 (Controller + Validation)  
- **Database:** MySQL  
- **Data Flow:**  
  1. User adds multiple tasks in repeater form  
  2. FormData → Ajax → Laravel API  
  3. Validation applied  
  4. Bulk insert (`Task::insert($tasks)`)  
  5. Response shown in table without reload  

---

## API Endpoints

### 1. Create Task (POST)
```
POST /api/v1/store-task
```
**Body:**
```json
{
    "title" : ["title 1", "title 2", "title 3"],
    "description" : ["description 1", "description 2", "description 3"]
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Tasks inserted successfully!",
    "data": [
        {
            "title": "title 1",
            "description": "description 1",
            "created_at": "2025-09-28T08:59:37.174529Z",
            "updated_at": "2025-09-28T08:59:37.174553Z"
        },
        {
            "title": "title 2",
            "description": "description 2",
            "created_at": "2025-09-28T08:59:37.174564Z",
            "updated_at": "2025-09-28T08:59:37.174572Z"
        },
        {
            "title": "title 3",
            "description": "description 3",
            "created_at": "2025-09-28T08:59:37.174579Z",
            "updated_at": "2025-09-28T08:59:37.174586Z"
        }
    ]
}
```

### 2. Task List (GET)
```
GET /api/v1/task-list
```
**Response (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 56,
            "title": "title 1",
            "description": "description 1",
            "created_at": "2025-09-28T08:59:37.000000Z",
            "updated_at": "2025-09-28T08:59:37.000000Z"
        },
        {
            "id": 57,
            "title": "title 2",
            "description": "description 2",
            "created_at": "2025-09-28T08:59:37.000000Z",
            "updated_at": "2025-09-28T08:59:37.000000Z"
        },
        {
            "id": 58,
            "title": "title 3",
            "description": "description 3",
            "created_at": "2025-09-28T08:59:37.000000Z",
            "updated_at": "2025-09-28T08:59:37.000000Z"
        }
    ]
}
```

---

## Scalability

- Bulk insert is used instead of looping → faster execution.  
- Separate API routes (`/api/v1/…`) → easy future expansion (update, delete, etc.).  
- Validation ensures data integrity.  
- Code structure is clean → can scale to microservice or add role-based access later.  

---

## Video Demonstration
Google Drive Link:  
- https://drive.google.com/file/d/1hzvUzxve-_jPg22z_BnNTam6L0WU3e3S/view?usp=sharing

---

## Author
**Niaz Ahmed Nayeem**  
Laravel Developer Candidate – Backbencher Studio  
