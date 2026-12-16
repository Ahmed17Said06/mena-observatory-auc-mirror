<?php

namespace App\Console\Commands;

use App\Models\Aswat;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Generates real thumbnails for Google-Drive-hosted aswat videos by
 * downloading each file and extracting a representative frame with ffmpeg
 * (the Drive thumbnail endpoint only returns the first frame, which is black
 * for clips that fade in). Idempotent and re-runnable.
 *
 * Requires `curl` and `ffmpeg` on the host:
 *     sudo apt-get install -y ffmpeg
 *
 *     php artisan aswat:extract-thumbs                 # all Drive aswats
 *     php artisan aswat:extract-thumbs --only=<fileid> # one
 *     php artisan aswat:extract-thumbs --force         # re-extract even if present,
 *                                                      # including hand-picked thumbnails
 *
 * Drive videos shown on a page without an Aswat record (the RAI Cup 2.0
 * interviews) get a frame the same way, saved as aswat_thumbs/<fileid>.jpg,
 * which that page picks up. Their first seconds are a title card, so skip it:
 *     php artisan aswat:extract-thumbs --drive=<fileid> --drive=<fileid> --seek=20
 */
class ExtractAswatThumbnails extends Command
{
    protected $signature = 'aswat:extract-thumbs
        {--only= : Limit to a single Drive file id}
        {--force : Re-extract even if a local thumbnail already exists}
        {--frames=300 : How many frames ffmpeg analyses to pick a representative one}
        {--drive=* : Drive file ids with no Aswat record; saves aswat_thumbs/<id>.jpg}
        {--seek=0 : Seconds of the video to skip before picking the frame}';

    protected $description = 'Download Drive aswat videos and extract a real thumbnail frame with ffmpeg';

    public function handle(): int
    {
        foreach (['curl', 'ffmpeg'] as $bin) {
            exec('command -v ' . $bin . ' 2>/dev/null', $o, $code);
            if ($code !== 0) {
                $this->error("Required binary '{$bin}' not found. Install it (e.g. sudo apt-get install -y ffmpeg).");
                return self::FAILURE;
            }
        }

        $only   = $this->option('only');
        $force  = (bool) $this->option('force');
        $frames = max(1, (int) $this->option('frames'));

        $disk    = Storage::disk('public');
        $thumbDir = 'aswat_thumbs';
        $disk->makeDirectory($thumbDir);

        $seek = max(0, (int) $this->option('seek'));

        $done = 0;
        $skipped = 0;
        $failed = [];

        if ($driveIds = $this->option('drive')) {
            foreach ($driveIds as $id) {
                if (!preg_match('~^[A-Za-z0-9_-]+$~', $id)) {
                    $failed[$id] = 'not a Drive file id';
                    continue;
                }
                $thumbRel = $thumbDir . '/' . $id . '.jpg';
                if (!$force && $disk->exists($thumbRel) && filesize($disk->path($thumbRel)) > 15000) {
                    $this->line("  skip (already good): {$id}");
                    $skipped++;
                    continue;
                }
                $this->line("  processing: {$id}");
                if ($why = $this->extractFrame($id, $disk->path($thumbRel), $frames, $seek)) {
                    $failed[$id] = $why;
                    $this->error("    {$why}");
                    continue;
                }
                $done++;
                $this->info("    saved {$thumbRel} (" . filesize($disk->path($thumbRel)) . " bytes)");
            }
            return $this->report($done, $skipped, $failed);
        }

        $aswats = Aswat::where('link', 'like', '%drive.google.com/file/%')->get();

        foreach ($aswats as $a) {
            if (!preg_match('~drive\.google\.com/file/(?:u/\d+/)?d/([A-Za-z0-9_-]+)~', $a->link, $m)) {
                continue;
            }
            $id = $m[1];
            if ($only && $id !== $only) {
                continue;
            }

            $thumbRel = $thumbDir . '/' . $id . '.jpg';
            $thumbAbs = $disk->path($thumbRel);

            if (!$force && $a->thumbnail_image === $thumbRel && $disk->exists($thumbRel) && filesize($thumbAbs) > 15000) {
                $this->line("  skip (already good): {$a->title}");
                $skipped++;
                continue;
            }

            // A thumbnail stored under any other name was picked by hand (the
            // seeders install chosen frames, e.g. aswat_thumbs/ai-video-series-ep1.jpg);
            // the automatic pick tends to land on intro slates, so keep it.
            if (!$force && $a->thumbnail_image && $a->thumbnail_image !== $thumbRel && $disk->exists($a->thumbnail_image)) {
                $this->line("  skip (hand-picked thumbnail): {$a->title}");
                $skipped++;
                continue;
            }

            $this->line("  processing: {$a->title}  ({$id})");

            if ($why = $this->extractFrame($id, $thumbAbs, $frames, $seek)) {
                $failed[$id] = $why;
                $this->error("    {$why}");
                continue;
            }

            $a->thumbnail_image = $thumbRel;
            $a->save();
            $done++;
            $this->info("    saved {$thumbRel} (" . filesize($thumbAbs) . " bytes)");
        }

        return $this->report($done, $skipped, $failed);
    }

    /**
     * Download a Drive video and write a representative frame to $thumbAbs.
     * Returns null on success, or why it failed.
     */
    private function extractFrame(string $id, string $thumbAbs, int $frames, int $seek): ?string
    {
        $tmpVideo = sys_get_temp_dir() . '/aswat_' . $id . '.m4v';
        $url = 'https://drive.usercontent.google.com/download?id=' . $id . '&export=download&confirm=t';

        // Download the video (curl handles redirects + the confirm page).
        $dl = sprintf(
            'curl -sL -A %s -o %s %s',
            escapeshellarg('Mozilla/5.0'),
            escapeshellarg($tmpVideo),
            escapeshellarg($url)
        );
        exec($dl . ' 2>&1', $dlOut, $dlCode);

        if ($dlCode !== 0 || !is_file($tmpVideo) || filesize($tmpVideo) < 100000) {
            $why = 'download failed (' . (is_file($tmpVideo) ? filesize($tmpVideo) . ' bytes' : 'no file') . ')';
            @unlink($tmpVideo);
            return $why;
        }

        // Pick a representative frame (avoids black fade-in frames) and scale.
        $ff = sprintf(
            'ffmpeg -y %s-i %s -vf %s -frames:v 1 -q:v 3 %s',
            $seek > 0 ? '-ss ' . $seek . ' ' : '',
            escapeshellarg($tmpVideo),
            escapeshellarg('thumbnail=' . $frames . ',scale=1000:-1'),
            escapeshellarg($thumbAbs)
        );
        exec($ff . ' 2>&1', $ffOut, $ffCode);
        @unlink($tmpVideo);

        if ($ffCode !== 0 || !is_file($thumbAbs) || filesize($thumbAbs) < 5000) {
            return 'ffmpeg failed';
        }

        return null;
    }

    private function report(int $done, int $skipped, array $failed): int
    {
        $this->newLine();
        $this->info("Extracted: {$done}  |  Skipped: {$skipped}  |  Failed: " . count($failed));
        foreach ($failed as $id => $why) {
            $this->warn("  - {$id}: {$why}");
        }

        return self::SUCCESS;
    }
}
