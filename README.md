# Group 8 — School Attendance System API
### Laravel API with API Key Authentication

---

## 📋 System Description
A RESTful API built with Laravel 12 that records student attendance in different subjects. The API is secured using **API Key Authentication**.

---

## 🛠️ Tech Stack
- **Framework:** Laravel 12
- **Database:** PostgreSQL
- **Authentication:** API Key Authentication
- **Testing:** Postman

---

## ⚙️ Setup Instructions

### Requirements
- PHP 8.2+
- Composer
- PostgreSQL
- Laravel 12

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/Jbeneqyut/Group8-API-Key-Auth.git
cd Group8-API-Key-Auth
```

**2. Install dependencies**
```bash
composer install
```

**3. Configure environment**
```bash
cp .env.example .env
```

Edit `.env` file:
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=attendance_db
DB_USERNAME=postgres
DB_PASSWORD=My_password XD
```

**4. Generate app key**
```bash
php artisan key:generate
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Seed the database (1,200+ records)**
```bash
php artisan db:seed --class=AttendanceSeeder
```

**7. Create your API Key**
```bash
php artisan tinker
App\Models\ApiKey::create(['name' => 'your-name', 'key' => 'your-key', 'is_active' => true]);
exit
```

**8. Start the server**
```bash
php artisan serve
```

---

## 🔐 API Key Authentication

All protected endpoints require an API Key in the request header:

| Header | Value |
|--------|-------|
| `X-API-KEY` | `your-api-key` |

### Generate a new API Key
```
POST /api/api-keys
```
```json
{
    "name": "your-name"
}
```

### View all API Keys
```
GET /api/api-keys
```

---

## 📌 API Endpoints

### 👨‍🎓 Students

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/students` | Get all students |
| GET | `/api/students/{id}` | Get student by ID |
| POST | `/api/students` | Add new student |
| PUT | `/api/students/{id}` | Update student |
| DELETE | `/api/students/{id}` | Delete student |

**POST/PUT Body:**
```json
{
    "name": "Juan dela Cruz",
    "email": "juan@gmail.com"
}
```

---

### 📚 Subjects

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/subjects` | Get all subjects |
| GET | `/api/subjects/{id}` | Get subject by ID |
| POST | `/api/subjects` | Add new subject |
| PUT | `/api/subjects/{id}` | Update subject |
| DELETE | `/api/subjects/{id}` | Delete subject |

**POST/PUT Body:**
```json
{
    "subject_name": "Mathematics"
}
```

---

### 📅 Attendance

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/attendance` | Get all attendance records |
| GET | `/api/attendance/{id}` | Get record by ID |
| POST | `/api/attendance` | Record attendance |
| PUT | `/api/attendance/{id}` | Update record |
| DELETE | `/api/attendance/{id}` | Delete record |

**POST/PUT Body:**
```json
{
    "student_id": 1,
    "subject_id": 1,
    "attendance_date": "2026-05-01",
    "status": "Present"
}
```

> **Note:** Status must be `Present` or `Absent` only.

---

### 📊 Analytics

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/analytics/per-subject` | Attendance count per subject |
| GET | `/api/analytics/per-student` | Attendance rate per student |
| GET | `/api/analytics/most-absent` | Top 5 most absent students |

---

## 🧪 How to Use in Postman

1. Open Postman
2. Set the request method and URL
3. Go to **Authorization** tab
4. Set **Auth Type** to `API Key`
5. Set **Key** to `X-API-KEY`
6. Set **Value** to your API key
7. Set **Add to** to `Header`
8. Click **Send**

---

## 👥 Member Roles and Responsibilities

| Member | Role |
|--------|------|
| Jayr Altoveros | Database Designer |
| Joseph Benedict Pasciolco | Model Developer (PHP OOP) |
| Joseph Benedict Pasciolco | CRUD API Developer |
| Mark Joseph Merano | Relationship API Developer |
| Van Lauigan | Data Analytics API Developer |
| Michael Orjaleza | Documentation and Testing |

---

## 📁 Project Structure
```
Group8-API-Key-Auth/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── StudentController.php
│   │   │   ├── SubjectController.php
│   │   │   ├── AttendanceController.php
│   │   │   └── ApiKeyController.php
│   │   └── Middleware/
│   │       └── ApiKeyMiddleware.php
│   └── Models/
│       ├── Student.php
│       ├── Subject.php
│       ├── Attendance.php
│       └── ApiKey.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── AttendanceSeeder.php
└── routes/
    └── api.php
```
