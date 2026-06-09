<?php
/**
 * Media Model - Handles media files (photos, videos, audio)
 */

class Media {
    private $db;
    public $id;
    public $child_id;
    public $title;
    public $description;
    public $file_path;
    public $media_type;
    public $file_size;
    public $uploaded_date;
    public $created_at;

    const MEDIA_TYPES = ['photo', 'video', 'audio', 'document'];

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a new media record
     * @param int $child_id Child ID
     * @param string $title Media title
     * @param string $media_type Type of media
     * @param string $file_path Path to file
     * @param int|null $file_size File size in bytes
     * @param string|null $description Media description
     * @return int|false Media ID if successful
     */
    public function create($child_id, $title, $media_type, $file_path, $file_size = null, $description = null) {
        if (!in_array($media_type, self::MEDIA_TYPES)) {
            return false;
        }

        $sql = "INSERT INTO media (child_id, title, description, file_path, media_type, file_size, uploaded_date, created_at) 
                VALUES (:child_id, :title, :description, :file_path, :media_type, :file_size, NOW(), NOW())";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':title' => $title,
            ':description' => $description,
            ':file_path' => $file_path,
            ':media_type' => $media_type,
            ':file_size' => $file_size
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get all media for a child
     * @param int $child_id Child ID
     * @param int $limit Number of items to fetch
     * @param int $offset Pagination offset
     * @return array Media files
     */
    public function getByChildId($child_id, $limit = 50, $offset = 0) {
        $sql = "SELECT * FROM media 
                WHERE child_id = :child_id 
                ORDER BY uploaded_date DESC 
                LIMIT :limit OFFSET :offset";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':limit' => (int)$limit,
            ':offset' => (int)$offset
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get media by type
     * @param int $child_id Child ID
     * @param string $media_type Type of media
     * @return array Media files
     */
    public function getByType($child_id, $media_type) {
        if (!in_array($media_type, self::MEDIA_TYPES)) {
            return [];
        }

        $sql = "SELECT * FROM media 
                WHERE child_id = :child_id AND media_type = :media_type 
                ORDER BY uploaded_date DESC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':media_type' => $media_type
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get single media item
     * @param int $id Media ID
     * @return array|false Media data
     */
    public function getById($id) {
        $sql = "SELECT * FROM media WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            return $this->db->fetch();
        }
        return false;
    }

    /**
     * Update media
     * @param int $id Media ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['title', 'description'];
        $update_parts = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed_fields)) {
                $update_parts[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }

        if (empty($update_parts)) {
            return false;
        }

        $sql = "UPDATE media SET " . implode(', ', $update_parts) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Delete media record and file
     * @param int $id Media ID
     * @return bool Success status
     */
    public function delete($id) {
        $media = $this->getById($id);
        if ($media && file_exists($media['file_path'])) {
            unlink($media['file_path']);
        }

        $sql = "DELETE FROM media WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    /**
     * Get total storage used by family
     * @param int $family_id Family ID
     * @return int Total bytes used
     */
    public function getTotalStorageUsed($family_id) {
        $sql = "SELECT SUM(m.file_size) as total 
                FROM media m 
                JOIN children c ON m.child_id = c.id 
                WHERE c.family_id = :family_id";

        if ($this->db->query($sql, [':family_id' => $family_id])) {
            $result = $this->db->fetch();
            return $result['total'] ?? 0;
        }
        return 0;
    }
}
?>
