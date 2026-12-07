<?php

namespace Tests\Unit;

use App\Rules\NoEmbeddedEditorImages;
use PHPUnit\Framework\TestCase;

class NoEmbeddedEditorImagesTest extends TestCase
{
    private function validationMessage(string $value): ?string
    {
        $failure = null;

        (new NoEmbeddedEditorImages)->validate(
            'description',
            $value,
            static function (string $message) use (&$failure): void {
                $failure = $message;
            },
        );

        return $failure;
    }

    public function test_it_rejects_base64_editor_images(): void
    {
        $this->assertNotNull(
            $this->validationMessage('<p><img src="data:image/png;base64,abc123"></p>')
        );
    }

    public function test_it_rejects_blob_editor_images(): void
    {
        $this->assertNotNull(
            $this->validationMessage("<img src='blob:https://example.test/123'>")
        );
    }

    public function test_it_allows_uploaded_editor_images(): void
    {
        $this->assertNull(
            $this->validationMessage('<img src="https://example.test/storage/images/TinyMCE-abc123.jpg">')
        );
    }
}
