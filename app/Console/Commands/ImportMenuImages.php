<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImportMenuImages extends Command
{
    protected $signature = 'menu:import-images {folder=import-images}';
    protected $description = 'Bulk import menu item images (file name = item slug)';

    public function handle()
    {
        $dir = base_path($this->argument('folder'));
        if (!is_dir($dir)) {
            $this->error("Folder nahi mila: $dir");
            return 1;
        }

        $manager = new ImageManager(new Driver());
        $disk = Storage::disk('public');
        foreach (['small', 'medium', 'large'] as $s) {
            $disk->makeDirectory("menu_items/$s");
        }

        foreach (glob($dir . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) as $file) {
            $slug = Str::slug(pathinfo($file, PATHINFO_FILENAME));
            $item = MenuItem::where('slug', $slug)->first();

            if (!$item) {
                $this->warn("SKIP  $slug (is naam ka item nahi mila)");
                continue;
            }

            if ($item->image) {
                foreach (['small', 'medium', 'large'] as $s) {
                    $disk->delete("menu_items/$s/" . $item->image);
                }
            }

            $name = uniqid() . '.' . pathinfo($file, PATHINFO_EXTENSION);

            $manager->read($file)->cover(80, 80, 'center')
                ->save($disk->path("menu_items/small/$name"), 80);
            $manager->read($file)->contain(400, 500, 'ffffff')
                ->save($disk->path("menu_items/medium/$name"), 80);
            $manager->read($file)->scaleDown(800, 450)
                ->save($disk->path("menu_items/large/$name"), 80);

            $item->update(['image' => $name]);
            $this->info("OK    $slug");
        }

        $this->info('Done.');
        return 0;
    }
}