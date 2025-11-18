<?php

namespace App\Services;

/**
 * Chat Error Handler Service
 * Centralized error handling for chat system
 */
class ChatErrorHandler
{
    /**
     * Handle API errors and return standardized response
     */
    public static function handleApiError(\Exception $e, string $operation = 'Unknown operation'): array
    {
        $errorCode = $e->getCode();
        $errorMessage = $e->getMessage();

        // Log the error
        log_message('error', "Chat API Error in {$operation}: {$errorMessage}", [
            'code' => $errorCode,
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);

        // Determine user-friendly message based on error type
        $userMessage = self::getUserFriendlyMessage($errorCode, $errorMessage);

        return [
            'success' => false,
            'message' => $userMessage,
            'error_code' => $errorCode,
            'debug' => ENVIRONMENT === 'development' ? $errorMessage : null
        ];
    }

    /**
     * Handle WebSocket errors
     */
    public static function handleWebSocketError(\Exception $e, string $operation = 'WebSocket operation'): array
    {
        log_message('error', "WebSocket Error in {$operation}: {$e->getMessage()}", [
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        return [
            'success' => false,
            'message' => 'Connection error. Please refresh the page.',
            'error_code' => 'WEBSOCKET_ERROR',
            'debug' => ENVIRONMENT === 'development' ? $e->getMessage() : null
        ];
    }

    /**
     * Handle database errors
     */
    public static function handleDatabaseError(\Exception $e, string $operation = 'Database operation'): array
    {
        log_message('error', "Database Error in {$operation}: {$e->getMessage()}", [
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        return [
            'success' => false,
            'message' => 'Database error. Please try again later.',
            'error_code' => 'DATABASE_ERROR',
            'debug' => ENVIRONMENT === 'development' ? $e->getMessage() : null
        ];
    }

    /**
     * Handle validation errors
     */
    public static function handleValidationError(array $errors, string $operation = 'Validation'): array
    {
        log_message('info', "Validation Error in {$operation}: " . json_encode($errors));

        return [
            'success' => false,
            'message' => 'Please check your input and try again.',
            'errors' => $errors,
            'error_code' => 'VALIDATION_ERROR'
        ];
    }

    /**
     * Handle authentication errors
     */
    public static function handleAuthError(string $message = 'Authentication required'): array
    {
        return [
            'success' => false,
            'message' => $message,
            'error_code' => 'AUTH_ERROR'
        ];
    }

    /**
     * Handle permission errors
     */
    public static function handlePermissionError(string $message = 'Insufficient permissions'): array
    {
        return [
            'success' => false,
            'message' => $message,
            'error_code' => 'PERMISSION_ERROR'
        ];
    }

    /**
     * Handle rate limiting errors
     */
    public static function handleRateLimitError(int $retryAfter = 60): array
    {
        return [
            'success' => false,
            'message' => 'Too many requests. Please wait before trying again.',
            'error_code' => 'RATE_LIMIT_ERROR',
            'retry_after' => $retryAfter
        ];
    }

    /**
     * Handle file upload errors
     */
    public static function handleFileUploadError(\Exception $e, string $filename = ''): array
    {
        $errorCode = $e->getCode();
        $errorMessage = $e->getMessage();

        log_message('error', "File Upload Error for {$filename}: {$errorMessage}", [
            'code' => $errorCode,
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        $userMessage = self::getFileUploadErrorMessage($errorCode, $errorMessage);

        return [
            'success' => false,
            'message' => $userMessage,
            'error_code' => 'FILE_UPLOAD_ERROR',
            'debug' => ENVIRONMENT === 'development' ? $errorMessage : null
        ];
    }

    /**
     * Get user-friendly error message based on error code
     */
    private static function getUserFriendlyMessage(int $errorCode, string $originalMessage): string
    {
        switch ($errorCode) {
            case 0: // General error
                if (strpos($originalMessage, 'Connection') !== false) {
                    return 'Unable to connect to the server. Please check your internet connection.';
                }
                if (strpos($originalMessage, 'timeout') !== false) {
                    return 'Request timed out. Please try again.';
                }
                return 'An unexpected error occurred. Please try again.';

            case 404:
                return 'The requested resource was not found.';

            case 403:
                return 'You do not have permission to perform this action.';

            case 401:
                return 'Please log in to continue.';

            case 429:
                return 'Too many requests. Please wait a moment before trying again.';

            case 500:
                return 'Server error. Please try again later.';

            case 503:
                return 'Service temporarily unavailable. Please try again later.';

            default:
                return 'An error occurred. Please try again.';
        }
    }

    /**
     * Get file upload specific error message
     */
    private static function getFileUploadErrorMessage(int $errorCode, string $originalMessage): string
    {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'File is too large. Please choose a smaller file.';

            case UPLOAD_ERR_PARTIAL:
                return 'File upload was interrupted. Please try again.';

            case UPLOAD_ERR_NO_FILE:
                return 'No file was selected. Please choose a file to upload.';

            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Server configuration error. Please contact support.';

            case UPLOAD_ERR_CANT_WRITE:
                return 'Unable to save file. Please try again.';

            case UPLOAD_ERR_EXTENSION:
                return 'File upload was blocked by server configuration.';

            default:
                if (strpos($originalMessage, 'file type') !== false) {
                    return 'File type not allowed. Please choose a different file.';
                }
                if (strpos($originalMessage, 'size') !== false) {
                    return 'File is too large. Please choose a smaller file.';
                }
                return 'File upload failed. Please try again.';
        }
    }

    /**
     * Validate and sanitize input
     */
    public static function validateInput(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;

            // Required validation
            if (isset($rule['required']) && $rule['required'] && empty($value)) {
                $errors[$field] = ucfirst($field) . ' is required.';
                continue;
            }

            // Skip other validations if field is empty and not required
            if (empty($value) && !isset($rule['required'])) {
                continue;
            }

            // String length validation
            if (isset($rule['max_length']) && strlen($value) > $rule['max_length']) {
                $errors[$field] = ucfirst($field) . ' must be no more than ' . $rule['max_length'] . ' characters.';
            }

            // Email validation
            if (isset($rule['email']) && $rule['email'] && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = 'Please enter a valid email address.';
            }

            // Numeric validation
            if (isset($rule['numeric']) && $rule['numeric'] && !is_numeric($value)) {
                $errors[$field] = ucfirst($field) . ' must be a number.';
            }

            // File validation
            if (isset($rule['file']) && $rule['file']) {
                $fileErrors = self::validateFile($value, $rule['file']);
                if (!empty($fileErrors)) {
                    $errors[$field] = implode(' ', $fileErrors);
                }
            }
        }

        return $errors;
    }

    /**
     * Validate file upload
     */
    private static function validateFile($file, array $rules): array
    {
        $errors = [];

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload failed.';
            return $errors;
        }

        // File size validation
        if (isset($rules['max_size']) && $file['size'] > $rules['max_size']) {
            $maxSizeMB = round($rules['max_size'] / 1024 / 1024, 2);
            $errors[] = "File size must be less than {$maxSizeMB}MB.";
        }

        // File type validation
        if (isset($rules['allowed_types'])) {
            $fileType = mime_content_type($file['tmp_name']);
            if (!in_array($fileType, $rules['allowed_types'])) {
                $allowedTypes = implode(', ', $rules['allowed_types']);
                $errors[] = "File type not allowed. Allowed types: {$allowedTypes}";
            }
        }

        return $errors;
    }

    /**
     * Log error with context
     */
    public static function logError(string $message, array $context = []): void
    {
        $logData = array_merge([
            'timestamp' => date('Y-m-d H:i:s'),
            'message' => $message
        ], $context);

        log_message('error', json_encode($logData));
    }

    /**
     * Send error notification to admin
     */
    public static function notifyAdmin(string $error, array $context = []): void
    {
        // This could integrate with email, Slack, or other notification systems
        $notification = [
            'type' => 'chat_error',
            'error' => $error,
            'context' => $context,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Log for now, but could be extended to send actual notifications
        log_message('error', 'Admin notification: ' . json_encode($notification));
    }
}
