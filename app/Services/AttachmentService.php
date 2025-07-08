<?php

namespace App\Services;
use App\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class AttachmentService
{
    /**
     * Store uploaded attachment safely and link it to a model.
     *
     * @param array $data
     * @return Attachment
     */
    public function create(array $data)
    {  
 try {
        /** @var UploadedFile $file */
        if (!isset($data['file'])) {
            throw new \InvalidArgumentException('The "file" key is missing in data array.');
        }
        if (! $data['file'] instanceof UploadedFile) {
            throw new \InvalidArgumentException('The provided file is not a valid UploadedFile instance.');
        }
        if (!isset($data['attachable_type']) || !isset($data['attachable_id'])) {
            throw new \InvalidArgumentException('attachable_type or attachable_id is missing.');
        }
        if (!class_exists($data['attachable_type'])) {
            throw new \InvalidArgumentException('Invalid attachable_type class.');
        }

        /** @var UploadedFile $file */
        $file = $data['file'];

        $attachable = $data['attachable_type']::findOrFail($data['attachable_id']);

        $uniqueFileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('attachments', $uniqueFileName, 'local');


        return $attachable->attachments()->create([
        'path' => $path,
            'disk' => 'local',
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);
    } catch (\Throwable $e) {
        return ' something went wrong';
    }
    }

        /**
     * Get all attachments for a specific attachable model (e.g., task, project, comment).
     *
     * @param string $type
     * @param int $id
     * @return Collection
     */
    public function getAttachmentsFor(string $type, int $id)
    {
        /** @var Model $attachable */
        $attachable = $type::findOrFail($id);

        if (!method_exists($attachable, 'attachments')) {
            throw new \RuntimeException('This model does not support attachments.');
        }

        return $attachable->attachments;
    }

        public function downloadAttachment(Attachment $attachment)
    {
        // تحقق إن الملف فعلاً موجود على الـ storage
        if (!Storage::disk($attachment->disk)->exists($attachment->path)) {
            abort(404, 'File not found.');
        }

    return response()->download(
        Storage::disk($attachment->disk)->path($attachment->path), // full path to file
        $attachment->file_name // original filename
    );
    }

    public function delete(Attachment $attachment): void
    {
        Storage::disk($attachment->disk)->delete($attachment->path);
        $attachment->delete();
    }

}
