<?php

if (!function_exists('generate_otp')) {
    /**
     * Generate a secure numeric OTP
     *
     * @param int $length
     * @return string
     */
    function generate_otp(int $length = 6): string
    {
        $max = (10 ** $length) - 1;

        return str_pad(
            (string) random_int(0, $max),
            $length,
            '0',
            STR_PAD_LEFT
        );
    }
}

if (!function_exists('mask_email')) {
    /**
     * Mask email for security (e.g. a***@gmail.com)
     *
     * @param string $email
     * @return string
     */
    function mask_email(string $email): string
    {
        $parts = explode('@', $email);

        if (count($parts) !== 2) {
            return $email;
        }

        $name = $parts[0];
        $domain = $parts[1];

        $visible = substr($name, 0, 1);
        $masked  = str_repeat('*', max(strlen($name) - 1, 0));

        return $visible . $masked . '@' . $domain;
    }
}

if (!function_exists('generate_random_string')) {
    /**
     * Generate random string (for tokens etc.)
     *
     * @param int $length
     * @return string
     */
    function generate_random_string(int $length = 32): string
    {
        return substr(bin2hex(random_bytes($length)), 0, $length);
    }
}

if (!function_exists('safe_log_context')) {
    /**
     * Clean sensitive data before logging
     *
     * @param array $data
     * @return array
     */
    function safe_log_context(array $data): array
    {
        $sensitiveKeys = ['password', 'otp', 'token'];

        foreach ($sensitiveKeys as $key) {
            if (isset($data[$key])) {
                $data[$key] = '***';
            }
        }

        return $data;
    }
}