<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Security extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * CSRF Protection Method
     * --------------------------------------------------------------------------
     *
     * Protection Method for Cross Site Request Forgery protection.
     *
     * @var string 'cookie' or 'session'
     */
    public string $csrfProtection = 'cookie';

    /**
     * --------------------------------------------------------------------------
     * CSRF Token Name
     * --------------------------------------------------------------------------
     *
     * Token name for Cross Site Request Forgery protection.
     *
     * @var string
     */
    public string $tokenName = 'csrf_token_name';

    /**
     * --------------------------------------------------------------------------
     * CSRF Header Name
     * --------------------------------------------------------------------------
     *
     * Header name for Cross Site Request Forgery protection.
     *
     * @var string
     */
    public string $headerName = 'X-CSRF-TOKEN';

    /**
     * --------------------------------------------------------------------------
     * CSRF Cookie Name
     * --------------------------------------------------------------------------
     *
     * Cookie name for Cross Site Request Forgery protection.
     *
     * @var string
     */
    public string $cookieName = 'csrf_cookie_name';

    /**
     * --------------------------------------------------------------------------
     * CSRF Expire
     * --------------------------------------------------------------------------
     *
     * Expiration time for Cross Site Request Forgery protection cookie.
     *
     * Defaults to two hours (in seconds).
     *
     * @var int
     */
    public int $expires = 7200;

    /**
     * --------------------------------------------------------------------------
     * CSRF Regenerate
     * --------------------------------------------------------------------------
     *
     * Regenerate CSRF Token on every request.
     *
     * @var bool
     */
    public bool $regenerate = true;

    /**
     * --------------------------------------------------------------------------
     * CSRF Redirect
     * --------------------------------------------------------------------------
     *
     * Redirect to previous page with error on failure.
     *
     * @var bool
     */
    public bool $redirect = false;

    /**
     * --------------------------------------------------------------------------
     * CSRF SameSite
     * --------------------------------------------------------------------------
     *
     * Setting for CSRF SameSite cookie token.
     *
     * Allowed values are: None - Lax - Strict - ''.
     *
     * Defaults to `Lax` as recommended in this link:
     *
     * @see https://portswigger.net/web-security/csrf/samesite-cookies
     *
     * @var string
     */
    public string $samesite = 'Lax';

    /**
     * --------------------------------------------------------------------------
     * CSRF Token Randomize
     * --------------------------------------------------------------------------
     *
     * Randomize the CSRF Token for added security.
     *
     * @var bool
     */
    public bool $tokenRandomize = false;

    // Custom security settings for the application
    /**
     * --------------------------------------------------------------------------
     * File Upload Settings
     * --------------------------------------------------------------------------
     */
    public int $maxFileSize = 5242880; // 5MB
    public array $allowedFileTypes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    /**
     * --------------------------------------------------------------------------
     * Rate Limiting Settings
     * --------------------------------------------------------------------------
     */
    public array $rateLimitSettings = [
        'appointment_creation' => ['max_attempts' => 5, 'time_window' => 300],
        'document_upload' => ['max_attempts' => 10, 'time_window' => 600],
        'property_creation' => ['max_attempts' => 3, 'time_window' => 300],
        'login_attempts' => ['max_attempts' => 5, 'time_window' => 900]
    ];

    /**
     * --------------------------------------------------------------------------
     * Session Security
     * --------------------------------------------------------------------------
     */
    public int $sessionTimeout = 3600; // 1 hour
    public bool $sessionRegenerateId = true;
    public bool $sessionSecure = true;

    /**
     * --------------------------------------------------------------------------
     * Input Validation Rules
     * --------------------------------------------------------------------------
     */
    public array $validationRules = [
        'email' => 'required|valid_email|max_length[255]',
        'phone' => 'required|min_length[10]|max_length[15]',
        'name' => 'required|min_length[2]|max_length[100]|alpha_space',
        'address' => 'required|min_length[10]|max_length[500]',
        'document_type' => 'required|in_list[tax_declaration,title,survey_plan,id_document,authorization_letter,other]'
    ];

    /**
     * --------------------------------------------------------------------------
     * Security Headers
     * --------------------------------------------------------------------------
     */
    public array $securityHeaders = [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'X-XSS-Protection' => '1; mode=block',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';"
    ];
}
