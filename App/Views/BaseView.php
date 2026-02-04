<?php

namespace App\Views;

abstract class BaseView
{

    abstract public static function render($data = null);



}


if (!function_exists('json_pretty')) {
    function json_pretty($raw)
    {
        if ($raw === null || $raw === '')
            return '—';
        $decoded = json_decode($raw, true);
        if ($decoded === null) {
            return $raw;
        }
        return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
