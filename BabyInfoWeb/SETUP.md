# BabyInfoWeb - Setup Guide

## Quick Start (XAMPP)

### Step 1: Copy Project Files
```bash
# Copy the entire BabyInfoWeb folder to your XAMPP htdocs directory
cp -r /path/to/BabyInfoWeb /path/to/xampp/htdocs/
```

### Step 2: Install Database
1. **Start XAMPP** - Start Apache and MySQL services
2. **Open PHPMyAdmin** - Navigate to `http://localhost/phpmyadmin`
3. **Run Installation Script** - Visit `http://localhost/BabyInfoWeb/install.php`

The installation script will:
- Create the `babyinfoweb` database
- Create all required tables
- Insert test data

### Step 3: Set Directory Permissions
```bash
cd /path/to/xampp/htdocs/BabyInfoWeb

# Make uploads directory writable
chmod 755 uploads
chmod 755 uploads/media
```

### Step 4: Access the Application
- **URL**: `http://localhost/BabyInfoWeb/login.php`
- **Demo Username**: `demo_family`
- **Demo Password**: `123456`

## Configuration

### Database Settings
Edit `/config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');              // Your MySQL password (default: empty for XAMPP)
define('DB_NAME', 'babyinfoweb');
```

### Application Settings
In the same file:

```php
define('APP_URL', 'http://localhost/BabyInfoWeb');
define('APP_DEBUG', true);           // Set to false in production
define('SESSION_TIMEOUT', 3600);    // 1 hour
```

## Project Structure Overview

```
BabyInfoWeb/
├── config/          - Configuration files
├── classes/         - Core PHP classes
├── api/            - REST API endpoints
├── includes/       - Shared includes & bootstrap
├── views/          - Future: Template files
├── controllers/    - Future: Business logic
├── public/         - CSS, JS assets
├── uploads/        - User-uploaded media
├── db/             - Database schema
├── install.php     - Setup script
├── login.php       - Authentication
├── dashboard.php   - Main application
└── logout.php      - Logout handler
```

## Features

### Core Features Implemented
✅ **User Authentication**
- Registration and login
- Secure password hashing (bcrypt)
- Session management with timeout
- Password change functionality

✅ **Child Management**
- Add/edit/delete children
- Track birth dates and age
- Store child photos and details

✅ **Timeline Events**
- Create events: feeding, sleep, medical, milestones, photos, videos, activities
- Date-based sorting and filtering
- Media attachment support

✅ **Schedules**
- Feeding schedules
- Sleep schedules
- Activity schedules
- Medical reminders
- Date and time-based filtering

✅ **Media Management**
- Upload photos, videos, audio files
- Organize by child
- File size and type validation

✅ **Medical Records**
- Vaccinations tracking
- Medical checkups
- Medications
- Allergies
- Measurements
- Healthcare provider notes

✅ **Child Relationships**
- Track siblings, cousins, friends
- Classmate and neighbor connections

✅ **REST API**
- Full CRUD operations for all resources
- JSON responses
- Authentication via session
- Pagination support

✅ **Feed Generation**
- RSS 2.0 feeds
- Atom feeds
- JSON feeds
- Shareable feed URLs

## REST API Usage

### Authentication
All API endpoints require an authenticated session. Login first:

```bash
curl -X POST http://localhost/BabyInfoWeb/login.php \
  -c cookies.txt \
  -d 'username=demo_family&password=123456&action=login'
```

### API Endpoints

#### Children
```bash
# Get all children
curl -b cookies.txt http://localhost/BabyInfoWeb/api/children.php

# Create child
curl -X POST -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{"name":"John","birth_date":"2023-06-15","gender":"M"}' \
  http://localhost/BabyInfoWeb/api/children.php

# Get specific child
curl -b cookies.txt http://localhost/BabyInfoWeb/api/children.php?child_id=1

# Update child
curl -X PUT -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{"name":"John Doe"}' \
  http://localhost/BabyInfoWeb/api/children.php?child_id=1

# Delete child
curl -X DELETE -b cookies.txt \
  http://localhost/BabyInfoWeb/api/children.php?child_id=1
```

#### Timeline Events
```bash
# Get timeline events
curl -b cookies.txt \
  'http://localhost/BabyInfoWeb/api/timeline.php?child_id=1'

# Create event
curl -X POST -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{
    "child_id": 1,
    "title": "First smile",
    "event_type": "milestone",
    "description": "Baby smiled for the first time!",
    "event_date": "2024-01-15 10:30:00"
  }' \
  http://localhost/BabyInfoWeb/api/timeline.php
```

