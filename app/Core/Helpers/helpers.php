<?php

if (!function_exists('clone_text')) {
    /**
     * Helper to safely trim and cut text for SEO purposes.
     */
    function clone_text(string $text, int $limit = 160): string
    {
        $text = strip_tags($text);
        return \Illuminate\Support\Str::limit($text, $limit);
    }
}
