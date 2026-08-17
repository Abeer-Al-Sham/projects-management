<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttachmentUploadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test uploading an attachment successfully.
     */
    public function test_user_can_upload_attachment()
    {
        Storage::fake('public');

  
        $file = UploadedFile::fake()->image('test-image.png')->size(100);


        $response = $this->postJson(route('attachments.store'), [
            'file' => $file,
        ]);

     
        $response->assertStatus(201);

        // تحقق من استجابة JSON تحتوي على مسار الملف أو أي بيانات ترجعها
        $response->assertJsonStructure([
            'data' => [
                'id',
                'file_path',
                'created_at',
             
            ]
        ]);

     
        Storage::disk('public')->assertExists($response->json('data.file_path'));
    }
}