#### Schedules
```bash
# Get today's schedules
curl -b cookies.txt \
  'http://localhost/BabyInfoWeb/api/schedules.php?child_id=1&date=2024-01-20'

# Create schedule
curl -X POST -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{
    "child_id": 1,
    "schedule_type": "feeding",
    "start_time": "08:00:00",
    "end_time": "08:30:00",
    "scheduled_date": "2024-01-20",
    "notes": "Morning bottle feed"
  }' \
  http://localhost/BabyInfoWeb/api/schedules.php
```

#### Media Upload
```bash
# Upload photo
curl -X POST -b cookies.txt \
  -F 'child_id=1' \
  -F 'media_type=photo' \
  -F 'title=Baby Photo' \
  -F 'file=@/path/to/photo.jpg' \
  http://localhost/BabyInfoWeb/api/media.php
```

#### Medical Records
```bash
# Get medical records
curl -b cookies.txt \
  'http://localhost/BabyInfoWeb/api/medical.php?child_id=1'

# Create record
curl -X POST -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{
    "child_id": 1,
    "record_type": "vaccination",
    "title": "First vaccine",
    "record_date": "2024-01-15",
    "healthcare_provider": "Dr. Smith"
  }' \
  http://localhost/BabyInfoWeb/api/medical.php
```

#### Relationships
```bash
# Get child relationships
curl -b cookies.txt \
  'http://localhost/BabyInfoWeb/api/relationships.php?child_id=1'

# Create relationship
curl -X POST -b cookies.txt \
  -H 'Content-Type: application/json' \
  -d '{
    "child_id": 1,
    "related_child_id": 2,
    "relationship_type": "sibling"
  }' \
  http://localhost/BabyInfoWeb/api/relationships.php
```

## Feed URLs

```
# RSS feed
http://localhost/BabyInfoWeb/feeds/rss/1

# Atom feed
http://localhost/BabyInfoWeb/feeds/atom/1

# JSON feed
http://localhost/BabyInfoWeb/feeds/json/1
```

Replace `1` with the child ID.

## Database Backup

### Create Backup
```bash
mysqldump -u root babyinfoweb > backup.sql
```

### Restore from Backup
```bash
mysql -u root babyinfoweb < backup.sql
```

## Troubleshooting

### "Connection failed" Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config/config.php`
- Verify database user has proper permissions

### Upload Fails
- Check `uploads/media` directory exists and is writable
- Check file type is in allowed list (JPEG, PNG, GIF, MP4, MP3)
- Verify file size is under 50MB limit

### Session Expires Too Quickly
- Adjust `SESSION_TIMEOUT` in `config/config.php`
- Check PHP session settings in php.ini

### 404 Not Found on API Endpoints
- Ensure `.htaccess` is present in root directory
- Check Apache `mod_rewrite` is enabled
- Verify files match the routing pattern

## Security Notes

1. **Change the demo password** after first login
2. **Disable debug mode** in production by setting `APP_DEBUG = false`
3. **Use HTTPS** in production
4. **Restrict file uploads** to necessary types only
5. **Set strong database passwords** in production
6. **Keep PHP and MySQL updated**

## Development Tips

### Enable Debug Output
In `config/config.php`:
```php
define('APP_DEBUG', true);
```

### Test Email Feature
When implemented, use services like:
- SendGrid
- Mailgun
- SMTP for localhost testing

### Add Custom Routes
Edit `.htaccess` for custom routing rules

### Extended Logging
Use the `log_action()` function to track user activities:
```php
log_action('action_name', 'resource_type', $resource_id, $changes);
```

## Next Steps

### Implement Frontend Pages
- [ ] Create dashboard UI
- [ ] Create timeline view
- [ ] Create schedules UI
- [ ] Create media gallery
- [ ] Create medical records UI

### Extend Features
- [ ] GraphQL API layer
- [ ] Social media sharing
- [ ] Email notifications
- [ ] SMS alerts
- [ ] Mobile app
- [ ] Data export (PDF, CSV)

### Deployment
- [ ] Set up production server
- [ ] Configure HTTPS/SSL
- [ ] Set up database backups
- [ ] Configure email service
- [ ] Set up monitoring/logging

## Support

For issues or questions:
1. Check ARCHITECTURE.md for detailed documentation
2. Review individual class files for method documentation
3. Check database schema in db/schema.php
4. Review API endpoint files for examples

## File Size Limits

Default upload limits in XAMPP:
- Check `php.ini`:
  - `upload_max_filesize = 2M` (may need increase)
  - `post_max_size = 8M` (may need increase)

To increase limits, edit your PHP configuration and increase both values to at least 50M.

---

**Happy baby tracking! 👶**
