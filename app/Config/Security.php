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
     * CSRF Token Randomization
     * --------------------------------------------------------------------------
     *
     * Randomize the CSRF Token for added security.
     */
    public bool $tokenRandomize = true; // Enable for better security

    /**
     * --------------------------------------------------------------------------
     * CSRF Token Name
     * --------------------------------------------------------------------------
     *
     * Token name for Cross Site Request Forgery protection.
     */
    public string $tokenName = 'csrf_test_name';

    /**
     * --------------------------------------------------------------------------
     * CSRF Header Name
     * --------------------------------------------------------------------------
     *
     * Header name for Cross Site Request Forgery protection.
     */
    public string $headerName = 'X-CSRF-TOKEN';

    /**
     * --------------------------------------------------------------------------
     * CSRF Cookie Name
     * --------------------------------------------------------------------------
     *
     * Cookie name for Cross Site Request Forgery protection.
     */
    public string $cookieName = 'csrf_cookie_name';

    /**
     * --------------------------------------------------------------------------
     * CSRF Expires
     * --------------------------------------------------------------------------
     *
     * Expiration time for Cross Site Request Forgery protection cookie.
     *
     * Defaults to two hours (in seconds).
     */
    public int $expires = 7200; // Set to 2 hours

    /**
     * --------------------------------------------------------------------------
     * CSRF Regenerate
     * --------------------------------------------------------------------------
     *
     * Regenerate CSRF Token on every submission.
     */
    public bool $regenerate = true;

    /**
     * --------------------------------------------------------------------------
     * CSRF Redirect
     * --------------------------------------------------------------------------
     *
     * Redirect to previous page with error on failure.
     *
     * @see https://codeigniter4.github.io/userguide/libraries/security.html#redirection-on-failure
     */
    public bool $redirect = (ENVIRONMENT === 'production');

    /**
     * --------------------------------------------------------------------------
     * Content Security Policy
     * --------------------------------------------------------------------------
     *
     * Enables the Response's Content Security Policy to restrict sources
     * for images, scripts, CSS files, and more.
     */
    public bool $CSPEnabled = true; // Enable Content Security Policy

    /**
     * --------------------------------------------------------------------------
     * Allowed URL Characters
     * --------------------------------------------------------------------------
     *
     * This lets you specify which characters are permitted within your URLs.
     * Strongly encouraged to restrict URLs to as few characters as possible.
     */
    public string $permittedURIChars = 'a-z 0-9~%.:_\-'; // Restrict characters

    /**
     * --------------------------------------------------------------------------
     * Force Global Secure Requests
     * --------------------------------------------------------------------------
     *
     * If true, this will force every request made to this application to be
     * made via a secure connection (HTTPS).
     */
    public bool $forceGlobalSecureRequests = true; // Force HTTPS

    /**
     * --------------------------------------------------------------------------
     * X-Content-Type-Options
     * --------------------------------------------------------------------------
     *
     * Prevent MIME type sniffing.
     */
    public bool $preventMimeSniffing = true; // Prevent MIME sniffing

    /**
     * --------------------------------------------------------------------------
     * X-Frame-Options
     * --------------------------------------------------------------------------
     *
     * Prevent clickjacking attacks.
     */
    public string $xFrameOptions = 'DENY'; // Set X-Frame-Options

    /**
     * --------------------------------------------------------------------------
     * Strict-Transport-Security
     * --------------------------------------------------------------------------
     *
     * Enable HTTP Strict Transport Security.
     */
    public bool $HSTS = true; // Enable HSTS
}