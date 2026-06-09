<?php
/**
 * Schedule Model - Handles feeding and sleep schedules
 */

class Schedule {
    private $db;
    public $id;
    public $child_id;
    public $schedule_type;
    public $start_time;
    public $end_time;
    public $notes;
    public $scheduled_date;
    public $is_completed;

    const SCHEDULE_TYPES = ['feeding', 'sleep', 'activity', 'medical', 'other'];

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a new schedule entry
     * @param int $child_id Child ID
     * @param string $schedule_type Type of schedule
     * @param string $start_time Start time
     * @param string $end_time End time
     * @param string $scheduled_date Date of schedule
     * @param string|null $notes Additional notes
     * @return int|false Schedule ID if successful
     */
    public function create($child_id, $schedule_type, $start_time, $end_time, $scheduled_date, $notes = null) {
        if (!in_array($schedule_type, self::SCHEDULE_TYPES)) {
            return false;
        }

        $sql = "INSERT INTO schedules (child_id, schedule_type, start_time, end_time, scheduled_date, notes, is_completed, created_at) 
                VALUES (:child_id, :schedule_type, :start_time, :end_time, :scheduled_date, :notes, 0, NOW())";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':schedule_type' => $schedule_type,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':scheduled_date' => $scheduled_date,
            ':notes' => $notes
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get schedules for a child on a specific date
     * @param int $child_id Child ID
     * @param string $date Date in Y-m-d format
     * @return array Schedules for that day
     */
    public function getByDate($child_id, $date) {
        $sql = "SELECT * FROM schedules 
                WHERE child_id = :child_id AND scheduled_date = :date 
                ORDER BY start_time ASC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':date' => $date
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get schedules by type
     * @param int $child_id Child ID
     * @param string $schedule_type Type of schedule
     * @param int $days Number of days to look ahead
     * @return array Schedules of specified type
     */
    public function getByType($child_id, $schedule_type, $days = 7) {
        if (!in_array($schedule_type, self::SCHEDULE_TYPES)) {
            return [];
        }

        $sql = "SELECT * FROM schedules 
                WHERE child_id = :child_id 
                AND schedule_type = :schedule_type 
                AND scheduled_date >= CURDATE() 
                AND scheduled_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
                ORDER BY scheduled_date ASC, start_time ASC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':schedule_type' => $schedule_type,
            ':days' => (int)$days
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get upcoming schedules
     * @param int $child_id Child ID
     * @param int $days Days ahead to fetch
     * @return array Upcoming schedules
     */
    public function getUpcoming($child_id, $days = 7) {
        $sql = "SELECT * FROM schedules 
                WHERE child_id = :child_id 
                AND scheduled_date >= CURDATE() 
                AND scheduled_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
                ORDER BY scheduled_date ASC, start_time ASC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':days' => (int)$days
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get single schedule
     * @param int $id Schedule ID
     * @return array|false Schedule data
     */
    public function getById($id) {
        $sql = "SELECT * FROM schedules WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            return $this->db->fetch();
        }
        return false;
    }

    /**
     * Update schedule
     * @param int $id Schedule ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['schedule_type', 'start_time', 'end_time', 'notes', 'is_completed'];
        $update_parts = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed_fields)) {
                if ($key === 'schedule_type' && !in_array($value, self::SCHEDULE_TYPES)) {
                    continue;
                }
                $update_parts[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }

        if (empty($update_parts)) {
            return false;
        }

        $sql = "UPDATE schedules SET " . implode(', ', $update_parts) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Mark schedule as completed
     * @param int $id Schedule ID
     * @return bool Success status
     */
    public function markCompleted($id) {
        $sql = "UPDATE schedules SET is_completed = 1 WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    /**
     * Delete schedule
     * @param int $id Schedule ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM schedules WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }
}
?>
