<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle()
    {
                $name = Str::studly($this->argument('name'));
        $path = app_path("Services/{$name}.php");

        if (File::exists($path)) {
            $this->error('Service already exists!');
            return;
        }

        $stub = File::get(base_path('stubs/service.stub'));

        $stub = str_replace('{{ class }}', $name, $stub);
        $stub = str_replace('{{ model }}', Str::replaceLast('Service', '', $name), $stub);

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $stub);

    }
}
