# Library Reservation System

Sistem manajemen reservasi buku perpustakaan dengan fitur queue dan notifikasi email.

## 📋 Tech Stack

- **Backend**: PHP 8.4 & Laravel 11
- **Database**: PostgreSQL 15
- **Cache & Queue**: Redis
- **Email**: MailerSend API
- **Testing**: PHPUnit
- **Container**: Docker & Docker Compose

## ✨ Features

### Core Features
- ✅ **Book Management** - View, search, and filter books
- ✅ **Reservation System** - Reserve available books
- ✅ **Queue System** - Auto-queue when book unavailable (FIFO)
- ✅ **Email Notifications** - Reservation confirmations via MailerSend
- ✅ **User Authentication** - Login, register, profile management
- ✅ **Real-time Stock** - Redis caching for book availability

### User Features
- Search books by title/author
- Filter books by status (Available/Borrowed)
- View reservation history
- Return borrowed books
- Edit profile & change password

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose
- Git

### Installation

1. **Clone Repository**
```bash
git clone <repository-url>
cd dishub
```

2. **Copy Environment File**
```bash
cp .env.example .env
```

3. **Configure MailerSend** (Optional)
Edit `.env` and add your MailerSend credentials:
```env
MAILERSEND_API_KEY=your_api_key
MAILERSEND_FROM_EMAIL=your_email@domain.com
MAILERSEND_FROM_NAME="Library System"
```

4. **Start Docker Services**
```bash
docker-compose up -d
```

5. **Install Dependencies**
```bash
docker-compose exec app composer install
```

6. **Generate Application Key**
```bash
docker-compose exec app php artisan key:generate
```

7. **Run Migrations**
```bash
docker-compose exec app php artisan migrate
```

8. **Seed Database** (Optional)
```bash
docker-compose exec app php artisan db:seed
```

9. **Access Application**
```
http://localhost:8000
```

## 🧪 Testing

### Run All Tests
```bash
docker-compose exec app php artisan test
```

### Run Specific Test
```bash
docker-compose exec app php artisan test --filter=BookTest
```

### Test Coverage
- ✅ 35 tests passing
- ✅ Authentication tests
- ✅ Book management tests
- ✅ Reservation tests
- ✅ Profile tests

## 📦 Docker Services

| Service | Container | Port | Description |
|---------|-----------|------|-------------|
| **app** | laravel-app | - | PHP-FPM application |
| **nginx** | laravel-nginx | 8000 | Web server |
| **db** | laravel-db | 5433 | PostgreSQL database |
| **redis** | laravel-redis | 6379 | Cache & queue storage |
| **queue** | laravel-queue | - | Background job processor |

### Useful Commands

**View Logs**
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f queue
docker-compose logs -f app
```

**Restart Services**
```bash
docker-compose restart queue
docker-compose restart app
```

**Stop Services**
```bash
docker-compose down
```

**Rebuild Containers**
```bash
docker-compose up -d --build
```

## 🗄️ Database Schema

### Books Table
- `id` - Primary key
- `title` - Book title
- `author` - Author name
- `isbn` - ISBN number
- `stock` - Available stock count
- `timestamps`

### Reservations Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `book_id` - Foreign key to books
- `status` - Enum: reserved, queued, returned
- `timestamps`

### Users Table
- `id` - Primary key
- `name` - User name
- `email` - Email (unique)
- `password` - Hashed password
- `timestamps`

## 🔧 Configuration

### Environment Variables

**Database**
```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=library
DB_USERNAME=user
DB_PASSWORD=password
```

**Redis**
```env
REDIS_HOST=redis
REDIS_PORT=6379
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```

**Email (MailerSend)**
```env
MAILERSEND_API_KEY=your_key
MAILERSEND_FROM_EMAIL=your_email
MAILERSEND_FROM_NAME="Library System"
```

## 📚 API Endpoints

### Public Routes
- `GET /` - Book list (home)
- `GET /login` - Login page
- `GET /register` - Registration page

### Authenticated Routes
- `GET /reservations` - My reservations
- `POST /reservations` - Create reservation
- `POST /return` - Return book
- `GET /profile` - Edit profile
- `PATCH /profile` - Update profile
- `PUT /profile/password` - Change password

## 🔐 Authentication

Uses Laravel Breeze for authentication:
- Registration with email verification
- Login with remember me
- Password reset
- Profile management

## 📧 Email Notifications

Emails are sent via MailerSend API for:
- ✅ Reservation confirmations
- ✅ Queue promotion notifications

Queue worker processes emails in background automatically.

### Email Validation Testing

To verify that email notifications are being sent correctly, you can monitor the Laravel log file:

**1. Using Log Driver (Recommended for Development)**

Set the mail driver to `log` in `.env`:
```env
MAIL_MAILER=log
```

Then monitor the log file in real-time:
```bash
tail -f storage/logs/laravel.log
```

**2. View Recent Email Logs**

To see the last email sent:
```bash
grep -A 50 "Message-ID:" storage/logs/laravel.log | tail -60
```

**3. Check Email Subject Lines**

To verify which emails were sent:
```bash
grep "Subject:" storage/logs/laravel.log
```

**4. Production Email Monitoring**

When using MailerSend (`MAIL_MAILER=mailersend`), check for errors:
```bash
grep "Email sending failed" storage/logs/laravel.log
```

**Note:** If you encounter MailerSend API limits during testing, switch to `MAIL_MAILER=log` to bypass external API restrictions.

## 🐛 Troubleshooting

### Queue not processing
```bash
docker-compose restart queue
docker-compose logs -f queue
```

### Database connection failed
```bash
docker-compose restart db
docker-compose exec app php artisan migrate:status
```

### Redis connection failed
```bash
docker-compose restart redis
docker-compose exec app php artisan cache:clear
```

### Clear all caches
```bash
docker-compose exec app php artisan optimize:clear
```

## 📝 Development

### Create Migration
```bash
docker-compose exec app php artisan make:migration create_table_name
```

### Create Model
```bash
docker-compose exec app php artisan make:model ModelName -m
```

### Create Controller
```bash
docker-compose exec app php artisan make:controller ControllerName
```

### Run Tinker
```bash
docker-compose exec app php artisan tinker
```

## 🚢 Production Deployment

### 1. Update Environment
```bash
APP_ENV=production
APP_DEBUG=false
```

### 2. Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Run Migrations
```bash
php artisan migrate --force
```

### 4. Start Queue Worker
```bash
php artisan queue:work --daemon
```

### 5. Setup Supervisor (Recommended)
Create `/etc/supervisor/conf.d/laravel-worker.conf`:
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/worker.log
```

## 📄 License

MIT License

## 👥 Contributors

- Ahmad Waluyo

## 📞 Support

For issues and questions, please create an issue in the repository.

---

**Built with ❤️ using Laravel 11**
