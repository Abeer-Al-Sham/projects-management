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
        // تحاكي تخزين الملفات على ديسك وهمي (مثلاً public)
        Storage::fake('public');

        // إعداد ملف وهمي (صورة png بحجم 100KB)
        $file = UploadedFile::fake()->image('test-image.png')->size(100);

        // إرسال طلب POST لراوت رفع الملف
        $response = $this->postJson(route('attachments.store'), [
            'file' => $file,
        ]);

        // تحقق من نجاح الطلب ووجود الملف
        $response->assertStatus(201);

        // تحقق من استجابة JSON تحتوي على مسار الملف أو أي بيانات ترجعها
        $response->assertJsonStructure([
            'data' => [
                'id',
                'file_path',
                'created_at',
                // أضف أي مفاتيح أخرى ترجعها
            ]
        ]);

        // تحقق من أن الملف فعلاً تم تخزينه على التخزين الوهمي
        Storage::disk('public')->assertExists($response->json('data.file_path'));
    }
}
