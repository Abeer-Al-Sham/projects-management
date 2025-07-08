<?php

namespace App\Console\Commands;

use App\Models\Attachment;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CleanOldAttachments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-old-attachments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete attachments that are older than 30 days and not linked to any model';

    /**
     * Execute the console command.
     */
    public function handle()
    {
            $dateThreshold = Carbon::now()->subDays(30);

       
        $attachmentsToDelete = Attachment::whereNull('attachable_id')  
            ->orWhere('created_at', '<', $dateThreshold)
            ->get();

        $count = $attachmentsToDelete->count();

        if ($count === 0) {
            $this->info('No old unused attachments found for deletion.');
            return 0;
        }

        foreach ($attachmentsToDelete as $attachment) {
      
            // Storage::disk('public')->delete($attachment->path);

            $attachment->delete();
        }

        $this->info("Deleted {$count} old unused attachments.");

        return 0;
    }
    
}
