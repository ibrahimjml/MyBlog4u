<?php

namespace Tests\Feature;

use App\Actions\Blog\DeleteEmbeddedPostAction;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TinyMCEEditorImageTest extends TestCase
{
    use RefreshDatabase;

    private string $disk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->disk = config('filesystems.default');
        Storage::fake($this->disk);
    }

    public function test_guests_cannot_upload_editor_images(): void
    {
        $this->postJson(route('tinymce.upload'), [
            'tiny-image' => UploadedFile::fake()->image('photo.jpg', 640, 480),
            'width' => 640,
            'height' => 480,
        ])->assertUnauthorized();
    }

    public function test_authenticated_users_can_upload_an_editor_image(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 640, 480),
                'width' => 640,
                'height' => 480,
            ]);

        $response->assertOk()->assertJsonStructure(['location']);

        $files = Storage::disk($this->disk)->files('images');

        $this->assertCount(1, $files);
        $this->assertMatchesRegularExpression(
            '/images\/TinyMCE-[A-Za-z0-9]+\.(?:jpe?g|png|gif|webp)$/',
            $files[0]
        );
    }

    public function test_uploads_use_the_admin_configured_directory(): void
    {
        Setting::updateOrCreate(
            ['key' => 'editor_image_directory'],
            ['value' => 'custom-images'],
        );

        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 640, 480),
                'width' => 640,
                'height' => 480,
            ])
            ->assertOk();

        $files = Storage::disk($this->disk)->files('custom-images');

        $this->assertCount(1, $files);
        $this->assertMatchesRegularExpression(
            '/custom-images\/TinyMCE-[A-Za-z0-9]+\.(?:jpe?g|png|gif|webp)$/',
            $files[0]
        );
    }

    public function test_width_and_height_are_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 640, 480),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['width', 'height']);

        $this->assertSame([], Storage::disk($this->disk)->allFiles());
    }

    public function test_images_are_resized_to_the_user_selected_dimensions(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 2500, 1200),
                'width' => 1200,
                'height' => 800,
            ])
            ->assertOk();

        $files = Storage::disk($this->disk)->files('images');

        $this->assertCount(1, $files);

        [$width, $height] = getimagesize(Storage::disk($this->disk)->path($files[0]));

        $this->assertSame(1200, $width);
        $this->assertSame(576, $height);
    }

    public function test_images_wider_or_taller_than_the_target_limit_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 2500, 1200),
                'width' => 2500,
                'height' => 1200,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('width');

        $this->assertSame([], Storage::disk($this->disk)->allFiles());
    }

    public function test_target_limits_can_be_managed_from_the_settings_table(): void
    {
        Setting::updateOrCreate(
            ['key' => 'editor_image_max_width'],
            ['value' => '300'],
        );

        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('photo.jpg', 640, 480),
                'width' => 640,
                'height' => 480,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('width');
    }

    public function test_oversized_source_images_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->image('huge.jpg', 6500, 100),
                'width' => 1000,
                'height' => 1000,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('tiny-image');

        $this->assertSame([], Storage::disk($this->disk)->allFiles());
    }

    public function test_non_image_uploads_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('tinymce.upload'), [
                'tiny-image' => UploadedFile::fake()->create('payload.php', 10, 'application/x-php'),
                'width' => 640,
                'height' => 480,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('tiny-image');
    }

    public function test_only_managed_editor_images_can_be_deleted(): void
    {
        $disk = Storage::disk($this->disk);
        $disk->put('images/TinyMCE-abc123.jpg', 'image');
        $disk->put('images/TinyMCE-legacy456.jpg', 'image');
        $disk->put('images/hello-world/TinyMCE-nested.jpg', 'image');
        $disk->put('images/avatar.jpg', 'image');
        $disk->put('secret.txt', 'secret');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('tinymce.delete'), [
                'image' => 'https://example.test/storage/images/TinyMCE-abc123.jpg',
            ])
            ->assertOk();

        $this->assertFalse($disk->exists('images/TinyMCE-abc123.jpg'));

        $this->actingAs($user)
            ->postJson(route('tinymce.delete'), [
                'image' => 'https://example.test/storage/images/TinyMCE-legacy456.jpg',
            ])
            ->assertOk();

        $this->assertFalse($disk->exists('images/TinyMCE-legacy456.jpg'));

        $this->actingAs($user)
            ->postJson(route('tinymce.delete'), [
                'image' => 'https://example.test/storage/images/hello-world/TinyMCE-nested.jpg',
            ])
            ->assertNotFound();

        $this->assertTrue($disk->exists('images/hello-world/TinyMCE-nested.jpg'));

        $this->actingAs($user)
            ->postJson(route('tinymce.delete'), [
                'image' => 'https://example.test/storage/images/avatar.jpg',
            ])
            ->assertNotFound();

        $this->actingAs($user)
            ->postJson(route('tinymce.delete'), [
                'image' => 'https://example.test/storage/images/../secret.txt',
            ])
            ->assertNotFound();

        $this->assertTrue($disk->exists('images/avatar.jpg'));
        $this->assertTrue($disk->exists('secret.txt'));
    }

    public function test_deleting_a_post_removes_referenced_editor_images(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'description' => '<p><img src="https://example.test/storage/images/TinyMCE-abc123.jpg"></p>',
        ]);
        $disk = Storage::disk($this->disk);

        $disk->put('images/TinyMCE-abc123.jpg', 'image');
        $disk->put('images/TinyMCE-other.jpg', 'image');

        app(DeleteEmbeddedPostAction::class)->execute($post);

        $this->assertFalse($disk->exists('images/TinyMCE-abc123.jpg'));
        $this->assertTrue($disk->exists('images/TinyMCE-other.jpg'));
    }
}
