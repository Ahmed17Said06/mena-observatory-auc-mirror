<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Responsible AI Cup page (/rai-cup).
 *
 * 1. Adds the "RAI Cup" tag. Blog posts carrying it are cross-posted to the
 *    page (they stay in Blogs); editors tag new posts in the Blogs admin.
 * 2. Tags the three RAI Cup posts already on the site: the English and Arabic
 *    "Reflections from the RAI Cup" and Zaher AI's "Ethics as Strategy".
 * 3. Points the homepage "Responsible AI Cup" featured card at the new page
 *    instead of the first-edition ceremony announcement. Only a card still
 *    linking to that announcement is touched, so an editor's later change
 *    survives a re-run.
 *
 * Posts are matched by title, so this no-ops where they differ and is safe
 * to re-run.
 */
return new class extends Migration
{
    private const TAG = 'RAI Cup';
    private const BLOG_TYPE = 'App\\Models\\Blogs';

    private const POSTS = [
        'Responsible AI in Practice: Reflections from the RAI Cup%',
        'الذكاء الاصطناعي المسؤول في الممارسة العملية: تأملات من مسابقة كأس الذكاء الاصطناعي المسؤول%',
        'Ethics as Strategy: What the MENA Observatory%RAI%Cup%',
    ];

    public function up(): void
    {
        $now = now();

        $tagId = DB::table('repo_tags')->where('name', self::TAG)->value('id')
            ?? DB::table('repo_tags')->insertGetId(['name' => self::TAG, 'created_at' => $now, 'updated_at' => $now]);

        foreach ($this->postIds() as $postId) {
            $tagged = DB::table('taggables')->where([
                'repo_tags_id'  => $tagId,
                'taggable_id'   => $postId,
                'taggable_type' => self::BLOG_TYPE,
            ])->exists();

            if (!$tagged) {
                DB::table('taggables')->insert([
                    'repo_tags_id'  => $tagId,
                    'taggable_id'   => $postId,
                    'taggable_type' => self::BLOG_TYPE,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        DB::table('featured_initiative_cards')
            ->where('link', 'news.rai-cup')
            ->where('link_external', false)
            ->update([
                'link'         => 'rai_cup',
                'sub_label_en' => null,
                'sub_label_ar' => null,
                'title_en'     => 'Responsible AI Cup: editions, finalists and media',
                'title_ar'     => 'كأس الذكاء الاصطناعي المسؤول: النسخ والفرق المتأهلة والوسائط',
                'updated_at'   => $now,
            ]);
    }

    public function down(): void
    {
        DB::table('featured_initiative_cards')
            ->where('link', 'rai_cup')
            ->update([
                'link'         => 'news.rai-cup',
                'sub_label_en' => 'Awards Ceremony',
                'sub_label_ar' => 'حفل توزيع الجوائز',
                'title_en'     => 'Responsible AI Cup Awards Ceremony',
                'title_ar'     => 'حفل ختام كأس الذكاء الاصطناعي المسؤول',
                'updated_at'   => now(),
            ]);

        $tagId = DB::table('repo_tags')->where('name', self::TAG)->value('id');
        if (!$tagId) {
            return;
        }

        DB::table('taggables')
            ->where('repo_tags_id', $tagId)
            ->where('taggable_type', self::BLOG_TYPE)
            ->whereIn('taggable_id', $this->postIds())
            ->delete();

        if (!DB::table('taggables')->where('repo_tags_id', $tagId)->exists()) {
            DB::table('repo_tags')->where('id', $tagId)->delete();
        }
    }

    private function postIds(): array
    {
        return DB::table('blogs')
            ->where(function ($q) {
                foreach (self::POSTS as $pattern) {
                    $q->orWhere('title', 'like', $pattern);
                }
            })
            ->pluck('id')
            ->all();
    }
};
