<?php

namespace Database\Factories;

use App\Models\Attachment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attachment>
 */
class AttachmentFactory extends Factory
{
    protected $model = Attachment::class;

    public function definition(): array
    {
        return [
   'path' => 'attachments/' . $this->faker->uuid . '.txt',
        'disk' => 'local',
        'file_name' => $this->faker->word . '.txt',
        'file_size' => $this->faker->numberBetween(1000, 100000),
        'mime_type' => 'text/plain',
        // ضع قيم افتراضية لتجنب الخطأ
        'attachable_type' => \App\Models\Project::class,  // مثال: اربطها على مشروع موجود
        'attachable_id' => \App\Models\Project::factory(),
        ];
    }
}
