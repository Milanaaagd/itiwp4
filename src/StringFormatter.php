<?php

class StringFormatter
{
    public function reverseString(string $str): string
    {
        return strrev($str);
    }
    public function isPalindrome(string $str): bool
    {
        $str = strtolower($str);
        $str = preg_replace('/[^a-z]/', '', $str);
        
        return $str === strrev($str);
    }
    public function truncate(string $str, int $length): string
    {
        if ($length <= 0) {
            throw new InvalidArgumentException('Длина должна быть больше 0');
        }

        if (strlen($str) <= $length) {
            return $str;
        }

        return substr($str, 0, $length - 3) . '...';
    }
}