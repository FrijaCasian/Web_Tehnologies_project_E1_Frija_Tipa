<?php
/**
 * API Response Handler
 * Standardized API response formatting
 */

class APIResponse {
    /**
     * Send success response
     * @param mixed $data Response data
     * @param string $message Success message
     * @param int $status HTTP status code
     */
    public static function success($data = null, $message = 'Success', $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');

        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Send error response
     * @param string $message Error message
     * @param mixed $errors Error details
     * @param int $status HTTP status code
     */
    public static function error($message = 'Error', $errors = null, $status = 400) {
        http_response_code($status);
        header('Content-Type: application/json');

        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Send paginated response
     * @param array $data Data items
     * @param int $total Total count
     * @param int $page Current page
     * @param int $per_page Items per page
     * @param string $message Success message
     */
    public static function paginated($data, $total, $page, $per_page, $message = 'Success') {
        http_response_code(200);
        header('Content-Type: application/json');

        $total_pages = ceil($total / $per_page);

        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $per_page,
                'total_pages' => $total_pages,
                'has_next' => $page < $total_pages,
                'has_prev' => $page > 1
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Send created response
     * @param mixed $data Created resource data
     * @param string $message Success message
     */
    public static function created($data = null, $message = 'Resource created') {
        self::success($data, $message, 201);
    }

    /**
     * Send not found response
     * @param string $message Error message
     */
    public static function notFound($message = 'Resource not found') {
        self::error($message, null, 404);
    }

    /**
     * Send unauthorized response
     * @param string $message Error message
     */
    public static function unauthorized($message = 'Unauthorized') {
        self::error($message, null, 401);
    }

    /**
     * Send forbidden response
     * @param string $message Error message
     */
    public static function forbidden($message = 'Forbidden') {
        self::error($message, null, 403);
    }

    /**
     * Send validation error response
     * @param array $errors Validation errors
     */
    public static function validationError($errors) {
        self::error('Validation failed', $errors, 422);
    }
}
?>
