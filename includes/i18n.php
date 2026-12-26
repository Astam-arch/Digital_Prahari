<?php
if (!function_exists('dp_t')) {
    function dp_t(string $english, string $nepali): string
    {
        return ($GLOBALS['lang'] ?? 'en') === 'np' ? $nepali : $english;
    }
}
