<?php

namespace Tests\Unit\Observers;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Attachment;
class AttachmentObserverTest extends TestCase
{

#[\PHPUnit\Framework\Attributes\Test]
    public function it_deletes_file_from_storage_when_attachment_is_deleted()
    {
        Storage::fake('local');

        $fakePath = 'attachments/test-file.txt';
        Storage::disk('local')->put($fakePath, 'dummy content');
        $attachment = Attachment::factory()->create([
            'path' => $fakePath,
            'disk' => 'local',
        ]);

/** @var \Illuminate\Filesystem\FilesystemAdapter|\Illuminate\Support\Testing\Fakes\StorageFake $storage */
Storage::disk('local')->assertExists($fakePath);

        // Delete the attachment (this should trigger the observer)
        $attachment->delete();

/** @var \Illuminate\Support\Facades\Storage|\Illuminate\Filesystem\FilesystemAdapter $storage */
        Storage::disk('local')->assertMissing($fakePath);
    }
}