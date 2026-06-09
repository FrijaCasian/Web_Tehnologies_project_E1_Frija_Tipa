# BabyInfoWeb - Complete Project Architecture

## Overview
BabyInfoWeb is a comprehensive web application for managing child care information including feeding schedules, sleep schedules, medical records, media galleries, timelines, and social relationships.

## Project Structure

```
BabyInfoWeb/
├── config/                 # Configuration files
│   └── config.php         # Main application configuration
├── classes/               # Core PHP classes
│   ├── Database.php       # PDO database connection
│   ├── models/            # Data models
│   │   ├── User.php       # Family/user model
│   │   ├── Child.php      # Child model
│   │   ├── Timeline.php   # Timeline events model
│   │   ├── Schedule.php   # Feeding/sleep schedules model
│   │   ├── Media.php      # Photos, videos, audio model
│   │   ├── Medical.php    # Medical records model
│   │   └── Relationship.php # Child relationships model
│   └── services/          # Business logic services
│       ├── AuthService.php    # Authentication & session management
│       ├── UploadService.php  # File upload handling
│       ├── RSSService.php     # RSS/Atom/JSON feed generation
│       └── APIResponse.php    # Standardized API responses
├── api/                   # REST API endpoints
│   ├── index.php         # API initialization
│   ├── children.php      # Children CRUD endpoints
│   ├── timeline.php      # Timeline events endpoints
│   ├── schedules.php     # Schedules endpoints
│   └── media.php         # Media endpoints
├── controllers/          # Application controllers (for future use)
├── views/               # Template files (for future use)
├── public/              # Static assets
│   ├── css/            # Stylesheets
│   └── js/             # JavaScript files
├── includes/           # Shared includes
│   └── bootstrap.php   # Application bootstrap
├── uploads/            # User-uploaded media
│   └── media/         # Media directory
├── db/                # Database-related files
│   └── schema.php     # Database schema definition
├── install.php        # Installation/setup script
└── README.md         # This file
```

## Database Schema

### Core Tables

**families** - User accounts
- Stores family/user credentials and profile information
- Supports multiple parents/users per family

**children** - Child records
- Birth date, gender, medical info
- Linked to families

**timeline_events** - Timeline events
- Types: feeding, sleep, medical, milestone, photo, video, activity
- Can include media attachments
- Featured/shared flags

**schedules** - Feeding and sleep schedules
- Types: feeding, sleep, activity, medical, other
- Date-based scheduling

**media** - Photos, videos, audio files
- Types: photo, video, audio, document
- File management and metadata

**medical_records** - Health information
- Types: vaccination, checkup, illness, medication, allergy, measurement
- Healthcare provider tracking

**relationships** - Child relationships
- Types: sibling, cousin, friend, classmate, neighbor
- Tracks connections between children

### Supporting Tables

- **api_tokens** - API authentication tokens
- **audit_log** - Activity logging
- **sharing** - Public sharing and RSS configuration

## Quick Start

### 1. Installation

```bash
# Copy files to xampp/htdocs/BabyInfoWeb
cp -r BabyInfoWeb /path/to/xampp/htdocs/

# Access installation script
# Visit: http://localhost/BabyInfoWeb/install.php
```

The installation script will:
- Create the database
- Create all required tables
- Insert test data

### 2. Configuration

Edit `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Your MySQL password
define('DB_NAME', 'babyinfoweb');
define('APP_URL', 'http://localhost/BabyInfoWeb');
```

### 3. Directory Permissions

```bash
chmod 755 uploads/media
chmod 755 includes
```

### 4. Test Account

After installation, you can login with:
- **Username**: demo_family
- **Password**: 123456

## API Documentation

### Authentication

All API endpoints require authentication via session cookie.

### Base URL
```
http://localhost/BabyInfoWeb/api/
```

### Endpoints

#### Children
```
GET    /api/children              - Get all children
POST   /api/children              - Create child
GET    /api/children/{id}         - Get specific child
PUT    /api/children/{id}         - Update child
DELETE /api/children/{id}         - Delete child
```

#### Timeline
```
GET    /api/timeline?child_id=1   - Get timeline events
POST   /api/timeline              - Create timeline event
GET    /api/timeline/{id}         - Get specific event
PUT    /api/timeline/{id}         - Update event
DELETE /api/timeline/{id}         - Delete event
```

