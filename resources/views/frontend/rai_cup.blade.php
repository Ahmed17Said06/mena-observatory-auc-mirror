@extends('layouts.frontend.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('title', tr('Responsible AI Cup | MENA Observatory', 'كأس الذكاء الاصطناعي المسؤول | مرصد الشرق الأوسط وشمال أفريقيا'))

@php
    /*
     * The editions, oldest first. Every text is an [English, Arabic] pair.
     * A block with nothing in it is not shown, so an edition can go up with
     * its phases and grow as its judges, finalists and media come in.
     *
     *   phases    [[name], [what happened]], in order; numbered on the page
     *   figures   [number, [label]], with figures_title and figures_note
     *   finalists name, initial, sector, place (or null), desc (or null),
     *             logo (a file under public/img/rai-cup/logos/, or null for the initial)
     *   judges    name, role, photo (under public/img/rai-cup/judges/, or null for initials)
     *   photos    src (under public/img/rai-cup/, 1600px; the tile loads a 640px-wide
     *             copy at the same path under public/img/rai-cup/thumbs/), alt
     *   videos    link (YouTube or Google Drive), title
     *   interviews  the same; a link that is also in Aswat shows that record's thumbnail
     *   partners  name, logo (a path under public/, or null), mono (the letters shown without a logo)
     *   more      a route name and its link text, shown at the end of the edition
     */
    $editions = [
        [
            'id'      => 'rai-cup-1',
            'title'   => ['First edition', 'النسخة الأولى'],
            'period'  => ['2025–2026 · Under the patronage of the Ministry of Communications and Information Technology (MCIT)', '2025–2026 · تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات'],
            'summary' => [
                'Launched in October 2025, the first RAI Cup was the first competition in Egypt for SMEs and startups building or using AI, with a focus on responsible AI practice. It drew 41 applications across seven sectors, most of them from Egypt. The four finalists pitched to a panel of judges at the awards ceremony, which also marked the 16th anniversary of A2K4D.',
                'أُطلقت النسخة الأولى في أكتوبر 2025 باعتبارها أول مسابقة من نوعها في مصر تستهدف الشركات الصغيرة والمتوسطة والشركات الناشئة التي تطوّر حلولًا قائمة على الذكاء الاصطناعي أو تستخدمها، مع التركيز على ممارسات الذكاء الاصطناعي المسؤول. واستقطبت 41 طلبًا من سبعة قطاعات جاء معظمها من مصر، وقدّمت الشركات الأربع المتأهلة عروضها النهائية أمام لجنة التحكيم في حفل توزيع الجوائز الذي تزامن مع الذكرى السادسة عشرة لتأسيس مركز A2K4D.',
            ],
            'phases' => [
                [['Open call', 'الدعوة المفتوحة'], ['SMEs and startups across the MENA region applied, showing how they embed responsible AI principles in their products, from development to deployment.', 'تقدّمت الشركات الصغيرة والمتوسطة والشركات الناشئة من منطقة الشرق الأوسط وشمال أفريقيا بطلباتها، موضّحةً كيف تدمج مبادئ الذكاء الاصطناعي المسؤول في منتجاتها، من التطوير إلى التشغيل.']],
                // Phases 2–4 and the figures follow the team's "RAI Cup 1.0
                // overview" slide (RAI Cup 2.0 information session).
                [['Evaluation', 'التقييم'], ['The applications were assessed with an evaluation tool based on key responsible AI principles.', 'قُيّمت الطلبات باستخدام أداة تقييم قائمة على المبادئ الأساسية للذكاء الاصطناعي المسؤول.']],
                [['Training and self-assessment', 'التدريب والتقييم الذاتي'], ['Nine companies completed the training and submitted the self-assessment form.', 'أتمّت تسع شركات التدريب وقدّمت استمارة التقييم الذاتي.']],
                [['Final pitches and awards', 'العروض النهائية وتوزيع الجوائز'], ['The four finalists pitched to a panel of expert judges, and all four received monetary awards.', 'قدّمت الشركات الأربع المتأهلة عروضها أمام لجنة من الخبراء، وحصلت جميعها على جوائز مالية.']],
            ],
            'figures_title' => ['In numbers', 'بالأرقام'],
            'figures' => [
                ['41', ['applications', 'طلبًا']],
                ['7', ['sectors', 'قطاعات']],
                ['9', ['trained and self-assessed', 'شركات أتمّت التدريب والتقييم الذاتي']],
                ['4', ['finalists', 'شركات في المرحلة النهائية']],
            ],
            'figures_note' => ['All four finalists received monetary awards from A2K4D.', 'حصلت الشركات الأربع المتأهلة جميعها على جوائز مالية من مركز A2K4D.'],
            'finalists' => [
                [
                    'name'    => 'Rology',
                    'initial' => 'R',
                    'sector'  => ['Healthcare', 'الرعاية الصحية'],
                    'place'   => null,
                    'desc'    => [
                        'A responsible-by-design model for medical imaging, serving more than 350 hospitals across 12 countries with a focus on underserved and rural communities. AI works inside human-in-the-loop workflows: every diagnosis is validated by a licensed radiologist.',
                        'نموذج قائم على مبدأ المسؤولية حسب التصميم في مجال التصوير الطبي، يخدم أكثر من 350 مستشفى في 12 دولة مع تركيز على المناطق الريفية والمحرومة من الخدمات. ويعمل الذكاء الاصطناعي ضمن سير عمل يتدخل فيه العنصر البشري، إذ تظل كل عملية تشخيص خاضعة لمصادقة استشاري أشعة معتمد.',
                    ],
                    'logo'    => null,
                ],
                [
                    'name'    => 'Cloudilic',
                    'initial' => 'C',
                    'sector'  => ['AI agents', 'وكلاء الذكاء الاصطناعي'],
                    'place'   => null,
                    'desc'    => [
                        'Through Dragify, an operating system for AI agents, Cloudilic tackles the risks of ungoverned AI by building in role-based authority, guardrails, traceability and human oversight. The solution works across healthcare, finance, logistics and insurance.',
                        'من خلال دراجيفاي (Dragify)، وهو نظام تشغيل لوكلاء الذكاء الاصطناعي، تواجه كلاوديلك مخاطر الذكاء الاصطناعي غير المحكوم عبر دمج صلاحيات قائمة على الأدوار، وضوابط الحماية، وقابلية التتبع، والإشراف البشري. ويغطي الحل مجالات الرعاية الصحية والتمويل والخدمات اللوجستية والتأمين.',
                    ],
                    'logo'    => null,
                ],
                [
                    'name'    => 'AgriCan',
                    'initial' => 'A',
                    'sector'  => ['Agritech', 'التكنولوجيا الزراعية'],
                    'place'   => null,
                    'desc'    => [
                        'Based in Mansoura, AgriCan uses AI-powered robots to detect plant diseases precisely and optimise pesticide use, cutting spraying by 30–80%. Farmers keep ownership of their data, and agricultural engineers oversee the system.',
                        'تستخدم أجري كان، ومقرها المنصورة، روبوتات مدعومة بالذكاء الاصطناعي للكشف الدقيق عن أمراض النباتات وترشيد استخدام المبيدات، ما يقلل الرش بنسبة 30–80%. ويحتفظ المزارعون بملكية بياناتهم، ويشرف المهندسون الزراعيون على النظام.',
                    ],
                    'logo'    => null,
                ],
                [
                    'name'    => 'Zaher AI',
                    'initial' => 'Z',
                    'sector'  => ['Digital visibility', 'الرؤية الرقمية'],
                    'place'   => null,
                    'desc'    => [
                        'An Arabic-first approach to responsible AI in digital visibility: explainable results, AI metrics tied to real business outcomes, and respect for linguistic and cultural nuance.',
                        'منظور يضع اللغة العربية أولًا في الذكاء الاصطناعي المسؤول ضمن مجال الرؤية الرقمية، يقوم على قابلية التفسير، وربط مقاييس الذكاء الاصطناعي بنتائج الأعمال الفعلية، واحترام الفروق اللغوية والثقافية.',
                    ],
                    'logo'    => null,
                ],
            ],
            'judges' => [
                [
                    'name'  => ['Dr. Hoda Baraka', 'د. هدى بركة'],
                    'role'  => ['Advisor to the Minister of Communications and Information Technology; Professor of Computer Engineering, Cairo University', 'مستشارة وزير الاتصالات وتكنولوجيا المعلومات، وأستاذة هندسة الحاسبات بجامعة القاهرة'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Nezar Sami', 'د. نزار سامي'],
                    'role'  => ['Skills Development Analyst, Regional Programme for Arab States (RBAS), United Nations Development Programme (UNDP)', 'محلل تنمية المهارات، البرنامج الإقليمي للدول العربية، برنامج الأمم المتحدة الإنمائي (UNDP)'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Ayman Ismail', 'د. أيمن إسماعيل'],
                    'role'  => ['Abdul Latif Jameel Endowed Chair of Entrepreneurship, Onsi Sawiris School of Business, and Founding Director of AUC Venture Lab, The American University in Cairo', 'أستاذ كرسي عبد اللطيف جميل لريادة الأعمال بكلية أنسي ساويرس لإدارة الأعمال، والمدير المؤسس لحاضنة AUC Venture Lab بالجامعة الأمريكية بالقاهرة'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Eng. Lamiaa El Rashidi', 'م. لمياء الرشيدي'],
                    'role'  => ['Senior Manager, Incubation Department, Technology Innovation and Entrepreneurship Center (TIEC)', 'مدير إدارة الحاضنات بمركز الإبداع وريادة الأعمال (TIEC)'],
                    'photo' => null,
                ],
            ],
            // From the team's Drive folder of the awards ceremony, 18 January 2026.
            'photos' => [
                ['src' => 'first-edition/ceremony-hall.jpg', 'alt' => ['Opening remarks at the awards ceremony', 'الكلمات الافتتاحية في حفل توزيع الجوائز']],
                ['src' => 'first-edition/pitch-1.jpg', 'alt' => ['A finalist pitches to the judges', 'أحد المتأهلين يقدّم عرضه أمام لجنة التحكيم']],
                ['src' => 'first-edition/pitch-2.jpg', 'alt' => ['A finalist presents at the awards ceremony', 'أحد المتأهلين يقدّم عرضه في حفل توزيع الجوائز']],
                ['src' => 'first-edition/judges.jpg', 'alt' => ['The judges and the audience during the pitches', 'لجنة التحكيم والحضور خلال العروض']],
                ['src' => 'first-edition/certificate.jpg', 'alt' => ['A finalist receives a certificate', 'أحد المتأهلين يتسلّم شهادة التقدير']],
                ['src' => 'first-edition/award-cheque.jpg', 'alt' => ['A finalist team receives its award', 'فريق متأهل يتسلّم جائزته']],
                ['src' => 'first-edition/finalists-with-awards.jpg', 'alt' => ['The finalists with their awards', 'الفرق المتأهلة مع جوائزها']],
                ['src' => 'first-edition/group.jpg', 'alt' => ['Finalists, judges, guests and the A2K4D team', 'الفرق المتأهلة ولجنة التحكيم والضيوف وفريق مركز A2K4D']],
            ],
            'videos' => [
                [
                    'link'  => 'https://www.youtube.com/watch?v=O6S9pztSVaI',
                    'title' => ['Marking a Milestone: RAI Cup Awards & 16 Years of A2K4D', 'محطة فارقة: جوائز كأس الذكاء الاصطناعي المسؤول و16 عامًا على تأسيس A2K4D'],
                ],
            ],
            // The interviews in Aswat, in the series' order.
            'interviews' => [
                ['link' => 'https://drive.google.com/file/d/1UF7oDNCLiAmijylvnxA6DABs4dQxw2b1/view', 'title' => ['Interview with Dr. Marwa Seoudi', 'مقابلة مع د. مروة سعودي']],
                ['link' => 'https://drive.google.com/file/d/10VEE0feIBpmyzH3GrYF-r4i5qf4SNLCw/view', 'title' => ['Interview with Zaher AI', 'مقابلة مع Zaher AI']],
                ['link' => 'https://drive.google.com/file/d/1ypBmAeqTvovL-pD3Tk_6JumQk-hUE0s3/view', 'title' => ['Interview with Synqanun', 'مقابلة مع Synqanun']],
                ['link' => 'https://drive.google.com/file/d/1EPrlgzMvafXOFLtlaR6WxbomHQOzv9NC/view', 'title' => ['Interview with AgriCan', 'مقابلة مع AgriCan']],
                ['link' => 'https://drive.google.com/file/d/1vGfNQHIOYBtfAL2f43WQbtJCGll2R-m3/view', 'title' => ['Interview with Cloudilic', 'مقابلة مع Cloudilic']],
                ['link' => 'https://drive.google.com/file/d/18tFJvt0zspM_1RQuXng4L6tiEBupBoxp/view', 'title' => ['Interview with Rology', 'مقابلة مع Rology']],
            ],
            'partners' => [
                ['name' => ['UNDP Egypt', 'برنامج الأمم المتحدة الإنمائي في مصر'], 'logo' => 'img/partners/image23.png', 'mono' => 'UNDP'],
                ['name' => ['Ministry of Communications and Information Technology (MCIT)', 'وزارة الاتصالات وتكنولوجيا المعلومات'], 'logo' => null, 'mono' => 'MCIT'],
            ],
            'more' => ['route' => 'news.rai-cup', 'text' => ['Read the awards ceremony announcement', 'اقرأ إعلان حفل توزيع الجوائز']],
        ],
        [
            'id'      => 'rai-cup-2',
            'title'   => ['RAI Cup 2.0', 'كأس الذكاء الاصطناعي المسؤول 2.0'],
            'period'  => ['2026 · Under the auspices of the Ministry of Communications and Information Technology (MCIT)', '2026 · تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات'],
            'summary' => [
                'The second edition opened to SMEs and startups across the MENA region that build or use AI. Applicants first submitted an Expression of Interest outlining their eligibility and AI solution; shortlisted companies then completed a detailed self-assessment against responsible AI principles. Workshops and training sessions ran alongside the competition to help participants strengthen their responsible AI practices.',
                'فُتح باب المشاركة في النسخة الثانية أمام الشركات الصغيرة والمتوسطة والشركات الناشئة في منطقة الشرق الأوسط وشمال أفريقيا التي تطوّر حلولًا قائمة على الذكاء الاصطناعي أو تستخدمها. قدّم المتقدمون أولًا طلبات لإبداء الاهتمام توضّح أهليتهم وحلولهم، ثم استكملت الشركات المؤهلة تقييمًا ذاتيًا مفصلًا وفق مبادئ الذكاء الاصطناعي المسؤول. ورافقت المسابقة ورش عمل وتدريبات لمساعدة المشاركين على تعزيز ممارساتهم في الذكاء الاصطناعي المسؤول.',
            ],
            'phases' => [
                [['Expression of Interest', 'إبداء الاهتمام'], ['Applicants outlined their eligibility and their AI solution.', 'قدّم المتقدمون طلبات توضّح أهليتهم وحلولهم القائمة على الذكاء الاصطناعي.']],
                [['Self-assessment', 'التقييم الذاتي'], ['Shortlisted companies completed a detailed self-assessment against responsible AI principles.', 'استكملت الشركات المؤهلة تقييمًا ذاتيًا مفصلًا وفق مبادئ الذكاء الاصطناعي المسؤول.']],
                [['Workshops and training', 'ورش العمل والتدريب'], ['Participants strengthened their responsible AI practices through workshops and training sessions.', 'عزّز المشاركون ممارساتهم في الذكاء الاصطناعي المسؤول من خلال ورش العمل والدورات التدريبية.']],
                [['Closing ceremony', 'الحفل الختامي'], ['The winners were announced and awarded at the closing ceremony.', 'أُعلن عن الفائزين وكُرّموا في الحفل الختامي.']],
            ],
            'figures_title' => ['Prizes', 'الجوائز'],
            'figures' => [
                ['USD 4,000', ['First place', 'المركز الأول']],
                ['USD 3,000', ['Second place', 'المركز الثاني']],
                ['USD 2,000', ['Third place', 'المركز الثالث']],
            ],
            'figures_note' => ['The fourth and fifth places receive honorary awards.', 'ويحصل صاحبا المركزين الرابع والخامس على جوائز تقديرية.'],
            'finalists'  => [],
            'judges'     => [],
            // From the team's Drive folders: the workshops (Marwan Abdin;
            // Dr. Marwa Seoudi) and the awards ceremony, 24 November 2026.
            'photos'     => [
                ['src' => 'second-edition/workshop-abdin.jpg', 'alt' => ['Marwan Abdin’s workshop for the participants', 'ورشة عمل مروان عابدين للمشاركين']],
                ['src' => 'second-edition/workshop-abdin-group.jpg', 'alt' => ['Participants in Marwan Abdin’s workshop', 'المشاركون في ورشة عمل مروان عابدين']],
                ['src' => 'second-edition/workshop-seoudi.jpg', 'alt' => ['Dr. Marwa Seoudi’s workshop for the participants', 'ورشة عمل د. مروة سعودي للمشاركين']],
                ['src' => 'second-edition/workshop-seoudi-group.jpg', 'alt' => ['Participants in Dr. Marwa Seoudi’s workshops', 'المشاركون في ورش عمل د. مروة سعودي']],
                ['src' => 'second-edition/workshop-seoudi-room.jpg', 'alt' => ['Participants and trainers at a RAI Cup 2.0 workshop', 'المشاركون والمدربون في إحدى ورش عمل كأس الذكاء الاصطناعي المسؤول 2.0']],
                ['src' => 'second-edition/ceremony-hall.jpg', 'alt' => ['Opening remarks by Dr. Hoda Baraka at the RAI Cup 2.0 awards ceremony, Oriental Hall, AUC Tahrir Campus', 'الكلمة الافتتاحية للدكتورة هدى بركة في حفل توزيع جوائز كأس الذكاء الاصطناعي المسؤول 2.0، القاعة الشرقية، حرم الجامعة الأمريكية بالتحرير']],
                ['src' => 'second-edition/ceremony-team.jpg', 'alt' => ['The A2K4D team at the RAI Cup 2.0 awards ceremony', 'فريق مركز A2K4D في حفل توزيع جوائز كأس الذكاء الاصطناعي المسؤول 2.0']],
                ['src' => 'second-edition/participants.jpg', 'alt' => ['RAI Cup 2.0 participants and organisers at AUC Tahrir Campus', 'المشاركون والمنظمون في كأس الذكاء الاصطناعي المسؤول 2.0 بحرم الجامعة الأمريكية بالتحرير']],
            ],
            'videos'     => [],
            'interviews' => [],
            'partners'   => [],
            'more'       => null,
        ],
    ];

    $t = fn (?array $pair) => $pair ? tr($pair[0], $pair[1]) : '';

    // Two-letter initials for a judge without a photo: "Dr. Hoda Baraka" → "HB".
    $initials = function (string $name) {
        $words = array_values(array_filter(
            preg_split('/\s+/', $name),
            fn ($w) => !in_array(rtrim($w, '.'), ['Dr', 'Ms', 'Mr', 'Mrs', 'Prof', 'Eng'], true)
        ));
        $first = mb_substr($words[0] ?? '', 0, 1);
        $last  = count($words) > 1 ? mb_substr(end($words), 0, 1) : '';
        return mb_strtoupper($first . $last);
    };

    // Video cards reuse the Aswat model's embed and thumbnail rules. A video
    // that is also in Aswat comes from its record, so the thumbnail uploaded
    // there (Drive videos have no automatic one) shows here too.
    $clipLinks = collect($editions)->flatMap(fn ($e) => array_column(array_merge($e['videos'], $e['interviews']), 'link'));
    $aswat = \App\Models\Aswat::whereIn('link', $clipLinks->all())->get()->keyBy('link');
    $video = fn (string $link) => $aswat->get($link)
        ?? (new \App\Models\Aswat)->forceFill(['link' => $link, 'thumbnail_image' => null]);

    // The news column: the RAI Cup news items, plus the first edition's
    // ceremony announcement (a page of its own, not a News row).
    $coverage = $news->map(fn ($n) => [
        'href'     => $n->data_link ?: route('news', ['id' => $n->id]),
        'external' => (bool) $n->data_link,
        'title'    => $n->title,
        'desc'     => $n->description,
        'date'     => $n->date,
        'source'   => $n->data_link ? preg_replace('/^www\./', '', (string) parse_url($n->data_link, PHP_URL_HOST)) : null,
    ])->push([
        'href'     => route('news.rai-cup'),
        'external' => false,
        'title'    => tr('Responsible AI Cup Awards Ceremony', 'حفل ختام كأس الذكاء الاصطناعي المسؤول'),
        'desc'     => tr('A2K4D hosts the first Responsible AI Cup Awards Ceremony under the patronage of MCIT, with the finalists pitching to the judges.', 'يستضيف مركز A2K4D حفل ختام النسخة الأولى من كأس الذكاء الاصطناعي المسؤول تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات، حيث تقدّم الشركات المتأهلة عروضها أمام لجنة التحكيم.'),
        'date'     => '2026-01-18',
        'source'   => null,
    ])->sortByDesc('date')->values();

    $monthYear = fn ($date) => \Carbon\Carbon::parse($date)->locale(getLang())->translatedFormat('F Y');

    $applyDeadline = tr($apply['deadline_en'], $apply['deadline_ar'] ?: $apply['deadline_en']);
@endphp

@section('content')
@include('layouts.navbars.guest.navbar', ['title' => 'RAI Cup'])

<div class="rc-page">

{{-- Hero --}}
<div class="rc-hero">
    <div class="rc-hero__overlay"></div>
    <div class="rc-hero__content container">
        <span class="rc-label">{{ tr('MENA Observatory on Responsible AI', 'مرصد الشرق الأوسط وشمال أفريقيا للذكاء الاصطناعي المسؤول') }}</span>
        <h1 class="rc-hero__title">{{ tr('Responsible AI Cup', 'كأس الذكاء الاصطناعي المسؤول') }}</h1>
        <p class="rc-hero__sub">{{ tr('A competition for SMEs and startups across the MENA region that put responsible AI into practice.', 'مسابقة للشركات الصغيرة والمتوسطة والشركات الناشئة في منطقة الشرق الأوسط وشمال أفريقيا التي تطبّق الذكاء الاصطناعي المسؤول.') }}</p>
    </div>
    <div class="rc-hero__wave">
        <svg viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path fill="currentColor" d="M0,35 C480,65 960,10 1440,40 L1440,70 L0,70 Z" opacity="0.5"/>
            <path fill="currentColor" d="M0,45 C360,65 900,20 1440,45 L1440,70 L0,70 Z"/>
        </svg>
    </div>
</div>

<div class="container rc-body">

    {{-- ── Intro ── --}}
    <section class="rc-intro">
        <p class="rc-intro__p">{!! tr(
            'The <strong>Responsible AI (RAI) Cup</strong> is a competition for small and medium enterprises (SMEs) and startups in Egypt and the MENA region that build or use artificial intelligence. Organised by the Access to Knowledge for Development Center (A2K4D) at The American University in Cairo’s Onsi Sawiris School of Business through its MENA Observatory on Responsible AI, it recognises companies that put responsible AI into practice: privacy, accountability, safety, transparency, fairness, human oversight, environmental impact and professional responsibility.',
            '<strong>كأس الذكاء الاصطناعي المسؤول (RAI Cup)</strong> مسابقة للشركات الصغيرة والمتوسطة والشركات الناشئة في مصر ومنطقة الشرق الأوسط وشمال أفريقيا التي تطوّر حلولًا قائمة على الذكاء الاصطناعي أو تستخدمها. ينظّمها مركز إتاحة المعرفة من أجل التنمية (A2K4D) بكلية أنسي ساويرس لإدارة الأعمال بالجامعة الأمريكية بالقاهرة من خلال مرصد الشرق الأوسط وشمال أفريقيا للذكاء الاصطناعي المسؤول، وتكرّم الشركات التي تطبّق الذكاء الاصطناعي المسؤول: الخصوصية، والمساءلة، والسلامة، والشفافية، والعدالة، والإشراف البشري، والأثر البيئي، والمسؤولية المهنية.'
        ) !!}</p>
        <p class="rc-intro__p">{{ tr(
            'Beyond the prizes, the Cup is a space for capacity building: participants join workshops and training on responsible AI and connect with experts from academia, government and the AI ecosystem.',
            'وإلى جانب الجوائز، تُعدّ المسابقة مساحة لبناء القدرات، إذ يشارك المتسابقون في ورش عمل وتدريبات حول الذكاء الاصطناعي المسؤول، ويتواصلون مع خبراء من الأوساط الأكاديمية والحكومية ومنظومة الذكاء الاصطناعي.'
        ) }}</p>

        @if($apply['open'] && $apply['url'])
            <a href="{{ $apply['url'] }}" class="rc-apply" target="_blank" rel="noopener">
                <span class="rc-apply__badge">{{ tr('Applications open', 'باب التقديم مفتوح') }}</span>
                <span class="rc-apply__text">
                    <strong>{{ tr('Apply for the next edition of the RAI Cup.', 'تقدّم للنسخة القادمة من كأس الذكاء الاصطناعي المسؤول.') }}</strong>
                    @if($applyDeadline)
                        {{ tr('Deadline:', 'آخر موعد:') }} {{ $applyDeadline }}
                    @endif
                </span>
                <span class="rc-apply__cta">
                    {{ tr('Apply now', 'قدّم الآن') }}
                    <svg class="rc-apply__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </span>
            </a>
        @else
            <div class="rc-closed">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ tr('Applications for the next edition of the RAI Cup are not open yet.', 'باب التقديم للنسخة القادمة من كأس الذكاء الاصطناعي المسؤول غير مفتوح حاليًا.') }}</span>
            </div>
        @endif
    </section>

    {{-- ── One section per edition ── --}}
    @foreach($editions as $edition)
        @php $letter = 'a'; @endphp
        <section class="rc-sec" id="{{ $edition['id'] }}" aria-labelledby="{{ $edition['id'] }}-title">
            <div class="rc-sec__head">
                <span class="rc-sec__num" aria-hidden="true">{{ $loop->iteration }}</span>
                <div>
                    <h2 class="rc-sec__title" id="{{ $edition['id'] }}-title">{{ $t($edition['title']) }}</h2>
                    <p class="rc-sec__sub">{{ $t($edition['period']) }}</p>
                </div>
            </div>

            <p class="rc-sec__lead">{{ $t($edition['summary']) }}</p>

            @if(!empty($edition['phases']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ tr('Competition phases', 'مراحل المسابقة') }}</h3>
                    <ol class="rc-phases">
                        @foreach($edition['phases'] as [$name, $what])
                            <li class="rc-phase">
                                <span class="rc-phase__step">{{ tr('Phase', 'المرحلة') }} {{ $loop->iteration }}</span>
                                <span class="rc-phase__name">{{ $t($name) }}</span>
                                <span class="rc-phase__desc">{{ $t($what) }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if(!empty($edition['figures']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ $t($edition['figures_title']) }}</h3>
                    <div class="rc-figures">
                        @foreach($edition['figures'] as [$value, $label])
                            <div class="rc-figure">
                                <div class="rc-figure__num">{{ $value }}</div>
                                <p class="rc-figure__label">{{ $t($label) }}</p>
                            </div>
                        @endforeach
                    </div>
                    @if(!empty($edition['figures_note']))
                        <p class="rc-note">{{ $t($edition['figures_note']) }}</p>
                    @endif
                </div>
            @endif

            @if(!empty($edition['finalists']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ tr('Finalists', 'الفرق المتأهلة للمرحلة النهائية') }}</h3>
                    <div class="rc-finalists">
                        @foreach($edition['finalists'] as $f)
                            <article class="rc-finalist">
                                <div class="rc-finalist__head">
                                    @if($f['logo'])
                                        <div class="rc-finalist__logo">
                                            <img src="{{ asset('img/rai-cup/logos/' . $f['logo']) }}" alt="{{ $f['name'] }} logo" loading="lazy">
                                        </div>
                                    @else
                                        <div class="rc-finalist__logo rc-finalist__logo--mono" aria-hidden="true">{{ $f['initial'] }}</div>
                                    @endif
                                    <div>
                                        <h4 class="rc-finalist__name">{{ $f['name'] }}</h4>
                                        @if($f['sector'] || $f['place'])
                                            <div class="rc-finalist__tags">
                                                @if($f['place'])
                                                    <span class="rc-tag rc-tag--place"><i class="fas fa-trophy" aria-hidden="true"></i> {{ $t($f['place']) }}</span>
                                                @endif
                                                @if($f['sector'])
                                                    <span class="rc-tag"><i class="fas fa-tag" aria-hidden="true"></i> {{ $t($f['sector']) }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if($f['desc'])
                                    <p class="rc-finalist__desc">{{ $t($f['desc']) }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($edition['judges']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ tr('Panel of judges', 'لجنة التحكيم') }}</h3>
                    <div class="rc-judges">
                        @foreach($edition['judges'] as $judge)
                            <div class="rc-judge">
                                @if($judge['photo'])
                                    <img class="rc-judge__avatar" src="{{ asset('img/rai-cup/judges/' . $judge['photo']) }}" alt="{{ $t($judge['name']) }}" loading="lazy">
                                @else
                                    <span class="rc-judge__avatar rc-judge__avatar--initials" aria-hidden="true">{{ $initials($judge['name'][0]) }}</span>
                                @endif
                                <div>
                                    <h4 class="rc-judge__name">{{ $t($judge['name']) }}</h4>
                                    <p class="rc-judge__role">{{ $t($judge['role']) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($edition['photos']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ tr('Photos', 'صور') }}</h3>
                    <div class="rc-photos">
                        @foreach($edition['photos'] as $photo)
                            <a href="{{ asset('img/rai-cup/' . $photo['src']) }}" class="rc-photo js-media-open"
                               data-image="{{ asset('img/rai-cup/' . $photo['src']) }}" data-title="{{ $t($photo['alt']) }}">
                                <img src="{{ asset('img/rai-cup/thumbs/' . $photo['src']) }}" alt="{{ $t($photo['alt']) }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @foreach(['videos' => ['Videos', 'فيديوهات'], 'interviews' => ['Interviews', 'مقابلات']] as $clipKey => $clipHeading)
                @if(!empty($edition[$clipKey]))
                    <div class="rc-subsec">
                        <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ $t($clipHeading) }}</h3>
                        <div class="rc-videos">
                            @foreach($edition[$clipKey] as $v)
                                @php $clip = $video($v['link']); @endphp
                                <a href="{{ $v['link'] }}" class="rc-video js-media-open" target="_blank" rel="noopener"
                                   data-embed="{{ $clip->embed_url }}" data-title="{{ $t($v['title']) }}">
                                    <span class="rc-video__thumb">
                                        <img src="{{ $clip->thumbnail_url ?: asset('img/card-placeholder.svg') }}" alt="" loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('img/card-placeholder.svg') }}'">
                                        <span class="rc-video__play" aria-hidden="true">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" focusable="false"><polygon points="7 4 20 12 7 20 7 4"/></svg>
                                        </span>
                                    </span>
                                    <span class="rc-video__title">{{ $t($v['title']) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if(!empty($edition['partners']))
                <div class="rc-subsec">
                    <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ tr('Partners', 'الشركاء') }}</h3>
                    <ul class="rc-partners">
                        @foreach($edition['partners'] as $p)
                            <li class="rc-partner">
                                {{-- The name sits beside the logo, so the logo is decorative. --}}
                                @if($p['logo'])
                                    <div class="rc-partner__logo"><img src="{{ asset($p['logo']) }}" alt="" loading="lazy"></div>
                                @else
                                    <div class="rc-partner__logo rc-partner__logo--mono" aria-hidden="true">{{ $p['mono'] }}</div>
                                @endif
                                <span class="rc-partner__name">{{ $t($p['name']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($edition['more'])
                <a href="{{ route($edition['more']['route']) }}" class="rc-more">
                    {{ $t($edition['more']['text']) }}
                    <svg class="rc-more__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            @endif
        </section>

        <hr class="rc-divider">
    @endforeach

    {{-- ── Blog posts and coverage (cross-posted, still in Blogs and News) ── --}}
    <section class="rc-sec" id="posts" aria-labelledby="posts-title">
        <div class="rc-sec__head">
            <span class="rc-sec__num" aria-hidden="true">{{ count($editions) + 1 }}</span>
            <div>
                <h2 class="rc-sec__title" id="posts-title">{{ tr('Blog posts and coverage', 'المدونات والتغطية الإعلامية') }}</h2>
                <p class="rc-sec__sub">{{ tr('Writing and news about the RAI Cup from across the site.', 'مقالات وأخبار عن كأس الذكاء الاصطناعي المسؤول من مختلف أقسام الموقع.') }}</p>
            </div>
        </div>

        <div class="rc-subsec">
            <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">a</span> {{ tr('Blog posts', 'المدونات') }}</h3>
            @if($posts->isEmpty())
                <div class="rc-empty">{{ tr('No blog posts have been added yet.', 'لم تُضف أي تدوينات بعد.') }}</div>
            @else
                <div class="rc-cards">
                    @foreach($posts as $post)
                        <a href="{{ route('blogs.single', ['id' => $post->id]) }}" class="rc-card">
                            <div class="rc-card__icon">@include('frontend.partials._icon-blog')</div>
                            <div class="rc-card__title" dir="auto">{{ $post->title }}</div>
                            @if($post->description)<p class="rc-card__desc" dir="auto">{{ Str::limit(strip_tags($post->description), 160) }}</p>@endif
                            @if($post->publish_date)<div class="rc-card__tag">{{ $monthYear($post->publish_date) }}</div>@endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rc-subsec">
            <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">b</span> {{ tr('In the news', 'في الأخبار') }}</h3>
            <div class="rc-cards">
                @foreach($coverage as $item)
                    <a href="{{ $item['href'] }}" class="rc-card rc-card--news" @if($item['external']) target="_blank" rel="noopener" @endif>
                        <div class="rc-card__icon">@include('frontend.partials._icon-doc')</div>
                        <div class="rc-card__title" dir="auto">{{ $item['title'] }}</div>
                        @if($item['desc'])<p class="rc-card__desc" dir="auto">{{ Str::limit(strip_tags($item['desc']), 160) }}</p>@endif
                        <div class="rc-card__tag">
                            {{ $monthYear($item['date']) }}
                            @if($item['source'])
                                · {{ $item['source'] }} @include('frontend.partials._icon-external')
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

</div>

</div>

@include('frontend.partials._media-modal')

<style>
    /* Values the site theme (--menablue, --mena-gold) has no entry for,
       named once here. They match the Inclusive AI and IAIRN pages. */
    .rc-page {
        --rc-navy-deep: #01162e;
        --rc-navy-light: #0a3a6e;
        --rc-gold-mid: #e89d0f;
        --rc-gold-deep: #c8870a;
        --rc-gold-tint: #fef9ee;
        --rc-ink: #374151;
        --rc-muted: #6b7280;
        --rc-line: #e5e7eb;
        --rc-line-soft: #eef0f3;
        --rc-surface-soft: #f9fafb;
        --rc-page-bg: #f5f6f8;
        --rc-note-bg: #fffbeb;
        --rc-note-line: #fde68a;
        --rc-note-ink: #92400e;
        --rc-note-icon: #d97706;
        --rc-shadow: 0 2px 12px rgba(0,0,0,.04);
        --rc-shadow-hover: 0 12px 32px rgba(0,0,0,.1);
    }

    /* ── Hero ── */
    .rc-hero {
        background: linear-gradient(170deg, var(--rc-navy-deep) 0%, var(--menablue) 50%, var(--rc-navy-light) 100%);
        position: relative;
        overflow: hidden;
        padding: 60px 0 90px;
        text-align: center;
    }
    .rc-hero__overlay {
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: radial-gradient(circle at 70% 40%, rgba(250,175,28,.06) 0%, transparent 50%);
    }
    .rc-hero__content { position: relative; z-index: 1; }
    .rc-label {
        display: inline-block;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--mena-gold);
        background: rgba(250,175,28,.1);
        border: 1px solid rgba(250,175,28,.25);
        border-radius: 100px;
        padding: 4px 14px;
        margin-bottom: 1.25rem;
    }
    .rc-hero__title {
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: .75rem;
        letter-spacing: -.02em;
    }
    .rc-hero__sub {
        font-size: .95rem;
        color: rgba(255,255,255,.55);
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.7;
    }
    .rc-hero__wave {
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        line-height: 0;
        color: var(--rc-page-bg);
    }
    .rc-hero__wave svg { width: 100%; height: 60px; }

    /* ── Body ── */
    .rc-body {
        padding-top: 2.5rem;
        padding-bottom: 4rem;
    }

    /* ── Intro ── */
    .rc-intro {
        max-width: 820px;
        margin: 0 auto 3rem;
        padding: 2rem 2.25rem;
        background: #fff;
        border: 1px solid var(--rc-line-soft);
        border-inline-start: 4px solid var(--mena-gold);
        border-radius: 12px;
        box-shadow: var(--rc-shadow);
    }
    .rc-intro__p {
        font-size: .95rem;
        line-height: 1.8;
        color: var(--rc-ink);
        margin: 0 0 1rem;
        text-align: justify;
    }
    .rc-closed {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin-top: 1.25rem;
        padding: .85rem 1.1rem;
        background: var(--rc-note-bg);
        border: 1px solid var(--rc-note-line);
        border-radius: 8px;
        font-size: .87rem;
        color: var(--rc-note-ink);
        line-height: 1.55;
    }
    .rc-closed svg { flex-shrink: 0; color: var(--rc-note-icon); }

    .rc-apply {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-top: 1.5rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, var(--rc-navy-deep) 0%, var(--rc-navy-light) 100%);
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .rc-apply:hover,
    .rc-apply:focus-visible {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(1,22,46,.25);
    }
    .rc-apply__badge {
        flex-shrink: 0;
        padding: .3rem .65rem;
        border-radius: 999px;
        background: var(--mena-gold);
        color: var(--rc-navy-deep);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .rc-apply__text { flex: 1; font-size: .93rem; line-height: 1.5; }
    .rc-apply__text strong { color: var(--mena-gold); }
    .rc-apply__cta {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-weight: 700;
        color: var(--mena-gold);
    }
    [dir="rtl"] .rc-apply__arrow,
    [dir="rtl"] .rc-more__arrow { transform: scaleX(-1); }

    /* ── Sections ── */
    .rc-sec { margin-bottom: 3rem; scroll-margin-top: 6rem; }
    .rc-sec__head {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem 1.25rem;
        background: #fff;
        border: 1px solid var(--rc-line-soft);
        border-radius: 12px;
        box-shadow: var(--rc-shadow);
    }
    .rc-sec__num {
        flex: 0 0 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        color: #fff;
        background: linear-gradient(135deg, var(--mena-gold) 0%, var(--rc-gold-deep) 100%);
    }
    .rc-sec__title {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--menablue);
        margin: 0 0 .15rem;
        letter-spacing: -.01em;
    }
    .rc-sec__sub {
        font-size: .85rem;
        color: var(--rc-muted);
        margin: 0;
    }
    .rc-sec__lead {
        font-size: .95rem;
        line-height: 1.8;
        color: var(--rc-ink);
        margin: 0 0 1.75rem;
        max-width: 900px;
    }

    .rc-subsec {
        padding-inline-start: 1.5rem;
        border-inline-start: 2px dashed var(--rc-line-soft);
        margin-inline-start: 1.4rem;
        margin-bottom: 1.75rem;
    }
    .rc-subsec__heading {
        display: flex;
        align-items: center;
        gap: .6rem;
        font-size: 1rem;
        font-weight: 700;
        color: var(--menablue);
        margin-bottom: 1rem;
        padding-bottom: .6rem;
        border-bottom: 2px solid var(--rc-line-soft);
        text-transform: uppercase;
        letter-spacing: .05em;
    }
    .rc-subsec__letter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--rc-gold-tint);
        color: var(--rc-gold-deep);
        font-weight: 800;
        font-size: .8rem;
        flex-shrink: 0;
    }

    /* ── Competition phases ── */
    .rc-phases {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.25rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .rc-phase {
        display: flex;
        flex-direction: column;
        gap: .35rem;
        background: #fff;
        border: 1px solid var(--rc-line);
        border-top: 3px solid var(--mena-gold);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
    }
    .rc-phase__step {
        font-size: .8rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: var(--rc-gold-deep);
    }
    .rc-phase__name {
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
        color: var(--menablue);
    }
    /* The card description's type (.rc-card__desc), without its clamp */
    .rc-phase__desc {
        font-size: .82rem;
        line-height: 1.55;
        color: var(--rc-muted);
    }

    /* ── Figures (the IAIRN cohort page's numbers band) ── */
    .rc-figures {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1.25rem;
        background: linear-gradient(135deg, var(--mena-gold) 0%, var(--rc-gold-mid) 100%);
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        color: var(--menablue);
    }
    .rc-figure__num {
        font-size: clamp(1.75rem, 3.5vw, 2.5rem);
        font-weight: 800;
        line-height: 1;
        color: var(--menablue);
    }
    .rc-figure__label {
        margin: .4rem 0 0;
        line-height: 1.4;
        font-size: .9rem;
        color: var(--menablue);
    }
    .rc-note {
        font-size: .85rem;
        color: var(--rc-muted);
        margin: .75rem 0 0;
    }

    /* ── Finalists (the IAIRN cohort card) ── */
    .rc-finalists {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
    }
    .rc-finalist {
        background: #fff;
        border: 1px solid var(--rc-line);
        border-top: 4px solid var(--mena-gold);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: var(--rc-shadow);
    }
    .rc-finalist__head {
        display: flex;
        gap: 1rem;
        align-items: center;
    }
    .rc-finalist__logo,
    .rc-partner__logo {
        flex: 0 0 72px;
        width: 72px;
        height: 72px;
        border-radius: 10px;
        border: 1px solid var(--rc-line);
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .rc-finalist__logo img,
    .rc-partner__logo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        padding: 6px;
    }
    .rc-finalist__logo--mono,
    .rc-partner__logo--mono {
        background: var(--menablue);
        border-color: var(--menablue);
        color: var(--mena-gold);
        font-weight: 800;
        font-size: 1.75rem;
    }
    /* A partner's letters are an acronym (MCIT), not one initial */
    .rc-partner__logo--mono { font-size: 1rem; letter-spacing: .04em; }

    .rc-finalist__name {
        color: var(--menablue);
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
    }
    .rc-finalist__tags {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-top: .5rem;
    }
    .rc-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .8rem;
        color: var(--rc-ink);
        background: var(--rc-note-bg);
        border: 1px solid var(--rc-note-line);
        border-radius: 6px;
        padding: 3px 10px;
    }
    .rc-tag i { color: var(--rc-gold-deep); }
    .rc-tag--place {
        background: var(--menablue);
        border-color: var(--menablue);
        color: #fff;
        font-weight: 700;
    }
    .rc-tag--place i { color: var(--mena-gold); }
    .rc-finalist__desc {
        font-size: .93rem;
        line-height: 1.7;
        color: var(--rc-ink);
        margin: 1rem 0 0;
    }

    /* ── Judges (the IAIRN expert card) ── */
    .rc-judges {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
    }
    .rc-judge {
        display: flex;
        gap: 1.25rem;
        align-items: center;
        background: var(--menablue);
        border-radius: 12px;
        padding: 1.25rem;
    }
    .rc-judge__avatar {
        flex: 0 0 96px;
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--mena-gold);
    }
    .rc-judge__avatar--initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--rc-navy-light);
        color: var(--mena-gold);
        font-size: 1.6rem;
        font-weight: 800;
        letter-spacing: .04em;
    }
    .rc-judge__name {
        color: var(--mena-gold);
        font-size: 1.05rem;
        font-weight: 700;
        margin: 0 0 .35rem;
    }
    .rc-judge__role {
        color: #fff;
        font-size: .88rem;
        line-height: 1.55;
        margin: 0;
    }

    /* ── Photos and videos ── */
    .rc-photos {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .rc-photo {
        display: block;
        aspect-ratio: 4 / 3;
        border-radius: 10px;
        overflow: hidden;
        background: var(--rc-line);
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .rc-photo img { width: 100%; height: 100%; object-fit: cover; }
    .rc-photo:hover,
    .rc-photo:focus-visible { transform: translateY(-4px); box-shadow: var(--rc-shadow-hover); }

    .rc-videos {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.25rem;
    }
    .rc-video {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--rc-line);
        border-radius: 12px;
        overflow: hidden;
        text-decoration: none;
        color: var(--menablue);
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .rc-video:hover,
    .rc-video:focus-visible {
        transform: translateY(-4px);
        box-shadow: var(--rc-shadow-hover);
        color: var(--menablue);
        text-decoration: none;
    }
    .rc-video__thumb {
        position: relative;
        display: block;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        background: var(--rc-navy-deep);
    }
    /* Out of flow, so a thumbnail of another shape (YouTube's are 4:3) is
       cropped to the 16:9 box instead of stretching the card. */
    .rc-video__thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .85; }
    .rc-video__play {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--mena-gold);
        color: var(--rc-navy-deep);
        display: flex;
        align-items: center;
        justify-content: center;
        padding-inline-start: 4px;
        box-shadow: 0 6px 18px rgba(1,22,46,.35);
    }
    .rc-video__title {
        padding: 1rem 1.25rem;
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
    }

    .rc-more {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        margin-inline-start: 2.9rem;
        background: var(--mena-gold);
        color: var(--menablue);
        padding: .75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: background .3s ease, transform .3s ease;
    }
    .rc-more:hover,
    .rc-more:focus-visible {
        background: var(--rc-gold-mid);
        color: var(--menablue);
        transform: translateY(-2px);
    }

    /* ── Partners (the finalist's logo box beside a name, on the phase card) ── */
    .rc-partners {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.25rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .rc-partner {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #fff;
        border: 1px solid var(--rc-line);
        border-radius: 12px;
        padding: 1rem 1.25rem;
    }
    .rc-partner__name {
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
        color: var(--menablue);
    }

    /* ── Cards (blog posts, news) ── */
    .rc-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }
    .rc-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--rc-line);
        border-top: 3px solid var(--mena-gold);
        border-radius: 12px;
        padding: 1.5rem;
        text-decoration: none;
        color: var(--menablue);
        transition: all .3s ease;
        min-height: 130px;
    }
    .rc-card--news { border-top-color: var(--rc-navy-light); }
    .rc-card:hover,
    .rc-card:focus-visible {
        transform: translateY(-4px);
        box-shadow: var(--rc-shadow-hover);
        text-decoration: none;
        color: var(--menablue);
    }
    .rc-card__icon { margin-bottom: .75rem; color: var(--mena-gold); }
    .rc-card--news .rc-card__icon { color: var(--rc-navy-light); }
    .rc-card__title {
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
        flex: 1;
    }
    .rc-card__desc {
        font-size: .82rem;
        color: var(--rc-muted);
        line-height: 1.55;
        margin: .5rem 0 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .rc-card__tag {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: #f3f4f6;
        color: var(--rc-muted);
        font-size: .75rem;
        font-weight: 600;
        padding: .2rem .65rem;
        border-radius: 20px;
        margin-top: .75rem;
        width: fit-content;
    }

    .rc-empty {
        padding: 2rem;
        text-align: center;
        color: #9ca3af;
        font-size: .9rem;
        background: var(--rc-surface-soft);
        border: 1px dashed var(--rc-line);
        border-radius: 10px;
    }

    .rc-divider {
        border: none;
        border-top: 2px solid var(--rc-line);
        margin: 2.5rem 0 3rem;
    }

    /* ── Responsive ── */
    @media (max-width: 992px) {
        .rc-cards,
        .rc-videos { grid-template-columns: repeat(2, 1fr); }
        .rc-photos { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .rc-finalists,
        .rc-judges { grid-template-columns: 1fr; }
    }
    @media (max-width: 576px) {
        .rc-cards,
        .rc-videos { grid-template-columns: 1fr; }
        .rc-photos { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .rc-hero { padding: 45px 0 75px; }
        .rc-intro { padding: 1.5rem 1.25rem; }
        .rc-intro__p { text-align: start; }
        .rc-subsec { padding-inline-start: 1rem; margin-inline-start: .8rem; }
        .rc-apply { flex-wrap: wrap; }
        .rc-more { margin-inline-start: 0; }
        .rc-judge { align-items: flex-start; }
        .rc-judge__avatar { flex-basis: 72px; width: 72px; height: 72px; }
        .rc-judge__avatar--initials { font-size: 1.25rem; }
    }
</style>

@include('layouts.footers.guest.footer')
@endsection
