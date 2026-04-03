<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use App\Models\PageSection;
use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin users
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'admin@tsia.org'],
            [
                'name' => 'Super Admin',
                'password' => 'password',
                'role' => 'super_admin',
                'status' => true,
            ]
        );

        $editor = Admin::firstOrCreate(
            ['email' => 'editor@tsia.org'],
            [
                'name' => 'Sarah Jenkins',
                'password' => 'password',
                'role' => 'editor',
                'status' => true,
            ]
        );

        $author = Admin::firstOrCreate(
            ['email' => 'author@tsia.org'],
            [
                'name' => 'Marcus King',
                'password' => 'password',
                'role' => 'author',
                'status' => true,
            ]
        );

        $drChen = Admin::firstOrCreate(
            ['email' => 'robert.chen@tsia.org'],
            [
                'name' => 'Dr. Robert Chen',
                'password' => 'password',
                'role' => 'editor',
                'status' => true,
            ]
        );

        // Create categories
        $categories = [];
        $categoryData = [
            ['name' => ['en' => 'Industry News', 'th' => 'ข่าวอุตสาหกรรม'], 'slug' => 'industry-news', 'sort_order' => 1],
            ['name' => ['en' => 'Training', 'th' => 'การฝึกอบรม'], 'slug' => 'training', 'sort_order' => 2],
            ['name' => ['en' => 'Policy', 'th' => 'นโยบาย'], 'slug' => 'policy', 'sort_order' => 3],
            ['name' => ['en' => 'Live Energy', 'th' => 'พลังงานสด'], 'slug' => 'live-energy', 'sort_order' => 4],
            ['name' => ['en' => 'Technology', 'th' => 'เทคโนโลยี'], 'slug' => 'technology', 'sort_order' => 5],
        ];

        foreach ($categoryData as $cat) {
            $categories[$cat['slug']] = PostCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['status' => true])
            );
        }

        // Create tags
        $tagNames = ['Solar', 'Renewable', 'Grid', 'Policy', 'Investment', 'Technology', 'Sustainability', 'Infrastructure'];
        $tags = [];
        foreach ($tagNames as $name) {
            $tags[] = Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // Create posts
        $posts = [
            [
                'title' => ['en' => 'Strategic Incentives for Residential Solar Adoption', 'th' => 'แรงจูงใจเชิงกลยุทธ์สำหรับการใช้พลังงานแสงอาทิตย์ในที่อยู่อาศัย'],
                'slug' => 'strategic-incentives-residential-solar',
                'summary' => ['en' => 'An in-depth analysis of government incentives driving residential solar adoption across Southeast Asia.', 'th' => 'การวิเคราะห์เชิงลึกเกี่ยวกับแรงจูงใจจากภาครัฐที่ขับเคลื่อนการใช้พลังงานแสงอาทิตย์ในภาคที่อยู่อาศัย'],
                'content' => ['en' => '<p>The residential solar market has seen unprecedented growth in 2024, driven by a combination of government incentives, falling equipment costs, and increased environmental awareness.</p><p>Key findings from our latest research indicate that countries with feed-in tariff programs have seen 40% faster adoption rates compared to those relying solely on tax credits.</p>', 'th' => '<p>ตลาดพลังงานแสงอาทิตย์สำหรับที่อยู่อาศัยมีการเติบโตอย่างไม่เคยมีมาก่อนในปี 2567</p>'],
                'category_id' => $categories['policy']->id,
                'author_id' => $editor->id,
                'status' => 'published',
                'published_at' => '2024-10-24 09:00:00',
                'is_featured' => true,
                'created_by' => $editor->id,
                'tag_ids' => [0, 3, 4],
            ],
            [
                'title' => ['en' => 'Grid Integration: Advanced Workshop for Technicians', 'th' => 'การบูรณาการกริด: เวิร์กช็อปขั้นสูงสำหรับช่างเทคนิค'],
                'slug' => 'grid-integration-advanced-workshop',
                'summary' => ['en' => 'Comprehensive training program for solar technicians on grid integration best practices.', 'th' => 'โปรแกรมฝึกอบรมที่ครอบคลุมสำหรับช่างเทคนิคพลังงานแสงอาทิตย์'],
                'content' => ['en' => '<p>Join our advanced workshop designed for experienced solar technicians looking to master grid integration techniques.</p>', 'th' => '<p>เข้าร่วมเวิร์กช็อปขั้นสูงที่ออกแบบมาสำหรับช่างเทคนิคพลังงานแสงอาทิตย์ที่มีประสบการณ์</p>'],
                'category_id' => $categories['training']->id,
                'author_id' => $author->id,
                'status' => 'scheduled',
                'published_at' => '2024-10-28 10:00:00',
                'is_featured' => false,
                'created_by' => $author->id,
                'tag_ids' => [2, 5],
            ],
            [
                'title' => ['en' => 'Real-time Yield Monitoring: System Update 2.1', 'th' => 'การตรวจสอบผลผลิตแบบเรียลไทม์: อัปเดตระบบ 2.1'],
                'slug' => 'realtime-yield-monitoring-update-2-1',
                'summary' => ['en' => 'Latest system update brings real-time yield monitoring capabilities to all connected installations.', 'th' => 'อัปเดตระบบล่าสุดนำความสามารถในการตรวจสอบผลผลิตแบบเรียลไทม์'],
                'content' => ['en' => '<p>We are excited to announce System Update 2.1 for our yield monitoring platform.</p>', 'th' => '<p>เรายินดีที่จะประกาศการอัปเดตระบบ 2.1 สำหรับแพลตฟอร์มตรวจสอบผลผลิต</p>'],
                'category_id' => $categories['live-energy']->id,
                'author_id' => $superAdmin->id,
                'status' => 'draft',
                'published_at' => null,
                'is_featured' => false,
                'created_by' => $superAdmin->id,
                'tag_ids' => [5, 6],
            ],
            [
                'title' => ['en' => 'The Next Decade of Solar Infrastructure: Global Outlook', 'th' => 'ทศวรรษหน้าของโครงสร้างพื้นฐานพลังงานแสงอาทิตย์: มุมมองระดับโลก'],
                'slug' => 'next-decade-solar-infrastructure-global-outlook',
                'summary' => ['en' => 'An in-depth analysis of supply chain resilience and the emergence of next-generation photovoltaic cells in the global solar market.', 'th' => 'การวิเคราะห์เชิงลึกเกี่ยวกับความยืดหยุ่นของห่วงโซ่อุปทานและการเกิดขึ้นของเซลล์แสงอาทิตย์รุ่นใหม่'],
                'content' => ['en' => '<p>The global solar infrastructure market is poised for transformative growth over the next decade. Key drivers include technological advances in perovskite solar cells, improved energy storage solutions, and supportive policy frameworks across major economies.</p>', 'th' => '<p>ตลาดโครงสร้างพื้นฐานพลังงานแสงอาทิตย์ระดับโลกพร้อมสำหรับการเติบโตที่เปลี่ยนแปลงในทศวรรษหน้า</p>'],
                'category_id' => $categories['industry-news']->id,
                'author_id' => $drChen->id,
                'status' => 'published',
                'published_at' => '2024-10-20 08:00:00',
                'is_featured' => true,
                'created_by' => $drChen->id,
                'tag_ids' => [0, 1, 6, 7],
            ],
        ];

        foreach ($posts as $postData) {
            $tagIds = $postData['tag_ids'];
            unset($postData['tag_ids']);

            $post = Post::firstOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );

            $selectedTags = array_map(fn($i) => $tags[$i]->id, $tagIds);
            $post->tags()->sync($selectedTags);
        }

        // Create page sections
        $sections = [
            [
                'section_key' => 'homepage_hero',
                'title' => ['en' => 'Homepage Hero', 'th' => 'แบนเนอร์หน้าหลัก'],
                'headline' => ['en' => 'Transitioning Global Energy Policy 2024', 'th' => 'การเปลี่ยนผ่านนโยบายพลังงานโลก 2567'],
                'subheadline' => ['en' => 'Featured keynote highlights from the International Solar Infrastructure Summit held in Zurich.', 'th' => 'ไฮไลท์ปาฐกถาพิเศษจากการประชุมสุดยอดโครงสร้างพื้นฐานพลังงานแสงอาทิตย์นานาชาติที่ซูริค'],
                'badge_text' => ['en' => 'Current Live Banner', 'th' => 'แบนเนอร์ปัจจุบัน'],
                'cta_button_1_text' => ['en' => 'Edit Canvas', 'th' => 'แก้ไข'],
                'cta_button_1_link' => '#',
                'cta_button_2_text' => ['en' => 'Replace Media', 'th' => 'เปลี่ยนสื่อ'],
                'cta_button_2_link' => '#',
                'is_active' => true,
                'sort_order' => 1,
                'updated_by' => $superAdmin->id,
            ],
            [
                'section_key' => 'featured_articles',
                'title' => ['en' => 'Featured Articles', 'th' => 'บทความแนะนำ'],
                'headline' => ['en' => 'Latest Research & Insights', 'th' => 'งานวิจัยและข้อมูลเชิงลึกล่าสุด'],
                'subheadline' => ['en' => 'Explore our curated collection of industry-leading analysis.', 'th' => 'สำรวจคอลเลกชันที่คัดสรรของการวิเคราะห์ชั้นนำในอุตสาหกรรม'],
                'is_active' => true,
                'sort_order' => 2,
                'updated_by' => $superAdmin->id,
            ],
            [
                'section_key' => 'cta_section',
                'title' => ['en' => 'Call to Action', 'th' => 'เรียกร้องให้ดำเนินการ'],
                'headline' => ['en' => 'Join the Solar Revolution', 'th' => 'ร่วมเป็นส่วนหนึ่งของการปฏิวัติพลังงานแสงอาทิตย์'],
                'subheadline' => ['en' => 'Become a member and access exclusive resources.', 'th' => 'สมัครเป็นสมาชิกและเข้าถึงทรัพยากรพิเศษ'],
                'cta_button_1_text' => ['en' => 'Get Started', 'th' => 'เริ่มต้น'],
                'cta_button_1_link' => '/register',
                'is_active' => true,
                'sort_order' => 3,
                'updated_by' => $superAdmin->id,
            ],
        ];

        foreach ($sections as $sectionData) {
            PageSection::firstOrCreate(
                ['section_key' => $sectionData['section_key']],
                $sectionData
            );
        }

        // Create sample activities
        $post1 = Post::where('slug', 'strategic-incentives-residential-solar')->first();
        if ($post1) {
            Activity::create([
                'admin_id' => $editor->id,
                'type' => 'published',
                'subject_type' => Post::class,
                'subject_id' => $post1->id,
                'description' => 'Article Published: Residential Solar Adoption',
                'created_at' => now()->subHours(2),
            ]);
        }

        $post2 = Post::where('slug', 'grid-integration-advanced-workshop')->first();
        if ($post2) {
            Activity::create([
                'admin_id' => $author->id,
                'type' => 'updated',
                'subject_type' => Post::class,
                'subject_id' => $post2->id,
                'description' => 'Thumbnail Updated: Advanced Workshop',
                'created_at' => now()->subHours(5),
            ]);
        }

        $post3 = Post::where('slug', 'realtime-yield-monitoring-update-2-1')->first();
        if ($post3) {
            Activity::create([
                'admin_id' => $superAdmin->id,
                'type' => 'created',
                'subject_type' => Post::class,
                'subject_id' => $post3->id,
                'description' => 'Draft Created: Yield Monitoring v2.1',
                'created_at' => now()->subDay(),
            ]);
        }

        $this->command->info('CMS seed data created successfully.');
    }
}
