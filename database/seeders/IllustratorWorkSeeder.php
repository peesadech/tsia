<?php

namespace Database\Seeders;

use App\Models\Illustrator;
use App\Models\IllustratorWork;
use Illuminate\Database\Seeder;

class IllustratorWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $worksByIllustrator = [
            'Luna Fairweather' => [
                [
                    'title' => ['en' => 'Midnight Bloom Series', 'th' => 'ชุดดอกไม้เที่ยงคืน'],
                    'short_description' => ['en' => 'A collection of nocturnal flowers rendered in moonlit watercolor tones.', 'th' => 'คอลเลกชันดอกไม้กลางคืนที่วาดด้วยโทนสีน้ำแสงจันทร์'],
                    'description' => [
                        'en' => '<p>The Midnight Bloom Series explores the secret life of flowers that open only after dark. Using a limited palette of deep indigos, silver whites, and muted greens, Luna captures the quiet drama of night-blooming cereus, moonflowers, and evening primrose.</p><p>Each painting in the series was created during evening sessions in her garden studio, working by lamplight to preserve the atmosphere of the subjects. The result is a body of work that feels both scientifically precise and deeply romantic.</p>',
                        'th' => '<p>ชุดดอกไม้เที่ยงคืนสำรวจชีวิตลับของดอกไม้ที่บานเฉพาะยามค่ำ ด้วยจานสีจำกัดของครามเข้ม ขาวเงิน และเขียวอ่อน ลูน่าจับภาพละครเงียบๆ ของดอกกระบองเพชรราตรี ดอกจันทร์ และดอกอีฟนิ่งพริมโรส</p><p>ภาพวาดแต่ละชิ้นในชุดถูกสร้างขึ้นระหว่างช่วงค่ำในสตูดิโอสวนของเธอ ทำงานภายใต้แสงตะเกียงเพื่อรักษาบรรยากาศของแบบ ผลลัพธ์คือผลงานที่ให้ความรู้สึกทั้งแม่นยำทางวิทยาศาสตร์และโรแมนติกอย่างลึกซึ้ง</p>',
                    ],
                    'cover_image' => 'works/luna-fairweather/midnight-bloom-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/midnight-bloom-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => ['en' => 'Heritage Seeds', 'th' => 'เมล็ดพันธุ์มรดก'],
                    'short_description' => ['en' => 'Heirloom vegetables and forgotten crops illustrated in vivid botanical detail.', 'th' => 'ผักพันธุ์โบราณและพืชที่ถูกลืมวาดในรายละเอียดพฤกษศาสตร์อันสดใส'],
                    'description' => [
                        'en' => '<p>Heritage Seeds is a visual archive of heirloom plant varieties that have nearly disappeared from commercial agriculture. Luna partnered with seed banks across the UK to source specimens of heritage tomatoes, rare squashes, and ancient grain cultivars.</p><p>The paintings celebrate the extraordinary diversity of form and color found in traditional crops — a deliberate counterpoint to the visual monotony of industrial farming. The series was published as a limited-edition folio by a small press in Edinburgh.</p>',
                        'th' => '<p>เมล็ดพันธุ์มรดกเป็นคลังภาพของพันธุ์พืชดั้งเดิมที่เกือบสูญหายจากเกษตรกรรมเชิงพาณิชย์ ลูน่าร่วมมือกับธนาคารเมล็ดพันธุ์ทั่วสหราชอาณาจักรเพื่อรวบรวมตัวอย่างมะเขือเทศพันธุ์เก่า ฟักทองหายาก และพันธุ์ธัญพืชโบราณ</p><p>ภาพวาดเฉลิมฉลองความหลากหลายอันน่าทึ่งของรูปทรงและสีสันในพืชดั้งเดิม — จุดตรงข้ามอย่างตั้งใจกับความจำเจทางภาพของเกษตรกรรมอุตสาหกรรม ชุดนี้ตีพิมพ์เป็นโฟลิโอจำนวนจำกัดโดยสำนักพิมพ์เล็กๆ ในเอดินบะระ</p>',
                    ],
                    'cover_image' => 'works/luna-fairweather/heritage-seeds-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/heritage-seeds-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Coastal Botanica', 'th' => 'พฤกษาชายฝั่ง'],
                    'short_description' => ['en' => 'Salt-tolerant wildflowers and grasses from the shores of Cornwall.', 'th' => 'ดอกไม้ป่าและหญ้าทนเค็มจากชายฝั่งคอร์นวอลล์'],
                    'description' => [
                        'en' => '<p>Painted over three seasons spent along the Cornish coast, Coastal Botanica documents the resilient plant life of sea cliffs and sand dunes. Thrift, sea lavender, and marram grass are rendered against washes of sky and ocean that evoke the wind-swept character of the landscape.</p><p>The series was exhibited at the Eden Project and selected for the Royal Watercolour Society annual exhibition.</p>',
                        'th' => '<p>วาดตลอดสามฤดูกาลที่ใช้ชีวิตริมชายฝั่งคอร์นิช พฤกษาชายฝั่งบันทึกพืชพรรณที่แข็งแกร่งของหน้าผาทะเลและเนินทราย ดอกทริฟท์ ลาเวนเดอร์ทะเล และหญ้ามาร์แรมวาดบนพื้นหลังสีล้างของท้องฟ้าและมหาสมุทรที่กระตุ้นความรู้สึกถึงภูมิทัศน์ที่ลมพัดกระหน่ำ</p><p>ชุดนี้จัดแสดงที่ Eden Project และได้รับคัดเลือกสำหรับนิทรรศการประจำปีของ Royal Watercolour Society</p>',
                    ],
                    'cover_image' => 'works/luna-fairweather/coastal-botanica-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/coastal-botanica-thumb.jpg',
                    'year' => 2023,
                ],
            ],
            'Kenji Nakamura' => [
                [
                    'title' => ['en' => 'Neon Shrines', 'th' => 'ศาลเจ้านีออน'],
                    'short_description' => ['en' => 'Ancient Shinto temples reimagined in a rain-soaked cyberpunk megalopolis.', 'th' => 'วัดชินโตโบราณจินตนาการใหม่ในมหานครไซเบอร์พังก์ที่เปียกชุ่มฝน'],
                    'description' => [
                        'en' => '<p>Neon Shrines is Kenji\'s breakthrough personal project — a series of highly detailed digital paintings depicting traditional Japanese shrines and temples embedded within a sprawling futuristic cityscape. Torii gates glow with holographic light, stone lanterns are wreathed in fiber-optic cables, and sacred foxes prowl neon-lit alleyways.</p><p>The series asks what happens to spiritual spaces when technology saturates every corner of daily life. It has been exhibited in Tokyo, Seoul, and London, and inspired a limited-edition art book.</p>',
                        'th' => '<p>ศาลเจ้านีออนเป็นโปรเจกต์ส่วนตัวที่สร้างชื่อให้เคนจิ — ชุดจิตรกรรมดิจิทัลรายละเอียดสูงที่แสดงศาลเจ้าและวัดญี่ปุ่นดั้งเดิมฝังตัวในภูมิทัศน์เมืองแห่งอนาคตอันกว้างใหญ่ ประตูโทริอิเรืองแสงโฮโลแกรม โคมหินถูกพันด้วยสายไฟเบอร์ออปติก และจิ้งจอกศักดิ์สิทธิ์เดินด้อมๆ มองๆ ในตรอกที่สว่างด้วยนีออน</p><p>ชุดนี้ตั้งคำถามว่าเกิดอะไรขึ้นกับพื้นที่ทางจิตวิญญาณเมื่อเทคโนโลยีแทรกซึมทุกมุมของชีวิตประจำวัน ผลงานจัดแสดงในโตเกียว โซล และลอนดอน และเป็นแรงบันดาลใจให้หนังสือศิลปะจำนวนจำกัด</p>',
                    ],
                    'cover_image' => 'works/kenji-nakamura/neon-shrines-cover.jpg',
                    'thumbnail_image' => 'works/kenji-nakamura/neon-shrines-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => ['en' => 'Titan Foundry', 'th' => 'โรงหล่อไททัน'],
                    'short_description' => ['en' => 'Colossal mech designs for an original sci-fi universe built from scratch.', 'th' => 'ดีไซน์หุ่นยนต์ขนาดมหึมาสำหรับจักรวาลไซไฟต้นฉบับที่สร้างจากศูนย์'],
                    'description' => [
                        'en' => '<p>Titan Foundry is a worldbuilding project in which Kenji designs every aspect of a fictional civilization\'s war machines — from thumbnail sketches to fully rendered turnaround sheets. The mechs draw on industrial design principles and real-world military hardware, grounded by functional details like visible hydraulics, heat sinks, and modular weapon mounts.</p><p>The project has attracted attention from game studios and film production designers, and select pieces were featured in ImagineFX and Concept Art World.</p>',
                        'th' => '<p>โรงหล่อไททันเป็นโปรเจกต์สร้างโลกที่เคนจิออกแบบทุกแง่มุมของเครื่องจักรสงครามของอารยธรรมสมมติ — ตั้งแต่ภาพร่างย่อจนถึงแผ่นภาพหมุนรอบที่เรนเดอร์เต็มรูปแบบ หุ่นยนต์อิงหลักการออกแบบอุตสาหกรรมและอาวุธยุทโธปกรณ์จริง มีรายละเอียดเชิงฟังก์ชันเช่นระบบไฮดรอลิก แผงระบายความร้อน และจุดติดอาวุธแบบโมดูลาร์</p><p>โปรเจกต์ได้รับความสนใจจากสตูดิโอเกมและนักออกแบบงานโปรดักชันภาพยนตร์ ผลงานบางชิ้นได้รับการนำเสนอใน ImagineFX และ Concept Art World</p>',
                    ],
                    'cover_image' => 'works/kenji-nakamura/titan-foundry-cover.jpg',
                    'thumbnail_image' => 'works/kenji-nakamura/titan-foundry-thumb.jpg',
                    'year' => 2023,
                ],
            ],
            'Amara Osei-Bonsu' => [
                [
                    'title' => ['en' => 'Homegoing Portraits', 'th' => 'ภาพเหมือนแห่งการกลับบ้าน'],
                    'short_description' => ['en' => 'Bold editorial portraits exploring the African diaspora experience.', 'th' => 'ภาพเหมือนบทความอันกล้าหาญที่สำรวจประสบการณ์ชาวแอฟริกันพลัดถิ่น'],
                    'description' => [
                        'en' => '<p>Homegoing Portraits is a series of large-format editorial illustrations depicting individuals whose lives bridge African and Western cultures. Each portrait is built from layers of pattern, texture, and symbolism — Kente cloth geometries merge with New York subway maps, Adinkra symbols float alongside hip-hop typography.</p><p>The series was originally commissioned by The New Yorker and later expanded into a solo exhibition at the Museum of the African Diaspora in San Francisco.</p>',
                        'th' => '<p>ภาพเหมือนแห่งการกลับบ้านเป็นชุดภาพประกอบบทความขนาดใหญ่ที่แสดงบุคคลผู้มีชีวิตเชื่อมโยงวัฒนธรรมแอฟริกันและตะวันตก ภาพเหมือนแต่ละภาพสร้างจากชั้นของลวดลาย พื้นผิว และสัญลักษณ์ — เรขาคณิตผ้าเคนเตผสานกับแผนที่รถไฟใต้ดินนิวยอร์ก สัญลักษณ์อดินกราลอยเคียงข้างตัวอักษรฮิปฮอป</p><p>ชุดนี้ได้รับมอบหมายจาก The New Yorker และต่อมาขยายเป็นนิทรรศการเดี่ยวที่ Museum of the African Diaspora ในซานฟรานซิสโก</p>',
                    ],
                    'cover_image' => 'works/amara-osei-bonsu/homegoing-portraits-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/homegoing-portraits-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => ['en' => 'Market Day', 'th' => 'วันตลาดนัด'],
                    'short_description' => ['en' => 'Risograph prints capturing the energy and color of West African marketplaces.', 'th' => 'ริโซกราฟพิมพ์ที่จับพลังงานและสีสันของตลาดแอฟริกาตะวันตก'],
                    'description' => [
                        'en' => '<p>Market Day is a set of twelve risograph prints inspired by Amara\'s memories of Makola Market in Accra. The limited color palette of risograph printing — here, fluorescent pink, teal, and gold — perfectly captures the vivid sensory overload of a market in full swing: stacked pyramids of fruit, bolts of printed fabric, and the animated gestures of traders and shoppers.</p><p>The prints were produced in a limited edition of 100 and sold out within a week of release.</p>',
                        'th' => '<p>วันตลาดนัดเป็นชุดริโซกราฟพิมพ์สิบสองชิ้นที่ได้รับแรงบันดาลใจจากความทรงจำของอมาราเกี่ยวกับตลาดมาโกลาในอักกรา จานสีจำกัดของการพิมพ์ริโซกราฟ — ที่นี่คือชมพูเรืองแสง เขียวน้ำทะเล และทอง — จับภาพความล้นหลามทางประสาทสัมผัสอันสดใสของตลาดที่คึกคัก: ผลไม้เรียงเป็นพีระมิด ผ้าพิมพ์ลายม้วนเป็นพับ และท่าทางสดใสของพ่อค้าแม่ค้าและผู้ซื้อ</p><p>ภาพพิมพ์ผลิตจำนวนจำกัด 100 ชุดและขายหมดภายในสัปดาห์เดียวหลังวางจำหน่าย</p>',
                    ],
                    'cover_image' => 'works/amara-osei-bonsu/market-day-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/market-day-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Ink & Indigo', 'th' => 'หมึกและคราม'],
                    'short_description' => ['en' => 'Linocut explorations of traditional West African indigo dyeing techniques.', 'th' => 'ลิโนคัตสำรวจเทคนิคการย้อมครามแบบดั้งเดิมของแอฟริกาตะวันตก'],
                    'description' => [
                        'en' => '<p>Ink & Indigo pairs Amara\'s printmaking practice with her research into the centuries-old tradition of indigo dyeing in West Africa. The linocuts use deep blues and stark whites to depict the dyeing process itself — hands dipping cloth into vats, patterns emerging through resist techniques, fabrics drying in the harmattan wind.</p><p>The project was supported by a grant from the Harlem Studio Museum and exhibited alongside actual indigo textiles.</p>',
                        'th' => '<p>หมึกและครามจับคู่งานพิมพ์ศิลป์ของอมารากับงานวิจัยเรื่องประเพณีการย้อมครามที่สืบทอดมาหลายศตวรรษในแอฟริกาตะวันตก ลิโนคัตใช้สีน้ำเงินเข้มและขาวสดแสดงกระบวนการย้อมสี — มือจุ่มผ้าลงในอ่าง ลวดลายปรากฏผ่านเทคนิคกันสี ผ้าผึ่งแห้งในลมฮาร์มัตตัน</p><p>โปรเจกต์ได้รับการสนับสนุนจากทุนของ Harlem Studio Museum และจัดแสดงควบคู่กับสิ่งทอครามจริง</p>',
                    ],
                    'cover_image' => 'works/amara-osei-bonsu/ink-indigo-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/ink-indigo-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Viktor Holm' => [
                [
                    'title' => ['en' => 'The Bear Who Found the Sea', 'th' => 'หมีน้อยผู้พบทะเล'],
                    'short_description' => ['en' => 'A picture book about a small bear\'s journey from the forest to the ocean.', 'th' => 'หนังสือภาพเกี่ยวกับการเดินทางของหมีน้อยจากป่าสู่มหาสมุทร'],
                    'description' => [
                        'en' => '<p>"The Bear Who Found the Sea" follows Bjorn, a young bear who has never seen the ocean, as he travels from the deep birch forests of northern Sweden to the rocky coastline. Along the way, he meets a philosophical moose, a nervous hedgehog, and a seagull who speaks only in riddles.</p><p>The book\'s illustrations are painted in gouache on textured paper, with a palette that shifts gradually from forest greens to oceanic blues as Bjorn\'s journey progresses. Published by Bonnier Carlsen, it became a bestseller in Sweden and has been translated into fourteen languages.</p>',
                        'th' => '<p>"หมีน้อยผู้พบทะเล" ติดตามเบียร์น หมีหนุ่มที่ไม่เคยเห็นมหาสมุทร ขณะเดินทางจากป่าเบิร์ชลึกในภาคเหนือของสวีเดนสู่ชายฝั่งหินผา ระหว่างทาง เขาพบกวางมูสนักปรัชญา เม่นขี้กังวล และนกนางนวลที่พูดแต่ปริศนา</p><p>ภาพประกอบในหนังสือวาดด้วยสีกวอชบนกระดาษมีพื้นผิว จานสีค่อยๆ เปลี่ยนจากเขียวป่าเป็นน้ำเงินมหาสมุทรตามการเดินทางของเบียร์น ตีพิมพ์โดย Bonnier Carlsen กลายเป็นหนังสือขายดีในสวีเดนและแปลเป็นสิบสี่ภาษา</p>',
                    ],
                    'cover_image' => 'works/viktor-holm/bear-sea-cover.jpg',
                    'thumbnail_image' => 'works/viktor-holm/bear-sea-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Winter Kitchen', 'th' => 'ครัวฤดูหนาว'],
                    'short_description' => ['en' => 'Cozy interior scenes and recipes illustrated for a Scandinavian cookbook.', 'th' => 'ฉากภายในอบอุ่นและสูตรอาหารวาดประกอบสำหรับตำราอาหารสแกนดิเนเวีย'],
                    'description' => [
                        'en' => '<p>Winter Kitchen pairs Viktor\'s warm illustration style with traditional Scandinavian comfort food recipes. Each spread features a full-page illustration of a kitchen scene — steaming pots, frosted windows, candlelit tables — alongside a recipe for dishes like cinnamon buns, pea soup, and saffron bread.</p><p>The book captures the concept of "mys" (the Swedish cousin of hygge) through carefully observed details: a pair of wool socks by the stove, a cat curled on a chair, snow falling outside. It was nominated for the Swedish Design Award.</p>',
                        'th' => '<p>ครัวฤดูหนาวจับคู่สไตล์ภาพประกอบอบอุ่นของวิกเตอร์กับสูตรอาหารปลอบใจแบบสแกนดิเนเวียดั้งเดิม แต่ละหน้าคู่มีภาพประกอบเต็มหน้าของฉากครัว — หม้อที่ส่งไอร้อน หน้าต่างเป็นน้ำแข็ง โต๊ะจุดเทียน — ควบคู่กับสูตรอาหารเช่นขนมปังอบเชย ซุปถั่ว และขนมปังหญ้าฝรั่น</p><p>หนังสือจับแนวคิด "mys" (ญาติสวีเดนของ hygge) ผ่านรายละเอียดที่สังเกตอย่างละเอียด: ถุงเท้าขนสัตว์คู่หนึ่งข้างเตา แมวขดอยู่บนเก้าอี้ หิมะตกข้างนอก ได้รับการเสนอชื่อเข้าชิงรางวัล Swedish Design Award</p>',
                    ],
                    'cover_image' => 'works/viktor-holm/winter-kitchen-cover.jpg',
                    'thumbnail_image' => 'works/viktor-holm/winter-kitchen-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Carmen Reyes' => [
                [
                    'title' => ['en' => 'Muros Vivos', 'th' => 'กำแพงมีชีวิต'],
                    'short_description' => ['en' => 'Documentation of large-scale murals painted across Latin American cities.', 'th' => 'บันทึกจิตรกรรมฝาผนังขนาดใหญ่ที่วาดทั่วเมืองในละตินอเมริกา'],
                    'description' => [
                        'en' => '<p>Muros Vivos (Living Walls) is both a mural project and a photographic record. Over two years, Carmen painted twelve monumental walls in Mexico City, Oaxaca, Bogota, and Lima — each one a collaboration with the local community, incorporating neighborhood stories and regional folklore into her signature style of layered pattern and surrealist figuration.</p><p>The accompanying art book includes process photography, interviews with community members, and essays on the social role of public art in Latin America.</p>',
                        'th' => '<p>Muros Vivos (กำแพงมีชีวิต) เป็นทั้งโปรเจกต์จิตรกรรมฝาผนังและบันทึกภาพถ่าย ตลอดสองปี คาร์เมนวาดผนังขนาดใหญ่สิบสองแห่งในเม็กซิโกซิตี้ โออาซากา โบโกตา และลิมา — แต่ละแห่งเป็นความร่วมมือกับชุมชนท้องถิ่น นำเรื่องราวในละแวกบ้านและตำนานพื้นบ้านมาผสมผสานในสไตล์เฉพาะตัวของเธอที่เป็นลวดลายซ้อนชั้นและภาพเหมือนเซอร์เรียลิสต์</p><p>หนังสือศิลปะประกอบรวมภาพถ่ายกระบวนการทำงาน บทสัมภาษณ์สมาชิกชุมชน และบทความเกี่ยวกับบทบาททางสังคมของศิลปะสาธารณะในละตินอเมริกา</p>',
                    ],
                    'cover_image' => 'works/carmen-reyes/muros-vivos-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/muros-vivos-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => ['en' => 'Alebrijes Reimagined', 'th' => 'อเลบริเฮสจินตนาการใหม่'],
                    'short_description' => ['en' => 'Fantastical spirit animals from Oaxacan folk art, translated into mixed-media collage.', 'th' => 'สัตว์วิญญาณมหัศจรรย์จากศิลปะพื้นบ้านโออาซากัน แปลงเป็นคอลลาจสื่อผสม'],
                    'description' => [
                        'en' => '<p>Alebrijes — the brightly painted fantastical creatures of Oaxacan folk art — have always captivated Carmen. In this series, she reimagines the tradition through her own mixed-media lens: part screen print, part painted paper collage, part digital manipulation.</p><p>The resulting creatures are wilder and stranger than their folk-art ancestors, combining animal, plant, and mechanical elements in compositions that feel both ancient and futuristic. The series was exhibited at MUAC in Mexico City.</p>',
                        'th' => '<p>อเลบริเฮส — สิ่งมีชีวิตมหัศจรรย์สีสดใสจากศิลปะพื้นบ้านโออาซากัน — ดึงดูดใจคาร์เมนมาตลอด ในชุดนี้เธอจินตนาการประเพณีใหม่ผ่านเลนส์สื่อผสมของตัวเอง: ส่วนหนึ่งซิลค์สกรีน ส่วนหนึ่งคอลลาจกระดาษทาสี ส่วนหนึ่งปรับแต่งดิจิทัล</p><p>สิ่งมีชีวิตที่ได้ป่าเถื่อนและแปลกประหลาดกว่าบรรพบุรุษศิลปะพื้นบ้าน ผสมผสานองค์ประกอบสัตว์ พืช และเครื่องจักรในองค์ประกอบที่ให้ความรู้สึกทั้งโบราณและอนาคต ชุดนี้จัดแสดงที่ MUAC ในเม็กซิโกซิตี้</p>',
                    ],
                    'cover_image' => 'works/carmen-reyes/alebrijes-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/alebrijes-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Frontera', 'th' => 'พรมแดน'],
                    'short_description' => ['en' => 'A visual essay on borders, migration, and belonging in the Americas.', 'th' => 'เรียงความภาพว่าด้วยพรมแดน การอพยพ และการเป็นส่วนหนึ่งในทวีปอเมริกา'],
                    'description' => [
                        'en' => '<p>Frontera is Carmen\'s most personal work — a large-scale collage series exploring the experiences of migration across the US-Mexico border. Using fragments of maps, legal documents, family photographs, and hand-painted elements, she constructs layered narratives that resist simple categorization.</p><p>The series was developed during a residency at the Headlands Center for the Arts in San Francisco and has been exhibited at the Museum of Contemporary Art in Los Angeles.</p>',
                        'th' => '<p>Frontera เป็นผลงานที่เป็นส่วนตัวที่สุดของคาร์เมน — ชุดคอลลาจขนาดใหญ่ที่สำรวจประสบการณ์การอพยพข้ามพรมแดนสหรัฐ-เม็กซิโก ใช้ชิ้นส่วนแผนที่ เอกสารกฎหมาย ภาพถ่ายครอบครัว และองค์ประกอบที่วาดด้วยมือ เธอสร้างเรื่องเล่าหลายชั้นที่ต้านทานการจัดหมวดหมู่ง่ายๆ</p><p>ชุดนี้พัฒนาระหว่างเป็นศิลปินประจำที่ Headlands Center for the Arts ในซานฟรานซิสโก และจัดแสดงที่ Museum of Contemporary Art ในลอสแอนเจลิส</p>',
                    ],
                    'cover_image' => 'works/carmen-reyes/frontera-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/frontera-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Theo Blackwell' => [
                [
                    'title' => ['en' => 'The Lamplighter', 'th' => 'คนจุดตะเกียง'],
                    'short_description' => ['en' => 'A brooding graphic novel set in the gaslit streets of Victorian Manchester.', 'th' => 'กราฟิกโนเวลมืดหม่นในถนนแสงตะเกียงแก๊สของแมนเชสเตอร์ยุควิกตอเรีย'],
                    'description' => [
                        'en' => '<p>"The Lamplighter" follows Elias Crowe, the last gas lamplighter in a rapidly electrifying Manchester, who discovers that the creatures living in the city\'s shadows depend on the old gaslight to survive. As electric lamps spread through the streets, the shadow creatures grow desperate — and dangerous.</p><p>Rendered entirely in brush and ink with no gray tones, the book creates an oppressive chiaroscuro atmosphere that perfectly matches its gothic narrative. It won the British Comic Award and was adapted for BBC Radio 4.</p>',
                        'th' => '<p>"คนจุดตะเกียง" ติดตามอีเลียส โครว์ คนจุดตะเกียงแก๊สคนสุดท้ายในแมนเชสเตอร์ที่กำลังเปลี่ยนผ่านสู่ยุคไฟฟ้า ผู้ค้นพบว่าสิ่งมีชีวิตที่อาศัยในเงาของเมืองต้องพึ่งพาแสงตะเกียงแก๊สเก่าเพื่อความอยู่รอด เมื่อโคมไฟฟ้าแพร่กระจายไปตามท้องถนน สิ่งมีชีวิตแห่งเงายิ่งสิ้นหวัง — และอันตราย</p><p>วาดทั้งหมดด้วยพู่กันและหมึกโดยไม่มีโทนเทา หนังสือสร้างบรรยากาศคิอาโรสกูโรอันหนักอึ้งที่เข้ากันอย่างสมบูรณ์กับเรื่องเล่าแบบโกธิก ได้รับรางวัล British Comic Award และถูกดัดแปลงสำหรับ BBC Radio 4</p>',
                    ],
                    'cover_image' => 'works/theo-blackwell/lamplighter-cover.jpg',
                    'thumbnail_image' => 'works/theo-blackwell/lamplighter-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Soot & Sparrows', 'th' => 'เขม่าและนกกระจอก'],
                    'short_description' => ['en' => 'Short comics exploring the hidden wildlife of industrial Northern England.', 'th' => 'คอมิกสั้นสำรวจสัตว์ป่าที่ซ่อนตัวในภาคเหนืออุตสาหกรรมของอังกฤษ'],
                    'description' => [
                        'en' => '<p>Soot & Sparrows is a collection of short-form comics, each between four and twelve pages, that document the wildlife surviving in the post-industrial landscapes of Northern England. Foxes in abandoned factories, peregrine falcons nesting on mill chimneys, otters returning to once-polluted rivers.</p><p>Theo\'s stark ink style lends an unexpected grandeur to these small, resilient creatures. The collection was serialized in The Guardian\'s weekend magazine before being published as a standalone volume.</p>',
                        'th' => '<p>เขม่าและนกกระจอกเป็นรวมคอมิกสั้น แต่ละเรื่องยาวสี่ถึงสิบสองหน้า บันทึกสัตว์ป่าที่อยู่รอดในภูมิทัศน์หลังอุตสาหกรรมของภาคเหนืออังกฤษ จิ้งจอกในโรงงานร้าง เหยี่ยวเพเรกรินทำรังบนปล่องโรงสี นากกลับมายังแม่น้ำที่เคยปนเปื้อน</p><p>สไตล์หมึกเข้มข้นของธีโอมอบความยิ่งใหญ่อย่างไม่คาดคิดให้สิ่งมีชีวิตเล็กๆ ที่แข็งแกร่งเหล่านี้ ผลงานรวมตีพิมพ์เป็นตอนในนิตยสารสุดสัปดาห์ของ The Guardian ก่อนตีพิมพ์เป็นเล่มเดี่ยว</p>',
                    ],
                    'cover_image' => 'works/theo-blackwell/soot-sparrows-cover.jpg',
                    'thumbnail_image' => 'works/theo-blackwell/soot-sparrows-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Suki Patel' => [
                [
                    'title' => ['en' => 'Draped', 'th' => 'พลิ้วผ้า'],
                    'short_description' => ['en' => 'Fashion illustrations exploring the art of the sari across generations.', 'th' => 'ภาพประกอบแฟชั่นสำรวจศิลปะการนุ่งส่าหรีข้ามรุ่น'],
                    'description' => [
                        'en' => '<p>Draped is a deeply personal project in which Suki illustrates the many ways a sari can be worn — from her grandmother\'s traditional Gujarati draping to contemporary fashion-forward interpretations by young designers in Mumbai and London.</p><p>The illustrations use flowing ink lines and transparent watercolor washes to capture the movement and weight of six yards of fabric. Each illustration is accompanied by a short text about the wearer and her relationship to the garment. The series was exhibited at the V&A as part of their textiles program.</p>',
                        'th' => '<p>พลิ้วผ้าเป็นโปรเจกต์ส่วนตัวอย่างลึกซึ้งที่ซูกิวาดวิธีนุ่งส่าหรีหลากหลายแบบ — ตั้งแต่การพันแบบคุชราตดั้งเดิมของคุณยาย จนถึงการตีความแฟชั่นล้ำสมัยโดยนักออกแบบรุ่นใหม่ในมุมไบและลอนดอน</p><p>ภาพประกอบใช้เส้นหมึกลื่นไหลและสีน้ำล้างโปร่งใสจับความเคลื่อนไหวและน้ำหนักของผ้าหกหลา แต่ละภาพมีข้อความสั้นเกี่ยวกับผู้สวมใส่และความสัมพันธ์ของเธอกับเครื่องแต่งกาย ชุดนี้จัดแสดงที่ V&A เป็นส่วนหนึ่งของโปรแกรมสิ่งทอ</p>',
                    ],
                    'cover_image' => 'works/suki-patel/draped-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/draped-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => ['en' => 'Runway Ink', 'th' => 'หมึกรันเวย์'],
                    'short_description' => ['en' => 'Live fashion-week drawings capturing the energy of the catwalk in real time.', 'th' => 'ภาพวาดสดงานแฟชั่นวีคจับพลังงานของแคตวอล์กแบบเรียลไทม์'],
                    'description' => [
                        'en' => '<p>Runway Ink collects Suki\'s best live drawings from three years of fashion weeks in London, Milan, Paris, and Mumbai. Working with brush pen and a pocket watercolor set, she captures models in motion — the swing of a coat, the flash of an embroidered hem — in sketches that take between thirty seconds and three minutes.</p><p>The resulting drawings have an energy and spontaneity that fashion photography often lacks. Selected pieces were commissioned by Hermès for their store windows in London.</p>',
                        'th' => '<p>หมึกรันเวย์รวบรวมภาพวาดสดที่ดีที่สุดของซูกิจากสามปีของงานแฟชั่นวีคในลอนดอน มิลาน ปารีส และมุมไบ ทำงานด้วยปากกาพู่กันและชุดสีน้ำพกพา เธอจับนางแบบในความเคลื่อนไหว — การแกว่งของเสื้อคลุม แสงวาบของชายเสื้อปัก — ในภาพสเก็ตช์ที่ใช้เวลาสามสิบวินาทีถึงสามนาที</p><p>ภาพวาดที่ได้มีพลังงานและความเป็นธรรมชาติที่การถ่ายภาพแฟชั่นมักขาด ผลงานบางชิ้นได้รับมอบหมายจาก Hermès สำหรับหน้าต่างร้านค้าในลอนดอน</p>',
                    ],
                    'cover_image' => 'works/suki-patel/runway-ink-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/runway-ink-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Thread & Memory', 'th' => 'ด้ายและความทรงจำ'],
                    'short_description' => ['en' => 'Mixed-media works linking South Asian textile heritage with contemporary fashion.', 'th' => 'ผลงานสื่อผสมเชื่อมมรดกสิ่งทอเอเชียใต้กับแฟชั่นร่วมสมัย'],
                    'description' => [
                        'en' => '<p>Thread & Memory combines Suki\'s illustration practice with actual textile fragments — swatches of vintage sari silk, hand-embroidered patches, block-printed cotton — collaged into large-format mixed-media works. Each piece pairs a fashion illustration of a contemporary outfit with the historical textile that inspired it.</p><p>The series was shown at the Design Museum in London and featured in Wallpaper magazine\'s annual design awards.</p>',
                        'th' => '<p>ด้ายและความทรงจำผสมผสานงานภาพประกอบของซูกิกับชิ้นส่วนสิ่งทอจริง — ตัวอย่างผ้าไหมส่าหรีวินเทจ แผ่นปักมือ ผ้าฝ้ายพิมพ์บล็อก — คอลลาจเป็นผลงานสื่อผสมขนาดใหญ่ แต่ละชิ้นจับคู่ภาพประกอบแฟชั่นของชุดร่วมสมัยกับสิ่งทอประวัติศาสตร์ที่เป็นแรงบันดาลใจ</p><p>ชุดนี้จัดแสดงที่ Design Museum ในลอนดอน และได้รับการนำเสนอในรางวัลการออกแบบประจำปีของนิตยสาร Wallpaper</p>',
                    ],
                    'cover_image' => 'works/suki-patel/thread-memory-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/thread-memory-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Oscar Lindgren' => [
                [
                    'title' => ['en' => 'Stockholm in Ink', 'th' => 'สตอกโฮล์มในหมึก'],
                    'short_description' => ['en' => 'A year-long visual diary of Stockholm drawn entirely on location.', 'th' => 'ไดอารีภาพตลอดทั้งปีของสตอกโฮล์มที่วาดในสถานที่จริงทั้งหมด'],
                    'description' => [
                        'en' => '<p>Stockholm in Ink is Oscar\'s most ambitious sketchbook project — a complete visual year of his home city, drawn on location in every season and every kind of weather. From the frozen archipelago in January to the endless midsummer light, the book captures the character of Stockholm\'s neighborhoods through hundreds of pen-and-ink drawings.</p><p>The project was published by Norstedts and became a bestseller in Sweden, praised for offering a more intimate and personal portrait of the city than any guidebook or photograph.</p>',
                        'th' => '<p>สตอกโฮล์มในหมึกเป็นโปรเจกต์สมุดสเก็ตช์ที่ทะเยอทะยานที่สุดของออสการ์ — หนึ่งปีเต็มทางภาพของเมืองบ้านเกิด วาดในสถานที่จริงทุกฤดูกาลและทุกสภาพอากาศ ตั้งแต่หมู่เกาะที่แข็งตัวในเดือนมกราคมจนถึงแสงกลางฤดูร้อนที่ไม่มีวันสิ้นสุด หนังสือจับตัวตนของย่านต่างๆ ในสตอกโฮล์มผ่านภาพวาดปากกาและหมึกนับร้อยชิ้น</p><p>โปรเจกต์ตีพิมพ์โดย Norstedts และกลายเป็นหนังสือขายดีในสวีเดน ได้รับคำชมว่านำเสนอภาพเหมือนของเมืองที่เป็นส่วนตัวและใกล้ชิดมากกว่าหนังสือนำเที่ยวหรือภาพถ่ายใดๆ</p>',
                    ],
                    'cover_image' => 'works/oscar-lindgren/stockholm-ink-cover.jpg',
                    'thumbnail_image' => 'works/oscar-lindgren/stockholm-ink-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => ['en' => 'Bridges of Europe', 'th' => 'สะพานแห่งยุโรป'],
                    'short_description' => ['en' => 'Architectural sketches of iconic and forgotten bridges across the continent.', 'th' => 'ภาพสเก็ตช์สถาปัตยกรรมของสะพานอันเป็นสัญลักษณ์และที่ถูกลืมทั่วทวีป'],
                    'description' => [
                        'en' => '<p>Bridges of Europe documents fifty bridges across fifteen countries — from the Ponte Vecchio to a crumbling Soviet-era footbridge in rural Latvia. Oscar\'s detailed pen-and-ink renderings capture not just the engineering but the personality of each structure: the patina of age, the graffiti, the way light falls through the arches.</p><p>The project was supported by a travel grant from the Swedish Arts Council and exhibited at the Architecture Museum in Stockholm.</p>',
                        'th' => '<p>สะพานแห่งยุโรปบันทึกสะพานห้าสิบแห่งในสิบห้าประเทศ — จากปอนเตเวกคิโอถึงสะพานคนเดินยุคโซเวียตที่กำลังผุพังในชนบทลัตเวีย ภาพวาดปากกาและหมึกอันละเอียดของออสการ์จับไม่เพียงวิศวกรรม แต่ยังบุคลิกของโครงสร้างแต่ละแห่ง: สนิมของกาลเวลา กราฟิตี วิธีที่แสงตกผ่านซุ้มโค้ง</p><p>โปรเจกต์ได้รับการสนับสนุนจากทุนการเดินทางของ Swedish Arts Council และจัดแสดงที่พิพิธภัณฑ์สถาปัตยกรรมในสตอกโฮล์ม</p>',
                    ],
                    'cover_image' => 'works/oscar-lindgren/bridges-europe-cover.jpg',
                    'thumbnail_image' => 'works/oscar-lindgren/bridges-europe-thumb.jpg',
                    'year' => 2024,
                ],
            ],
        ];

        $illustrators = Illustrator::all();

        foreach ($illustrators as $illustrator) {
            $englishName = $illustrator->getTranslation('name', 'en');
            if (isset($worksByIllustrator[$englishName])) {
                $works = $worksByIllustrator[$englishName];
                foreach ($works as $index => $workData) {
                    IllustratorWork::create(array_merge($workData, [
                        'illustrator_id' => $illustrator->id,
                        'sort_order' => $index + 1,
                        'status' => 'published',
                        'published_at' => now(),
                    ]));
                }
            }
        }
    }
}
