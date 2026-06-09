# Database Schema Reference

## Tables Overview

### families
Stores family/user account information
```sql
- id (INT, PK, auto_increment)
- username (VARCHAR 50, UNIQUE)
- email (VARCHAR 100, UNIQUE)
- password_hash (VARCHAR 255)
- first_name (VARCHAR 100)
- last_name (VARCHAR 100)
- phone (VARCHAR 20)
- profile_photo (VARCHAR 255)
- bio (TEXT)
- is_active (BOOLEAN)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
- last_login (TIMESTAMP)
```

### children
Stores child information
```sql
- id (INT, PK, auto_increment)
- family_id (INT, FK)
- name (VARCHAR 100)
- birth_date (DATE)
- gender (ENUM: M, F, Other)
- photo_path (VARCHAR 255)
- blood_type (VARCHAR 10)
- allergies (TEXT)
- notes (TEXT)
- is_active (BOOLEAN)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### timeline_events
Stores timeline events for each child
```sql
- id (INT, PK, auto_increment)
- child_id (INT, FK)
- title (VARCHAR 150)
- description (TEXT)
- event_type (ENUM: feeding, sleep, medical, milestone, photo, video, activity)
- media_path (VARCHAR 255)
- event_date (TIMESTAMP)
- is_shared (BOOLEAN)
- is_featured (BOOLEAN)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### schedules
Stores feeding, sleep, and activity schedules
```sql
- id (INT, PK, auto_increment)
- child_id (INT, FK)
- schedule_type (ENUM: feeding, sleep, activity, medical, other)
- start_time (TIME)
- end_time (TIME)
- scheduled_date (DATE)
- notes (TEXT)
- is_completed (BOOLEAN)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### media
Stores uploaded media files (photos, videos, audio)
```sql
- id (INT, PK, auto_increment)
- child_id (INT, FK)
- title (VARCHAR 150)
- description (TEXT)
- file_path (VARCHAR 255)
- media_type (ENUM: photo, video, audio, document)
- file_size (INT)
- duration (INT)
- mime_type (VARCHAR 100)
- is_shared (BOOLEAN)
- uploaded_date (TIMESTAMP)
- created_at (TIMESTAMP)
```

### medical_records
Stores medical and health information
```sql
- id (INT, PK, auto_increment)
- child_id (INT, FK)
- record_type (ENUM: vaccination, checkup, illness, medication, allergy, measurement)
- title (VARCHAR 150)
- description (TEXT)
- record_date (DATE)
- healthcare_provider (VARCHAR 150)
- notes (TEXT)
- attachment_path (VARCHAR 255)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### relationships
Stores relationships between children
```sql
- id (INT, PK, auto_increment)
- child_id (INT, FK)
- related_child_id (INT, FK)
- relationship_type (ENUM: sibling, cousin, friend, classmate, neighbor)
- created_at (TIMESTAMP)
```

### api_tokens
Stores API authentication tokens
```sql
- id (INT, PK, auto_increment)
- family_id (INT, FK)
- token (VARCHAR 255, UNIQUE)
- token_name (VARCHAR 100)
- scope (VARCHAR 255)
- last_used (TIMESTAMP)
- is_active (BOOLEAN)
- expires_at (TIMESTAMP)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### audit_log
Stores activity logs for audit trail
```sql
- id (INT, PK, auto_increment)
- family_id (INT, FK)
- action (VARCHAR 100)
- resource_type (VARCHAR 50)
- resource_id (INT)
- changes (JSON)
- ip_address (VARCHAR 45)
- user_agent (TEXT)
- created_at (TIMESTAMP)
```

### sharing
Stores information about shared resources
```sql
- id (INT, PK, auto_increment)
- timeline_event_id (INT, FK)
- media_id (INT, FK)
- shared_with_email (VARCHAR 100)
- share_type (ENUM: rss, link, social)
- is_public (BOOLEAN)
- access_token (VARCHAR 255)
- expires_at (TIMESTAMP)
- created_at (TIMESTAMP)
```

## Relationships

```
families (1) -----> (many) children
families (1) -----> (many) api_tokens
families (1) -----> (many) audit_log

children (1) -----> (many) timeline_events
children (1) -----> (many) schedules
children (1) -----> (many) media
children (1) -----> (many) medical_records
children (1) -----> (many) relationships

timeline_events (1) -----> (many) sharing
media (1) -----> (many) sharing
```

## Indexes

Indexes are created on frequently queried columns for performance:
- families: username, email, is_active
- children: family_id, birth_date
- timeline_events: child_id, event_type, event_date, is_featured
- schedules: child_id, scheduled_date, schedule_type
- media: child_id, media_type, uploaded_date
- medical_records: child_id, record_type, record_date
- relationships: child_id, related_child_id, relationship_type
- api_tokens: family_id, token, is_active
- audit_log: family_id, action, created_at

## Important Notes

1. **Foreign Keys** - All child tables reference families via ON DELETE CASCADE
2. **Timestamps** - All tables have created_at/updated_at for tracking
3. **Soft Deletes** - Consider using is_active flag instead of hard deletes
4. **Encryption** - Passwords are hashed with bcrypt, never stored in plain text
5. **UTF-8MB4** - Database uses utf8mb4 for full Unicode support

## Example Queries

### Get all children for a family
```sql
SELECT * FROM children WHERE family_id = 1 ORDER BY birth_date DESC;
```

### Get timeline events for a child in date range
```sql
SELECT * FROM timeline_events 
WHERE child_id = 1 
AND event_date BETWEEN '2024-01-01' AND '2024-12-31'
ORDER BY event_date DESC;
```

### Get today's schedules
```sql
SELECT * FROM schedules 
WHERE child_id = 1 
AND scheduled_date = CURDATE()
ORDER BY start_time ASC;
```

### Get medical records by type
```sql
SELECT * FROM medical_records 
WHERE child_id = 1 
AND record_type = 'vaccination'
ORDER BY record_date DESC;
```

### Get related children
```sql
SELECT c.id, c.name, r.relationship_type 
FROM relationships r 
JOIN children c ON r.related_child_id = c.id 
WHERE r.child_id = 1;
```

### Get activity log for a family
```sql
SELECT * FROM audit_log 
WHERE family_id = 1 
ORDER BY created_at DESC 
LIMIT 100;
```

### Calculate storage used by family
```sql
SELECT SUM(m.file_size) as total_storage 
FROM media m 
JOIN children c ON m.child_id = c.id 
WHERE c.family_id = 1;
```
