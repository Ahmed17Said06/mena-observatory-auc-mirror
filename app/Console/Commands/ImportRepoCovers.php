<?php

namespace App\Console\Commands;

use App\Models\Repo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Sets the covers kept in database/data/repo-covers on the Knowledge Hub
 * resources that have none. They were made where repos:fetch-covers cannot
 * reach: the first page of the resource's PDF (journals that give the PDF to a
 * browser only) or the header image of its page.
 *
 * manifest.json maps a repo id to the link the cover was made from. A cover is
 * set only when that resource still has that link, and, unless --force, no
 * image yet, so a cover chosen in Filament is never replaced. It is copied to
 * repo_covers/<id>.jpg on the public disk, as repos:fetch-covers writes them.
 *
 *     php artisan repos:import-covers --dry-run
 *     php artisan repos:import-covers
 *     php artisan repos:import-covers --only=223 --force
 */
class ImportRepoCovers extends Command
{
    protected $signature = 'repos:import-covers
        {--dry-run : Report what would be set without writing}
        {--force : Set the cover even if the item already has an image}
        {--only= : Limit to a single Repo id}';

    protected $description = 'Set the covers kept in database/data/repo-covers on image-less Knowledge Hub resources';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $force  = (bool) $this->option('force');
        $only   = $this->option('only');

        $dir = database_path('data/repo-covers');
        $manifest = json_decode((string) @file_get_contents($dir . '/manifest.json'), true);
        if (! is_array($manifest)) {
            $this->error("No readable manifest at {$dir}/manifest.json");
            return self::FAILURE;
        }

        $disk = Storage::disk('public');
        if (! $dryRun) {
            $disk->makeDirectory('repo_covers');
        }

        $done = 0;
        $skipped = [];

        foreach ($manifest as $id => $entry) {
            if ($only && (string) $only !== (string) $id) {
                continue;
            }

            $file = $dir . '/' . $id . '.jpg';
            $repo = Repo::find($id);

            if (! $repo) {
                $skipped[$id] = 'no resource with this id';
                continue;
            }
            if (trim((string) $repo->data_link) !== trim((string) $entry['link'])) {
                $skipped[$id] = 'its link has changed since the cover was made';
                continue;
            }
            if (! $force && ! empty($repo->image)) {
                $skipped[$id] = 'it has an image already';
                continue;
            }
            if (! is_file($file)) {
                $skipped[$id] = "missing {$id}.jpg";
                continue;
            }

            $path = 'repo_covers/' . $id . '.jpg';
            $this->line("  [{$id}] {$repo->title}");

            if ($dryRun) {
                $this->line("      would set {$path} ({$entry['source']})");
                $done++;
                continue;
            }

            // The public disk does not throw: a write it cannot make returns
            // false. Save the path only once the file is there, or the
            // resource points at a missing cover and later runs skip it.
            if (! $disk->put($path, file_get_contents($file)) || ! $disk->exists($path)) {
                $this->error("      could not write {$disk->path($path)}; nothing was saved for #{$id}.");
                $this->error('      Check that the user running this command can write to ' . $disk->path('repo_covers') . ', then run it again.');
                return self::FAILURE;
            }
            $repo->image = $path;
            $repo->save();
            $done++;
            $this->info("      saved {$path}");
        }

        $this->newLine();
        $this->info(($dryRun ? '[dry-run] ' : '') . "Set: {$done}  |  Skipped: " . count($skipped));
        foreach ($skipped as $id => $why) {
            $this->warn("  - repo #{$id}: {$why}");
        }

        return self::SUCCESS;
    }
}
