<?php
/**
 * User Model - Handles family/user operations
 */

class User {
    private $db;
    private $column_cache = [];
    public $id;
    public $username;
    public $email;
    public $password_hash;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Check if a column exists in the families table.
     * @param string $column Column name
     * @return bool
     */
    private function hasColumn($column) {
        if (!preg_match('/^[A-Za-z0-9_]+$/', $column)) {
            return false;
        }

        if (isset($this->column_cache[$column])) {
            return $this->column_cache[$column];
        }

        $sql = "SHOW COLUMNS FROM families LIKE '" . $column . "'";
        if ($this->db->query($sql)) {
            $this->column_cache[$column] = $this->db->fetch() !== false;
        } else {
            $this->column_cache[$column] = false;
        }

        return $this->column_cache[$column];
    }

    /**
     * Build the select fields string for users.
     * @return string
     */
    private function getSelectFields() {
        $fields = ['id', 'username', 'email', 'password_hash'];
        if ($this->hasColumn('role')) {
            $fields[] = 'role';
        }
        return implode(', ', $fields);
    }

    /**
     * Create a new user account
     * @param string $username
     * @param string $email
     * @param string $password
     * @return bool|int User ID if successful, false otherwise
     */
    public function register($username, $email, $password) {
        // Validate inputs
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            return false;
        }

        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO families (username, email, password_hash, created_at) 
                VALUES (:username, :email, :password_hash, NOW())";

        if ($this->db->query($sql, [
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $password_hash
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Authenticate user login
     * @param string $username
     * @param string $password
     * @return array|false User data if successful, false otherwise
     */
    public function login($username, $password) {
        $fields = $this->getSelectFields();
        $sql = "SELECT {$fields} FROM families WHERE username = :username LIMIT 1";

        if ($this->db->query($sql, [':username' => $username])) {
            $user = $this->db->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                if (!isset($user['role'])) {
                    $user['role'] = 'family';
                }
                return $user;
            }
        }
        return false;
    }

    /**
     * Get user by ID
     * @param int $id User ID
     * @return array|false User data
     */
    public function getById($id) {
        $fields = ['id', 'username', 'email', 'created_at', 'updated_at'];
        if ($this->hasColumn('role')) {
            $fields[] = 'role';
        }
        $sql = "SELECT " . implode(', ', $fields) . " FROM families WHERE id = :id LIMIT 1";

        if ($this->db->query($sql, [':id' => $id])) {
            $user = $this->db->fetch();
            if ($user && !isset($user['role'])) {
                $user['role'] = 'family';
            }
            return $user;
        }
        return false;
    }

    /**
     * Update user profile
     * @param int $id User ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        $allowed_fields = ['email', 'username'];
        if ($this->hasColumn('role')) {
            $allowed_fields[] = 'role';
        }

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

        $sql = "UPDATE families SET " . implode(', ', $update_parts) . ", updated_at = NOW() WHERE id = :id";
        return $this->db->query($sql, $params);
    }

    /**
     * Get all users
     * @return array
     */
    public function getAll() {
        $fields = ['id', 'username', 'email', 'is_active', 'created_at', 'updated_at'];
        if ($this->hasColumn('role')) {
            array_splice($fields, 3, 0, 'role');
        }
        $sql = "SELECT " . implode(', ', $fields) . " FROM families ORDER BY created_at DESC";
        if ($this->db->query($sql)) {
            $users = $this->db->fetchAll();
            if (!$this->hasColumn('role')) {
                foreach ($users as &$user) {
                    $user['role'] = 'family';
                }
            }
            return $users;
        }
        return [];
    }

    /**
     * Set user role
     * @param int $id User ID
     * @param string $role Role value
     * @return bool Success status
     */
    public function setRole($id, $role) {
        $allowed_roles = ['family', 'admin'];
        if (!in_array($role, $allowed_roles, true) || !$this->hasColumn('role')) {
            return false;
        }

        $sql = "UPDATE families SET role = :role, updated_at = NOW() WHERE id = :id";
        return $this->db->query($sql, [':id' => $id, ':role' => $role]);
    }

    /**
     * Change user password
     * @param int $id User ID
     * @param string $new_password
     * @return bool Success status
     */
    public function changePassword($id, $new_password) {
        if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
            return false;
        }

        $password_hash = password_hash($new_password, PASSWORD_BCRYPT);
        $sql = "UPDATE families SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id";

        return $this->db->query($sql, [
            ':id' => $id,
            ':password_hash' => $password_hash
        ]);
    }

    /**
     * Check if username exists
     * @param string $username
     * @return bool
     */
    public function userExists($username) {
        $sql = "SELECT id FROM families WHERE username = :username LIMIT 1";

        if ($this->db->query($sql, [':username' => $username])) {
            return $this->db->fetch() !== false;
        }
        return false;
    }

    /**
     * Delete user account
     * @param int $id User ID
     * @return bool Success status
     */
    public function delete($id) {
        $sql = "DELETE FROM families WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }
}
?>
