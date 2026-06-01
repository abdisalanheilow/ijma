<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;
use App\Models\Project;
use App\Models\News;
use App\Models\Report;
use App\Models\Reach;
use App\Models\Partner;
use App\Models\Setting;

class IjmaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        Slider::truncate();
        Reach::truncate();
        Project::truncate();
        News::truncate();
        Partner::truncate();
        Report::truncate();

        // Settings
        $settings = [
            'site_title_ar' => 'مؤسسة الإجماع للإنسانية',
            'site_title_en' => 'Ijma Foundation for Humanity',
            'about_title_ar' => 'مؤسسة الإجماع الإنسانية - الصومال',
            'about_title_en' => 'Ijma\' Humanitarian Foundation - Somalia',
            'about_desc_ar' => 'تأسست مؤسسة الإجماع الإنسانية في عام 2015، وهي مؤسسة خيرية مستقلة مسجلة غير حكومية تعمل في الصومال. استرشاداً بالمبادئ الإسلامية، تقدم المؤسسة المساعدات الإنسانية، وتدعم التعليم والرعاية الصحية والمؤسسات الدينية، وتساعد الفقراء والمحتاجين. كما تركز على تنمية المجتمع من خلال المشاريع الصغيرة والمتوسطة. تم الاعتراف بالمؤسسة رسمياً في عام 2021، وهي تواصل خدمة المجتمعات الضعيفة في جميع أنحاء الصومال.',
            'about_desc_en' => 'Established in 2015, Ijma\' Humanitarian Foundation is a registered, independent, non-governmental charitable organization operating in Somalia. Guided by Islamic principles, the foundation provides humanitarian aid, supports education, healthcare, and religious institutions, and assists the poor and needy. It also focuses on community development through small and medium-scale projects. Officially recognized in 2021, the foundation continues to serve vulnerable communities across Somalia.',
            'vision_ar' => 'أن نصبح إحدى المؤسسات الصومالية الرائدة في العمل الخيري، والمعترف بها للتميز والتأثير في الصومال.',
            'vision_en' => 'To become one of the leading Somali foundations in charitable work, recognized for excellence and impact in Somalia.',
            'mission_ar' => 'تقدم المؤسسة برامج ومشاريع خيرية تهدف إلى تمكين الأمة من أجل تحسين هذا العالم والآخرة.',
            'mission_en' => 'The foundation provides charitable programs and projects aimed at empowering the nation for the betterment of both this world and the hereafter.',
            'about_quote_ar' => 'عملنا ليس مجرد أرقام، بل هي أرواح نلمسها وقلوب نعمرها بالأمل كل يوم.',
            'about_quote_en' => 'Our work is not just numbers; these are souls we touch and hearts we fill with hope every day.',
            'about_quote_author_ar' => 'فريق الإجماع',
            'about_quote_author_en' => 'Ijmaa Team',
            'about_quote_role_ar' => 'مكتب الميدان',
            'about_quote_role_en' => 'Field Office',
            'partners_desc_ar' => 'نعتز بشراكتنا مع مؤسسات وجمعيات رائدة تشاركنا رؤيتنا في العمل الإنساني، ونعمل معاً على تحقيق أثر مستدام في حياة المجتمعات المحلية في الصومال.',
            'partners_desc_en' => 'We are proud of our partnerships with leading institutions and organizations that share our vision in humanitarian work, working together to achieve a sustainable impact in the lives of local communities in Somalia.',
            'reach_stats_count_ar' => '٦ ولايات',
            'reach_stats_count_en' => '6 States',
            'reach_stats_subtitle_ar' => 'نغطي الصومال',
            'reach_stats_subtitle_en' => 'Covering Somalia',
            'reach_stats_desc_ar' => 'من بنادر إلى بونتلاند، نعمل على إيصال الأمل أينما كان.',
            'reach_stats_desc_en' => 'From Benadir to Puntland, we work to deliver hope wherever it is.',
            'contact_email' => 'info@ijmaa.org',
            'contact_phone' => '+252 123 456 789',
            'location_ar' => 'مقديشو، الصومال',
            'location_en' => 'Mogadishu, Somalia',
            'footer_desc_ar' => 'مؤسسة رائدة في العمل الإنساني، نسعى لتمكين المجتمعات وبناء مستقبل يسوده الأمل والكرامة.',
            'footer_desc_en' => 'A leading humanitarian foundation, we strive to empower communities and build a future of hope and dignity.',
            'facebook_url' => 'https://facebook.com/ijmaa',
            'twitter_url' => 'https://twitter.com/ijmaa',
            'instagram_url' => 'https://instagram.com/ijmaa',
            'stat_regions' => '+15',
            'stat_beneficiaries' => '+250K',
            'stat_volunteers' => '+1.2K',
            'stat_projects' => '+500',
            'youtube_url' => 'https://youtube.com/ijmaa',
            'linkedin_url' => 'https://linkedin.com/company/ijmaa',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Sliders
        Slider::create([
            'title_ar' => 'بناء مستقبل أفضل للمجتمعات المحتاجة',
            'title_en' => 'Building a Better Future for Communities in Need',
            'desc_ar' => 'نحن نكرس جهودنا لتحقيق التحول الإيجابي في حياة الملايين من خلال مشاريعنا العالمية المتكاملة.',
            'desc_en' => 'We are dedicated to achieving positive transformation in the lives of millions through our integrated global projects.',
            'image' => 'sliders/hero-1.jpg',
            'is_active' => true,
            'order_column' => 0
        ]);

        Slider::create([
            'title_ar' => 'تمكين الإنسان وتحقيق الكرامة',
            'title_en' => 'Empowering People and Achieving Dignity',
            'desc_ar' => 'مساهمتكم تصنع الفارق في تقديم الإغاثة العاجلة والحلول التنموية طويلة المدى.',
            'desc_en' => 'Your contribution makes a difference in providing urgent relief and long-term development solutions.',
            'image' => 'sliders/hero-2.jpg',
            'is_active' => true,
            'order_column' => 1
        ]);

        // Reaches
        $reaches = [
            [
                'title_ar' => 'بنادر',
                'title_en' => 'Benadir',
                'desc_ar' => 'العاصمة المحيطة بها، نركز فيها على الرعاية الصحية والتعليم والمساعدات العاجلة.',
                'desc_en' => 'The surrounding capital, where we focus on healthcare, education, and urgent aid.',
                'icon' => 'map-pin',
                'color' => '#10b981',
                'order_column' => 0
            ],
            [
                'title_ar' => 'هيرشبيلي',
                'title_en' => 'Hirshabelle',
                'desc_ar' => 'مشاريع زراعية وإغاثية متكاملة لتعزيز الأمن الغذائي ودعم المجتمعات المحلية.',
                'desc_en' => 'Integrated agricultural and relief projects to enhance food security and support local communities.',
                'icon' => 'globe',
                'color' => '#3b82f6',
                'order_column' => 1
            ],
            [
                'title_ar' => 'جنوب غرب الصومال',
                'title_en' => 'South West State',
                'desc_ar' => 'برامج نوعية لتوفير المياه الصالحة للشرب والمساعدات الطارئة للمتضررين.',
                'desc_en' => 'Quality programs to provide clean drinking water and emergency aid to those affected.',
                'icon' => 'layers',
                'color' => '#f59e0b',
                'order_column' => 2
            ],
            [
                'title_ar' => 'جوبالاند',
                'title_en' => 'Jubaland',
                'desc_ar' => 'دعم سبل العيش وتطوير المبادرات التعليمية لبناء القدرات لدى الشباب.',
                'desc_en' => 'Supporting livelihoods and developing educational initiatives to build youth capacity.',
                'icon' => 'droplets',
                'color' => '#ef4444',
                'order_column' => 3
            ],
            [
                'title_ar' => 'جلمدج',
                'title_en' => 'Galmudug',
                'desc_ar' => 'مبادرات لتعزيز البنية التحتية الصحية وتوفير الخدمات المجتمعية الأساسية.',
                'desc_en' => 'Initiatives to strengthen health infrastructure and provide essential community services.',
                'icon' => 'target',
                'color' => '#8b5cf6',
                'order_column' => 4
            ],
            [
                'title_ar' => 'بونتلاند',
                'title_en' => 'Puntland',
                'desc_ar' => 'مشاريع تنمية مستدامة تركز على دعم المناطق الريفية والفئات الأكثر احتياجا.',
                'desc_en' => 'Sustainable development projects focusing on supporting rural areas and the most vulnerable groups.',
                'icon' => 'heart',
                'color' => '#14b8a6',
                'order_column' => 5
            ]
        ];

        foreach ($reaches as $reach) {
            Reach::create($reach);
        }

        // Projects (Matching the Seven Wheel Categories)
        $projectCategories = [
            ['ar' => 'المشاريع التعليمية', 'en' => 'Educational Projects', 'color' => 'border-t-blue-600'],
            ['ar' => 'مشاريع كفالة الأيتام', 'en' => 'Orphan Sponsorship', 'color' => 'border-t-green-600'],
            ['ar' => 'المشاريع الإغاثية', 'en' => 'Relief Projects', 'color' => 'border-t-pink-600'],
            ['ar' => 'المشاريع الموسمية', 'en' => 'Seasonal Projects', 'color' => 'border-t-green-500'],
            ['ar' => 'المشاريع الإنشائية', 'en' => 'Construction Projects', 'color' => 'border-t-blue-500'],
            ['ar' => 'المشاريع الصحية', 'en' => 'Health Projects', 'color' => 'border-t-red-500'],
            ['ar' => 'المشاريع التنموية', 'en' => 'Development Projects', 'color' => 'border-t-emerald-600'],
        ];

        foreach ($projectCategories as $idx => $cat) {
            Project::create([
                'title_ar' => $cat['ar'],
                'title_en' => $cat['en'],
                'slug' => \Illuminate\Support\Str::slug($cat['en']),
                'category_ar' => $cat['ar'],
                'category_en' => $cat['en'],
                'description_ar' => 'وصف مختصر لمشروع ' . $cat['ar'],
                'description_en' => 'Short description for ' . $cat['en'],
                'meta_data' => json_encode(['color' => $cat['color'], 'order' => $idx + 1])
            ]);
        }

        // News
        News::create([
            'title_ar' => 'افتتاح مركز تعليمي جديد في جيبوتي',
            'title_en' => 'Opening a new educational center in Djibouti',
            'slug' => 'opening-new-educational-center-djibouti',
            'category_ar' => 'تعليم',
            'category_en' => 'Education',
            'content_ar' => 'متابعة مستمرة لأحدث إنجازات المؤسسة في الميدان وآخر التطورات المتعلقة بالمشاريع التنموية.',
            'content_en' => 'Continuous tracking of the foundation\'s latest achievements in the field and the latest developments regarding developmental projects.',
            'image' => 'news/education.png',
            'published_at' => now()
        ]);

        News::create([
            'title_ar' => 'إطلاق حملة الإغاثة الشتوية العاجلة',
            'title_en' => 'Launch of the urgent winter relief campaign',
            'slug' => 'launch-urgent-winter-relief',
            'category_ar' => 'إغاثة',
            'category_en' => 'Relief',
            'content_ar' => 'متابعة مستمرة لأحدث إنجازات المؤسسة في الميدان وآخر التطورات المتعلقة بالمشاريع التنموية.',
            'content_en' => 'Continuous tracking of the foundation\'s latest achievements in the field and the latest developments regarding developmental projects.',
            'image' => 'news/relief.png',
            'published_at' => now()->subDays(5)
        ]);

        // Partners
        $partnerImages = [
            '01_somalia_ministry.png', '02_hamdad_foundation.png', '03_banadir_regional_admin.png',
            '04_insani_insa_dernegi.png', '05_kuwait_is_by_your_side.png', '06_unknown_blue_green_logo.png',
            '07_life.png', '08_kuwait_society_endowment_humanity_dev.png', '09_dignite_international.png',
            '10_association_salam_strasbourg_france.png', '11_mzaya_community_services.png', '12_al_rowad_series_contracting.png',
            '13_sadaqa_welfare_fund.png', '14_zuma_charity.png', '15_elaf_charity.png', '16_khataa_arabic_logo.png'
        ];

        foreach ($partnerImages as $index => $img) {
            Partner::create([
                'name' => str_replace(['.png', '_', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], '', $img),
                'logo' => "images/partners/$img",
                'is_active' => true,
                'order_column' => $index
            ]);
        }

        // Reports
        Report::create([
            'title_ar' => 'التقرير السنوي ٢٠٢٤',
            'title_en' => 'Annual Report 2024',
            'year' => '2024',
            'size' => '12MB',
            'pages' => '84 صفحة',
            'file_path' => 'reports/annual_2024.pdf',
            'is_active' => true,
        ]);
    }
}
