# Deployment Guide - Library Reservation System

## 🎯 Deployment Options

### Option 1: Docker Deployment (Recommended)

#### Prerequisites
- Docker Engine 20.10+
- Docker Compose 2.0+
- 2GB RAM minimum
- 10GB disk space

#### Steps

1. **Clone & Configure**
```bash
git clone <repository-url>
cd dishub
cp .env.example .env
```

2. **Update Production Environment**
```bash
# Edit .env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database (use strong passwords)
DB_PASSWORD=strong_password_here

# MailerSend
MAILERSEND_API_KEY=your_production_key
MAILERSEND_FROM_EMAIL=noreply@your-domain.com
```

3. **Build & Start**
```bash
docker-compose up -d --build
```

4. **Initialize Application**
```bash
# Install dependencies
docker-compose exec app composer install --no-dev --optimize-autoloader

# Generate key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate --force

# Optimize
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

5. **Setup SSL (with Nginx)**
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get certificate
sudo certbot --nginx -d your-domain.com
```

6. **Monitor Services**
```bash
docker-compose logs -f
```

---

### Option 2: Traditional Server Deployment

#### Prerequisites
- Ubuntu 22.04 LTS
- PHP 8.2+
- PostgreSQL 15
- Redis 7+
- Nginx
- Supervisor

#### 1. Install Dependencies

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.2
sudo apt install -y php8.2 php8.2-fpm php8.2-pgsql php8.2-redis \
  php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd

# Install PostgreSQL
sudo apt install -y postgresql postgresql-contrib

# Install Redis
sudo apt install -y redis-server

# Install Nginx
sudo apt install -y nginx

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Supervisor
sudo apt install -y supervisor
```

#### 2. Setup Database

```bash
# Create database and user
sudo -u postgres psql
```

```sql
CREATE DATABASE library;
CREATE USER library_user WITH PASSWORD 'strong_password';
GRANT ALL PRIVILEGES ON DATABASE library TO library_user;
\q
```

#### 3. Deploy Application

```bash
# Clone repository
cd /var/www
sudo git clone <repository-url> library
cd library

# Set permissions
sudo chown -R www-data:www-data /var/www/library
sudo chmod -R 755 /var/www/library/storage
sudo chmod -R 755 /var/www/library/bootstrap/cache

# Install dependencies
composer install --no-dev --optimize-autoloader

# Configure environment
cp .env.example .env
nano .env  # Edit configuration
php artisan key:generate

# Run migrations
php artisan migrate --force

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 4. Configure Nginx

Create `/etc/nginx/sites-available/library`:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/library/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/library /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

#### 5. Setup Queue Worker (Supervisor)

Create `/etc/supervisor/conf.d/library-worker.conf`:

```ini
[program:library-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/library/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/library/storage/logs/worker.log
stopwaitsecs=3600
```

Start worker:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start library-worker:*
```

#### 6. Setup SSL

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com
```

#### 7. Setup Cron Jobs

```bash
sudo crontab -e -u www-data
```

Add:
```cron
* * * * * cd /var/www/library && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔒 Security Checklist

- [ ] Set `APP_DEBUG=false` in production
- [ ] Use strong database passwords
- [ ] Enable HTTPS/SSL
- [ ] Configure firewall (UFW)
- [ ] Set proper file permissions
- [ ] Enable Redis password
- [ ] Configure rate limiting
- [ ] Setup backup strategy
- [ ] Enable application logging
- [ ] Configure CORS properly

---

## 📊 Monitoring

### Check Application Status
```bash
# Docker
docker-compose ps

# Traditional
sudo systemctl status nginx
sudo systemctl status php8.2-fpm
sudo systemctl status postgresql
sudo systemctl status redis
sudo supervisorctl status
```

### View Logs
```bash
# Docker
docker-compose logs -f app
docker-compose logs -f queue

# Traditional
tail -f /var/www/library/storage/logs/laravel.log
tail -f /var/www/library/storage/logs/worker.log
```

### Monitor Queue
```bash
php artisan queue:monitor redis
```

---

## 🔄 Updates & Maintenance

### Update Application
```bash
# Pull latest code
git pull origin main

# Update dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear & rebuild cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart queue workers
sudo supervisorctl restart library-worker:*
# OR for Docker
docker-compose restart queue
```

### Backup Database
```bash
# PostgreSQL
pg_dump -U library_user library > backup_$(date +%Y%m%d).sql

# Restore
psql -U library_user library < backup_20260205.sql
```

### Backup Files
```bash
tar -czf library_backup_$(date +%Y%m%d).tar.gz /var/www/library
```

---

## 🚨 Troubleshooting

### Application Error 500
```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear cache
php artisan optimize:clear

# Check permissions
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Queue Not Processing
```bash
# Check worker status
sudo supervisorctl status library-worker:*

# Restart workers
sudo supervisorctl restart library-worker:*

# Check Redis connection
redis-cli ping
```

### Database Connection Failed
```bash
# Check PostgreSQL status
sudo systemctl status postgresql

# Test connection
psql -U library_user -d library -h localhost
```

---

## 📈 Performance Optimization

### Enable OPcache
Edit `/etc/php/8.2/fpm/php.ini`:
```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

### Redis Optimization
Edit `/etc/redis/redis.conf`:
```conf
maxmemory 256mb
maxmemory-policy allkeys-lru
```

### Database Optimization
```sql
-- Create indexes
CREATE INDEX idx_reservations_user_id ON reservations(user_id);
CREATE INDEX idx_reservations_book_id ON reservations(book_id);
CREATE INDEX idx_reservations_status ON reservations(status);
```

---

## 📞 Support

For deployment issues, check:
1. Application logs: `storage/logs/laravel.log`
2. Web server logs: `/var/log/nginx/error.log`
3. PHP-FPM logs: `/var/log/php8.2-fpm.log`
4. Queue worker logs: `storage/logs/worker.log`

---

**Last Updated**: February 2026
