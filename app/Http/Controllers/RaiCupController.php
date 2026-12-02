<?php

namespace App\Http\Controllers;

use App\Models\Blogs;
use App\Models\News;
use App\Models\static_content;

/**
 * The Responsible AI Cup page (/rai-cup).
 *
 * The editions themselves (phases, judges, finalists, photos, videos) are
 * written in the view. This controller loads what lives elsewhere on the site
 * and is cross-posted here without moving it:
 *   - blog posts carrying the "RAI Cup" tag (tag a post in the Blogs admin
 *     and it appears on the page);
 *   - the news items listed in NEWS_LINKS;
 *   - the application status, set in the "RAI Cup Page" admin screen.
 */
class RaiCupController extends Controller
{
    public const TAG = 'RAI Cup';

    /** News items about the Cup, matched by their external link. */
    private const NEWS_LINKS = [
        'https://mcit.gov.eg/en/Media_Center/Latest_News/News/116378',
        'https://www.techreviewafrica.com/news/6722/egypt-launches-responsible-ai-cup-20-to-promote-ethical-ai-development#0',
    ];

    public function index()
    {
        $posts = Blogs::whereHas('tags', fn ($q) => $q->where('name', self::TAG))
            ->orderByDesc('publish_date')
            ->get();

        $news = News::whereIn('data_link', self::NEWS_LINKS)
            ->orderByDesc('date')
            ->get();

        $settings = static_content::whereIn('key', [
            'rai_cup_apply_open',
            'rai_cup_apply_url',
            'rai_cup_apply_deadline',
        ])->get()->keyBy('key');

        $deadline = $settings->get('rai_cup_apply_deadline');

        $apply = [
            'open'        => in_array(strtolower(trim(strip_tags($settings->get('rai_cup_apply_open')?->content ?? 'no'))), ['yes', 'true', '1', 'on'], true),
            'url'         => trim(strip_tags($settings->get('rai_cup_apply_url')?->content ?? '')),
            'deadline_en' => trim(strip_tags($deadline?->content ?? '')),
            'deadline_ar' => trim(strip_tags($deadline?->ar_content ?? '')),
        ];

        return view('frontend.rai_cup', compact('posts', 'news', 'apply'));
    }
}
