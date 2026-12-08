<?php

namespace Database\Seeders;

use App\Models\Blogs;
use App\Models\Community;
use App\Models\countries;
use App\Models\Repo_tags;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Adds Dr. Mohamed Yassin Abdelwahab to the People page (English and Arabic
 * bios as the team supplied them) and publishes his Arabic blog post,
 * "نحو ذكاء اصطناعي مسؤول باللغة العربية", crediting him as its author.
 *
 * The post body is assets/blogs/arabic-llms-content.html, converted from his
 * Word file; it carries two tokens filled in here: {{FIGURE_URL}} (Figure 1)
 * and {{AUTHOR_URL}} (his People page). The cover follows the team's navy
 * cover template.
 *
 * Safe to re-run: the person is matched by name and the post by title. A
 * photo added later through the admin panel is kept.
 *
 *     sudo -u www-data php artisan db:seed --class='Database\Seeders\AddMohamedYassinSeeder' --force
 */
class AddMohamedYassinSeeder extends Seeder
{
    private const NAME = 'Mohamed Yassin Abdelwahab';

    private const TITLE = 'نحو ذكاء اصطناعي مسؤول باللغة العربية: تحديات التحيز والإنصاف والشفافية وتقييم نماذج اللغة الكبيرة في منطقة الشرق الأوسط وشمال أفريقيا';

    private const TAGS = ['Responsible AI', 'AI Ethics', 'Algorithm', 'Data', 'Policy', 'MENA'];

    public function run(): void
    {
        $person = $this->addPerson();
        $this->addPost($person);
    }

    private function addPerson(): Community
    {
        $person = Community::firstOrNew(['name' => self::NAME]);
        $isNew = !$person->exists;

        $person->fill([
            'name_ar'        => 'محمد يسن عبدالوهاب',
            'description'    => 'AI Researcher; Founder & CEO | Chief AI Officer, Machine Mind for Smart Technologies, Egypt',
            'description_ar' => 'باحث في الذكاء الاصطناعي؛ مؤسس ورئيس تنفيذي للذكاء الاصطناعي، شركة عقل الآلة للتقنيات الذكية، مصر',
            'content'        => 'Dr. Mohamed Yassin Abdelwahab is an AI researcher and the Founder & CEO | Chief AI Officer of Machine Mind for Smart Technologies, Egypt. He holds a Ph.D. in Information and Communication Technology, specializing in Arabic NLP and Deep Learning. His research focuses on Arabic text summarization, while his professional expertise includes responsible AI governance, enterprise AI implementation, and digital transformation, supported by over 20 years of experience in technology and IT service delivery.',
            'content_ar'     => 'د. محمد يسن عبدالوهاب باحث في الذكاء الاصطناعي ومؤسس ورئيس تنفيذي للذكاء الاصطناعي بشركة عقل الآلة للتقنيات الذكية في مصر. حاصل على الدكتوراه في تكنولوجيا المعلومات والاتصالات، ومتخصص في معالجة اللغة العربية باستخدام التعلم العميق. تجمع خبراته بين البحث الأكاديمي، وحوكمة الذكاء الاصطناعي المسؤول، وتطبيقات الذكاء الاصطناعي المؤسسية، والتحول الرقمي.',
        ]);

        if ($isNew) {
            // No photo supplied yet: the People card and his page show the
            // site placeholder until one is uploaded in the admin panel.
            $person->fill([
                'image'           => null,
                'thumbnail_image' => '',
                'twitter_link'    => '',
                'facebook_link'   => '',
                'linkedin_link'   => '',
            ]);
        }

        $person->save();
        $this->command->info(($isNew ? 'Added' : 'Updated') . " People entry #{$person->id}: " . self::NAME);

        return $person;
    }

    private function addPost(Community $author): void
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('blogs');

        $cover  = $this->publishAsset($disk, 'arabic-llms-cover.png');
        $figure = $this->publishAsset($disk, 'arabic-llms-figure-1.jpg');
        if (!$cover || !$figure) {
            return;
        }

        $content = strtr(file_get_contents(database_path('seeders/assets/blogs/arabic-llms-content.html')), [
            '{{FIGURE_URL}}' => '/storage/' . $figure,
            '{{AUTHOR_URL}}' => '/community/' . $author->id,
        ]);

        $egypt = countries::where('name', 'Egypt')->first() ?? countries::first();

        $post = Blogs::firstOrNew(['title' => self::TITLE]);
        $isNew = !$post->exists;
        $post->fill([
            'description'  => 'بقلم: د. محمد يسن عبدالوهاب',
            'content'      => $content,
            'image'        => $cover,
            'country_id'   => $egypt?->id,
        ]);
        if ($isNew) {
            $post->publish_date = '2026-12-08';
        }
        $post->save();

        $tagIds = Repo_tags::whereIn('name', self::TAGS)->pluck('id')->all();
        $post->tags()->syncWithoutDetaching($tagIds);
        $post->communities()->syncWithoutDetaching([$author->id]);

        $this->command->info(($isNew ? 'Published' : 'Updated') . " blog post #{$post->id} (" . count($tagIds) . ' tags), linked to ' . self::NAME);
    }

    /** Copies a committed asset to the public disk; returns its path there, or null. */
    private function publishAsset($disk, string $file): ?string
    {
        $rel = 'blogs/' . $file;
        $src = database_path('seeders/assets/blogs/' . $file);
        if (!is_file($src)) {
            $this->command->error("  Missing {$src}");
            return null;
        }
        if (!$disk->put($rel, file_get_contents($src))) {
            // The public disk swallows write failures (no 'throw'), so surface
            // them: usually artisan was not run as the web user.
            $this->command->error("  Could not write {$disk->path($rel)}: run as the web user (sudo -u www-data).");
            return null;
        }

        return $rel;
    }
}
