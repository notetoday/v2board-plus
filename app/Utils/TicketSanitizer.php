<?php

namespace App\Utils;

class TicketSanitizer
{
    /**
     * Normalize untrusted ticket content into safe plain text.
     *
     * Ticket subject/message are rendered by the admin panel through
     * dangerouslySetInnerHTML and a markdown renderer, so any HTML tag or
     * markdown link is an injection/phishing vector. We keep the raw value in
     * the database (for auditing) and only sanitize what is returned to the
     * client / email.
     */
    public static function clean($value)
    {
        if ($value === null) {
            return $value;
        }

        $text = (string) $value;

        // Drop NUL and most C0/C1 control characters, keep \t \n \r.
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text);

        // Neutralize markdown links/images: [text](url) -> text, ![alt](url) -> alt.
        $text = preg_replace('/!?\[([^\]]*)\]\([^)]*\)/u', '$1', $text);

        // Remove any HTML/script markup.
        $text = strip_tags($text);

        // Escape the remainder so it is always shown as literal text.
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
