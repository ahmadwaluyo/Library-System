# Library Reservation System - Docker Setup

## Services

### 1. **app** - Laravel Application
- PHP 8.4-FPM
- PostgreSQL & Redis extensions installed
- Working directory: `/var/www`

### 2. **nginx** - Web Server
- Nginx Alpine
- Port: `8000:80`
- Serves Laravel application

### 3. **db** - PostgreSQL Database
- PostgreSQL 15
- Database: `library`
- Port: `5433:5432` (external:internal)
- Credentials in `.env`

### 4. **redis** - Cache & Queue
- Redis Alpine
- Port: `6379:6379`
- Used for caching and queue storage

### 5. **queue** - Queue Worker (NEW)
- Processes background jobs
- Auto-restart on failure
- Handles email notifications
- Command: `php artisan queue:work --verbose --tries=3 --timeout=90`

## Running the Application

### Start All Services
```bash
docker-compose up -d
```

### Stop All Services
```bash
docker-compose down
```

### View Logs
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f queue
docker-compose logs -f app
```

### Restart Queue Worker
```bash
docker-compose restart queue
```

## Queue Worker Details

The queue worker automatically processes:
- Email notifications (reservation confirmations)
- Book availability notifications
- Any other queued jobs

**Configuration:**
- `--verbose`: Show detailed output
- `--tries=3`: Retry failed jobs 3 times
- `--timeout=90`: Max 90 seconds per job
- Auto-restart on failure

## Volumes

- `dbdata`: PostgreSQL data persistence
- `redisdata`: Redis data persistence
