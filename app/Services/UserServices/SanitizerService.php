<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

class SanitizerService
{
    private static $purifier = null;

    public static function cleanHtml($html)
    {
        if (self::$purifier === null) {
            $config = HTMLPurifier_Config::createDefault();
            // HTMLPurifier's default config is very safe, it strips scripts and malicious attributes
            // but keeps formatting tags like <font>, <span>, and inline styles (CSS).
            // Cache directory must exist and be writable, or disable caching
            $config->set('Cache.DefinitionImpl', null); // disable caching to avoid permission issues during audit
            
            self::$purifier = new HTMLPurifier($config);
        }
        
        // Return cleaned HTML, or empty string if input is empty
        if (empty(trim($html))) {
            return '';
        }
        
        return self::$purifier->purify($html);
    }
}
