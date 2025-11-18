<?php
namespace ComplexMethod;

class Blacklist
{
    private static array $blackListedIP = [
        "12.5.6.7",
        "192.0.5.1"
    ];

    public static function getCurrentIpAddress(): string
    {
        $hostName = gethostname();
        echo $hostName . "\n";

        // Get the IP address
        $ipAddress = gethostbyname($hostName);
        return $ipAddress;
    }

    public static function isBlacklisted(string $key): bool
    {
        return in_array($key, self::$blackListedIP);
    }

    public static function isWhiteList(string $key): bool
    {
        return $key === self::getCurrentIpAddress();
    }
}
