<?php

class RegexHelper
{
    // Common regex patterns - Position cursor here and ask Copilot to explain
    public const EMAIL_PATTERN = '/^[^@\s]+@[^@\s]+\.[^@\s]+$/';
    public const PHONE_PATTERN = '/^\+\d{1,3}[ -]?\d{1,3}[ -]?\d{4,10}$/';
    public const URL_PATTERN = '/^https?:\/\/[\w\-\.]+\.\w{2,}(\/[\w\-\.]*)*$/';
    public const DATE_PATTERN = '/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/';

    // Validation methods
    public static function isValidEmail(string $email): bool
    {
        return preg_match(self::EMAIL_PATTERN, $email) === 1;
    }

    public static function isValidPhoneNumber(string $phone): bool
    {
        return preg_match(self::PHONE_PATTERN, $phone) === 1;
    }

    public static function isValidUrl(string $url): bool
    {
        return preg_match(self::URL_PATTERN, $url) === 1;
    }

    public static function isValidDate(string $date): bool
    {
        return preg_match(self::DATE_PATTERN, $date) === 1;
    }

    // Quick demo
    public static function demonstrateRegex(): void
    {
        echo "Email: test@example.com -> " . (self::isValidEmail("test@example.com") ? "true" : "false") . PHP_EOL;
        echo "Phone: +1-234-5678901 -> " . (self::isValidPhoneNumber("+1-234-5678901") ? "true" : "false") . PHP_EOL;
        echo "URL: https://example.com -> " . (self::isValidUrl("https://example.com") ? "true" : "false") . PHP_EOL;
        echo "Date: 2023-12-31 -> " . (self::isValidDate("2023-12-31") ? "true" : "false") . PHP_EOL;
    }
}
