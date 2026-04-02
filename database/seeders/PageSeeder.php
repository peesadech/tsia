<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create([
            'title' => ['en' => 'About TSIA', 'th' => 'เกี่ยวกับ TSIA'],
            'slug' => 'about',
            'type' => 'about',
            'short_description' => ['en' => 'Learn about TSIA and our mission to celebrate illustration art worldwide.', 'th' => 'เรียนรู้เกี่ยวกับ TSIA และภารกิจของเราในการเฉลิมฉลองศิลปะภาพประกอบทั่วโลก'],
            'content' => [
                'en' => '<p>TSIA (The Society of Illustrators and Artists) was founded with a singular vision: to champion the art of illustration and bring together the most talented visual storytellers from around the globe.</p>
<p>For over a decade, we have curated exhibitions, published collections, and fostered a vibrant community where illustrators can share their craft, inspire one another, and push the boundaries of visual narrative.</p>
<p>Our annual showcase highlights outstanding works across editorial illustration, children\'s book art, concept design, and digital painting. Each selected piece represents not only technical mastery but a unique perspective that enriches our cultural landscape.</p>
<p>We believe that illustration is more than decoration — it is a powerful form of communication that transcends language and connects people through shared imagery and emotion.</p>',
                'th' => '<p>TSIA (สมาคมนักวาดภาพประกอบและศิลปิน) ก่อตั้งขึ้นด้วยวิสัยทัศน์เดียว คือการส่งเสริมศิลปะภาพประกอบและรวบรวมนักเล่าเรื่องผ่านภาพที่มีพรสวรรค์ที่สุดจากทั่วโลก</p>
<p>ตลอดกว่าทศวรรษที่ผ่านมา เราได้จัดนิทรรศการ ตีพิมพ์ผลงานรวม และสร้างชุมชนที่มีชีวิตชีวาซึ่งนักวาดภาพประกอบสามารถแบ่งปันฝีมือ สร้างแรงบันดาลใจซึ่งกันและกัน และผลักดันขอบเขตของการเล่าเรื่องผ่านภาพ</p>
<p>งานโชว์เคสประจำปีของเรานำเสนอผลงานยอดเยี่ยมในสาขาภาพประกอบบทความ ศิลปะหนังสือเด็ก คอนเซ็ปต์ดีไซน์ และจิตรกรรมดิจิทัล ผลงานที่ได้รับคัดเลือกแต่ละชิ้นไม่เพียงแสดงถึงความเชี่ยวชาญทางเทคนิค แต่ยังเป็นมุมมองอันเป็นเอกลักษณ์ที่เสริมสร้างภูมิทัศน์ทางวัฒนธรรมของเรา</p>
<p>เราเชื่อว่าภาพประกอบเป็นมากกว่าการตกแต่ง — มันเป็นรูปแบบการสื่อสารที่ทรงพลังซึ่งก้าวข้ามภาษาและเชื่อมผู้คนเข้าด้วยกันผ่านภาพและอารมณ์ร่วม</p>',
            ],
            'cover_image' => 'pages/about-cover.jpg',
            'meta_title' => ['en' => 'About Us - TSIA Showcase', 'th' => 'เกี่ยวกับเรา - TSIA โชว์เคส'],
            'meta_description' => ['en' => 'Discover the mission and history behind TSIA, a community dedicated to celebrating illustration art and visual storytelling worldwide.', 'th' => 'ค้นพบภารกิจและประวัติของ TSIA ชุมชนที่อุทิศตนเพื่อเฉลิมฉลองศิลปะภาพประกอบและการเล่าเรื่องผ่านภาพทั่วโลก'],
            'status' => 'published',
            'published_at' => now(),
        ]);

        Page::create([
            'title' => ['en' => 'Our Concept', 'th' => 'แนวคิดของเรา'],
            'slug' => 'concept',
            'type' => 'concept',
            'short_description' => ['en' => 'The creative philosophy and curatorial approach behind TSIA Showcase.', 'th' => 'ปรัชญาเชิงสร้างสรรค์และแนวทางการคัดสรรเบื้องหลัง TSIA โชว์เคส'],
            'content' => [
                'en' => '<p>The TSIA Showcase is built on three pillars: discovery, diversity, and dialogue. We seek out emerging voices alongside established masters, ensuring that every edition of our showcase reflects the full spectrum of contemporary illustration.</p>
<p>Our curatorial process begins with an open call for submissions, reviewed by an international panel of art directors, publishers, and fellow illustrators. Works are evaluated on originality, narrative strength, and artistic execution.</p>
<p>We deliberately cross boundaries between genres — mixing editorial, fantasy, scientific, and autobiographical illustration — because we believe the most exciting conversations happen at the intersections of style and subject matter.</p>
<p>Each showcase cycle culminates in a traveling exhibition and a printed annual that serves as both an archive and an inspiration for the next generation of visual artists.</p>',
                'th' => '<p>TSIA โชว์เคสตั้งอยู่บนเสาหลักสามประการ ได้แก่ การค้นพบ ความหลากหลาย และการสนทนา เราค้นหาเสียงใหม่ๆ ควบคู่กับปรมาจารย์ที่มีชื่อเสียง เพื่อให้มั่นใจว่าโชว์เคสทุกครั้งสะท้อนถึงทุกแง่มุมของภาพประกอบร่วมสมัย</p>
<p>กระบวนการคัดสรรของเราเริ่มต้นด้วยการเปิดรับผลงาน ซึ่งตรวจสอบโดยคณะกรรมการนานาชาติที่ประกอบด้วยอาร์ตไดเรกเตอร์ สำนักพิมพ์ และนักวาดภาพประกอบ ผลงานถูกประเมินจากความคิดริเริ่ม พลังในการเล่าเรื่อง และการแสดงออกทางศิลปะ</p>
<p>เราข้ามขอบเขตระหว่างแนวอย่างตั้งใจ — ผสมผสานภาพประกอบบทความ แฟนตาซี วิทยาศาสตร์ และอัตชีวประวัติ — เพราะเราเชื่อว่าบทสนทนาที่น่าตื่นเต้นที่สุดเกิดขึ้นที่จุดตัดของสไตล์และเนื้อหา</p>
<p>โชว์เคสแต่ละรอบจบลงด้วยนิทรรศการเคลื่อนที่และหนังสือรายปีซึ่งทำหน้าที่เป็นทั้งคลังข้อมูลและแรงบันดาลใจสำหรับศิลปินภาพรุ่นต่อไป</p>',
            ],
            'cover_image' => 'pages/concept-cover.jpg',
            'meta_title' => ['en' => 'Our Concept - TSIA Showcase', 'th' => 'แนวคิดของเรา - TSIA โชว์เคส'],
            'meta_description' => ['en' => 'Explore the creative philosophy and curatorial vision behind the TSIA Showcase, bridging discovery, diversity, and dialogue in illustration.', 'th' => 'สำรวจปรัชญาเชิงสร้างสรรค์และวิสัยทัศน์การคัดสรรเบื้องหลัง TSIA โชว์เคส ที่เชื่อมโยงการค้นพบ ความหลากหลาย และการสนทนาในงานภาพประกอบ'],
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
