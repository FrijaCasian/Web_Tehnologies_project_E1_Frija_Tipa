<?php
/**
 * Timeline Model - Handles timeline events
 */

class Timeline {
    private $db;
    public $id;
    public $child_id;
    public $title;
    public $description;
    public $event_type;
    public $media_path;
    public $event_date;
    public $created_at;

    const EVENT_TYPES = ['feeding', 'sleep', 'medical', 'milestone', 'photo', 'video', 'activity'];

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a timeline event
     * @param int $child_id Child ID
     * @param string $title Event title
     * @param string $event_type Type of event
     * @param string $description Event description
     * @param string|null $media_path Path to media file
     * @param string|null $event_date Event date (default: now)
     * @return int|false Event ID if successful
     */
    public function create($child_id, $title, $event_type, $description = null, $media_path = null, $event_date = null) {
        if (!in_array($event_type, self::EVENT_TYPES)) {
            return false;
        }

        if ($event_date === null) {
            $event_date = date('Y-m-d H:i:s');
        }

        $sql = "INSERT INTO timeline_events (child_id, title, event_type, description, media_path, event_date, created_at) 
                VALUES (:child_id, :title, :event_type, :description, :media_path, :event_date, NOW())";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':title' => $title,
            ':event_type' => $event_type,
            ':description' => $description,
            ':media_path' => $media_path,
            ':event_date' => $event_date
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get timeline events for a child
     * @param int $child_id Child ID
     * @param int $limit Number of events to fetch
     * @param int $offset Pagination offset
     * @return array Timeline events
     */
    public function getByChildId($child_id, $limit = 50, $offset = 0) {
        $sql = "SELECT * FROM timeline_events 
                WHERE child_id = :child_id 
                ORDER BY event_date DESC 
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
     * Get all timeline events for a family
     * @param int $family_id Family ID
     * @return array Timeline events
     */
    public function getByFamilyId($family_id) {
        $sql = "SELECT te.* FROM timeline_events te
                JOIN children c ON te.child_id = c.id
                WHERE c.family_id = :family_id
                ORDER BY te.event_date DESC";

        if ($this->db->query($sql, [':family_id' => $family_id])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get events by type
     * @param int $child_id Child ID
     * @param string $event_type Event type
     * @return array Events of specified type
     */
    public function getByType($child_id, $event_type) {
        if (!in_array($event_type, self::EVENT_TYPES)) {
            return [];
        }

        $sql = "SELECT * FROM timeline_events 
                WHERE child_id = :child_id AND event_type = :event_type 
                ORDER BY event_date DESC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':event_type' => $event_type
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get events in date range
     * @param int $child_id Child ID
     * @param string $start_date Start date
     * @param string $end_date End date
     * @return array Events in range
     */
    public function getByDateRange($child_id, $start_date, $end_date) {
        $sql = "SELECT * FROM timeline_events 
                WHERE child_id = :child_id 
                AND event_date BETWEEN :start_date AND :end_date 
                ORDER BY event_date DESC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':start_date' => $start_date,
            ':end_date' => $end_date
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get single event
     * @param int $id Event ID
     * @return array|false Event data
     */
    public function getById($id) {
        $sql = "SELECT * FROM timeline_events WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            return $this->db->fetch();
        }
        return false;
    }

    /**
     * Update timeline event
     * @param int $id Event ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['title', 'description', 'event_type', 'media_path', 'event_date'];
        $update_parts = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed_fields)) {
                if ($key === 'event_type' && !in_array($value, self::EVENT_TYPES)) {
                    continue;
                }
                $update_parts[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }

        if (empty($update_parts)) {
            return false;
        }

        $sql = "UPDATE timeline_events SET " . implode(', ', $update_parts) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Delete timeline event
     * @param int $id Event ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM timeline_events WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    /**
     * Get event count for child
     * @param int $child_id Child ID
     * @return int Event count
     */
    public function getCount($child_id) {
        $sql = "SELECT COUNT(*) as count FROM timeline_events WHERE child_id = :child_id";

        if ($this->db->query($sql, [':child_id' => $child_id])) {
            $result = $this->db->fetch();
            return $result['count'];
        }
        return 0;
    }
}
?>
