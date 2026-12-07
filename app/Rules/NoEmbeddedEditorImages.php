<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoEmbeddedEditorImages implements ValidationRule
{
    /**
     * Reject editor content that still contains client-side image URIs.
     *
     * TinyMCE keeps selected images as blob or data URIs until they are
     * uploaded. If an upload fails, the raw content must never reach the
     * database, so this rule enforces a server-side safety net.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        if (preg_match('/<img\b[^>]*\bsrc\s*=\s*["\'](?:data:image\/|blob:)/i', $value)) {
            $fail('Images must finish uploading before the post can be saved.');
        }
    }
}
