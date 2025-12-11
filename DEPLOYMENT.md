# Guía de Despliegue - Backend (Laravel)

## 📋 Requisitos Previos

- PHP >= 8.2
- Composer >= 2.x
- Extensiones PHP requeridas:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - SQLite (o driver de tu base de datos preferida)
- Node.js >= 18.x y npm (solo si usas Vite en el backend)

## 🔧 Configuración Inicial

### 1. Clonar el Repositorio

```bash
git clone <URL_DEL_REPOSITORIO_BACKEND>
cd student-grades-app
```

### 2. Instalar Dependencias PHP

```bash
composer install --optimize-autoloader --no-dev
```

Para desarrollo, omite `--no-dev`:
```bash
composer install
```

### 3. Configurar Variables de Entorno

Copia el archivo de ejemplo:
```bash
cp .env.example .env
```

Edita el archivo `.env` con tus configuraciones:

```env
APP_NAME="Sistema de Gestión Académica"
APP_ENV=production
APP_KEY=                          # Se generará en el siguiente paso
APP_DEBUG=false
APP_URL=https://tu-api.dominio.com

# URL del frontend para CORS
FRONTEND_URL=https://tu-frontend.dominio.com

# Base de datos (SQLite por defecto)
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/absoluta/al/database.sqlite

# O para MySQL/PostgreSQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=student_grades_db
# DB_USERNAME=tu_usuario
# DB_PASSWORD=tu_password_segura

# Sanctum (dominios autorizados para autenticación)
SANCTUM_STATEFUL_DOMAINS=tu-frontend.dominio.com

# CORS
CORS_ALLOWED_ORIGINS=https://tu-frontend.dominio.com

# Sesiones
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true        # true en producción con HTTPS
SESSION_SAME_SITE=lax

# Correo (configura según tu proveedor)
MAIL_MAILER=smtp
MAIL_HOST=smtp.tu-proveedor.com
MAIL_PORT=587
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@tu-dominio.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 5. Configurar Base de Datos

#### Para SQLite (por defecto):

```bash
touch database/database.sqlite
```

#### Para MySQL/PostgreSQL:

Crea la base de datos manualmente:
```sql
CREATE DATABASE student_grades_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar Migraciones

```bash
php artisan migrate --force
```

### 7. Ejecutar Seeders (Opcional - Solo para datos iniciales)

```bash
# Seeder completo con datos de ejemplo
php artisan db:seed

# O seeders específicos
php artisan db:seed --class=PersonaSeeder
php artisan db:seed --class=AsignaturaSeeder
php artisan db:seed --class=PeriodoAcademicoSeeder
```

### 8. Configurar Permisos

```bash
# Permisos de escritura para storage y cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 9. Optimizar para Producción

```bash
# Cache de configuración
php artisan config:cache

# Cache de rutas
php artisan route:cache

# Cache de vistas
php artisan view:cache

# Optimizar autoloader
composer dump-autoload --optimize
```

## 🚀 Despliegue

### Opción 1: Servidor Web (Apache/Nginx) con PHP-FPM

#### Con Nginx

1. Configuración de Nginx (`/etc/nginx/sites-available/api`):

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name tu-api.dominio.com;
    root /var/www/student-grades-app/public;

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
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

2. Habilitar el sitio:
```bash
sudo ln -s /etc/nginx/sites-available/api /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

3. Configurar SSL con Let's Encrypt:
```bash
sudo certbot --nginx -d tu-api.dominio.com
```

#### Con Apache

1. Habilitar mod_rewrite:
```bash
sudo a2enmod rewrite
```

2. Configuración de Apache (`/etc/apache2/sites-available/api.conf`):

```apache
<VirtualHost *:80>
    ServerName tu-api.dominio.com
    DocumentRoot /var/www/student-grades-app/public

    <Directory /var/www/student-grades-app/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/api-error.log
    CustomLog ${APACHE_LOG_DIR}/api-access.log combined
</VirtualHost>
```

3. Habilitar el sitio:
```bash
sudo a2ensite api
sudo systemctl reload apache2
```

4. Configurar SSL:
```bash
sudo certbot --apache -d tu-api.dominio.com
```

### Opción 2: Laravel Octane (Alto Rendimiento)

Para aplicaciones de alto tráfico, considera Laravel Octane:

```bash
composer require laravel/octane
php artisan octane:install --server=swoole
```

Ejecutar:
```bash
php artisan octane:start --host=0.0.0.0 --port=8000
```

Con Supervisor para mantenerlo corriendo:

```ini
[program:octane]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/student-grades-app/artisan octane:start --server=swoole --host=0.0.0.0 --port=8000
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/student-grades-app/storage/logs/octane.log
```

### Opción 3: Docker

1. Crea un `Dockerfile`:

```dockerfile
FROM php:8.2-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev

# Limpiar cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Instalar extensiones PHP
RUN docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath gd

# Obtener Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Establecer directorio de trabajo
WORKDIR /var/www

# Copiar archivos de la aplicación
COPY . /var/www

# Instalar dependencias de PHP
RUN composer install --optimize-autoloader --no-dev

# Configurar permisos
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Exponer puerto
EXPOSE 9000

CMD ["php-fpm"]
```

2. Crea `docker-compose.yml`:

