<?php

namespace Database\Seeders;

use App\Models\Illustrator;
use Illuminate\Database\Seeder;

class IllustratorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $illustrators = [
            [
                'name' => ['en' => 'Luna Fairweather', 'th' => 'ลูน่า แฟร์เวธเธอร์'],
                'title' => ['en' => 'Botanical Illustrator & Watercolorist', 'th' => 'นักวาดภาพพฤกษศาสตร์และสีน้ำ'],
                'short_bio' => ['en' => 'Luna transforms the quiet beauty of the natural world into luminous watercolor compositions that blur the line between scientific observation and fine art.', 'th' => 'ลูน่าเปลี่ยนความงามอันเงียบสงบของธรรมชาติให้กลายเป็นผลงานสีน้ำเปล่งประกายที่เลือนเส้นแบ่งระหว่างการสังเกตทางวิทยาศาสตร์กับวิจิตรศิลป์'],
                'full_bio' => [
                    'en' => '<p>Luna Fairweather discovered her passion for botanical illustration during childhood walks through the English countryside with her grandmother. After studying fine art at the Royal College of Art in London, she spent two years as an artist-in-residence at the Royal Botanic Gardens, Kew.</p><p>Her work has been featured in Nature Illustrated, The Guardian, and numerous botanical journals. Luna\'s paintings combine meticulous scientific accuracy with an ethereal, almost dreamlike quality that has earned her a devoted following among collectors and nature enthusiasts alike.</p><p>When not painting, Luna tends her studio garden in the Cotswolds, where many of her subjects grow just steps from her easel.</p>',
                    'th' => '<p>ลูน่า แฟร์เวธเธอร์ค้นพบความหลงใหลในการวาดภาพพฤกษศาสตร์ระหว่างเดินเล่นในชนบทอังกฤษกับคุณยายตั้งแต่เด็ก หลังจากเรียนวิจิตรศิลป์ที่ Royal College of Art ในลอนดอน เธอใช้เวลาสองปีเป็นศิลปินประจำที่สวนพฤกษศาสตร์หลวงคิว</p><p>ผลงานของเธอได้รับการตีพิมพ์ใน Nature Illustrated, The Guardian และวารสารพฤกษศาสตร์อีกมากมาย ภาพวาดของลูน่าผสมผสานความแม่นยำทางวิทยาศาสตร์อย่างพิถีพิถันเข้ากับคุณภาพอันเหนือจริงคล้ายความฝัน จนทำให้เธอมีผู้ติดตามที่หลงใหลทั้งในหมู่นักสะสมและผู้รักธรรมชาติ</p><p>เมื่อไม่ได้วาดภาพ ลูน่าดูแลสวนในสตูดิโอของเธอที่คอตส์โวลด์ส ซึ่งพืชพรรณที่เป็นแบบหลายชนิดเติบโตอยู่ห่างจากขาตั้งเพียงไม่กี่ก้าว</p>',
                ],
                'profile_image' => 'illustrators/luna-fairweather/profile.jpg',
                'cover_image' => 'illustrators/luna-fairweather/cover.jpg',
                'website_url' => 'https://lunafairweather.art',
                'facebook_url' => 'https://facebook.com/lunafairweatherart',
                'instagram_url' => 'https://instagram.com/lunafairweather',
                'sort_order' => 1,
            ],
            [
                'name' => ['en' => 'Kenji Nakamura', 'th' => 'เคนจิ นากามูระ'],
                'title' => ['en' => 'Concept Artist & Digital Painter', 'th' => 'คอนเซ็ปต์อาร์ติสต์และจิตรกรดิจิทัล'],
                'short_bio' => ['en' => 'Kenji builds sprawling sci-fi worlds and mythic landscapes from a studio in Tokyo, bringing cinematic scale to every brushstroke.', 'th' => 'เคนจิสร้างโลกไซไฟอันกว้างใหญ่และทิวทัศน์ตำนานจากสตูดิโอในโตเกียว นำความยิ่งใหญ่ระดับภาพยนตร์มาสู่ทุกฝีแปรง'],
                'full_bio' => [
                    'en' => '<p>Kenji Nakamura grew up immersed in the visual culture of manga, anime, and tokusatsu films. He studied digital media at Tama Art University before joining a leading game studio as a concept artist, where he helped shape the visual identity of several award-winning titles.</p><p>Now working independently, Kenji creates expansive worldbuilding projects that blend Japanese folklore with futuristic technology. His series "Neon Shrines" — depicting Shinto temples reimagined in a cyberpunk metropolis — went viral and has been exhibited in galleries across Asia and Europe.</p><p>Kenji is a regular speaker at illustration conferences and mentors emerging artists through his popular online workshops.</p>',
                    'th' => '<p>เคนจิ นากามูระเติบโตมากับวัฒนธรรมทางภาพของมังงะ อนิเมะ และภาพยนตร์โทคุซัทสึ เขาเรียนสื่อดิจิทัลที่มหาวิทยาลัยศิลปะทามะ ก่อนเข้าร่วมสตูดิโอเกมชั้นนำในฐานะคอนเซ็ปต์อาร์ติสต์ ซึ่งเขาช่วยสร้างอัตลักษณ์ทางภาพให้กับเกมที่ได้รับรางวัลหลายเรื่อง</p><p>ปัจจุบันทำงานอิสระ เคนจิสร้างโปรเจกต์สร้างโลกที่ผสมผสานตำนานญี่ปุ่นเข้ากับเทคโนโลยีแห่งอนาคต ซีรีส์ "Neon Shrines" ของเขา ซึ่งจินตนาการศาลเจ้าชินโตใหม่ในมหานครไซเบอร์พังก์ กลายเป็นไวรัลและจัดแสดงในแกลเลอรีทั่วเอเชียและยุโรป</p><p>เคนจิเป็นวิทยากรประจำในงานสัมมนาภาพประกอบ และเป็นที่ปรึกษาให้ศิลปินรุ่นใหม่ผ่านเวิร์กช็อปออนไลน์ยอดนิยมของเขา</p>',
                ],
                'profile_image' => 'illustrators/kenji-nakamura/profile.jpg',
                'cover_image' => 'illustrators/kenji-nakamura/cover.jpg',
                'website_url' => 'https://kenjinakamura.com',
                'facebook_url' => 'https://facebook.com/kenjinakamuraart',
                'instagram_url' => 'https://instagram.com/kenji.nakamura',
                'sort_order' => 2,
            ],
            [
                'name' => ['en' => 'Amara Osei-Bonsu', 'th' => 'อมารา โอเซ-บอนซู'],
                'title' => ['en' => 'Editorial Illustrator & Printmaker', 'th' => 'นักวาดภาพประกอบบทความและช่างพิมพ์ศิลป์'],
                'short_bio' => ['en' => 'Amara\'s bold graphic style and rich color palettes bring contemporary African narratives to the pages of the world\'s leading publications.', 'th' => 'สไตล์กราฟิกอันโดดเด่นและจานสีอันอุดมสมบูรณ์ของอมารานำเรื่องเล่าแอฟริกันร่วมสมัยมาสู่หน้าสิ่งพิมพ์ชั้นนำของโลก'],
                'full_bio' => [
                    'en' => '<p>Born in Accra and raised between Ghana and Brooklyn, Amara Osei-Bonsu draws on both her West African heritage and her American upbringing to create illustrations that pulse with cultural energy and social commentary.</p><p>After graduating from Parsons School of Design, she quickly established herself in the editorial world, producing covers and feature illustrations for The New Yorker, TIME, and Vanity Fair. Her printmaking practice runs in parallel — limited-edition linocuts and risograph prints that explore identity, migration, and belonging.</p><p>Amara\'s work has been recognized by the Society of Illustrators, American Illustration, and Communication Arts. She currently teaches illustration at Pratt Institute.</p>',
                    'th' => '<p>เกิดที่อักกราและเติบโตระหว่างกานากับบรูคลิน อมารา โอเซ-บอนซู นำทั้งมรดกทางวัฒนธรรมแอฟริกาตะวันตกและการเลี้ยงดูแบบอเมริกันมาสร้างภาพประกอบที่เต้นเป็นจังหวะด้วยพลังทางวัฒนธรรมและการวิพากษ์สังคม</p><p>หลังจบการศึกษาจาก Parsons School of Design เธอสร้างชื่อในวงการบรรณาธิการอย่างรวดเร็ว ผลิตปกและภาพประกอบบทความให้ The New Yorker, TIME และ Vanity Fair งานพิมพ์ศิลป์ของเธอดำเนินควบคู่กัน ได้แก่ ลิโนคัตและริโซกราฟพิมพ์จำนวนจำกัดที่สำรวจอัตลักษณ์ การอพยพ และการเป็นส่วนหนึ่ง</p><p>ผลงานของอมาราได้รับการยกย่องจาก Society of Illustrators, American Illustration และ Communication Arts ปัจจุบันเธอสอนวิชาภาพประกอบที่ Pratt Institute</p>',
                ],
                'profile_image' => 'illustrators/amara-osei-bonsu/profile.jpg',
                'cover_image' => 'illustrators/amara-osei-bonsu/cover.jpg',
                'website_url' => 'https://amaraoseibonsu.com',
                'facebook_url' => 'https://facebook.com/amaraillustrates',
                'instagram_url' => 'https://instagram.com/amara.osei',
                'sort_order' => 3,
            ],
            [
                'name' => ['en' => 'Viktor Holm', 'th' => 'วิกเตอร์ โฮล์ม'],
                'title' => ['en' => 'Children\'s Book Illustrator', 'th' => 'นักวาดภาพประกอบหนังสือเด็ก'],
                'short_bio' => ['en' => 'Viktor crafts whimsical, warmly textured picture books that have delighted young readers and their parents across Scandinavia and beyond.', 'th' => 'วิกเตอร์สร้างสรรค์หนังสือภาพที่แปลกตาและอบอุ่น สร้างความสุขให้นักอ่านตัวน้อยและผู้ปกครองทั่วสแกนดิเนเวียและที่อื่นๆ'],
                'full_bio' => [
                    'en' => '<p>Viktor Holm studied illustration at Konstfack in Stockholm and immediately fell in love with the picture-book format — a deceptively simple art form that demands storytelling precision in every spread.</p><p>Over the past eight years, Viktor has illustrated more than twenty children\'s books, collaborating with authors in Swedish, Norwegian, and English. His characters — often curious animals navigating big emotions — are rendered in a soft gouache style with hand-drawn textures that feel like a favorite blanket.</p><p>His adaptation of a classic Swedish folktale won the Elsa Beskow Award, and his work has been selected for the Bologna Children\'s Book Fair illustration exhibition three times. Viktor lives in Gothenburg with his partner, two children, and a very opinionated cat named Fiskpinne.</p>',
                    'th' => '<p>วิกเตอร์ โฮล์มเรียนภาพประกอบที่ Konstfack ในสตอกโฮล์ม และตกหลุมรักรูปแบบหนังสือภาพทันที — ศิลปะที่ดูเรียบง่ายแต่ต้องการความแม่นยำในการเล่าเรื่องทุกหน้าคู่</p><p>ตลอดแปดปีที่ผ่านมา วิกเตอร์วาดภาพประกอบหนังสือเด็กมากกว่ายี่สิบเล่ม ร่วมงานกับนักเขียนในภาษาสวีเดน นอร์เวย์ และอังกฤษ ตัวละครของเขา ซึ่งมักเป็นสัตว์ช่างสงสัยที่กำลังเผชิญกับอารมณ์ใหญ่ๆ วาดด้วยสีกวอชนุ่มนวลพร้อมพื้นผิวลายมือที่ให้ความรู้สึกอบอุ่นเหมือนผ้าห่มผืนโปรด</p><p>ผลงานดัดแปลงนิทานพื้นบ้านสวีเดนคลาสสิกของเขาได้รับรางวัล Elsa Beskow Award และผลงานได้รับคัดเลือกให้แสดงในนิทรรศการภาพประกอบของงาน Bologna Children\'s Book Fair ถึงสามครั้ง วิกเตอร์อาศัยอยู่ในเมืองโกเธนเบิร์กกับคู่ชีวิต ลูกสองคน และแมวจอมมีความเห็นชื่อ Fiskpinne</p>',
                ],
                'profile_image' => 'illustrators/viktor-holm/profile.jpg',
                'cover_image' => 'illustrators/viktor-holm/cover.jpg',
                'website_url' => 'https://viktorholm.se',
                'facebook_url' => 'https://facebook.com/viktorholmillustration',
                'instagram_url' => 'https://instagram.com/viktorholm',
                'sort_order' => 4,
            ],
            [
                'name' => ['en' => 'Carmen Reyes', 'th' => 'คาร์เมน เรเยส'],
                'title' => ['en' => 'Muralist & Mixed-Media Artist', 'th' => 'จิตรกรฝาผนังและศิลปินสื่อผสม'],
                'short_bio' => ['en' => 'Carmen paints monumental murals and layered collage works that weave Latin American mythology into the fabric of urban landscapes.', 'th' => 'คาร์เมนวาดจิตรกรรมฝาผนังขนาดใหญ่และผลงานคอลลาจหลายชั้นที่ถักทอตำนานละตินอเมริกาเข้ากับภูมิทัศน์เมือง'],
                'full_bio' => [
                    'en' => '<p>Carmen Reyes grew up in Mexico City surrounded by the legacy of the great muralists — Rivera, Orozco, Siqueiros. But rather than replicate their style, she forged her own visual language: a vibrant collision of folk art motifs, street culture, and surrealist imagery.</p><p>After studying visual arts at UNAM, Carmen began painting walls across Latin America, transforming neglected urban spaces into kaleidoscopic narratives. Her studio practice centers on large-scale mixed-media collages that combine painting, screen printing, and found materials.</p><p>Carmen\'s murals can be found in Mexico City, Bogota, Los Angeles, and Berlin. She was named one of Forbes Mexico\'s "50 Most Creative" and recently completed a permanent installation at the Museo de Arte Moderno.</p>',
                    'th' => '<p>คาร์เมน เรเยสเติบโตในเม็กซิโกซิตี้ท่ามกลางมรดกของจิตรกรฝาผนังผู้ยิ่งใหญ่ — ริเวรา โอรอซโก ซิเกโรส แต่แทนที่จะลอกเลียนสไตล์ของพวกเขา เธอสร้างภาษาภาพของตัวเอง: การปะทะกันอย่างสดใสของลวดลายศิลปะพื้นบ้าน วัฒนธรรมริมถนน และจินตภาพเซอร์เรียลิสต์</p><p>หลังเรียนทัศนศิลป์ที่ UNAM คาร์เมนเริ่มวาดผนังทั่วละตินอเมริกา เปลี่ยนพื้นที่เมืองที่ถูกละเลยให้กลายเป็นเรื่องเล่าอันเจิดจ้า งานสตูดิโอของเธอเน้นคอลลาจสื่อผสมขนาดใหญ่ที่รวมจิตรกรรม ซิลค์สกรีน และวัสดุที่พบเจอ</p><p>จิตรกรรมฝาผนังของคาร์เมนพบได้ในเม็กซิโกซิตี้ โบโกตา ลอสแอนเจลิส และเบอร์ลิน เธอได้รับเลือกเป็นหนึ่งใน "50 คนที่สร้างสรรค์ที่สุด" ของ Forbes Mexico และเพิ่งเสร็จสิ้นการติดตั้งถาวรที่ Museo de Arte Moderno</p>',
                ],
                'profile_image' => 'illustrators/carmen-reyes/profile.jpg',
                'cover_image' => 'illustrators/carmen-reyes/cover.jpg',
                'website_url' => 'https://carmenreyes.mx',
                'facebook_url' => 'https://facebook.com/carmenreyesarte',
                'instagram_url' => 'https://instagram.com/carmen.reyes.art',
                'sort_order' => 5,
            ],
            [
                'name' => ['en' => 'Theo Blackwell', 'th' => 'ธีโอ แบล็กเวลล์'],
                'title' => ['en' => 'Sequential Artist & Graphic Novelist', 'th' => 'ศิลปินลำดับภาพและนักเขียนกราฟิกโนเวล'],
                'short_bio' => ['en' => 'Theo tells haunting, atmospheric stories through ink-heavy graphic novels that have redefined independent comics in the UK.', 'th' => 'ธีโอเล่าเรื่องราวบรรยากาศลึกลับผ่านกราฟิกโนเวลเข้มข้นด้วยหมึกที่นิยามใหม่ให้คอมิกอิสระในสหราชอาณาจักร'],
                'full_bio' => [
                    'en' => '<p>Theo Blackwell spent his teenage years photocopying handmade zines and selling them at punk shows in Manchester. That DIY ethos still drives his work, even as his audience has grown from dozens to hundreds of thousands.</p><p>His debut graphic novel, "The Lamplighter," was a moody noir set in Victorian Manchester that won the British Comic Award and was longlisted for the Costa Prize. Since then, Theo has produced a steady stream of critically acclaimed books that explore memory, place, and the uncanny — always in stark black-and-white ink with an almost woodcut-like intensity.</p><p>Theo also creates short-form comics for The Guardian and contributes cover art for independent publishers. He runs a small press, Gaslight Books, from his studio in Salford.</p>',
                    'th' => '<p>ธีโอ แบล็กเวลล์ใช้วัยรุ่นถ่ายเอกสารซีนทำมือและขายที่งานพังก์ในแมนเชสเตอร์ จิตวิญญาณ DIY นั้นยังคงขับเคลื่อนงานของเขา แม้ผู้ชมจะเติบโตจากหลักสิบเป็นหลักแสน</p><p>กราฟิกโนเวลเรื่องแรกของเขา "The Lamplighter" เป็นนัวร์มืดหม่นในแมนเชสเตอร์ยุควิกตอเรียที่ได้รับรางวัล British Comic Award และเข้ารอบยาวรางวัล Costa Prize หลังจากนั้น ธีโอผลิตหนังสือที่ได้รับคำชมจากนักวิจารณ์อย่างต่อเนื่อง สำรวจเรื่องความทรงจำ สถานที่ และสิ่งเหนือธรรมชาติ — ด้วยหมึกขาวดำอันเข้มข้นที่มีความรู้สึกเหมือนภาพแกะไม้</p><p>ธีโอยังสร้างคอมิกสั้นให้ The Guardian และออกแบบปกให้สำนักพิมพ์อิสระ เขาดำเนินสำนักพิมพ์เล็กๆ ชื่อ Gaslight Books จากสตูดิโอในซอลฟอร์ด</p>',
                ],
                'profile_image' => 'illustrators/theo-blackwell/profile.jpg',
                'cover_image' => 'illustrators/theo-blackwell/cover.jpg',
                'website_url' => 'https://theoblackwell.co.uk',
                'facebook_url' => 'https://facebook.com/theoblackwellcomics',
                'instagram_url' => 'https://instagram.com/theo.blackwell',
                'sort_order' => 6,
            ],
            [
                'name' => ['en' => 'Suki Patel', 'th' => 'ซูกิ พาเทล'],
                'title' => ['en' => 'Fashion Illustrator & Textile Designer', 'th' => 'นักวาดภาพประกอบแฟชั่นและนักออกแบบสิ่งทอ'],
                'short_bio' => ['en' => 'Suki\'s fluid ink-and-wash fashion illustrations capture movement, fabric, and personality with effortless elegance.', 'th' => 'ภาพประกอบแฟชั่นด้วยหมึกและสีล้างอันลื่นไหลของซูกิจับความเคลื่อนไหว ผ้า และบุคลิกภาพด้วยความสง่างามอย่างเป็นธรรมชาติ'],
                'full_bio' => [
                    'en' => '<p>Suki Patel studied textile design at Central Saint Martins before pivoting to illustration, where she discovered she could channel her love of fashion into a more personal artistic practice. Her loose, gestural ink drawings — often finished with washes of watercolor or digital color — have become a signature style sought after by luxury brands and fashion magazines.</p><p>She has created illustrations for Vogue India, Harper\'s Bazaar, Hermès, and Liberty London. Her live drawing performances at fashion weeks in London, Milan, and Mumbai bring an immediacy and spontaneity that photography cannot match.</p><p>Beyond commercial work, Suki creates personal series exploring the intersection of South Asian textile traditions and contemporary fashion, exhibited at the V&A and the Design Museum.</p>',
                    'th' => '<p>ซูกิ พาเทลเรียนออกแบบสิ่งทอที่ Central Saint Martins ก่อนหันมาทำภาพประกอบ ซึ่งเธอค้นพบว่าสามารถถ่ายทอดความรักในแฟชั่นสู่การปฏิบัติศิลปะที่เป็นส่วนตัวมากขึ้น ภาพวาดหมึกแบบท่าทางอิสระของเธอ ซึ่งมักตกแต่งด้วยสีน้ำหรือสีดิจิทัล กลายเป็นสไตล์เฉพาะตัวที่แบรนด์หรูและนิตยสารแฟชั่นต้องการ</p><p>เธอสร้างภาพประกอบให้ Vogue India, Harper\'s Bazaar, Hermès และ Liberty London การแสดงวาดภาพสดของเธอในงานแฟชั่นวีคที่ลอนดอน มิลาน และมุมไบ นำความฉับไวและความเป็นธรรมชาติที่การถ่ายภาพไม่อาจเทียบได้</p><p>นอกเหนือจากงานเชิงพาณิชย์ ซูกิสร้างผลงานส่วนตัวที่สำรวจจุดตัดของประเพณีสิ่งทอเอเชียใต้กับแฟชั่นร่วมสมัย จัดแสดงที่ V&A และ Design Museum</p>',
                ],
                'profile_image' => 'illustrators/suki-patel/profile.jpg',
                'cover_image' => 'illustrators/suki-patel/cover.jpg',
                'website_url' => 'https://sukipatel.com',
                'facebook_url' => 'https://facebook.com/sukipatelillustration',
                'instagram_url' => 'https://instagram.com/sukipatel.draws',
                'sort_order' => 7,
            ],
            [
                'name' => ['en' => 'Oscar Lindgren', 'th' => 'ออสการ์ ลินด์เกรน'],
                'title' => ['en' => 'Architectural Illustrator & Urban Sketcher', 'th' => 'นักวาดภาพประกอบสถาปัตยกรรมและนักสเก็ตช์เมือง'],
                'short_bio' => ['en' => 'Oscar documents cities with pen and ink, transforming streetscapes and skylines into intricate, deeply personal visual journals.', 'th' => 'ออสการ์บันทึกเมืองด้วยปากกาและหมึก เปลี่ยนทิวทัศน์ถนนและเส้นขอบฟ้าให้กลายเป็นบันทึกภาพที่ละเอียดซับซ้อนและเป็นส่วนตัวอย่างลึกซึ้ง'],
                'full_bio' => [
                    'en' => '<p>Oscar Lindgren trained as an architect at KTH in Stockholm but found that he preferred drawing buildings to designing them. His pen-and-ink urban sketches — rendered on location in all weather — capture not just the geometry of the built environment but its atmosphere, its history, and the life that flows through it.</p><p>His sketchbooks from travels across forty countries have been published as three bestselling volumes, and his work has been featured in Monocle, Architectural Digest, and Wallpaper. Oscar is a founding member of the Urban Sketchers network in Scandinavia.</p><p>He leads popular sketching workshops and architectural drawing tours in European cities. When at home in Stockholm, Oscar teaches a course on visual storytelling in architecture at Beckmans College of Design.</p>',
                    'th' => '<p>ออสการ์ ลินด์เกรนเรียนสถาปัตยกรรมที่ KTH ในสตอกโฮล์ม แต่พบว่าเขาชอบวาดอาคารมากกว่าออกแบบ ภาพสเก็ตช์เมืองด้วยปากกาและหมึกของเขา ที่วาดในสถานที่จริงทุกสภาพอากาศ จับไม่เพียงเรขาคณิตของสิ่งแวดล้อมสรรค์สร้าง แต่ยังรวมถึงบรรยากาศ ประวัติศาสตร์ และชีวิตที่ไหลผ่าน</p><p>สมุดสเก็ตช์จากการเดินทางในกว่าสี่สิบประเทศได้รับการตีพิมพ์เป็นหนังสือขายดีสามเล่ม และผลงานได้รับการนำเสนอใน Monocle, Architectural Digest และ Wallpaper ออสการ์เป็นสมาชิกผู้ก่อตั้งเครือข่าย Urban Sketchers ในสแกนดิเนเวีย</p><p>เขานำเวิร์กช็อปสเก็ตช์และทัวร์วาดภาพสถาปัตยกรรมยอดนิยมในเมืองต่างๆ ของยุโรป เมื่ออยู่บ้านในสตอกโฮล์ม ออสการ์สอนวิชาการเล่าเรื่องผ่านภาพในสถาปัตยกรรมที่ Beckmans College of Design</p>',
                ],
                'profile_image' => 'illustrators/oscar-lindgren/profile.jpg',
                'cover_image' => 'illustrators/oscar-lindgren/cover.jpg',
                'website_url' => 'https://oscarlindgren.com',
                'facebook_url' => 'https://facebook.com/oscarlindgrensketches',
                'instagram_url' => 'https://instagram.com/oscar.lindgren',
                'sort_order' => 8,
            ],
        ];

        foreach ($illustrators as $data) {
            Illustrator::create(array_merge($data, [
                'status' => 'published',
                'published_at' => now(),
            ]));
        }
    }
}
