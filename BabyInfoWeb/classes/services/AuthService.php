<?php
/**
 * Authentication Service
 * Handles user authentication, session management, and security
 */

class AuthService {
    private $db;
    private $userModel;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }

    /**
     * Register a new user
     * @param string $username
     * @param string $email
     * @param string $password
     * @return array Response with status and message
     */
    public function register($username, $email, $password, $password_confirm) {
        // Validate inputs
        if (empty($username) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($password !== $password_confirm) {
            return ['success' => false, 'message' => 'Passwords do not match'];
        }

        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            return ['success' => false, 'message' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if ($this->userModel->userExists($username)) {
            return ['success' => false, 'message' => 'Username already exists'];
        }

        $user_id = $this->userModel->register($username, $email, $password);

        if ($user_id) {
            return ['success' => true, 'message' => 'Registration successful', 'user_id' => $user_id];
        }

        return ['success' => false, 'message' => 'Registration failed'];
    }

    /**
     * Authenticate user login
     * @param string $username
     * @param string $password
     * @return array Response with status and user data
     */
    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required'];
        }

        $user = $this->userModel->login($username, $password);

        if ($user) {
            // Start session
            $this->startSession($user['id'], $user['username'], $user['email'], $user['role']);
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        }

        return ['success' => false, 'message' => 'Invalid username or password'];
    }

    /**
     * Start authenticated session
     * @param int $user_id
     * @param string $username
     * @param string $email
     */
    private function startSession($user_id, $username, $email, $role = 'family') {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }

        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
        $_SESSION['login_time'] = time();
    }

    /**
     * Check if user is authenticated
     * @return bool
     */
    public function isAuthenticated() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }

        return isset($_SESSION['user_id']) && isset($_SESSION['login_time']);
    }

    /**
     * Get current user ID
     * @return int|null
     */
    public function getCurrentUserId() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }

        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user data
     * @return array|null
     */
    public function getCurrentUser() {
        if (!$this->isAuthenticated()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'] ?? 'family'
        ];
    }

    /**
     * Check if the current user is an administrator
     * @return bool
     */
    public function isAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }

        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /**
     * Check session timeout
     * @return bool True if session is valid
     */
    public function checkSessionTimeout() {
        if (!$this->isAuthenticated()) {
            return false;
        }

        if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
            $this->logout();
            return false;
        }

        // Update login time
        $_SESSION['login_time'] = time();
        return true;
    }

    /**
     * Logout user
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
        }

        session_destroy();
    }

    /**
     * Change password
     * @param int $user_id User ID
     * @param string $old_password Current password
     * @param string $new_password New password
     * @return array Response
     */
    public function changePassword($user_id, $old_password, $new_password) {
        $user = $this->userModel->getById($user_id);

        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        if (strlen($new_password) < PASSWORD_MIN_LENGTH) {
            return ['success' => false, 'message' => 'New password must be at least ' . PASSWORD_MIN_LENGTH . ' characters'];
        }

        if ($this->userModel->changePassword($user_id, $new_password)) {
            return ['success' => true, 'message' => 'Password changed successfully'];
        }

        return ['success' => false, 'message' => 'Failed to change password'];
    }
}
?>
