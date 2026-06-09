<?php
/**
 * File Upload Service
 * Handles secure file uploads with validation
 */

class UploadService {
    private $upload_dir;
    private $allowed_types;
    private $max_file_size;

    public function __construct() {
        $this->upload_dir = UPLOAD_DIR;
        $this->allowed_types = ALLOWED_FILE_TYPES;
        $this->max_file_size = UPLOAD_MAX_SIZE;

        // Create upload directory if it doesn't exist
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }

    /**
     * Upload a file
     * @param array $file $_FILES array element
     * @param string $subfolder Subfolder name (e.g., 'child_1')
     * @return array Response with status and file info
     */
    public function upload($file, $subfolder = '') {
        if (!isset($file['tmp_name']) || !isset($file['type']) || !isset($file['size'])) {
            return ['success' => false, 'message' => 'Invalid file upload'];
        }

        // Validate file type
        if (!in_array($file['type'], $this->allowed_types)) {
            return ['success' => false, 'message' => 'File type not allowed'];
        }

        // Validate file size
        if ($file['size'] > $this->max_file_size) {
            return ['success' => false, 'message' => 'File size exceeds maximum allowed'];
        }

        // Create subdirectory if specified
        $target_dir = $this->upload_dir;
        if (!empty($subfolder)) {
            $target_dir = $this->upload_dir . $subfolder . '/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
        }

        // Generate unique filename
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid('file_', true) . '.' . $file_extension;
        $target_path = $target_dir . $new_filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'file_path' => $target_path,
                'file_name' => $new_filename,
                'file_size' => $file['size'],
                'mime_type' => $file['type']
            ];
        }

        return ['success' => false, 'message' => 'Failed to upload file'];
    }

    /**
     * Delete a file
     * @param string $file_path Path to file
     * @return bool Success status
     */
    public function deleteFile($file_path) {
        if (file_exists($file_path) && is_file($file_path)) {
            return unlink($file_path);
        }
        return false;
    }

    /**
     * Get file MIME type
     * @param string $file_path Path to file
     * @return string|false MIME type or false
     */
    public function getMimeType($file_path) {
        if (function_exists('mime_content_type')) {
            return mime_content_type($file_path);
        } elseif (function_exists('finfo_file')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file_path);
            finfo_close($finfo);
            return $mime;
        }
        return false;
    }

    /**
     * Validate image file
     * @param string $file_path Path to file
     * @return bool True if valid image
     */
    public function isValidImage($file_path) {
        $image_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $mime_type = $this->getMimeType($file_path);
        return in_array($mime_type, $image_types);
    }

    /**
     * Get directory size
     * @param string $dir Directory path
     * @return int Total size in bytes
     */
    public function getDirectorySize($dir) {
        $size = 0;
        if (is_dir($dir)) {
            if ($dh = opendir($dir)) {
                while (($file = readdir($dh)) !== false) {
                    if ($file !== '.' && $file !== '..') {
                        $path = $dir . '/' . $file;
                        if (is_file($path)) {
                            $size += filesize($path);
                        } elseif (is_dir($path)) {
                            $size += $this->getDirectorySize($path);
                        }
                    }
                }
                closedir($dh);
            }
        }
        return $size;
    }
}
?>
