<?php
/**
 * Relationship Model - Handles child relationships (siblings, cousins, classmates, etc.)
 */

class Relationship {
    private $db;
    public $id;
    public $child_id;
    public $related_child_id;
    public $relationship_type;
    public $created_at;

    const RELATIONSHIP_TYPES = ['sibling', 'cousin', 'friend', 'classmate', 'neighbor'];

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create a relationship between two children
     * @param int $child_id Child ID
     * @param int $related_child_id Related child ID
     * @param string $relationship_type Type of relationship
     * @return int|false Relationship ID if successful
     */
    public function create($child_id, $related_child_id, $relationship_type) {
        if (!in_array($relationship_type, self::RELATIONSHIP_TYPES)) {
            return false;
        }

        if ($child_id === $related_child_id) {
            return false;
        }

        // Check if relationship already exists
        if ($this->relationshipExists($child_id, $related_child_id)) {
            return false;
        }

        $sql = "INSERT INTO relationships (child_id, related_child_id, relationship_type, created_at) 
                VALUES (:child_id, :related_child_id, :relationship_type, NOW())";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':related_child_id' => $related_child_id,
            ':relationship_type' => $relationship_type
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Get all related children
     * @param int $child_id Child ID
     * @return array Related children with relationship info
     */
    public function getRelatedChildren($child_id) {
        $sql = "SELECT c.id, c.name, c.birth_date, r.relationship_type 
                FROM relationships r 
                JOIN children c ON r.related_child_id = c.id 
                WHERE r.child_id = :child_id
                ORDER BY c.name";

        if ($this->db->query($sql, [':child_id' => $child_id])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Get related children by type
     * @param int $child_id Child ID
     * @param string $relationship_type Type of relationship
     * @return array Related children
     */
    public function getByType($child_id, $relationship_type) {
        if (!in_array($relationship_type, self::RELATIONSHIP_TYPES)) {
            return [];
        }

        $sql = "SELECT c.id, c.name, c.birth_date, r.relationship_type 
                FROM relationships r 
                JOIN children c ON r.related_child_id = c.id 
                WHERE r.child_id = :child_id AND r.relationship_type = :relationship_type
                ORDER BY c.name";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':relationship_type' => $relationship_type
        ])) {
            return $this->db->fetchAll();
        }
        return [];
    }

    /**
     * Check if relationship exists
     * @param int $child_id Child ID
     * @param int $related_child_id Related child ID
     * @return bool
     */
    public function relationshipExists($child_id, $related_child_id) {
        $sql = "SELECT id FROM relationships 
                WHERE (child_id = :child_id AND related_child_id = :related_child_id)
                OR (child_id = :related_child_id AND related_child_id = :child_id)
                LIMIT 1";

        if ($this->db->query($sql, [
            ':child_id' => $child_id,
            ':related_child_id' => $related_child_id
        ])) {
            return $this->db->fetch() !== false;
        }
        return false;
    }

    /**
     * Delete relationship
     * @param int $id Relationship ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM relationships WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    /**
     * Delete relationship by children IDs
     * @param int $child_id Child ID
     * @param int $related_child_id Related child ID
     * @return bool Success status
     */
    public function deleteByChildren($child_id, $related_child_id) {
        $sql = "DELETE FROM relationships 
                WHERE (child_id = :child_id AND related_child_id = :related_child_id)
                OR (child_id = :related_child_id AND related_child_id = :child_id)";

        return $this->db->query($sql, [
            ':child_id' => $child_id,
            ':related_child_id' => $related_child_id
        ]);
    }
}
?>