```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: laravel-app
    restart: unless-stopped
    working_dir: /var/www
    volumes:
      - ./:/var/www
      - ./storage:/var/www/storage
    networks:
      - laravel

  nginx:
    image: nginx:alpine
    container_name: laravel-nginx
    restart: unless-stopped
    ports:
      - "8001:80"
    volumes:
      - ./:/var/www
      - ./docker/nginx:/etc/nginx/conf.d
    networks:
      - laravel

networks:
  laravel:
    driver: bridge
```

3. Ejecutar:
```bash
docker-compose up -d
```

### Opción 4: Servicios en la Nube

#### DigitalOcean App Platform

1. Crea un `app.yaml`:

```yaml
name: student-grades-api
services:
  - name: api
    github:
      repo: tu-usuario/tu-repo
      branch: main
    source_dir: /
    http_port: 8080
    build_command: |
      composer install --optimize-autoloader --no-dev
      php artisan config:cache
      php artisan route:cache
      php artisan view:cache
    run_command: php artisan serve --host=0.0.0.0 --port=8080
    environment_slug: php
    envs:
      - key: APP_KEY
        scope: RUN_AND_BUILD_TIME
        type: SECRET
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: "false"
```

#### AWS Elastic Beanstalk

1. Instala EB CLI:
```bash
pip install awsebcli
```

2. Inicializa:
```bash
eb init -p php-8.2 student-grades-api
```

3. Crea entorno:
```bash
eb create production
```

#### Heroku

```bash
heroku create student-grades-api
heroku addons:create heroku-postgresql:mini
git push heroku main
heroku run php artisan migrate --force
```

## 🔄 Proceso de Actualización

### 1. Descargar Cambios

```bash
git pull origin main
```

### 2. Actualizar Dependencias

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Ejecutar Migraciones

```bash
php artisan migrate --force
```

### 4. Limpiar y Reconstruir Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. Reiniciar Servicios

```bash
# PHP-FPM
sudo systemctl reload php8.2-fpm

# O si usas Octane
php artisan octane:reload

# O Docker
docker-compose restart
```

## 🔍 Verificación Post-Despliegue

1. Verificar que la API responde:
```bash
curl https://tu-api.dominio.com/api/user
```

2. Verificar logs:
```bash
tail -f storage/logs/laravel.log
```

3. Verificar conexión a base de datos:
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

## 🐛 Solución de Problemas

### Error 500 - Internal Server Error

- Verificar logs: `storage/logs/laravel.log`
- Verificar permisos de `storage/` y `bootstrap/cache/`
- Verificar que `APP_KEY` está configurado
- Limpiar cache: `php artisan cache:clear`

### Error de Base de Datos

- Verificar credenciales en `.env`
- Verificar que la base de datos existe
- Verificar extensiones PHP (pdo_mysql, pdo_sqlite, etc.)
- Ejecutar: `php artisan migrate:status`

### Error de CORS

- Verificar `CORS_ALLOWED_ORIGINS` en `.env`
- Verificar configuración en `config/cors.php`
- Verificar que el frontend usa la URL correcta

### Problemas con Sanctum

- Verificar `SANCTUM_STATEFUL_DOMAINS` incluye el dominio del frontend
- Verificar `SESSION_DOMAIN` en `.env`
- Verificar cookies en las peticiones del frontend

## 📊 Monitoreo y Logs

### Configurar Logs Externos

En `.env`:
```env
LOG_CHANNEL=stack
LOG_STACK=daily,slack

# Para Sentry
SENTRY_LARAVEL_DSN=tu-dsn-de-sentry
```

### Comandos Útiles

```bash
# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Limpiar logs antiguos
php artisan log:clear

# Ver información del sistema
php artisan about
```

## 🔒 Seguridad

### Checklist de Seguridad

- [ ] `APP_DEBUG=false` en producción
- [ ] `APP_ENV=production`
- [ ] Usar HTTPS (SSL/TLS)
- [ ] `SESSION_SECURE_COOKIE=true` con HTTPS
- [ ] Mantener dependencias actualizadas
- [ ] Configurar firewall (permitir solo puertos 80/443)
- [ ] Usar contraseñas fuertes para base de datos
- [ ] Restringir acceso a archivos sensibles (.env, storage/)
- [ ] Configurar rate limiting en rutas API
- [ ] Implementar backups automáticos de base de datos

### Actualizar Dependencias de Seguridad

```bash
composer update --with-dependencies
php artisan migrate
```

## 💾 Backups

### Script de Backup Automático

Crea un script `backup.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups"

# Backup de base de datos
cp database/database.sqlite $BACKUP_DIR/db_$DATE.sqlite

# Backup de archivos subidos
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz storage/app

# Eliminar backups antiguos (más de 30 días)
find $BACKUP_DIR -type f -mtime +30 -delete
```

Agregar a crontab:
```bash
0 2 * * * /var/www/student-grades-app/backup.sh
```

## 📝 Comandos Útiles

```bash
# Ver rutas disponibles
php artisan route:list

# Ejecutar queue workers
php artisan queue:work

# Limpiar todo el cache
php artisan optimize:clear

# Modo de mantenimiento
php artisan down
php artisan up
```

## 📞 Soporte

Para problemas o consultas, contacta al equipo de desarrollo.

---

**Nota**: Esta guía asume un entorno Linux/Unix. Para Windows, ajusta los comandos según sea necesario.

