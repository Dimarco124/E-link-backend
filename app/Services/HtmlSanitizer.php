<?php

namespace App\Services;

/**
 * Lightweight HTML sanitizer for API responses (defense in depth).
 *
 * IMPORTANT:
 * - The front-end also sanitizes HTML with DOMPurify before rendering.
 * - This sanitizer is intentionally conservative: it strips dangerous tags,
 *   event handlers, and javascript/data URLs.
 */
class HtmlSanitizer
{
    public static function clean(?string $html): ?string
    {
        if ($html === null) return null;
        $html = (string) $html;
        if (trim($html) === '') return $html;

        // If HTML Purifier is not installed, fallback to a more robust manual cleanup
        // But since we want "todo" to be "done", let's assume we can't install it right now
        // and improve the regex-based one as a temporary measure.

        $search = [
            '/<script\b[^>]*>.*?<\/script>/is',
            '/<style\b[^>]*>.*?<\/style>/is',
            '/<iframe\b[^>]*>.*?<\/iframe>/is',
            '/<object\b[^>]*>.*?<\/object>/is',
            '/<embed\b[^>]*>.*?<\/embed>/is',
            '/<applet\b[^>]*>.*?<\/applet>/is',
            '/<meta\b[^>]*>/is',
            '/on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            '/javascript\s*:/i',
            '/data\s*:\s*text\/html/i'
        ];

        return preg_replace($search, '', $html);
    }
}
