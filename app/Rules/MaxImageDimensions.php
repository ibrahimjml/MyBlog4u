<?php

namespace App\Rules;

use App\Helpers\EditorImageSettings;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Translation\PotentiallyTranslatedString;

class MaxImageDimensions implements ValidationRule
{
    public function __construct(
        private readonly ?int $maxWidth = null,
        private readonly ?int $maxHeight = null,
    ) {}

    /**
     * Run the validation rule against the source file dimensions.
     *
     * This is a defensive guard against decompression bombs. The user-facing
     * width and height limits are validated separately on the request fields.
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            return;
        }

        $dimensions = @getimagesize($value->getPathname());

        if ($dimensions === false) {
            $fail("The {$attribute} must be a valid image file.");

            return;
        }

        [$width, $height] = $dimensions;

        $maxWidth = $this->maxWidth ?? EditorImageSettings::sourceMaxWidth();
        $maxHeight = $this->maxHeight ?? EditorImageSettings::sourceMaxHeight();

        if ($maxWidth > 0 && $width > $maxWidth) {
            $fail("The {$attribute} source width may not be greater than {$maxWidth} pixels.");
        }

        if ($maxHeight > 0 && $height > $maxHeight) {
            $fail("The {$attribute} source height may not be greater than {$maxHeight} pixels.");
        }
    }
}
