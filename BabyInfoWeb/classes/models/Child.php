<?php
/**
 * Child Model - Handles child/children operations
 */

class Child {
    private $db;
    public $id;
    public $family_id;
    public $name;
    public $birth_date;
    public $gender;
    public $photo_path;
    public $created_at;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a new child record
     * @param int $family_id Family ID
     * @param string $name Child's name
     * @param string $birth_date Birth date (Y-m-d)
     * @param string $gender Gender (M/F)
     * @param string $photo_path Photo path
     * @return int|false Child ID if successful, false otherwise
     */
    public function create($family_id, $name, $birth_date, $gender = null, $photo_path = null) {
        $sql = "INSERT INTO children (family_id, name, birth_date, gender, photo_path, created_at) 
                VALUES (:family_id, :name, :birth_date, :gender, :photo_path, NOW())";

        if ($this->db->query($sql, [
            ':family_id' => $family_id,
            ':name' => $name,
            ':birth_date' => $birth_date,
            ':gender' => $gender,
            ':photo_path' => $photo_path
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get child by ID
     * @param int $id Child ID
     * @return array|false Child data
     */
    public function getById($id) {
        $sql = "SELECT * FROM children WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            return $this->db->fetch();
        }
        return false;
    }

    /**
     * Get all children for a family
     * @param int $family_id Family ID
     * @return array Array of children
     */
    public function getByFamilyId($family_id) {
        $sql = "SELECT * FROM children WHERE family_id = :family_id ORDER BY birth_date DESC";

        if ($this->db->query($sql, [':family_id' => $family_id])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Update child information
     * @param int $id Child ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['name', 'birth_date', 'gender', 'photo_path'];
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

        $sql = "UPDATE children SET " . implode(', ', $update_parts) . " WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Delete a child record
     * @param int $id Child ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM children WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    /**
     * Calculate child's age in months
     * @param string $birth_date Birth date
     * @return int Age in months
     */
    public function getAgeInMonths($birth_date) {
        $birth = new DateTime($birth_date);
        $today = new DateTime();
        $interval = $today->diff($birth);
        return ($interval->y * 12) + $interval->m;
    }

    /**
     * Get child's age group
     * @param string $birth_date Birth date
     * @return string Age group (infant, toddler, preschool, etc.)
     */
    public function getAgeGroup($birth_date) {
        $months = $this->getAgeInMonths($birth_date);

        if ($months < 12) {
            return 'infant';
        } elseif ($months < 36) {
            return 'toddler';
        } elseif ($months < 72) {
            return 'preschool';
        } else {
            return 'school';
        }
    }
}
?>
