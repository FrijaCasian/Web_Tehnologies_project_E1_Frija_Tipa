<?php
/**
 * Medical Model - Handles medical records and health information
 */

class Medical {
    private $db;
    public $id;
    public $child_id;
    public $record_type;
    public $title;
    public $description;
    public $record_date;
    public $healthcare_provider;
    public $notes;
    public $created_at;

    const RECORD_TYPES = ['vaccination', 'checkup', 'illness', 'medication', 'allergy', 'measurement'];

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a new medical record
     * @param int $child_id Child ID
     * @param string $record_type Type of medical record
     * @param string $title Record title
     * @param string $record_date Date of record
     * @param string|null $description Description
     * @param string|null $healthcare_provider Provider name
     * @param string|null $notes Additional notes
     * @return int|false Record ID if successful
     */
    public function create($child_id, $record_type, $title, $record_date, $description = null, $healthcare_provider = null, $notes = null) {
        if (!in_array($record_type, self::RECORD_TYPES)) {
            return false;
        }

        $sql = "INSERT INTO medical_records (child_id, record_type, title, description, record_date, healthcare_provider, notes, created_at) 
                VALUES (:child_id, :record_type, :title, :description, :record_date, :healthcare_provider, :notes, NOW())";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':record_type' => $record_type,
            ':title' => $title,
            ':description' => $description,
            ':record_date' => $record_date,
            ':healthcare_provider' => $healthcare_provider,
            ':notes' => $notes
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get medical records for a child
     * @param int $child_id Child ID
     * @return array Medical records
     */
    public function getByChildId($child_id) {
        $sql = "SELECT * FROM medical_records 
                WHERE child_id = :child_id 
                ORDER BY record_date DESC";

        if ($this->db->query($sql, [':child_id' => $child_id])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get medical records by type
     * @param int $child_id Child ID
     * @param string $record_type Type of record
     * @return array Medical records of specified type
     */
    public function getByType($child_id, $record_type) {
        if (!in_array($record_type, self::RECORD_TYPES)) {
            return [];
        }

        $sql = "SELECT * FROM medical_records 
                WHERE child_id = :child_id AND record_type = :record_type 
                ORDER BY record_date DESC";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':record_type' => $record_type
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get single medical record
     * @param int $id Record ID
     * @return array|false Record data
     */
    public function getById($id) {
        $sql = "SELECT * FROM medical_records WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            return $this->db->fetch();
        }
        return false;
    }

    /**
     * Update medical record
     * @param int $id Record ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['title', 'description', 'healthcare_provider', 'notes'];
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

        $sql = "UPDATE medical_records SET " . implode(', ', $update_parts) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Delete medical record
     * @param int $id Record ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM medical_records WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }
}
?>
