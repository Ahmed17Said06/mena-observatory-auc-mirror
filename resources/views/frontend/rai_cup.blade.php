@extends('layouts.frontend.app', ['class' => 'g-sidenav-show bg-gray-100'])

@section('title', tr('Responsible AI Cup | MENA Observatory', 'كأس الذكاء الاصطناعي المسؤول | مرصد الشرق الأوسط وشمال أفريقيا'))

{{-- The page's carousels: Swiper 9, the carousel library the site already loads --}}
@push('header')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9.4.1/swiper-bundle.min.css"
          integrity="sha384-tOPXDsn4moKzmRcYpDt8mOcJWxzy89N8dK0oEkxTx90DZYjDdznDQ4IEiH1pcZH5" crossorigin="anonymous">
@endpush

@php
    /*
     * The page follows the team's "RAI Cup Website Info" document. Every text
     * is an [English, Arabic] pair. A block with nothing in it is not shown.
     *
     * Each edition:
     *   overview    its paragraphs; one that carries links is ['html' => [en, ar]]
     *   photo       the first photo of the carousel beside the overview (src, alt), or null
     *   video       the large video under the overview: link, title, caption; or null
     *   figures     "In numbers": [number, [label]]
     *   finalists   name, initial, place, sector, country (or null), desc (or null),
     *               logo (a file under public/img/rai-cup/logos/, or null for the initial)
     *   prizes      [amount, [place]], with prizes_note
     *   interviews  link (YouTube or Google Drive), title. A video (this or `video`)
     *               that is also in Aswat shows that record's thumbnail
     *   partners    name, role (or null), logo (a path under public/, an [en, ar]
     *               pair of paths for a logo with words in each language, or null),
     *               mono (the letters shown without a logo)
     *   judges, experts  name, role, photo (under public/img/rai-cup/judges/, or null
     *               for initials)
     *   finalists_intro, judges_intro, experts_intro  a sentence before the list, or null
     *   testimonials  name, role (or null), quote: its paragraphs, and
     *               ['list' => [...]] where the quote has a bulleted list
     *   photos      the rest of the carousel beside the overview
     *   more        a route name and its link text, shown at the end of the edition
     *
     * A photo is src (under public/img/rai-cup/, 1600px; a tile loads the
     * 640px-wide copy at the same path under public/img/rai-cup/thumbs/) and alt.
     * $pics holds the ones shown in more than one place.
     *
     * $opening is the video above the intro: link, title, caption, and poster (a
     * frame of it, stored like a photo: the video itself starts on a blank slate).
     * $introPhoto is the photo under the intro.
     */
    $opening = [
        'link'    => 'https://drive.google.com/file/d/16BWMby6C-GwEDWpJFqWc56gvJ8mUtjlr/view',
        'title'   => ['More Than a Competition: The RAI Cup Journey', 'أكثر من مجرد مسابقة: رحلة كأس الذكاء الاصطناعي المسؤول'],
        'caption' => ['How the RAI Cup grew from 41 applications to over 200, and why learning comes before competing.', 'كيف نمت الكأس من 41 طلبًا إلى أكثر من 200 طلب، ولماذا يأتي التعلّم فيها قبل التنافس.'],
        'poster'  => 'second-edition/journey-talk.jpg',
    ];

    $pics = [
        'ed1-attendees' => ['src' => 'first-edition/attendees.jpg', 'alt' => ['Finalists, judges and guests at the RAI Cup 1.0 awards ceremony', 'الفرق المتأهلة ولجنة التحكيم والضيوف في حفل توزيع جوائز النسخة الأولى']],
        'ed1-workshop'  => ['src' => 'first-edition/workshop.jpg', 'alt' => ['Participants and trainers at a RAI Cup 1.0 workshop', 'المشاركون والمدربون في إحدى ورش عمل النسخة الأولى']],
        'ed2-workshop1' => ['src' => 'second-edition/workshop-1-c.jpg', 'alt' => ['Participants and trainers at the first RAI Cup 2.0 workshop', 'المشاركون والمدربون في ورشة العمل الأولى للنسخة الثانية']],
        'ed2-workshop2' => ['src' => 'second-edition/workshop-2-group.jpg', 'alt' => ['Participants in the second workshop, with Abdin’s Consultancy Group', 'المشاركون في ورشة العمل الثانية مع مجموعة عابدين الاستشارية']],
    ];

    $introPhoto = ['src' => 'second-edition/ceremony-attendees-1.jpg', 'alt' => ['Participants, judges, guests and the A2K4D team at the RAI Cup 2.0 awards ceremony', 'المشاركون ولجنة التحكيم والضيوف وفريق مركز A2K4D في حفل توزيع جوائز النسخة الثانية']];

    // The experts who served on both editions' panels.
    $marwaSoudi = [
        'name'  => ['Dr. Marwa Soudi', 'د. مروة سعودي'],
        'role'  => ['Senior Consultant at the MENA Observatory on Responsible AI, and Chief Innovation Officer and Co-Founder of Ideasgym', 'مستشارة أولى في مرصد الشرق الأوسط وشمال أفريقيا للذكاء الاصطناعي المسؤول، ورئيسة الابتكار والشريكة المؤسِّسة لشركة Ideasgym'],
        'photo' => null,
    ];
    $ramiZewail = [
        'name'  => ['Dr. Rami Zewail', 'د. رامي زويل'],
        'role'  => ['Professor of Computer Science at the Engineering Department, Egypt-Japan University for Science and Technology', 'أستاذ علوم الحاسب بقسم الهندسة، الجامعة المصرية اليابانية للعلوم والتكنولوجيا'],
        'photo' => null,
    ];

    $mcit = ['Ministry of Communications and Information Technology (MCIT)', 'وزارة الاتصالات وتكنولوجيا المعلومات'];

    $editions = [
        [
            'id'      => 'rai-cup-1',
            'title'   => ['RAI Cup 1.0', 'كأس الذكاء الاصطناعي المسؤول 1.0'],
            'period'  => ['First edition · 2025–2026 · Under the patronage of the Ministry of Communications and Information Technology (MCIT)', 'النسخة الأولى · 2025–2026 · تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات'],
            'overview' => [
                [
                    'The RAI Cup was launched in 2025 with its inaugural edition, which engaged 41 applicants from SMEs across 7 MENA countries and 8 sectors. The RAI Cup journey included a capacity building track consisting of workshops and training sessions to strengthen the participants’ knowledge and understanding of responsible AI themes and practices.',
                    'انطلقت كأس الذكاء الاصطناعي المسؤول عام 2025 بنسختها الأولى، التي شارك فيها 41 متقدمًا من الشركات الصغيرة والمتوسطة من 7 دول في منطقة الشرق الأوسط وشمال أفريقيا و8 قطاعات. وتضمّنت رحلة المسابقة مسارًا لبناء القدرات اشتمل على ورش عمل ودورات تدريبية لتعزيز معرفة المشاركين وفهمهم لموضوعات الذكاء الاصطناعي المسؤول وممارساته.',
                ],
                [
                    'The RAI Cup 1.0 journey culminated in an Awards Ceremony held on 18 January 2026. The Ceremony was held alongside the Access to Knowledge for Development Center’s (A2K4D) 16th Anniversary event, under the patronage of the Egyptian Ministry of Communications and Information Technology (MCIT), and in collaboration with ITIDA, and UNDP Egypt. Held at The Auditorium, Founders Spaces, in Downtown Cairo, the event brought together key stakeholders from the AI startups ecosystem, distinguished experts, policymakers, and members of A2K4D’s network and the MENA Observatory on Responsible AI. Throughout the day, RAI Cup finalists showcased innovative solutions grounded in the principles of Responsible AI, followed by engaging discussions and thoughtful Q&A sessions from the panel of judges.',
                    'وتُوّجت رحلة النسخة الأولى بحفل توزيع الجوائز الذي أُقيم في 18 يناير 2026، بالتزامن مع احتفالية الذكرى السادسة عشرة لتأسيس مركز إتاحة المعرفة من أجل التنمية (A2K4D)، تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات المصرية، وبالتعاون مع هيئة تنمية صناعة تكنولوجيا المعلومات (ITIDA) وبرنامج الأمم المتحدة الإنمائي في مصر. وجمع الحفل، الذي أُقيم في قاعة The Auditorium بمساحة فاوندَرْز في وسط القاهرة، أبرز الأطراف المعنية في منظومة الشركات الناشئة في مجال الذكاء الاصطناعي، ونخبة من الخبراء وصانعي السياسات، وأعضاء شبكة مركز A2K4D ومرصد الشرق الأوسط وشمال أفريقيا للذكاء الاصطناعي المسؤول. وعلى مدار اليوم، عرضت الشركات المتأهلة حلولًا مبتكرة قائمة على مبادئ الذكاء الاصطناعي المسؤول، تلتها نقاشات ثرية وجلسات أسئلة وأجوبة مع لجنة التحكيم.',
                ],
            ],
            'photo' => $pics['ed1-attendees'],
            'video' => [
                'link'    => 'https://www.youtube.com/watch?v=O6S9pztSVaI',
                'title'   => ['Marking a Milestone: RAI Cup Awards & 16 Years of A2K4D', 'محطة فارقة: جوائز كأس الذكاء الاصطناعي المسؤول و16 عامًا على تأسيس A2K4D'],
                // The first paragraph of its YouTube caption.
                'caption' => ['The American University in Cairo (AUC), represented by Access to Knowledge for Development (A2K4D) at the Onsi Sawiris School of Business, successfully hosted the Inaugural Responsible AI Cup Awards Ceremony on Sunday, January 18, 2026, at Founders Spaces in Downtown Cairo.', 'استضافت الجامعة الأمريكية بالقاهرة، ممثَّلةً في مركز إتاحة المعرفة من أجل التنمية (A2K4D) بكلية أنسي ساويرس لإدارة الأعمال، الحفل الأول لتوزيع جوائز كأس الذكاء الاصطناعي المسؤول يوم الأحد 18 يناير 2026 في مساحة فاوندَرْز، وسط القاهرة.'],
            ],
            'figures' => [
                ['41', ['applications', 'طلبًا']],
                ['7', ['MENA countries', 'دول في المنطقة']],
                ['8', ['sectors', 'قطاعات']],
                ['4', ['finalists', 'شركات في المرحلة النهائية']],
            ],
            'finalists_intro' => ['The finalists of the first edition of the Responsible AI Cup were:', 'الشركات المتأهلة للمرحلة النهائية في النسخة الأولى من كأس الذكاء الاصطناعي المسؤول:'],
            'finalists' => [
                [
                    'name'    => 'Rology',
                    'initial' => 'R',
                    'place'   => ['First place', 'المركز الأول'],
                    'sector'  => ['Healthcare', 'الرعاية الصحية'],
                    'country' => null,
                    'desc'    => [
                        'A responsible-by-design model for medical imaging, serving more than 350 hospitals across 12 countries with a focus on underserved and rural communities. AI works inside human-in-the-loop workflows: every diagnosis is validated by a licensed radiologist.',
                        'نموذج قائم على مبدأ المسؤولية حسب التصميم في مجال التصوير الطبي، يخدم أكثر من 350 مستشفى في 12 دولة مع تركيز على المناطق الريفية والمحرومة من الخدمات. ويعمل الذكاء الاصطناعي ضمن سير عمل يتدخل فيه العنصر البشري، إذ تظل كل عملية تشخيص خاضعة لمصادقة استشاري أشعة معتمد.',
                    ],
                    'logo'    => 'rology.png',
                ],
                [
                    'name'    => 'Zaher AI',
                    'initial' => 'Z',
                    'place'   => ['Second place', 'المركز الثاني'],
                    'sector'  => ['Digital visibility', 'الرؤية الرقمية'],
                    'country' => null,
                    'desc'    => [
                        'An Arabic-first approach to responsible AI in digital visibility: explainable results, AI metrics tied to real business outcomes, and respect for linguistic and cultural nuance.',
                        'منظور يضع اللغة العربية أولًا في الذكاء الاصطناعي المسؤول ضمن مجال الرؤية الرقمية، يقوم على قابلية التفسير، وربط مقاييس الذكاء الاصطناعي بنتائج الأعمال الفعلية، واحترام الفروق اللغوية والثقافية.',
                    ],
                    'logo'    => 'zaher-ai.png',
                ],
                [
                    'name'    => 'Cloudilic',
                    'initial' => 'C',
                    'place'   => ['Third place', 'المركز الثالث'],
                    'sector'  => ['AI agents', 'وكلاء الذكاء الاصطناعي'],
                    'country' => null,
                    'desc'    => [
                        'Through Dragify, an operating system for AI agents, Cloudilic tackles the risks of ungoverned AI by building in role-based authority, guardrails, traceability and human oversight. The solution works across healthcare, finance, logistics and insurance.',
                        'من خلال دراجيفاي (Dragify)، وهو نظام تشغيل لوكلاء الذكاء الاصطناعي، تواجه كلاوديلك مخاطر الذكاء الاصطناعي غير المحكوم عبر دمج صلاحيات قائمة على الأدوار، وضوابط الحماية، وقابلية التتبع، والإشراف البشري. ويغطي الحل مجالات الرعاية الصحية والتمويل والخدمات اللوجستية والتأمين.',
                    ],
                    'logo'    => 'cloudilic.png',
                ],
                [
                    'name'    => 'AgriCan',
                    'initial' => 'A',
                    'place'   => ['Third place', 'المركز الثالث'], // shared with Cloudilic
                    'sector'  => ['Agritech', 'التكنولوجيا الزراعية'],
                    'country' => null,
                    'desc'    => [
                        'Based in Mansoura, AgriCan uses AI-powered robots to detect plant diseases precisely and optimise pesticide use, cutting spraying by 30–80%. Farmers keep ownership of their data, and agricultural engineers oversee the system.',
                        'تستخدم أجري كان، ومقرها المنصورة، روبوتات مدعومة بالذكاء الاصطناعي للكشف الدقيق عن أمراض النباتات وترشيد استخدام المبيدات، ما يقلل الرش بنسبة 30–80%. ويحتفظ المزارعون بملكية بياناتهم، ويشرف المهندسون الزراعيون على النظام.',
                    ],
                    'logo'    => 'agrican.png',
                ],
            ],
            'prizes' => [
                ['USD 2,500', ['First place', 'المركز الأول']],
                ['USD 1,500', ['Second place', 'المركز الثاني']],
                ['USD 1,000', ['Third place', 'المركز الثالث']],
            ],
            'prizes_note' => null,
            // The interviews in Aswat, in the series' order.
            'interviews' => [
                ['link' => 'https://drive.google.com/file/d/1UF7oDNCLiAmijylvnxA6DABs4dQxw2b1/view', 'title' => ['Interview with Dr. Marwa Soudi', 'مقابلة مع د. مروة سعودي']],
                ['link' => 'https://drive.google.com/file/d/10VEE0feIBpmyzH3GrYF-r4i5qf4SNLCw/view', 'title' => ['Interview with Zaher AI', 'مقابلة مع Zaher AI']],
                ['link' => 'https://drive.google.com/file/d/1ypBmAeqTvovL-pD3Tk_6JumQk-hUE0s3/view', 'title' => ['Interview with Synqanun', 'مقابلة مع Synqanun']],
                ['link' => 'https://drive.google.com/file/d/1EPrlgzMvafXOFLtlaR6WxbomHQOzv9NC/view', 'title' => ['Interview with AgriCan', 'مقابلة مع AgriCan']],
                ['link' => 'https://drive.google.com/file/d/1vGfNQHIOYBtfAL2f43WQbtJCGll2R-m3/view', 'title' => ['Interview with Cloudilic', 'مقابلة مع Cloudilic']],
                ['link' => 'https://drive.google.com/file/d/18tFJvt0zspM_1RQuXng4L6tiEBupBoxp/view', 'title' => ['Interview with Rology', 'مقابلة مع Rology']],
            ],
            'partners' => [
                ['name' => $mcit, 'role' => null, 'logo' => 'img/partners/image88.png', 'mono' => 'MCIT'],
                ['name' => ['Information Technology Industry Development Agency (ITIDA)', 'هيئة تنمية صناعة تكنولوجيا المعلومات (ITIDA)'], 'role' => null, 'logo' => ['img/partners/image21.png', 'img/partners/image21-ar.png'], 'mono' => 'ITIDA'],
                ['name' => ['UNDP Egypt', 'برنامج الأمم المتحدة الإنمائي في مصر'], 'role' => null, 'logo' => 'img/partners/image23.png', 'mono' => 'UNDP'],
            ],
            'judges_intro' => ['The finalists were evaluated by a panel consisting of three members:', 'قيّمت الشركات المتأهلة لجنة تحكيم من ثلاثة أعضاء:'],
            'judges' => [
                [
                    'name'  => ['Dr. Hoda Baraka', 'د. هدى بركة'],
                    'role'  => ['Advisor to the Minister of Communications and Information Technology and Professor of Computer Engineering, Cairo University', 'مستشارة وزير الاتصالات وتكنولوجيا المعلومات، وأستاذة هندسة الحاسبات بجامعة القاهرة'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Ms. Lamiaa El Rashidy', 'أ. لمياء الرشيدي'],
                    'role'  => ['Senior Incubation Department Manager, Technology Innovation and Entrepreneurship Center (TIEC)', 'مدير أول إدارة الحاضنات، مركز الإبداع التكنولوجي وريادة الأعمال (TIEC)'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Nezar Sami', 'د. نزار سامي'],
                    'role'  => ['Skills Development Analyst, Knowledge Project, United Nations Development Programme (UNDP)', 'محلل تنمية المهارات، مشروع المعرفة، برنامج الأمم المتحدة الإنمائي (UNDP)'],
                    'photo' => null,
                ],
            ],
            'experts_intro' => ['During the second phase of the competition (Self-Assessment stage), 10 applications were received and evaluated by a panel of three experts:', 'خلال المرحلة الثانية من المسابقة (مرحلة التقييم الذاتي)، وردت 10 طلبات قيّمتها لجنة من ثلاثة خبراء:'],
            'experts' => [
                $marwaSoudi,
                $ramiZewail,
                [
                    'name'  => ['Dr. Mohamed Zahran', 'د. محمد زهران'],
                    'role'  => ['Professor of Computer Science at New York University', 'أستاذ علوم الحاسب بجامعة نيويورك'],
                    'photo' => null,
                ],
            ],
            'testimonials' => [],
            'photos' => [
                ['src' => 'first-edition/judges.jpg', 'alt' => ['The judges during the final pitches', 'لجنة التحكيم خلال العروض النهائية']],
                ['src' => 'first-edition/experts-and-judges.jpg', 'alt' => ['The experts and judges of RAI Cup 1.0', 'خبراء النسخة الأولى ولجنة تحكيمها']],
                ['src' => 'first-edition/first-place-rology.jpg', 'alt' => ['Rology receives the first-place award', 'فريق Rology يتسلّم جائزة المركز الأول']],
                ['src' => 'first-edition/second-place-zaher-ai.jpg', 'alt' => ['Zaher AI receives the second-place award', 'فريق Zaher AI يتسلّم جائزة المركز الثاني']],
                ['src' => 'first-edition/third-place.jpg', 'alt' => ['A finalist team receives its award', 'فريق متأهل يتسلّم جائزته']],
                $pics['ed1-workshop'],
            ],
            'more' => ['route' => 'news.rai-cup', 'text' => ['Read the awards ceremony announcement', 'اقرأ إعلان حفل توزيع الجوائز']],
        ],
        [
            'id'      => 'rai-cup-2',
            'title'   => ['RAI Cup 2.0', 'كأس الذكاء الاصطناعي المسؤول 2.0'],
            'period'  => ['Second edition · 2026 · Under the auspices of the Ministry of Communications and Information Technology (MCIT)', 'النسخة الثانية · 2026 · تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات'],
            'overview' => [
                [
                    'The second edition of the RAI Cup was launched in September 2026. Building on the success of the inaugural edition, RAI Cup 2.0 attracted over 200 applications, from SMEs operating in over 20 sectors, from 11 MENA countries. Participants were engaged in a journey of learning and building AI responsibly.',
                    'انطلقت النسخة الثانية من كأس الذكاء الاصطناعي المسؤول في سبتمبر 2026. وبناءً على نجاح النسخة الأولى، استقطبت النسخة الثانية أكثر من 200 طلب من شركات صغيرة ومتوسطة تعمل في أكثر من 20 قطاعًا، من 11 دولة في منطقة الشرق الأوسط وشمال أفريقيا. وخاض المشاركون رحلة من التعلّم وبناء الذكاء الاصطناعي بمسؤولية.',
                ],
                [
                    'The RAI Cup 2.0 journey was concluded in the Responsible AI Cup 2.0 Awards Ceremony, alongside the launch of the Responsible AI Toolkit, on 24 November 2026.',
                    'واختُتمت رحلة النسخة الثانية بحفل توزيع جوائز كأس الذكاء الاصطناعي المسؤول 2.0، الذي شهد أيضًا إطلاق حقيبة أدوات الذكاء الاصطناعي المسؤول، في 24 نوفمبر 2026.',
                ],
                // Carries links, so it is printed as HTML.
                ['html' => [
                    'The RAI Cup 2.0 was held under the auspices of <a href="https://mcit.gov.eg/en/Media_Center/Latest_News/News/116378" target="_blank" rel="noopener">Egypt’s Ministry of Communications and Information Technology (MCIT)</a>, in partnership with <a href="https://acgconsulting.ai/" target="_blank" rel="noopener">Abdin’s Consultancy Group</a> and <a href="https://euromedai.org/en/" target="_blank" rel="noopener">EuroMed AI</a>.',
                    'وأُقيمت النسخة الثانية تحت رعاية <a href="https://mcit.gov.eg/en/Media_Center/Latest_News/News/116378" target="_blank" rel="noopener">وزارة الاتصالات وتكنولوجيا المعلومات المصرية</a>، وبالشراكة مع <a href="https://acgconsulting.ai/" target="_blank" rel="noopener">مجموعة عابدين الاستشارية</a> و<a href="https://euromedai.org/en/" target="_blank" rel="noopener">EuroMed AI</a>.',
                ]],
            ],
            'photo' => null, // the group photo is under the intro
            'video' => [
                'link'    => 'https://www.youtube.com/watch?v=ne0ht3Tz_9s',
                'title'   => ['The Responsible AI Cup 2.0 has come to a successful close!', 'اختُتمت النسخة الثانية من كأس الذكاء الاصطناعي المسؤول بنجاح!'],
                // The first paragraph of its YouTube caption.
                'caption' => ['On November 24, 2026, the Access to Knowledge for Development Center (A2K4D), at the Onsi Sawiris School of Business, The American University in Cairo, hosted the Responsible AI Cup 2.0 Awards Ceremony, alongside the launch of the Responsible AI Toolkit.', 'في 24 نوفمبر 2026، استضاف مركز إتاحة المعرفة من أجل التنمية (A2K4D) بكلية أنسي ساويرس لإدارة الأعمال بالجامعة الأمريكية بالقاهرة حفل توزيع جوائز كأس الذكاء الاصطناعي المسؤول 2.0، إلى جانب إطلاق حقيبة أدوات الذكاء الاصطناعي المسؤول.'],
            ],
            'figures' => [
                ['200+', ['applications received', 'طلب مشاركة']],
                ['11', ['MENA countries reached', 'دولة في المنطقة']],
                ['20+', ['sectors represented', 'قطاعًا']],
                ['40+', ['trained in workshops', 'متدربًا في ورش العمل']],
                ['25%', ['female participation', 'نسبة مشاركة النساء']],
            ],
            'finalists_intro' => ['The finalists of the second edition of the Responsible AI Cup were:', 'الشركات المتأهلة للمرحلة النهائية في النسخة الثانية من كأس الذكاء الاصطناعي المسؤول:'],
            'finalists' => [
                ['name' => 'Cluster', 'initial' => 'C', 'place' => ['First place', 'المركز الأول'], 'sector' => ['HealthTech', 'التكنولوجيا الصحية'], 'country' => ['Egypt', 'مصر'], 'desc' => null, 'logo' => 'cluster.png'],
                ['name' => 'DJO', 'initial' => 'D', 'place' => ['Second place', 'المركز الثاني'], 'sector' => ['Media', 'الإعلام'], 'country' => ['Tunisia', 'تونس'], 'desc' => null, 'logo' => 'djo.png'],
                ['name' => 'AI SCADA', 'initial' => 'A', 'place' => ['Third place', 'المركز الثالث'], 'sector' => ['Manufacturing', 'التصنيع'], 'country' => ['Egypt', 'مصر'], 'desc' => null, 'logo' => 'ai-scada.png'],
                ['name' => 'WEPATU', 'initial' => 'W', 'place' => ['Fourth place', 'المركز الرابع'], 'sector' => ['Tourism', 'السياحة'], 'country' => ['Egypt', 'مصر'], 'desc' => null, 'logo' => 'wepatu.png'],
                ['name' => 'PlantPal', 'initial' => 'P', 'place' => ['Fifth place', 'المركز الخامس'], 'sector' => ['Agritech', 'التكنولوجيا الزراعية'], 'country' => ['Lebanon', 'لبنان'], 'desc' => null, 'logo' => 'plantpal.png'],
                ['name' => 'O2 Media', 'initial' => 'O', 'place' => ['Sixth place', 'المركز السادس'], 'sector' => ['Media', 'الإعلام'], 'country' => ['Egypt', 'مصر'], 'desc' => null, 'logo' => 'o2-media.png'],
            ],
            'prizes' => [
                ['USD 4,000', ['First place', 'المركز الأول']],
                ['USD 3,000', ['Second place', 'المركز الثاني']],
                ['USD 2,000', ['Third place', 'المركز الثالث']],
            ],
            'prizes_note' => ['The fourth and fifth places receive honorary awards.', 'ويحصل صاحبا المركزين الرابع والخامس على جوائز تقديرية.'],
            // In place order. Cluster and DJO are on the Observatory's YouTube
            // channel; the others are Drive files until they are posted there.
            'interviews' => [
                ['link' => 'https://www.youtube.com/watch?v=x7CpwSX2rkQ', 'title' => ['Interview with Cluster', 'مقابلة مع Cluster']],
                ['link' => 'https://www.youtube.com/watch?v=VSYoZpeVWec', 'title' => ['Interview with DJO', 'مقابلة مع DJO']],
                ['link' => 'https://drive.google.com/file/d/1dQ7tHRWj-O4Vp_ffY-6OTwi61TLNFHLg/view', 'title' => ['Interview with AI SCADA', 'مقابلة مع AI SCADA']],
                ['link' => 'https://drive.google.com/file/d/1l-4K1vzbF0Eiw7EswCVTLO6b91-m-RYn/view', 'title' => ['Interview with WEPATU', 'مقابلة مع WEPATU']],
                ['link' => 'https://drive.google.com/file/d/15opnatjeA7SSxDoAeS5dc7rxT3mKcpn5/view', 'title' => ['Interview with O2 Media', 'مقابلة مع O2 Media']],
            ],
            'partners' => [
                ['name' => $mcit, 'role' => ['The RAI Cup 2.0 was held under its auspices', 'أُقيمت النسخة الثانية تحت رعايتها'], 'logo' => 'img/partners/image88.png', 'mono' => 'MCIT'],
                ['name' => ['Abdin’s Consultancy Group (ACG)', 'مجموعة عابدين الاستشارية (ACG)'], 'role' => ['Strategic Partner. It supported RAI Workshop 2, a two-day series led by Mr. Marwan Abdin.', 'شريك استراتيجي، دعم ورشة العمل الثانية، وهي سلسلة من يومين قدّمها السيد مروان عابدين.'], 'logo' => 'img/rai-cup/partners/acg.jpg', 'mono' => 'ACG'],
                ['name' => ['EuroMed AI', 'EuroMed AI'], 'role' => ['Ecosystem Partner', 'شريك المنظومة'], 'logo' => 'img/rai-cup/partners/euromed-ai.png', 'mono' => 'EMAI'],
            ],
            'judges_intro' => ['The finalists were evaluated by a panel consisting of four members:', 'قيّمت الشركات المتأهلة لجنة تحكيم من أربعة أعضاء:'],
            'judges' => [
                [
                    'name'  => ['Ms. Nevine Tewfik', 'أ. نيفين توفيق'],
                    'role'  => ['Senior Policy & AI Expert at the Ministry of Communications and Information Technology', 'خبيرة أولى في السياسات والذكاء الاصطناعي بوزارة الاتصالات وتكنولوجيا المعلومات'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Ahmed Khaled', 'د. أحمد خالد'],
                    'role'  => ['Principal at Keheilan', 'Principal في Keheilan'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Karim Hamza', 'د. كريم حمزة'],
                    'role'  => ['AI Governance Expert, Chairman of National Systems LLC, and Adjunct Professor at AUC', 'خبير حوكمة الذكاء الاصطناعي، ورئيس مجلس إدارة شركة National Systems، وأستاذ غير متفرغ بالجامعة الأمريكية بالقاهرة'],
                    'photo' => null,
                ],
                [
                    'name'  => ['Dr. Nagla Rizk', 'د. نجلاء رزق'],
                    'role'  => ['Non-voting judge. Professor of Economics and Founding Director of the Access to Knowledge for Development Center (A2K4D) and the MENA Observatory on Responsible AI, at the Onsi Sawiris School of Business, The American University in Cairo', 'عضوة في لجنة التحكيم دون حق التصويت. أستاذة الاقتصاد والمديرة المؤسِّسة لمركز إتاحة المعرفة من أجل التنمية (A2K4D) ومرصد الشرق الأوسط وشمال أفريقيا للذكاء الاصطناعي المسؤول، بكلية أنسي ساويرس لإدارة الأعمال، الجامعة الأمريكية بالقاهرة'],
                    'photo' => null,
                ],
            ],
            'experts_intro' => ['During the second phase of the competition (Self-Assessment stage), 22 applications were received and evaluated by a panel of three experts:', 'خلال المرحلة الثانية من المسابقة (مرحلة التقييم الذاتي)، وردت 22 طلبًا قيّمتها لجنة من ثلاثة خبراء:'],
            'experts' => [
                $marwaSoudi,
                $ramiZewail,
                [
                    'name'  => ['Dr. Maha Bali', 'د. مها بالي'],
                    'role'  => ['Professor of Practice at the Center for Learning and Teaching at The American University in Cairo', 'أستاذة ممارسة بمركز التعلّم والتدريس في الجامعة الأمريكية بالقاهرة'],
                    'photo' => null,
                ],
            ],
            'testimonials' => [
                [
                    'name'  => ['Amna Al Sinani', 'آمنة السناني'],
                    'role'  => ['Founder & CEO of Future Data SPC', 'المؤسِّسة والرئيسة التنفيذية لشركة Future Data SPC'],
                    'quote' => [
                        ['Thank you for the whole Responsible AI Cup 2.0 journey. It was a valuable experience for Future Data. Dr. Marwa’s workshop and the self-assessment framework gave us practical tools and a clearer lens on what responsible, trustworthy AI really means in practice, as a design principle. That thinking already shapes how we approach our own AI work.', 'شكرًا لكم على رحلة كأس الذكاء الاصطناعي المسؤول 2.0 بأكملها، فقد كانت تجربة قيّمة لشركة Future Data. منحتنا ورشة عمل د. مروة وإطار التقييم الذاتي أدوات عملية ورؤية أوضح لمعنى الذكاء الاصطناعي المسؤول والجدير بالثقة في الممارسة الفعلية، بوصفه مبدأً من مبادئ التصميم. وهذا التفكير يوجّه بالفعل طريقة تعاملنا مع أعمالنا في مجال الذكاء الاصطناعي.'],
                    ],
                ],
                [
                    'name'  => ['Waleed El Naggar', 'وليد النجار'],
                    'role'  => ['Founder of OpsHub and CTO at O2 Media', 'مؤسس OpsHub والرئيس التقني لشركة O2 Media'],
                    'quote' => [
                        ['Thank you to Dr. Nagla and the whole A2K4D team. I want to be specific about what the Cup gave us, because it changed our system and not only our slides. The self-assessment made us check each of the nine principles against what OpsHub really does, and show evidence for it. That exercise turned ‘responsible AI’ from a sentence we agreed with into things we could test. Because of it:', 'شكرًا للدكتورة نجلاء ولفريق مركز A2K4D بأكمله. أودّ أن أكون محددًا بشأن ما قدّمته لنا المسابقة، لأنها غيّرت نظامنا نفسه لا عروضنا التقديمية فحسب. فقد دفعنا التقييم الذاتي إلى مراجعة كل مبدأ من المبادئ التسعة في ضوء ما يفعله OpsHub فعلًا، وتقديم الأدلة على ذلك. وحوّل هذا التمرين “الذكاء الاصطناعي المسؤول” من عبارة نتفق معها إلى أمور يمكننا اختبارها. وبفضل ذلك:'],
                        ['list' => [
                            ['Human review now covers every AI output. Nothing the AI drafts is used until a named person approves it.', 'أصبحت المراجعة البشرية تشمل كل مخرجات الذكاء الاصطناعي، فلا يُستخدم أي شيء يصوغه قبل أن يوافق عليه شخص محدد بالاسم.'],
                            ['The AI runs only when a person asks for it, never on a schedule, and every call is logged.', 'لا يعمل الذكاء الاصطناعي إلا عندما يطلبه شخص، ولا يعمل وفق جدول زمني أبدًا، ويُسجَّل كل استدعاء له.'],
                            ['Our colleagues see a clear notice of what the AI reads before they use it.', 'يرى زملاؤنا إشعارًا واضحًا بما يطّلع عليه الذكاء الاصطناعي قبل أن يستخدموه.'],
                            ['We tested that the assistant gives the same facts in English, formal Arabic and Egyptian Arabic, and repeated the test after we changed the model. Human review was already our starting point; the Cup made us take it much further.', 'اختبرنا أن المساعد يقدّم المعلومات نفسها بالإنجليزية والعربية الفصحى والعامية المصرية، وأعدنا الاختبار بعد تغيير النموذج. كانت المراجعة البشرية نقطة انطلاقنا بالفعل، لكن المسابقة دفعتنا إلى المضي بها أبعد بكثير.'],
                        ]],
                        ['The process also showed us gaps we had not seen, and we closed several of them during the assessment itself. It gave our leadership and our team a shared language for responsible AI that we’ll keep using long after this round.', 'كما كشفت لنا العملية عن ثغرات لم نكن نراها، وسددنا عددًا منها خلال التقييم نفسه. ومنحت قيادتنا وفريقنا لغة مشتركة للذكاء الاصطناعي المسؤول سنواصل استخدامها لوقت طويل بعد هذه الجولة.'],
                        ['Thank you again for building this opportunity for SMEs in the region, and for your patience and support along the way.', 'شكرًا لكم مجددًا على إتاحة هذه الفرصة للشركات الصغيرة والمتوسطة في المنطقة، وعلى صبركم ودعمكم طوال الرحلة.'],
                    ],
                ],
                [
                    'name'  => ['RAI Cup 2.0 participant', 'مشارك في كأس الذكاء الاصطناعي المسؤول 2.0'],
                    'role'  => null,
                    'quote' => [
                        ['Thank you for organizing the Responsible AI Cup 2.0. The journey was genuinely valuable for us at Reglint.', 'شكرًا لكم على تنظيم كأس الذكاء الاصطناعي المسؤول 2.0، فقد كانت الرحلة قيّمة حقًا لنا في Reglint.'],
                    ],
                ],
                [
                    'name'  => ['RAI Cup 2.0 participant', 'مشارك في كأس الذكاء الاصطناعي المسؤول 2.0'],
                    'role'  => null,
                    'quote' => [
                        ['Participating in the competition has been a valuable and enriching experience for us. We truly appreciate the opportunity to have presented NILE MESH and to have engaged with the Responsible AI community throughout this journey.', 'كانت المشاركة في المسابقة تجربة قيّمة وثرية لنا. ونقدّر حقًا الفرصة التي أُتيحت لنا لتقديم NILE MESH والتفاعل مع مجتمع الذكاء الاصطناعي المسؤول طوال هذه الرحلة.'],
                    ],
                ],
                [
                    'name'  => ['Maryam Zein Al-Deen', 'مريم زين الدين'],
                    'role'  => ['Founder of PlantPal', 'مؤسِّسة PlantPal'],
                    'quote' => [
                        ['The RAI Cup experience has been genuinely valuable to us, especially the Responsible AI session we attended. It gave us practical insights that encouraged us to rethink and strengthen several aspects of Leafy, particularly around privacy, transparency, accountability, and human oversight.', 'كانت تجربة كأس الذكاء الاصطناعي المسؤول قيّمة لنا حقًا، ولا سيما جلسة الذكاء الاصطناعي المسؤول التي حضرناها. فقد منحتنا رؤى عملية شجّعتنا على إعادة النظر في جوانب عدة من Leafy وتعزيزها، خاصة ما يتعلق بالخصوصية والشفافية والمساءلة والإشراف البشري.'],
                        ['Comparing our initial self-assessment with our final submission, we were genuinely excited to see how much our ratings had improved. Beyond the scores themselves, what matters most to us is the progress behind them. Our team worked incredibly hard to advance Leafy, apply what we learned, and strengthen PlantPal as a responsible and scalable agri-tech startup. This experience has helped us identify both how far we’ve come and where we can continue improving.', 'وعند مقارنة تقييمنا الذاتي الأولي بما قدّمناه في النهاية، سعدنا كثيرًا برؤية مدى تحسّن تقييماتنا. وأبعد من الدرجات نفسها، فإن ما يهمنا أكثر هو التقدّم الذي يقف وراءها. فقد عمل فريقنا بجهد كبير لتطوير Leafy وتطبيق ما تعلّمناه وتعزيز PlantPal بوصفها شركة ناشئة مسؤولة وقابلة للتوسع في مجال التكنولوجيا الزراعية. وساعدتنا هذه التجربة على إدراك المسافة التي قطعناها والمجالات التي يمكننا مواصلة تحسينها.'],
                    ],
                ],
                [
                    'name'  => ['Fares Mallouli', 'فارس الملولي'],
                    'role'  => ['Co-founder of DJO', 'الشريك المؤسس لشركة DJO'],
                    'quote' => [
                        ['I would like to sincerely thank you all for the warm welcome and the excellent organisation throughout the RAI Cup 2.0, from the travel arrangements and accommodation to the workshops and the Awards Ceremony.', 'أودّ أن أشكركم جميعًا بصدق على حفاوة الاستقبال والتنظيم الممتاز طوال كأس الذكاء الاصطناعي المسؤول 2.0، بدءًا من ترتيبات السفر والإقامة وصولًا إلى ورش العمل وحفل توزيع الجوائز.'],
                        ['Everything was carefully planned, and your kindness and support made me feel welcome from the moment I arrived in Cairo. It was a valuable and memorable experience for me and for DJO.', 'كان كل شيء مخططًا بعناية، وجعلني لطفكم ودعمكم أشعر بالترحيب منذ لحظة وصولي إلى القاهرة. لقد كانت تجربة قيّمة لا تُنسى لي ولشركة DJO.'],
                    ],
                ],
                [
                    'name'  => ['Mohamed Zakaria', 'محمد زكريا'],
                    'role'  => ['CEO of WEPATU', 'الرئيس التنفيذي لشركة WEPATU'],
                    'quote' => [
                        ['Thank you all for this amazing experience! We are so happy to be part of this journey and look forward to many more opportunities together.', 'شكرًا لكم جميعًا على هذه التجربة الرائعة! نحن سعداء جدًا بأن نكون جزءًا من هذه الرحلة، ونتطلع إلى مزيد من الفرص معًا.'],
                    ],
                ],
                [
                    'name'  => ['Moustafa El Awamy', 'مصطفى العوامي'],
                    'role'  => ['Co-Founder & CEO of Cluster', 'الشريك المؤسس والرئيس التنفيذي لشركة Cluster'],
                    'quote' => [
                        ['Thank you to the A2K4D team. We learned a great deal in a short time, and the program was run with real care and professionalism from start to finish.', 'شكرًا لفريق مركز A2K4D. لقد تعلّمنا الكثير في وقت قصير، وأُدير البرنامج بعناية واحترافية حقيقيتين من البداية حتى النهاية.'],
                    ],
                ],
            ],
            // The ceremony, then the two workshops.
            'photos' => [
                ['src' => 'second-edition/ceremony-attendees-2.jpg', 'alt' => ['A finalist team with its award, the judges and the A2K4D team', 'فريق متأهل مع جائزته ولجنة التحكيم وفريق مركز A2K4D']],
                ['src' => 'second-edition/workshop-1-a.jpg', 'alt' => ['A session of the first RAI Cup 2.0 workshop', 'جلسة من ورشة العمل الأولى للنسخة الثانية']],
                ['src' => 'second-edition/workshop-1-b.jpg', 'alt' => ['Workshop participants at AUC Tahrir Campus', 'المشاركون في ورشة العمل بحرم الجامعة الأمريكية بالتحرير']],
                $pics['ed2-workshop1'],
                ['src' => 'second-edition/workshop-2-online.jpg', 'alt' => ['An online session of the second workshop, led by Marwan Abdin', 'جلسة عبر الإنترنت من ورشة العمل الثانية، قدّمها مروان عابدين']],
                $pics['ed2-workshop2'],
            ],
            'more' => null,
        ],
    ];

    // "About the RAI Cup" and "Objectives", from the team's page copy.
    $dimensions = [
        ['Human Agency & Oversight', 'الفاعلية البشرية والإشراف البشري'],
        ['Transparency & Explainability', 'الشفافية وقابلية التفسير'],
        ['Fairness & Inclusion', 'العدالة والشمول'],
        ['Privacy & Data Governance', 'الخصوصية وحوكمة البيانات'],
        ['Environmental Impact', 'الأثر البيئي'],
        ['Accountability Mechanisms', 'آليات المساءلة'],
        ['Traceability', 'قابلية التتبع'],
        ['Innovation & Scalability', 'الابتكار وقابلية التوسع'],
        ['Knowledge Sharing', 'تبادل المعرفة'],
    ];

    // [[the bold opening], [the rest of the sentence]]
    $objectives = [
        [['Incentivize SMEs', 'تحفيز الشركات الصغيرة والمتوسطة'], ['in MENA to implement Responsible AI principles.', 'في منطقة الشرق الأوسط وشمال أفريقيا على تطبيق مبادئ الذكاء الاصطناعي المسؤول.']],
        [['Raise awareness', 'رفع الوعي'], ['on ethical, legal, and social implications of AI technologies.', 'بالآثار الأخلاقية والقانونية والاجتماعية لتقنيات الذكاء الاصطناعي.']],
        [['Foster partnerships', 'تعزيز الشراكات'], ['between academia, private sector, civil society, and regulators.', 'بين الأوساط الأكاديمية والقطاع الخاص والمجتمع المدني والجهات التنظيمية.']],
        [['Identify and promote', 'تحديد وتعزيز'], ['exemplary responsible AI practices.', 'الممارسات النموذجية في مجال الذكاء الاصطناعي المسؤول.']],
        [['Build capacity', 'بناء القدرات'], ['by engaging startups in training, mentorship, and co-creation of RAI tools.', 'من خلال إشراك الشركات الناشئة في التدريب والإرشاد والمشاركة في تطوير أدوات الذكاء الاصطناعي المسؤول.']],
    ];

    // The three phases every edition runs: [[name], [what happens]].
    $phases = [
        [['Expression of Interest (EOI) and evaluation of eligibility', 'إبداء الاهتمام وتقييم الأهلية'], ['SMEs and startups across the MENA region fill in the EOI, explaining their business, how they develop their technology and if they embed responsible AI principles in their products, from development to deployment.', 'تملأ الشركات الصغيرة والمتوسطة والشركات الناشئة في منطقة الشرق الأوسط وشمال أفريقيا استمارة إبداء الاهتمام، وتشرح فيها طبيعة أعمالها وطريقة تطويرها للتكنولوجيا، وما إذا كانت تدمج مبادئ الذكاء الاصطناعي المسؤول في منتجاتها، من التطوير إلى التشغيل.']],
        [['Self-assessment form', 'استمارة التقييم الذاتي'], ['Companies complete the self-assessment form which tackles nine responsible AI dimensions.', 'تستكمل الشركات استمارة التقييم الذاتي التي تتناول تسعة أبعاد للذكاء الاصطناعي المسؤول.']],
        [['Final pitches and awards', 'العروض النهائية والجوائز'], ['After the evaluations in phase 2, top SMEs are invited to pitch their responsible AI tools to a panel of expert judges.', 'بعد تقييمات المرحلة الثانية، تُدعى الشركات الأعلى تقييمًا إلى تقديم أدواتها في مجال الذكاء الاصطناعي المسؤول أمام لجنة من الخبراء.']],
    ];

    // The capacity building track: each workshop, what it gave the teams, its photos.
    $workshops = [
        [
            'title'  => ['RAI Workshop 1', 'ورشة العمل الأولى'],
            'text'   => ['Participating teams received focused and technical training on responsible AI themes and dimensions to help them understand RAI better and apply RAI principles to their businesses.', 'تلقّت الفرق المشاركة تدريبًا تقنيًا مركّزًا على موضوعات الذكاء الاصطناعي المسؤول وأبعاده، لمساعدتها على فهمه بصورة أفضل وتطبيق مبادئه في أعمالها.'],
            'photos' => [$pics['ed1-workshop'], $pics['ed2-workshop1']],
        ],
        [
            'title'  => ['RAI Workshop 2', 'ورشة العمل الثانية'],
            'text'   => ['Launched in the RAI Cup 2.0, a new capacity building component was incorporated with the aim of preparing participants for the final pitches and bridging the gap between the entrepreneurial and the responsible AI mindsets.', 'أُضيف في النسخة الثانية مكوّن جديد لبناء القدرات يهدف إلى إعداد المشاركين للعروض النهائية، وسدّ الفجوة بين عقلية ريادة الأعمال وعقلية الذكاء الاصطناعي المسؤول.'],
            'photos' => [$pics['ed2-workshop2']],
        ],
    ];

    $t = fn (?array $pair) => $pair ? tr($pair[0], $pair[1]) : '';

    // The carousels (Swiper): what each kind calls its slides, for the buttons
    // and for Swiper's screen-reader messages (%s is the slide's number); the
    // attributes that hand these to the script; and the row under a carousel
    // that Swiper's navigation and pagination drive. The buttons carry their
    // labels before the script runs.
    $carouselLabels = [
        'photo' => [
            'prev'  => tr('Previous photo', 'الصورة السابقة'),
            'next'  => tr('Next photo', 'الصورة التالية'),
            'goto'  => tr('Go to photo %s', 'الانتقال إلى الصورة %s'),
            'first' => tr('This is the first photo', 'هذه هي الصورة الأولى'),
            'last'  => tr('This is the last photo', 'هذه هي الصورة الأخيرة'),
        ],
    ];
    // The testimonial bar's buttons (it is not a Swiper carousel)
    $tickerLabels = [
        'prev'  => tr('Previous testimonial', 'الشهادة السابقة'),
        'next'  => tr('Next testimonial', 'الشهادة التالية'),
        'pause' => tr('Pause the testimonials', 'إيقاف حركة الشهادات'),
        'play'  => tr('Play the testimonials', 'تشغيل حركة الشهادات'),
    ];
    $carouselData = fn (array $labels) => new \Illuminate\Support\HtmlString(collect($labels)
        ->map(fn ($text, $key) => 'data-' . $key . '="' . e($text) . '"')->implode(' '));
    $chevron = fn (string $points) => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="' . $points . '"/></svg>';
    $carouselControls = fn (array $labels) => new \Illuminate\Support\HtmlString(
        '<div class="rc-carousel__controls">'
        . '<button type="button" class="rc-carousel__btn rc-carousel__btn--prev" aria-label="' . e($labels['prev']) . '">' . $chevron('15 18 9 12 15 6') . '</button>'
        . '<div class="rc-carousel__dots"></div>'
        . '<button type="button" class="rc-carousel__btn rc-carousel__btn--next" aria-label="' . e($labels['next']) . '">' . $chevron('9 18 15 12 9 6') . '</button>'
        . '</div>'
    );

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
    // there (Drive videos have no automatic one) shows here too. A Drive video
    // with no Aswat record shows the frame `aswat:extract-thumbs --drive=<id>`
    // saved for it, if there is one.
    $clipLinks = collect($editions)->flatMap(fn ($e) => array_column(array_merge($e['video'] ? [$e['video']] : [], $e['interviews']), 'link'));
    $aswat = \App\Models\Aswat::whereIn('link', $clipLinks->all())->get()->keyBy('link');
    $driveFrame = function (string $link) {
        if (!preg_match('~drive\.google\.com/file/(?:u/\d+/)?d/([A-Za-z0-9_-]+)~', $link, $m)) {
            return null;
        }
        $frame = 'aswat_thumbs/' . $m[1] . '.jpg';
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($frame) ? $frame : null;
    };
    $video = fn (string $link) => $aswat->get($link)
        ?? (new \App\Models\Aswat)->forceFill(['link' => $link, 'thumbnail_image' => $driveFrame($link)]);

    // "In the news": the RAI Cup news items, the first edition's ceremony
    // announcement (a page of its own, not a News row), and MCIT's two pages
    // on the Cup, which are not News rows either.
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
    ])->push([
        'href'     => 'https://mcit.gov.eg/en/Media_Center/Latest_News/News/121675',
        'external' => true,
        'title'    => tr('Responsible AI Cup 2.0 Concludes under Auspices of MCIT', 'اختتام كأس الذكاء الاصطناعي المسؤول 2.0 تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات'),
        'desc'     => tr('The second edition of the Responsible AI (RAI) Cup concluded with its final pitches and awards ceremony on 24 November, held under the auspices of MCIT.', 'اختُتمت النسخة الثانية من كأس الذكاء الاصطناعي المسؤول بالعروض النهائية وحفل توزيع الجوائز في 24 نوفمبر، تحت رعاية وزارة الاتصالات وتكنولوجيا المعلومات.'),
        'date'     => '2026-11-26',
        'source'   => 'mcit.gov.eg',
    ])->push([
        'href'     => 'https://mcit.gov.eg/en/Events/Event_Details/39690',
        'external' => true,
        'title'    => tr('Responsible AI Cup Awards Ceremony', 'حفل توزيع جوائز كأس الذكاء الاصطناعي المسؤول'),
        'desc'     => tr('MCIT’s listing of the inaugural RAI Cup Awards Ceremony, held under its patronage on 18 January 2026.', 'إعلان وزارة الاتصالات وتكنولوجيا المعلومات عن حفل توزيع جوائز النسخة الأولى من كأس الذكاء الاصطناعي المسؤول، الذي أُقيم تحت رعايتها في 18 يناير 2026.'),
        'date'     => '2026-01-18',
        'source'   => 'mcit.gov.eg',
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

    {{-- ── The talk that opens the page ── --}}
    <section class="rc-sec rc-opening" id="opening" aria-labelledby="opening-title">
        <div class="rc-sec__head">
            <div>
                <h2 class="rc-sec__title" id="opening-title">{{ $t($opening['title']) }}</h2>
                <p class="rc-sec__sub">{{ $t($opening['caption']) }}</p>
            </div>
        </div>
        {{-- The title is above the link, so it names the link from there. --}}
        <a href="{{ $opening['link'] }}" class="rc-video js-media-open" target="_blank" rel="noopener" aria-labelledby="opening-title"
           data-embed="{{ $video($opening['link'])->embed_url }}" data-title="{{ $t($opening['title']) }}">
            <span class="rc-video__thumb">
                <img src="{{ asset('img/rai-cup/thumbs/' . $opening['poster']) }}"
                     srcset="{{ asset('img/rai-cup/thumbs/' . $opening['poster']) }} 640w, {{ asset('img/rai-cup/' . $opening['poster']) }} 1600w"
                     sizes="(max-width: 860px) 92vw, 820px" alt="">
                <span class="rc-video__play" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" focusable="false"><polygon points="7 4 20 12 7 20 7 4"/></svg>
                </span>
            </span>
        </a>
    </section>

    {{-- ── Intro ── --}}
    <section class="rc-intro">
        {{-- "About the RAI Cup", in the team's words. --}}
        <p class="rc-intro__p">{!! tr(
            'The <strong>Responsible AI Cup</strong> is the MENA region’s first incentive-based competition tailored specifically to SMEs that build or use AI systems. The initiative aligns with global standards and encourages SMEs across the MENA region to integrate responsible AI principles into their products, services, and operations.',
            '<strong>كأس الذكاء الاصطناعي المسؤول</strong> هي أول مسابقة قائمة على الحوافز في منطقة الشرق الأوسط وشمال أفريقيا، صُمّمت خصيصًا للشركات الصغيرة والمتوسطة التي تطوّر أنظمة الذكاء الاصطناعي أو تستخدمها. وتتماشى المبادرة مع المعايير العالمية، وتشجّع الشركات الصغيرة والمتوسطة في أنحاء المنطقة على دمج مبادئ الذكاء الاصطناعي المسؤول في منتجاتها وخدماتها وعملياتها.'
        ) !!}</p>
        <p class="rc-intro__p">{{ tr(
            'The RAI Cup aims to foster a generation of SMEs that are not only innovative but also responsible and ethical in their AI practices, developing products that are more compliant and aligned with societal values.',
            'وتهدف كأس الذكاء الاصطناعي المسؤول إلى إعداد جيل من الشركات الصغيرة والمتوسطة لا يكتفي بالابتكار، بل يلتزم أيضًا بالمسؤولية والأخلاقيات في ممارساته المتعلقة بالذكاء الاصطناعي، فيطوّر منتجات أكثر امتثالًا وانسجامًا مع القيم المجتمعية.'
        ) }}</p>
        <p class="rc-intro__p"><strong>{{ tr(
            'The competition bases its evaluation on 9 Responsible AI dimensions:',
            'تستند المسابقة في تقييمها إلى 9 أبعاد للذكاء الاصطناعي المسؤول:'
        ) }}</strong></p>
        {{-- Text in spans, as in .rc-phases: the layout's fade-in picks up
             span but not ol or li. --}}
        <ol class="rc-list">
            @foreach($dimensions as $dimension)
                <li><span>{{ $t($dimension) }}</span></li>
            @endforeach
        </ol>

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

    {{-- ── The photo after it ── --}}
    <a href="{{ asset('img/rai-cup/' . $introPhoto['src']) }}" class="rc-photo rc-photo--intro js-media-open"
       data-image="{{ asset('img/rai-cup/' . $introPhoto['src']) }}" data-title="{{ $t($introPhoto['alt']) }}">
        <img src="{{ asset('img/rai-cup/thumbs/' . $introPhoto['src']) }}"
             srcset="{{ asset('img/rai-cup/thumbs/' . $introPhoto['src']) }} 640w, {{ asset('img/rai-cup/' . $introPhoto['src']) }} 1600w"
             sizes="(max-width: 860px) 92vw, 820px" alt="{{ $t($introPhoto['alt']) }}" loading="lazy">
    </a>

    {{-- Sections are numbered in reading order. --}}
    @php $sec = 0; @endphp

    {{-- ── Objectives, and the three phases of the competition ── --}}
    <section class="rc-sec" id="objectives" aria-labelledby="objectives-title">
        <div class="rc-sec__head">
            <span class="rc-sec__num" aria-hidden="true">{{ ++$sec }}</span>
            <div>
                <h2 class="rc-sec__title" id="objectives-title">{{ tr('Objectives', 'الأهداف') }}</h2>
                <p class="rc-sec__sub">{{ tr('The RAI Cup aims at achieving the following objectives:', 'تسعى كأس الذكاء الاصطناعي المسؤول إلى تحقيق الأهداف التالية:') }}</p>
            </div>
        </div>

        <ul class="rc-list">
            @foreach($objectives as [$lead, $rest])
                <li><strong>{{ $t($lead) }}</strong> {{ $t($rest) }}</li>
            @endforeach
        </ul>

        <p class="rc-sec__lead rc-sec__lead--tight">{{ tr('The competition consists of 3 main phases:', 'تتكوّن المسابقة من 3 مراحل رئيسية:') }}</p>
        <ol class="rc-phases">
            @foreach($phases as [$name, $what])
                <li class="rc-phase">
                    <span class="rc-phase__step">{{ tr('Phase', 'المرحلة') }} {{ $loop->iteration }}</span>
                    <span class="rc-phase__name">{{ $t($name) }}</span>
                    <span class="rc-phase__desc">{{ $t($what) }}</span>
                </li>
            @endforeach
        </ol>
    </section>

    <hr class="rc-divider">

    {{-- ── Capacity building track ── --}}
    <section class="rc-sec" id="capacity-building" aria-labelledby="capacity-building-title">
        <div class="rc-sec__head">
            <span class="rc-sec__num" aria-hidden="true">{{ ++$sec }}</span>
            <div>
                <h2 class="rc-sec__title" id="capacity-building-title">{{ tr('RAI Cup Capacity Building Track', 'مسار بناء القدرات في كأس الذكاء الاصطناعي المسؤول') }}</h2>
                <p class="rc-sec__sub">{{ tr('Workshops and training for the participating teams.', 'ورش عمل وتدريب للفرق المشاركة.') }}</p>
            </div>
        </div>

        @php $letter = 'a'; @endphp
        @foreach($workshops as $workshop)
            <div class="rc-subsec">
                <h3 class="rc-subsec__heading"><span class="rc-subsec__letter" aria-hidden="true">{{ $letter++ }}</span> {{ $t($workshop['title']) }}</h3>
                <div class="rc-split">
                    <p class="rc-sec__lead">{{ $t($workshop['text']) }}</p>
                    <div class="rc-carousel swiper js-rc-carousel" {{ $carouselData($carouselLabels['photo']) }}>
                        <div class="swiper-wrapper">
                            @foreach($workshop['photos'] as $photo)
                                <div class="swiper-slide">
                                    <a href="{{ asset('img/rai-cup/' . $photo['src']) }}" class="rc-photo js-media-open"
                                       data-image="{{ asset('img/rai-cup/' . $photo['src']) }}" data-title="{{ $t($photo['alt']) }}">
                                        <img src="{{ asset('img/rai-cup/thumbs/' . $photo['src']) }}"
                                             srcset="{{ asset('img/rai-cup/thumbs/' . $photo['src']) }} 640w, {{ asset('img/rai-cup/' . $photo['src']) }} 1600w"
                                             sizes="(max-width: 992px) 100vw, 520px" alt="{{ $t($photo['alt']) }}" loading="lazy">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if(count($workshop['photos']) > 1)
                            {{ $carouselControls($carouselLabels['photo']) }}
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <hr class="rc-divider">

    {{-- ── One section per edition ── --}}
    @foreach($editions as $edition)
        @php $gallery = collect($edition['photo'] ? [$edition['photo']] : [])->merge($edition['photos'])->unique('src')->values()->all(); @endphp
        <section class="rc-sec" id="{{ $edition['id'] }}" aria-labelledby="{{ $edition['id'] }}-title">
            <div class="rc-sec__head">
                <span class="rc-sec__num" aria-hidden="true">{{ ++$sec }}</span>
                <div>
                    <h2 class="rc-sec__title" id="{{ $edition['id'] }}-title">{{ $t($edition['title']) }}</h2>
                    <p class="rc-sec__sub">{{ $t($edition['period']) }}</p>
                </div>
            </div>

            {{-- The overview, with the edition's photos beside it --}}
            <div class="rc-split rc-split--head">
                <div>
                    @foreach($edition['overview'] as $paragraph)
                        <p class="rc-sec__lead{{ $loop->last ? '' : ' rc-sec__lead--tight' }}">
                            @isset($paragraph['html'])
                                {!! $t($paragraph['html']) !!}
                            @else
                                {{ $t($paragraph) }}
                            @endisset
                        </p>
                    @endforeach
                </div>
                @if($gallery)
                    <div class="rc-carousel swiper js-rc-carousel" {{ $carouselData($carouselLabels['photo']) }}>
                        <div class="swiper-wrapper">
                            @foreach($gallery as $photo)
                                <div class="swiper-slide">
                                    <a href="{{ asset('img/rai-cup/' . $photo['src']) }}" class="rc-photo js-media-open"
                                       data-image="{{ asset('img/rai-cup/' . $photo['src']) }}" data-title="{{ $t($photo['alt']) }}">
                                        <img src="{{ asset('img/rai-cup/thumbs/' . $photo['src']) }}"
                                             srcset="{{ asset('img/rai-cup/thumbs/' . $photo['src']) }} 640w, {{ asset('img/rai-cup/' . $photo['src']) }} 1600w"
                                             sizes="(max-width: 992px) 100vw, 520px" alt="{{ $t($photo['alt']) }}" loading="lazy">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if(count($gallery) > 1)
                            {{ $carouselControls($carouselLabels['photo']) }}
                        @endif
                    </div>
                @endif
            </div>

            {{-- The edition's own video, large. YouTube's full-size thumbnail where it has one. --}}
            @if($edition['video'])
                @php
                    $clip  = $video($edition['video']['link']);
                    $thumb = $clip->thumbnail_url ? str_replace('/hqdefault.jpg', '/maxresdefault.jpg', $clip->thumbnail_url) : null;
                @endphp
                <a href="{{ $edition['video']['link'] }}" class="rc-video rc-video--feature js-media-open" target="_blank" rel="noopener"
                   data-embed="{{ $clip->embed_url }}" data-title="{{ $t($edition['video']['title']) }}">
                    <span class="rc-video__thumb">
                        <img src="{{ $thumb ?: asset('img/card-placeholder.svg') }}" alt="" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ $clip->thumbnail_url ?: asset('img/card-placeholder.svg') }}'">
                        <span class="rc-video__play" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" focusable="false"><polygon points="7 4 20 12 7 20 7 4"/></svg>
                        </span>
                    </span>
                    <span class="rc-video__title">{{ $t($edition['video']['title']) }}</span>
                    @if($edition['video']['caption'])
                        <span class="rc-video__caption">{{ $t($edition['video']['caption']) }}</span>
                    @endif
                </a>
            @endif

            @if(!empty($edition['figures']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="visually-hidden">{{ tr('In numbers', 'بالأرقام') }}</h3>
                    <div class="rc-figures">
                        @foreach($edition['figures'] as [$value, $label])
                            <div class="rc-figure">
                                <div class="rc-figure__num">{{ $value }}</div>
                                <p class="rc-figure__label">{{ $t($label) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($edition['finalists']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="visually-hidden">{{ tr('Finalists', 'الفرق المتأهلة للمرحلة النهائية') }}</h3>
                    @if($edition['finalists_intro'])
                        <p class="rc-sec__lead rc-sec__lead--tight">{{ $t($edition['finalists_intro']) }}</p>
                    @endif
                    <div class="rc-finalists">
                        @foreach($edition['finalists'] as $f)
                            <article class="rc-finalist">
                                <div class="rc-finalist__head">
                                    @if($f['logo'])
                                        <div class="rc-finalist__logo">
                                            {{-- The name sits beside the logo, so the logo is decorative. --}}
                                            <img src="{{ asset('img/rai-cup/logos/' . $f['logo']) }}" alt="" loading="lazy">
                                        </div>
                                    @else
                                        <div class="rc-finalist__logo rc-finalist__logo--mono" aria-hidden="true">{{ $f['initial'] }}</div>
                                    @endif
                                    <div>
                                        <h4 class="rc-finalist__name">{{ $f['name'] }}</h4>
                                        <div class="rc-finalist__tags">
                                            @if($f['place'])
                                                <span class="rc-tag rc-tag--place"><i class="fas fa-trophy" aria-hidden="true"></i> {{ $t($f['place']) }}</span>
                                            @endif
                                            @if($f['sector'])
                                                <span class="rc-tag"><i class="fas fa-tag" aria-hidden="true"></i> {{ $t($f['sector']) }}</span>
                                            @endif
                                            @if($f['country'])
                                                <span class="rc-tag"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $t($f['country']) }}</span>
                                            @endif
                                        </div>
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

            @if(!empty($edition['prizes']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="visually-hidden">{{ tr('Prizes', 'الجوائز') }}</h3>
                    <div class="rc-figures">
                        @foreach($edition['prizes'] as [$value, $label])
                            <div class="rc-figure">
                                <div class="rc-figure__num">{{ $value }}</div>
                                <p class="rc-figure__label">{{ $t($label) }}</p>
                            </div>
                        @endforeach
                    </div>
                    @if($edition['prizes_note'])
                        <p class="rc-note">{{ $t($edition['prizes_note']) }}</p>
                    @endif
                </div>
            @endif

            @if(!empty($edition['interviews']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="visually-hidden">{{ tr('Interviews', 'مقابلات') }}</h3>
                    <div class="rc-videos">
                        @foreach($edition['interviews'] as $v)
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

            @if(!empty($edition['partners']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="visually-hidden">{{ tr('Partners', 'الشركاء') }}</h3>
                    <ul class="rc-partners">
                        @foreach($edition['partners'] as $p)
                            <li class="rc-partner">
                                {{-- The name sits beside the logo, so the logo is decorative. --}}
                                @if($p['logo'])
                                    <div class="rc-partner__logo"><img src="{{ asset(is_array($p['logo']) ? $t($p['logo']) : $p['logo']) }}" alt="" loading="lazy"></div>
                                @else
                                    <div class="rc-partner__logo rc-partner__logo--mono" aria-hidden="true">{{ $p['mono'] }}</div>
                                @endif
                                <div>
                                    <span class="rc-partner__name">{{ $t($p['name']) }}</span>
                                    @if($p['role'])
                                        <span class="rc-partner__role">{{ $t($p['role']) }}</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- The judges and the experts share the judge card. --}}
            @foreach(['judges' => ['Panel of judges', 'لجنة التحكيم'], 'experts' => ['Panel of experts', 'لجنة الخبراء']] as $panelKey => $panelHeading)
                @if(!empty($edition[$panelKey]))
                    <div class="rc-subsec rc-subsec--flat">
                        <h3 class="visually-hidden">{{ $t($panelHeading) }}</h3>
                        @if($edition[$panelKey . '_intro'])
                            <p class="rc-sec__lead rc-sec__lead--tight">{{ $t($edition[$panelKey . '_intro']) }}</p>
                        @endif
                        <div class="rc-judges">
                            @foreach($edition[$panelKey] as $judge)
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
            @endforeach

            @if(!empty($edition['testimonials']))
                <div class="rc-subsec rc-subsec--flat">
                    <h3 class="rc-subsec__heading" id="{{ $edition['id'] }}-testimonials">{{ tr('Testimonials', 'الشهادات') }}</h3>
                    {{-- A bar that moves on by itself and that a visitor can scroll
                         through (touch, trackpad, keyboard, the arrows). The script puts a
                         copy of the cards after them, so it runs on without a seam. The
                         cards share one height; a long quote shows its first paragraph,
                         and the script puts the rest (data-rest) behind the button. --}}
                    <div class="rc-ticker js-rc-ticker">
                        <div class="rc-ticker__track" role="region" tabindex="0" aria-labelledby="{{ $edition['id'] }}-testimonials">
                            <ul class="rc-ticker__list">
                                @foreach($edition['testimonials'] as $q)
                                    <li class="rc-ticker__item">
                                        <figure class="rc-quote">
                                            <blockquote class="rc-quote__text">
                                                @foreach($q['quote'] as $block)
                                                    @if(isset($block['list']))
                                                        <ul class="rc-list" @if(!$loop->first) data-rest @endif>
                                                            @foreach($block['list'] as $item)
                                                                <li>{{ $t($item) }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p @if(!$loop->first) data-rest @endif>{{ $t($block) }}</p>
                                                    @endif
                                                @endforeach
                                            </blockquote>
                                            @if(count($q['quote']) > 1)
                                                <button type="button" class="rc-quote__more js-rc-quote-more" hidden
                                                        data-more="@lang('translation.read-more+')" data-less="@lang('translation.read-less-')"></button>
                                            @endif
                                            <figcaption class="rc-quote__by">
                                                <span class="rc-quote__name">{{ $t($q['name']) }}</span>
                                                @if($q['role'])
                                                    <span class="rc-quote__role">{{ $t($q['role']) }}</span>
                                                @endif
                                            </figcaption>
                                        </figure>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @if(count($edition['testimonials']) > 1)
                            <div class="rc-carousel__controls">
                                <button type="button" class="rc-carousel__btn js-rc-ticker-prev" aria-label="{{ $tickerLabels['prev'] }}">{!! $chevron('15 18 9 12 15 6') !!}</button>
                                <button type="button" class="rc-carousel__btn rc-ticker__play js-rc-ticker-play" hidden
                                        aria-label="{{ $tickerLabels['pause'] }}" data-pause="{{ $tickerLabels['pause'] }}" data-play="{{ $tickerLabels['play'] }}">
                                    <svg class="rc-ticker__icon-pause" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                                    <svg class="rc-ticker__icon-play" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><polygon points="7 4 20 12 7 20 7 4"/></svg>
                                </button>
                                <button type="button" class="rc-carousel__btn js-rc-ticker-next" aria-label="{{ $tickerLabels['next'] }}">{!! $chevron('9 18 15 12 9 6') !!}</button>
                            </div>
                        @endif
                    </div>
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

    {{-- ── Blog posts (cross-posted: tagged "RAI Cup" in Blogs) ── --}}
    <section class="rc-sec" id="posts" aria-labelledby="posts-title">
        <div class="rc-sec__head">
            <span class="rc-sec__num" aria-hidden="true">{{ ++$sec }}</span>
            <div>
                <h2 class="rc-sec__title" id="posts-title">{{ tr('Blog posts', 'المدونات') }}</h2>
                <p class="rc-sec__sub">{{ tr('Writing about the RAI Cup from across the site.', 'مقالات عن كأس الذكاء الاصطناعي المسؤول من مختلف أقسام الموقع.') }}</p>
            </div>
        </div>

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
    </section>

    <hr class="rc-divider">

    {{-- ── In the news ── --}}
    <section class="rc-sec" id="news" aria-labelledby="news-title">
        <div class="rc-sec__head">
            <span class="rc-sec__num" aria-hidden="true">{{ ++$sec }}</span>
            <div>
                <h2 class="rc-sec__title" id="news-title">{{ tr('In the news', 'في الأخبار') }}</h2>
                <p class="rc-sec__sub">{{ tr('News and coverage of the RAI Cup.', 'أخبار كأس الذكاء الاصطناعي المسؤول وتغطيتها الإعلامية.') }}</p>
            </div>
        </div>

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
    /* A text list (the RAI dimensions, the objectives), set like the
       paragraphs beside it. Bootstrap's 2rem indent, moved to the side the
       text starts on so it also holds in Arabic. */
    .rc-list {
        font-size: .95rem;
        line-height: 1.8;
        color: var(--rc-ink);
        max-width: 900px;
        margin: 0 0 1rem;
        padding: 0;
        padding-inline-start: 2rem;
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
    /* The talk that opens the page, at the measure of the intro under it */
    .rc-opening { max-width: 820px; margin-inline: auto; }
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
    /* A lead with more of the same block after it: an overview's paragraph,
       or the sentence that opens a list or a grid */
    .rc-sec__lead--tight { margin-bottom: 1rem; }
    .rc-sec__lead a {
        color: var(--menablue);
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .rc-sec__lead a:hover,
    .rc-sec__lead a:focus-visible { color: var(--rc-gold-deep); }

    .rc-subsec {
        padding-inline-start: 1.5rem;
        border-inline-start: 2px dashed var(--rc-line-soft);
        margin-inline-start: 1.4rem;
        margin-bottom: 1.75rem;
    }
    /* A part of an edition: no lettered heading (most have one for screen
       readers only; the testimonials' is plain), so no rail runs down from it */
    .rc-subsec.rc-subsec--flat {
        padding-inline-start: 0;
        border-inline-start: 0;
        margin-inline-start: 0;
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

    /* ── Text with photos beside it: an edition's overview, a workshop ── */
    .rc-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 2.5rem;
        align-items: start;
    }
    .rc-split--head { margin-bottom: 1.75rem; }
    /* The grid's gap is the only space between the text and its photos */
    .rc-split > .rc-sec__lead,
    .rc-split > div > .rc-sec__lead:last-child { margin-bottom: 0; }

    /* ── Carousels (Swiper 9). main.css styles every .swiper for a carousel
       no page renders any more (orange numbered bullets, buttons in the flow,
       white slides, 30px under the slides); this puts the page's look back. ── */
    .rc-carousel { height: auto; }
    .rc-carousel .swiper-wrapper { padding-bottom: 0; }
    .rc-carousel .swiper-slide {
        display: block;
        height: auto;
        background: transparent;
        font-size: inherit;
    }
    .rc-carousel__controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
    }
    .rc-carousel__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid var(--rc-line);
        background: #fff;
        color: var(--menablue);
        transition: background .3s ease, color .3s ease;
    }
    .rc-carousel__btn:hover,
    .rc-carousel__btn:focus-visible { background: var(--menablue); color: #fff; }
    .rc-carousel__btn:disabled { opacity: .35; cursor: default; background: #fff; color: var(--menablue); }
    [dir="rtl"] .rc-carousel__btn svg { transform: scaleX(-1); }
    .rc-carousel .rc-carousel__dots.swiper-pagination-bullets {
        position: static;
        width: auto;
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    /* A ring in the muted text colour, filled blue for the slide in view */
    .rc-carousel .rc-carousel__dots .swiper-pagination-bullet {
        box-sizing: border-box;
        width: 12px;
        height: 12px;
        margin: 0;
        border-radius: 50%;
        border: 2px solid var(--rc-muted);
        background: transparent;
        opacity: 1;
        font-size: 0;
        line-height: normal;
    }
    .rc-carousel .rc-carousel__dots .swiper-pagination-bullet-active {
        border-color: var(--menablue);
        background: var(--menablue);
    }

    /* A photo: in the 3:2 the camera took it in; it opens whole in the media modal */
    .rc-photo {
        position: relative;
        display: block;
        aspect-ratio: 3 / 2;
        border-radius: 10px;
        overflow: hidden;
        background: var(--rc-line);
    }
    /* No lift on hover: the carousel would clip it, and the layout's fade-in
       animation holds `transform` on links and images anyway. The photo
       brightens instead, and keyboard focus adds a gold ring inside it.
       The ring is a layer above the image: the fade-in's held transform puts
       the image on its own layer, which paints over the link's own outline. */
    .rc-photo img { width: 100%; height: 100%; object-fit: cover; transition: filter .3s ease; }
    .rc-photo:hover img,
    .rc-photo:focus-visible img { filter: brightness(1.08); }
    /* The one under the intro, at the intro's measure */
    .rc-photo--intro { max-width: 820px; margin: 0 auto 3rem; }
    .rc-photo:focus-visible { outline: none; }
    .rc-photo:focus-visible::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        border-radius: inherit;
        box-shadow: inset 0 0 0 3px var(--mena-gold);
        pointer-events: none;
    }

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
    /* Centred by margin: the layout's fade-in animation takes over `transform`. */
    .rc-video__play {
        position: absolute;
        inset: 0;
        margin: auto;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--mena-gold);
        color: var(--rc-navy-deep);
        display: flex;
        align-items: center;
        justify-content: center;
        padding-left: 4px; /* the triangle points right in both languages */
        box-shadow: 0 6px 18px rgba(1,22,46,.35);
    }
    .rc-video__title {
        padding: 1rem 1.25rem;
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
    }
    /* An edition's own video, under its overview, at the lead text's 900px measure */
    .rc-video--feature { max-width: 900px; margin-bottom: 1.75rem; }
    .rc-video--feature .rc-video__title { padding-bottom: .25rem; }
    /* Its caption (the partner role's type) */
    .rc-video__caption {
        padding: 0 1.25rem 1rem;
        font-size: .82rem;
        line-height: 1.55;
        color: var(--rc-muted);
    }

    .rc-more {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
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
    /* What the partner did (the phase card's description type) */
    .rc-partner__role {
        display: block;
        margin-top: .15rem;
        font-size: .82rem;
        line-height: 1.55;
        color: var(--rc-muted);
    }

    /* ── Testimonials: a bar of cards that moves on by itself and scrolls.
       Its scrollbar is hidden: the arrows under it are the mouse's way through. ── */
    .rc-ticker__track {
        position: relative; /* the cards' offsetParent, for the script */
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: none;
        /* Room for the cards' shadow, which the scroller would cut, taken back outside */
        padding-block: .5rem 1rem;
        margin-block: -.5rem -1rem;
        border-radius: 12px;
    }
    .rc-ticker__track::-webkit-scrollbar { display: none; }
    /* Inside its box: the buttons start where the box ends */
    .rc-ticker__track:focus-visible { outline: 2px solid var(--menablue); outline-offset: -2px; }
    .rc-ticker__list {
        display: flex;
        gap: 1.5rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    /* One width; the next card shows at the edge of a phone */
    .rc-ticker__item { flex: 0 0 min(23rem, 85%); display: flex; }
    .rc-ticker__item > .rc-quote { flex: 1; height: auto; }
    /* Media icons point the same way in both languages */
    [dir="rtl"] .rc-carousel__btn.rc-ticker__play svg { transform: none; }
    .rc-ticker__play.is-stopped .rc-ticker__icon-pause,
    .rc-ticker__play:not(.is-stopped) .rc-ticker__icon-play { display: none; }

    /* A testimonial: the finalist card's box, with the intro box's gold
       edge on the side the text starts */
    .rc-quote {
        display: flex;
        flex-direction: column;
        height: 100%;
        margin: 0;
        background: #fff;
        border: 1px solid var(--rc-line);
        border-inline-start: 4px solid var(--mena-gold);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: var(--rc-shadow);
    }
    .rc-quote__text {
        margin: 0;
        font-size: .93rem;
        line-height: 1.7;
        color: var(--rc-ink);
    }
    /* Its paragraphs take the quote's type, not the site's paragraph size */
    .rc-quote__text p { font-size: inherit; line-height: inherit; margin: 0; }
    .rc-quote__text .rc-list { font-size: inherit; line-height: inherit; margin-bottom: 0; }
    .rc-quote__text > :not(:first-child) { margin-top: .75rem; }
    .rc-quote__text > :first-child::before { content: '“'; }
    .rc-quote__text > :last-child::after { content: '”'; }
    [dir="rtl"] .rc-quote__text > :first-child::before { content: '«'; }
    [dir="rtl"] .rc-quote__text > :last-child::after { content: '»'; }
    /* Shortened to its first paragraph */
    .rc-quote__text:has(> [data-rest][hidden]) > :first-child::after { content: ' …”'; }
    [dir="rtl"] .rc-quote__text:has(> [data-rest][hidden]) > :first-child::after { content: ' …»'; }
    .rc-quote__more {
        align-self: flex-start;
        /* Taller to tap than it looks: .75rem under the text, as between paragraphs */
        margin: .25rem 0 -.5rem;
        padding: .5rem 0;
        border: 0;
        background: none;
        font-size: .82rem;
        font-weight: 600;
        line-height: 1.55;
        color: var(--menablue);
    }
    .rc-quote__more:hover,
    .rc-quote__more:focus-visible { text-decoration: underline; }
    /* Where the script scrolls to them: clear of the sticky header, 185px at its tallest */
    .rc-ticker,
    .rc-quote__more { scroll-margin-top: 12rem; }
    /* At the foot of the card, whatever the quote's length */
    .rc-quote__by { margin-top: auto; padding-top: 1rem; }
    .rc-quote__name {
        display: block;
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.5;
        color: var(--menablue);
    }
    .rc-quote__role {
        display: block;
        margin-top: .15rem;
        font-size: .82rem;
        line-height: 1.55;
        color: var(--rc-muted);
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
        .rc-split { grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
    }
    @media (max-width: 767px) {
        .rc-finalists,
        .rc-judges { grid-template-columns: 1fr; }
    }
    @media (max-width: 576px) {
        .rc-cards,
        .rc-videos { grid-template-columns: 1fr; }
        .rc-hero { padding: 45px 0 75px; }
        .rc-intro { padding: 1.5rem 1.25rem; }
        .rc-intro__p { text-align: start; }
        .rc-subsec { padding-inline-start: 1rem; margin-inline-start: .8rem; }
        .rc-apply { flex-wrap: wrap; }
        .rc-judge { align-items: flex-start; }
        .rc-judge__avatar { flex-basis: 72px; width: 72px; height: 72px; }
        .rc-judge__avatar--initials { font-size: 1.25rem; }
    }
</style>

@include('layouts.footers.guest.footer')
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@9.4.1/swiper-bundle.min.js"
            integrity="sha384-hPkhOzAEx2ZcJuDkANAhjXmtEnqjkADleTxUbwTTJLmwmhV2F4/u6BOcnVL3xxqs" crossorigin="anonymous"></script>
    <script>
        // The photo carousels (Swiper), one photo a view. data-prev / -next /
        // -goto / -first / -last: what the buttons and Swiper's screen-reader
        // messages say (%s, the slide's number). No loop, so each slide is there
        // once for a screen reader and the media modal. Then the testimonial
        // bar (runTicker).
        (function () {
            var slideIndex = '{' + '{index}}';

            // The layout fades text and images in as they scroll into view, and
            // a slide or card off to the side is not in view until it moves in.
            // So their content fades in with its carousel or bar, once.
            var fadeTargets = ['span', 'ul', 'img', 'p', 'a', 'h3', 'h4', 'button']
                .map(function (tag) { return '.swiper-slide ' + tag + ', .rc-ticker__track ' + tag; }).join(', ');
            var fadeIn = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.querySelectorAll(fadeTargets).forEach(function (node) {
                        node.classList.add('FadeInUp');
                    });
                    fadeIn.unobserve(entry.target);
                });
            });

            // The testimonial bar. It moves on by itself, a little at a time, and
            // runs on without a seam: once it has moved a whole set of cards on, it
            // steps back to the same picture at the start. It stops under a moving
            // mouse (not when the page scrolls it under a still one), while the
            // keyboard is in it, while a quote is open, for a while after the
            // visitor scrolls it or uses the arrows, out of view, and for good on
            // Pause. With reduced motion it only scrolls.
            var TICKER_SPEED = 24;  // px a second
            var TICKER_REST = 5000; // ms it waits after the visitor moves it
            function runTicker(root, move) {
                var track = root.querySelector('.rc-ticker__track');
                var list = root.querySelector('.rc-ticker__list');
                var items = Array.prototype.slice.call(list.children);
                var play = root.querySelector('.js-rc-ticker-play');
                var prev = root.querySelector('.js-rc-ticker-prev');
                var next = root.querySelector('.js-rc-ticker-next');
                // Positions count from the start of the line, in both languages
                var sign = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
                var setAt = null; // where it last put itself
                function at() { return track.scrollLeft * sign; }
                function go(p) { track.scrollLeft = p * sign; setAt = track.scrollLeft; }
                function step() { return Math.abs(items[1].offsetLeft - items[0].offsetLeft); }

                // Nothing to move when every card is in view already
                var looping = move && items.length > 1 && track.scrollWidth > track.clientWidth + 1;
                if (looping) {
                    items.forEach(function (item) {
                        var copy = item.cloneNode(true);
                        copy.setAttribute('aria-hidden', 'true');
                        copy.querySelectorAll('button, a').forEach(function (b) {
                            b.setAttribute('tabindex', '-1');
                            // Clicked, it would take focus, and a screen reader would read the copy
                            b.addEventListener('mousedown', function (e) { e.preventDefault(); });
                        });
                        list.appendChild(copy);
                    });
                }
                function setWidth() { return items.length * step(); }

                var pos = 0, shown = null, last = null, frame = null, wait = null;
                var inView = false, held = false, keyboard = false, stopped = false, movedAt = -Infinity;
                function open() { return !!list.querySelector('.js-rc-quote-more[aria-expanded="true"]'); }
                function running() {
                    return looping && inView && !held && !keyboard && !stopped && !document.hidden
                        && !open() && performance.now() - movedAt >= TICKER_REST;
                }
                function update() {
                    if (running()) {
                        if (frame === null) { pos = at(); shown = null; last = null; frame = requestAnimationFrame(tick); }
                    } else if (frame !== null) {
                        cancelAnimationFrame(frame);
                        frame = null;
                    }
                }
                function tick(now) {
                    frame = null;
                    // The visitor moved it in between
                    if (shown !== null && Math.abs(at() - shown) > 2) return moved();
                    var dt = last === null ? 0 : Math.min(now - last, 50);
                    last = now;
                    pos += TICKER_SPEED * dt / 1000;
                    if (pos >= setWidth()) pos -= setWidth();
                    go(pos);
                    shown = at();
                    frame = requestAnimationFrame(tick);
                }
                // It waits a while after the visitor moves it, then goes on from there
                function moved(ms) {
                    ms = typeof ms === 'number' ? ms : TICKER_REST;
                    movedAt = performance.now() - (TICKER_REST - ms);
                    update();
                    clearTimeout(wait);
                    wait = setTimeout(update, ms + 50);
                }

                // The arrows: to the edge of the next card or the one before,
                // round from the last card to the first and back when it loops.
                var aim = null, aimTimer;
                function jump(dir) {
                    moved();
                    var s = step(), p = aim !== null ? aim : at();
                    if (looping && dir < 0 && p < s - 1) { p += setWidth(); go(p); }
                    if (looping && dir > 0 && p + s > track.scrollWidth - track.clientWidth) { p -= setWidth(); go(p); }
                    var target = dir > 0 ? (Math.floor(p / s + .01) + 1) * s : (Math.ceil(p / s - .01) - 1) * s;
                    target = Math.min(Math.max(0, target), track.scrollWidth - track.clientWidth);
                    aim = target;
                    clearTimeout(aimTimer);
                    aimTimer = setTimeout(function () { aim = null; }, 700);
                    track.scrollTo({ left: target * sign, behavior: move ? 'smooth' : 'auto' });
                }
                if (prev) prev.addEventListener('click', function () { jump(-1); });
                if (next) next.addEventListener('click', function () { jump(1); });
                function ends() {
                    if (looping || !prev) return;
                    prev.disabled = at() <= 1;
                    next.disabled = at() >= track.scrollWidth - track.clientWidth - 1;
                }
                ends();
                window.addEventListener('resize', ends);

                if (play && looping) {
                    play.hidden = false;
                    play.addEventListener('click', function () {
                        stopped = !stopped;
                        play.classList.toggle('is-stopped', stopped);
                        play.setAttribute('aria-label', play.getAttribute(stopped ? 'data-play' : 'data-pause'));
                        update();
                    });
                }

                root.addEventListener('pointermove', function (e) {
                    if (e.pointerType !== 'mouse' || !(e.movementX || e.movementY)) return;
                    // Not over Pause / Play: that button does what it says at once
                    var hold = !(play && play.contains(e.target));
                    if (hold === held) return;
                    held = hold;
                    update();
                });
                root.addEventListener('pointerleave', function () { held = false; update(); });
                track.addEventListener('touchstart', moved, { passive: true });
                // Any scrolling it did not do itself, a swipe's glide included
                track.addEventListener('scroll', function () {
                    if (setAt === null || Math.abs(track.scrollLeft - setAt) > 1) moved();
                    ends();
                }, { passive: true });
                track.addEventListener('wheel', function (e) { if (e.deltaX) moved(); }, { passive: true });
                // The keyboard, not a click: a clicked button keeps its focus
                track.addEventListener('focusin', function (e) {
                    keyboard = e.target.matches(':focus-visible');
                    update();
                });
                track.addEventListener('focusout', function (e) {
                    if (!track.contains(e.relatedTarget)) { keyboard = false; update(); }
                });
                track.addEventListener('keydown', moved);
                // Opening or closing a quote (the button has toggled it by now)
                list.addEventListener('click', update);
                document.addEventListener('visibilitychange', update);
                // Once at least half of it is in view; the first time, it shows
                // the cards still for a moment before they move.
                var seen = false;
                new IntersectionObserver(function (entries) {
                    inView = entries[entries.length - 1].intersectionRatio >= .5;
                    if (inView && !seen) { seen = true; moved(2000); }
                    update();
                }, { threshold: .5 }).observe(track);
                // A quote left open closes once its card is out of the bar, and
                // the bar, now lower, stays in front of the reader.
                var cardSeen = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        var button = entry.target.querySelector('.js-rc-quote-more[aria-expanded="true"]');
                        if (entry.isIntersecting || !button) return;
                        openQuote(button, false);
                        root.scrollIntoView({ block: 'nearest' });
                        update();
                    });
                }, { root: track });
                Array.prototype.forEach.call(list.children, function (item) { cardSeen.observe(item); });
            }

            var stayStill = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            document.querySelectorAll('.js-rc-carousel').forEach(function (el) {
                new Swiper(el, {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    watchSlidesProgress: true, // focus on the slide in view leaves the carousel still
                    navigation: {
                        prevEl: el.querySelector('.rc-carousel__btn--prev'),
                        nextEl: el.querySelector('.rc-carousel__btn--next'),
                    },
                    pagination: { el: el.querySelector('.rc-carousel__dots'), clickable: true },
                    a11y: {
                        prevSlideMessage: el.getAttribute('data-prev'),
                        nextSlideMessage: el.getAttribute('data-next'),
                        firstSlideMessage: el.getAttribute('data-first'),
                        lastSlideMessage: el.getAttribute('data-last'),
                        paginationBulletMessage: (el.getAttribute('data-goto') || '').replace('%s', slideIndex),
                    },
                });
                fadeIn.observe(el);
            });
            document.querySelectorAll('.js-rc-ticker').forEach(function (el) {
                runTicker(el, !stayStill);
                fadeIn.observe(el);
            });

            // A long quote: its first paragraph, and a button for the rest. Set up
            // after the bar has copied its cards, so the copies' buttons work too.
            function openQuote(button, open) {
                button.closest('.rc-quote').querySelectorAll('[data-rest]').forEach(function (block) {
                    block.hidden = !open;
                });
                button.setAttribute('aria-expanded', open);
                button.textContent = button.getAttribute(open ? 'data-less' : 'data-more');
            }
            document.querySelectorAll('.js-rc-quote-more').forEach(function (button) {
                openQuote(button, false);
                button.hidden = false;
                button.addEventListener('click', function () {
                    var open = button.getAttribute('aria-expanded') === 'false';
                    openQuote(button, open);
                    // Closing pulls the page up from under the reader.
                    if (!open) button.scrollIntoView({ block: 'nearest' });
                });
            });
        })();
    </script>
@endpush
