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
                'name' => 'Luna Fairweather',
                'title' => 'Botanical Illustrator & Watercolorist',
                'short_bio' => 'Luna transforms the quiet beauty of the natural world into luminous watercolor compositions that blur the line between scientific observation and fine art.',
                'full_bio' => '<p>Luna Fairweather discovered her passion for botanical illustration during childhood walks through the English countryside with her grandmother. After studying fine art at the Royal College of Art in London, she spent two years as an artist-in-residence at the Royal Botanic Gardens, Kew.</p><p>Her work has been featured in Nature Illustrated, The Guardian, and numerous botanical journals. Luna\'s paintings combine meticulous scientific accuracy with an ethereal, almost dreamlike quality that has earned her a devoted following among collectors and nature enthusiasts alike.</p><p>When not painting, Luna tends her studio garden in the Cotswolds, where many of her subjects grow just steps from her easel.</p>',
                'profile_image' => 'illustrators/luna-fairweather/profile.jpg',
                'cover_image' => 'illustrators/luna-fairweather/cover.jpg',
                'website_url' => 'https://lunafairweather.art',
                'facebook_url' => 'https://facebook.com/lunafairweatherart',
                'instagram_url' => 'https://instagram.com/lunafairweather',
                'sort_order' => 1,
            ],
            [
                'name' => 'Kenji Nakamura',
                'title' => 'Concept Artist & Digital Painter',
                'short_bio' => 'Kenji builds sprawling sci-fi worlds and mythic landscapes from a studio in Tokyo, bringing cinematic scale to every brushstroke.',
                'full_bio' => '<p>Kenji Nakamura grew up immersed in the visual culture of manga, anime, and tokusatsu films. He studied digital media at Tama Art University before joining a leading game studio as a concept artist, where he helped shape the visual identity of several award-winning titles.</p><p>Now working independently, Kenji creates expansive worldbuilding projects that blend Japanese folklore with futuristic technology. His series "Neon Shrines" — depicting Shinto temples reimagined in a cyberpunk metropolis — went viral and has been exhibited in galleries across Asia and Europe.</p><p>Kenji is a regular speaker at illustration conferences and mentors emerging artists through his popular online workshops.</p>',
                'profile_image' => 'illustrators/kenji-nakamura/profile.jpg',
                'cover_image' => 'illustrators/kenji-nakamura/cover.jpg',
                'website_url' => 'https://kenjinakamura.com',
                'facebook_url' => 'https://facebook.com/kenjinakamuraart',
                'instagram_url' => 'https://instagram.com/kenji.nakamura',
                'sort_order' => 2,
            ],
            [
                'name' => 'Amara Osei-Bonsu',
                'title' => 'Editorial Illustrator & Printmaker',
                'short_bio' => 'Amara\'s bold graphic style and rich color palettes bring contemporary African narratives to the pages of the world\'s leading publications.',
                'full_bio' => '<p>Born in Accra and raised between Ghana and Brooklyn, Amara Osei-Bonsu draws on both her West African heritage and her American upbringing to create illustrations that pulse with cultural energy and social commentary.</p><p>After graduating from Parsons School of Design, she quickly established herself in the editorial world, producing covers and feature illustrations for The New Yorker, TIME, and Vanity Fair. Her printmaking practice runs in parallel — limited-edition linocuts and risograph prints that explore identity, migration, and belonging.</p><p>Amara\'s work has been recognized by the Society of Illustrators, American Illustration, and Communication Arts. She currently teaches illustration at Pratt Institute.</p>',
                'profile_image' => 'illustrators/amara-osei-bonsu/profile.jpg',
                'cover_image' => 'illustrators/amara-osei-bonsu/cover.jpg',
                'website_url' => 'https://amaraoseibonsu.com',
                'facebook_url' => 'https://facebook.com/amaraillustrates',
                'instagram_url' => 'https://instagram.com/amara.osei',
                'sort_order' => 3,
            ],
            [
                'name' => 'Viktor Holm',
                'title' => 'Children\'s Book Illustrator',
                'short_bio' => 'Viktor crafts whimsical, warmly textured picture books that have delighted young readers and their parents across Scandinavia and beyond.',
                'full_bio' => '<p>Viktor Holm studied illustration at Konstfack in Stockholm and immediately fell in love with the picture-book format — a deceptively simple art form that demands storytelling precision in every spread.</p><p>Over the past eight years, Viktor has illustrated more than twenty children\'s books, collaborating with authors in Swedish, Norwegian, and English. His characters — often curious animals navigating big emotions — are rendered in a soft gouache style with hand-drawn textures that feel like a favorite blanket.</p><p>His adaptation of a classic Swedish folktale won the Elsa Beskow Award, and his work has been selected for the Bologna Children\'s Book Fair illustration exhibition three times. Viktor lives in Gothenburg with his partner, two children, and a very opinionated cat named Fiskpinne.</p>',
                'profile_image' => 'illustrators/viktor-holm/profile.jpg',
                'cover_image' => 'illustrators/viktor-holm/cover.jpg',
                'website_url' => 'https://viktorholm.se',
                'facebook_url' => 'https://facebook.com/viktorholmillustration',
                'instagram_url' => 'https://instagram.com/viktorholm',
                'sort_order' => 4,
            ],
            [
                'name' => 'Carmen Reyes',
                'title' => 'Muralist & Mixed-Media Artist',
                'short_bio' => 'Carmen paints monumental murals and layered collage works that weave Latin American mythology into the fabric of urban landscapes.',
                'full_bio' => '<p>Carmen Reyes grew up in Mexico City surrounded by the legacy of the great muralists — Rivera, Orozco, Siqueiros. But rather than replicate their style, she forged her own visual language: a vibrant collision of folk art motifs, street culture, and surrealist imagery.</p><p>After studying visual arts at UNAM, Carmen began painting walls across Latin America, transforming neglected urban spaces into kaleidoscopic narratives. Her studio practice centers on large-scale mixed-media collages that combine painting, screen printing, and found materials.</p><p>Carmen\'s murals can be found in Mexico City, Bogota, Los Angeles, and Berlin. She was named one of Forbes Mexico\'s "50 Most Creative" and recently completed a permanent installation at the Museo de Arte Moderno.</p>',
                'profile_image' => 'illustrators/carmen-reyes/profile.jpg',
                'cover_image' => 'illustrators/carmen-reyes/cover.jpg',
                'website_url' => 'https://carmenreyes.mx',
                'facebook_url' => 'https://facebook.com/carmenreyesarte',
                'instagram_url' => 'https://instagram.com/carmen.reyes.art',
                'sort_order' => 5,
            ],
            [
                'name' => 'Theo Blackwell',
                'title' => 'Sequential Artist & Graphic Novelist',
                'short_bio' => 'Theo tells haunting, atmospheric stories through ink-heavy graphic novels that have redefined independent comics in the UK.',
                'full_bio' => '<p>Theo Blackwell spent his teenage years photocopying handmade zines and selling them at punk shows in Manchester. That DIY ethos still drives his work, even as his audience has grown from dozens to hundreds of thousands.</p><p>His debut graphic novel, "The Lamplighter," was a moody noir set in Victorian Manchester that won the British Comic Award and was longlisted for the Costa Prize. Since then, Theo has produced a steady stream of critically acclaimed books that explore memory, place, and the uncanny — always in stark black-and-white ink with an almost woodcut-like intensity.</p><p>Theo also creates short-form comics for The Guardian and contributes cover art for independent publishers. He runs a small press, Gaslight Books, from his studio in Salford.</p>',
                'profile_image' => 'illustrators/theo-blackwell/profile.jpg',
                'cover_image' => 'illustrators/theo-blackwell/cover.jpg',
                'website_url' => 'https://theoblackwell.co.uk',
                'facebook_url' => 'https://facebook.com/theoblackwellcomics',
                'instagram_url' => 'https://instagram.com/theo.blackwell',
                'sort_order' => 6,
            ],
            [
                'name' => 'Suki Patel',
                'title' => 'Fashion Illustrator & Textile Designer',
                'short_bio' => 'Suki\'s fluid ink-and-wash fashion illustrations capture movement, fabric, and personality with effortless elegance.',
                'full_bio' => '<p>Suki Patel studied textile design at Central Saint Martins before pivoting to illustration, where she discovered she could channel her love of fashion into a more personal artistic practice. Her loose, gestural ink drawings — often finished with washes of watercolor or digital color — have become a signature style sought after by luxury brands and fashion magazines.</p><p>She has created illustrations for Vogue India, Harper\'s Bazaar, Hermès, and Liberty London. Her live drawing performances at fashion weeks in London, Milan, and Mumbai bring an immediacy and spontaneity that photography cannot match.</p><p>Beyond commercial work, Suki creates personal series exploring the intersection of South Asian textile traditions and contemporary fashion, exhibited at the V&A and the Design Museum.</p>',
                'profile_image' => 'illustrators/suki-patel/profile.jpg',
                'cover_image' => 'illustrators/suki-patel/cover.jpg',
                'website_url' => 'https://sukipatel.com',
                'facebook_url' => 'https://facebook.com/sukipatelillustration',
                'instagram_url' => 'https://instagram.com/sukipatel.draws',
                'sort_order' => 7,
            ],
            [
                'name' => 'Oscar Lindgren',
                'title' => 'Architectural Illustrator & Urban Sketcher',
                'short_bio' => 'Oscar documents cities with pen and ink, transforming streetscapes and skylines into intricate, deeply personal visual journals.',
                'full_bio' => '<p>Oscar Lindgren trained as an architect at KTH in Stockholm but found that he preferred drawing buildings to designing them. His pen-and-ink urban sketches — rendered on location in all weather — capture not just the geometry of the built environment but its atmosphere, its history, and the life that flows through it.</p><p>His sketchbooks from travels across forty countries have been published as three bestselling volumes, and his work has been featured in Monocle, Architectural Digest, and Wallpaper. Oscar is a founding member of the Urban Sketchers network in Scandinavia.</p><p>He leads popular sketching workshops and architectural drawing tours in European cities. When at home in Stockholm, Oscar teaches a course on visual storytelling in architecture at Beckmans College of Design.</p>',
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
