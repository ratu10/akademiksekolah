# Requirement Sistem

## Software Requirements

### Server Side
- **PHP**: 7.4 atau lebih baru (recommended PHP 8.0+)
- **MySQL**: 5.7 atau MariaDB 10.1 atau lebih baru
- **Apache/Nginx**: Web Server dengan mod_rewrite
- **OpenSSL**: Untuk HTTPS (recommended)

### PHP Extensions Yang Dibutuhkan
```
- mysqli (MySQL Improved Extension)
- pdo_mysql (PHP Data Objects)
- json (untuk data handling)
- mbstring (untuk UTF-8 support)
- session (untuk session management)
- filter (untuk input validation)
```

### Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Opera 76+

## Hardware Requirements

### Minimum
- CPU: Single Core 1 GHz
- RAM: 512 MB
- Storage: 500 MB
- Bandwidth: 10 GB/month

### Recommended
- CPU: Dual Core 2 GHz
- RAM: 2 GB
- Storage: 2 GB
- Bandwidth: Unlimited

## Hosting Services Recommended

### Indonesia Hosting
1. **Niagahoster**
   - PHP 7.4+
   - MySQL Unlimited
   - Unlimited Email
   - SSL Gratis
   - Uptime 99.9%

2. **DomaiNesia**
   - PHP 7.4 - 8.1
   - MySQL Unlimited
   - SSD Storage
   - SSL Gratis
   - Backup Harian

3. **Hostinger**
   - PHP 8.0+
   - MySQL/MariaDB
   - Unlimited Bandwidth
   - SSL Gratis
   - Support Indonesia

### International Hosting (Backup)
1. **SiteGround**
   - PHP 8.0 - 8.2
   - MySQL/PostgreSQL
   - Unlimited Storage
   - SSL Gratis
   - 24/7 Support

2. **Bluehost**
   - PHP 8.0+
   - MySQL
   - Unlimited Bandwidth
   - SSL Gratis
   - cPanel Control Panel

## Installation Checklist

### Pre-Installation
- [ ] Download aplikasi
- [ ] Baca README.md
- [ ] Pastikan PHP version minimal 7.4
- [ ] Pastikan MySQL sudah diinstall

### Installation
- [ ] Extract file aplikasi
- [ ] Setup database (import db.sql)
- [ ] Edit config/database.php
- [ ] Edit config/constants.php
- [ ] Set file permissions

### Post-Installation
- [ ] Test login dengan semua role
- [ ] Ubah password default
- [ ] Buat backup database
- [ ] Monitor aplikasi

## PHP Configuration Recommendations

### php.ini settings
```ini
; Maximum file upload size
upload_max_filesize = 10M
post_max_size = 10M

; Execution time
max_execution_time = 300
max_input_time = 300

; Memory limit
memory_limit = 256M

; Error reporting (production)
error_reporting = E_ALL & ~E_NOTICE & ~E_DEPRECATED
display_errors = Off

; Session
session.save_path = "/tmp"
session.gc_maxlifetime = 1440
```

## MySQL Configuration Recommendations

### my.cnf settings
```ini
; Charset
character_set_server = utf8mb4
collation_server = utf8mb4_unicode_ci

; Max connections
max_connections = 100

; Buffer pool
innodb_buffer_pool_size = 1G

; Binary logging (untuk backup)
log_bin = mysql-bin
expire_logs_days = 10
```

## Security Recommendations

### SSL/HTTPS
- [ ] Aktifkan SSL Certificate (Let's Encrypt - gratis)
- [ ] Force HTTPS redirect
- [ ] Update BASE_URL ke https://

### Access Control
- [ ] Set file permissions 644 untuk file, 755 untuk folder
- [ ] Disable directory listing
- [ ] Protect .env dan .sql files
- [ ] Backup database secara berkala

### Updates & Patches
- [ ] Update PHP secara berkala
- [ ] Update MySQL/MariaDB
- [ ] Monitor security advisories
- [ ] Backup sebelum update

## Performance Optimization

### Caching
- [ ] Enable PHP Opcache
- [ ] Implement database query caching
- [ ] Use CDN untuk static files (optional)

### Database Optimization
- [ ] Create indexes untuk kolom yang sering di-query
- [ ] Regular database maintenance
- [ ] Optimize table structure

### Monitoring
- [ ] Monitor server resource usage
- [ ] Check error logs regularly
- [ ] Monitor application performance
- [ ] Setup uptime monitoring

## Troubleshooting Guide

### Error: Fatal error: Allowed memory size exceeded
**Solution:**
- Increase memory_limit di php.ini
- Optimize database queries
- Check untuk query yang tidak efficient

### Error: CORS or SSL certificate issue
**Solution:**
- Update BASE_URL di config/constants.php
- Install valid SSL certificate
- Check browser security settings

### Error: Database connection timeout
**Solution:**
- Check database server status
- Verify username dan password
- Check max_connections setting
- Review slow query log

### Error: File upload size limit
**Solution:**
- Increase upload_max_filesize di php.ini
- Increase post_max_size di php.ini
- Restart web server

## Backup & Restore

### Database Backup
```bash
# Backup
mysqldump -u username -p database_name > backup.sql

# Restore
mysql -u username -p database_name < backup.sql
```

### File Backup
```bash
# Linux/Mac
tar -czf akademik_backup.tar.gz akademik/

# Extract
tar -xzf akademik_backup.tar.gz
```

## Support & Help

Untuk masalah teknis:
1. Check dokumentasi README.md
2. Review error logs di server
3. Check console browser (F12)
4. Hubungi hosting support

## Useful Commands

### Check PHP version
```bash
php -v
```

### Check PHP extensions
```bash
php -m
```

### List installed modules
```bash
apache2ctl -M
```

### Check MySQL version
```bash
mysql --version
```

### Set file permissions
```bash
chmod 755 /path/to/akademik
chmod 644 /path/to/akademik/*.php
```

---

**Last Updated**: 2024