#### Schedules
```
GET    /api/schedules?child_id=1              - Get schedules
GET    /api/schedules?child_id=1&date=2024-01-01  - Get schedules for date
POST   /api/schedules             - Create schedule
PUT    /api/schedules/{id}        - Update schedule
DELETE /api/schedules/{id}        - Delete schedule
```

#### Media
```
GET    /api/media?child_id=1      - Get media files
POST   /api/media                 - Upload media
DELETE /api/media/{id}            - Delete media
```

### Request/Response Format

**Success Response** (200)
```json
{
  "success": true,
  "message": "Success",
  "data": { /* response data */ }
}
```

**Error Response** (400, 401, 404, etc.)
```json
{
  "success": false,
  "message": "Error message",
  "errors": null
}
```

### Example API Call

```bash
# Login (sets session cookie)
curl -X POST http://localhost/BabyInfoWeb/login.php \
  -d 'username=demo_family&password=123456'

# Get children
curl -X GET http://localhost/BabyInfoWeb/api/children \
  -H 'Cookie: [session cookie]'

# Create timeline event
curl -X POST http://localhost/BabyInfoWeb/api/timeline \
  -H 'Content-Type: application/json' \
  -d '{
    "child_id": 1,
    "title": "First smile",
    "event_type": "milestone",
    "description": "Baby smiled for the first time!"
  }'

# Upload media
curl -X POST http://localhost/BabyInfoWeb/api/media \
  -F 'child_id=1' \
  -F 'media_type=photo' \
  -F 'title=First Photo' \
  -F 'file=@/path/to/photo.jpg'
```

## RSS Feeds

Generate RSS feeds for each child's timeline:

```
/feeds/rss/{child_id}      - RSS 2.0 feed
/feeds/atom/{child_id}     - Atom feed
/feeds/json/{child_id}     - JSON Feed
```

## Class Architecture

### Models
Each model handles a specific data entity:
- **User**: Family account management
- **Child**: Child information
- **Timeline**: Timeline events
- **Schedule**: Feeding/sleep schedules
- **Media**: File management
- **Medical**: Medical records
- **Relationship**: Child relationships

### Services
Business logic components:
- **AuthService**: Authentication, session management
- **UploadService**: File upload validation and storage
- **RSSService**: Feed generation
- **APIResponse**: Standardized API responses

## Security Features

- PDO prepared statements (SQL injection protection)
- Password hashing with bcrypt
- Session-based authentication with timeout
- File type validation for uploads
- File size limits
- Resource ownership verification
- CORS headers for API

## File Upload

**Configuration** (in `config/config.php`):
- Max file size: 50MB
- Allowed types: JPEG, PNG, GIF, MP4, MP3
- Destination: `uploads/media/child_{id}/`

**Upload via API**:
```bash
curl -X POST http://localhost/BabyInfoWeb/api/media \
  -F 'child_id=1' \
  -F 'media_type=photo' \
  -F 'title=Family Photo' \
  -F 'file=@photo.jpg'
```

## Development

### Adding a New Feature

1. **Create Model** in `classes/models/`
2. **Create Service** (if needed) in `classes/services/`
3. **Create API Endpoint** in `api/`
4. **Update Database Schema** in `db/schema.php`

### Helper Functions

Available in `includes/bootstrap.php`:

```php
require_auth()           // Require authentication
get_user_id()           // Get current user ID
log_action()            // Log user action
dd($var)               // Dump and die
dump($var)             // Dump variable
```

## Testing

### Test User Credentials
- Username: `demo_family`
- Password: `123456`

### Test Data
The installation script creates test families and children.

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `config/config.php`
- Ensure database user has proper permissions

### Upload Failures
- Check `uploads/media` directory exists and is writable
- Verify file type is allowed
- Check file size limits

### Authentication Issues
- Clear browser cookies
- Check session.save_path has write permissions
- Verify SESSION_TIMEOUT is not expired

## Future Enhancements

- GraphQL API layer
- Social media sharing (Facebook, Instagram, WhatsApp)
- Advanced analytics and reports
- Multi-family sharing features
- Mobile native app
- Email notifications
- Two-factor authentication

## Support & Documentation

For more information, check:
- Individual model files for method documentation
- API endpoint files for endpoint-specific docs
- config/config.php for configuration options

## License

[Specify your license here]

## Contact

For questions or issues, please contact [your contact info]
