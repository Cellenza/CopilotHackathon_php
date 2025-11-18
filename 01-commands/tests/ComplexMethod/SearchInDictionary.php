<?php
namespace ComplexMethod;

class SearchInDictionary
{
    public function execute(array $dimensions, int $valueToFind): bool
    {
        foreach ($dimensions as $key => $value) {
            if ($value === $valueToFind) {
                return $this->verifyIpAddress($key);
            }
        }

        return false;
    }

    private function verifyIpAddress(string $key): bool
    {
        if (count(explode('.', $key)) === 4 && (Blacklist::isWhiteList($key) || !Blacklist::isBlacklisted($key))) {
            return true;
        } elseif (count(explode(':', $key)) === 8) {
            return true;
        }

        return false;
    }

    private function verifyIpAddressSimple(string $key): bool
    {
        if (count(explode('.', $key)) === 4) {
            return true;
        } elseif (count(explode(':', $key)) === 8) {
            return true;
        }

        return false;
    }
}
