<?php

namespace Database\Seeders;

/**
 * Publishes the rows of "Research and News" (December 2026 edition) that were
 * not yet on the site, from seeders/assets/research_and_news_2026_12.json:
 * news from 19 Oct to 10 Dec 2026, regional and global resources from 21 Oct
 * to 14 Dec 2026. Same rules as the October edition: rows already on the site
 * (matched by title, then by link) are skipped, so re-running is safe.
 *
 *     sudo -u www-data php artisan db:seed --class=Database\\Seeders\\ResearchAndNewsDec2026Seeder --force
 *     sudo -u www-data php artisan repos:fetch-covers && sudo -u www-data php artisan news:fetch-images
 */
class ResearchAndNewsDec2026Seeder extends ResearchAndNewsOct2026Seeder
{
    protected string $asset = 'seeders/assets/research_and_news_2026_12.json';
}
