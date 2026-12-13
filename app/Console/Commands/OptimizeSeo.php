<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class OptimizeSeo extends Command
{
    protected $signature = 'seo:optimize {--apply : Save researched page and service metadata after backing up current values}';
    protected $description = 'Preview or apply the researched Webzy SEO metadata; does not change slugs or article content';

    public function handle(): int
    {
        $changes = [];
        foreach ([Page::class => 'pages', Service::class => 'services'] as $model => $group) {
            foreach (config('seo.'.$group) as $slug => $metadata) {
                $record = $model::where('slug', $slug)->first();
                if (!$record) continue;
                $before = $record->only(['meta_title', 'meta_description', 'updated_at']);
                $after = ['meta_title' => $metadata['title'], 'meta_description' => $metadata['description']];
                if ($record->meta_title === $after['meta_title'] && $record->meta_description === $after['meta_description']) continue;
                $changes[] = ['model' => $model, 'id' => $record->id, 'slug' => $slug, 'before' => $before, 'after' => $after];
                $this->line($slug.': '.$after['meta_title']);
            }
        }
        if (!$this->option('apply') || !$changes) {
            $this->info(count($changes).' records to update. Use --apply to save.');
            return self::SUCCESS;
        }
        $directory = storage_path('app/seo-backups');
        File::ensureDirectoryExists($directory, 0700);
        $backup = $directory.'/'.now()->format('Ymd-His').'-'.bin2hex(random_bytes(4)).'.json';
        File::put($backup, json_encode($changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        chmod($backup, 0600);
        DB::transaction(function () use ($changes) {
            foreach ($changes as $change) {
                $change['model']::findOrFail($change['id'])->update($change['after']);
            }
        });
        $this->info('Updated '.count($changes).' records. Backup: '.$backup);
        return self::SUCCESS;
    }
}
