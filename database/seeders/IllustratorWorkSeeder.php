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
                    'title' => 'Midnight Bloom Series',
                    'short_description' => 'A collection of nocturnal flowers rendered in moonlit watercolor tones.',
                    'description' => '<p>The Midnight Bloom Series explores the secret life of flowers that open only after dark. Using a limited palette of deep indigos, silver whites, and muted greens, Luna captures the quiet drama of night-blooming cereus, moonflowers, and evening primrose.</p><p>Each painting in the series was created during evening sessions in her garden studio, working by lamplight to preserve the atmosphere of the subjects. The result is a body of work that feels both scientifically precise and deeply romantic.</p>',
                    'cover_image' => 'works/luna-fairweather/midnight-bloom-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/midnight-bloom-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => 'Heritage Seeds',
                    'short_description' => 'Heirloom vegetables and forgotten crops illustrated in vivid botanical detail.',
                    'description' => '<p>Heritage Seeds is a visual archive of heirloom plant varieties that have nearly disappeared from commercial agriculture. Luna partnered with seed banks across the UK to source specimens of heritage tomatoes, rare squashes, and ancient grain cultivars.</p><p>The paintings celebrate the extraordinary diversity of form and color found in traditional crops — a deliberate counterpoint to the visual monotony of industrial farming. The series was published as a limited-edition folio by a small press in Edinburgh.</p>',
                    'cover_image' => 'works/luna-fairweather/heritage-seeds-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/heritage-seeds-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Coastal Botanica',
                    'short_description' => 'Salt-tolerant wildflowers and grasses from the shores of Cornwall.',
                    'description' => '<p>Painted over three seasons spent along the Cornish coast, Coastal Botanica documents the resilient plant life of sea cliffs and sand dunes. Thrift, sea lavender, and marram grass are rendered against washes of sky and ocean that evoke the wind-swept character of the landscape.</p><p>The series was exhibited at the Eden Project and selected for the Royal Watercolour Society annual exhibition.</p>',
                    'cover_image' => 'works/luna-fairweather/coastal-botanica-cover.jpg',
                    'thumbnail_image' => 'works/luna-fairweather/coastal-botanica-thumb.jpg',
                    'year' => 2023,
                ],
            ],
            'Kenji Nakamura' => [
                [
                    'title' => 'Neon Shrines',
                    'short_description' => 'Ancient Shinto temples reimagined in a rain-soaked cyberpunk megalopolis.',
                    'description' => '<p>Neon Shrines is Kenji\'s breakthrough personal project — a series of highly detailed digital paintings depicting traditional Japanese shrines and temples embedded within a sprawling futuristic cityscape. Torii gates glow with holographic light, stone lanterns are wreathed in fiber-optic cables, and sacred foxes prowl neon-lit alleyways.</p><p>The series asks what happens to spiritual spaces when technology saturates every corner of daily life. It has been exhibited in Tokyo, Seoul, and London, and inspired a limited-edition art book.</p>',
                    'cover_image' => 'works/kenji-nakamura/neon-shrines-cover.jpg',
                    'thumbnail_image' => 'works/kenji-nakamura/neon-shrines-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => 'Titan Foundry',
                    'short_description' => 'Colossal mech designs for an original sci-fi universe built from scratch.',
                    'description' => '<p>Titan Foundry is a worldbuilding project in which Kenji designs every aspect of a fictional civilization\'s war machines — from thumbnail sketches to fully rendered turnaround sheets. The mechs draw on industrial design principles and real-world military hardware, grounded by functional details like visible hydraulics, heat sinks, and modular weapon mounts.</p><p>The project has attracted attention from game studios and film production designers, and select pieces were featured in ImagineFX and Concept Art World.</p>',
                    'cover_image' => 'works/kenji-nakamura/titan-foundry-cover.jpg',
                    'thumbnail_image' => 'works/kenji-nakamura/titan-foundry-thumb.jpg',
                    'year' => 2023,
                ],
            ],
            'Amara Osei-Bonsu' => [
                [
                    'title' => 'Homegoing Portraits',
                    'short_description' => 'Bold editorial portraits exploring the African diaspora experience.',
                    'description' => '<p>Homegoing Portraits is a series of large-format editorial illustrations depicting individuals whose lives bridge African and Western cultures. Each portrait is built from layers of pattern, texture, and symbolism — Kente cloth geometries merge with New York subway maps, Adinkra symbols float alongside hip-hop typography.</p><p>The series was originally commissioned by The New Yorker and later expanded into a solo exhibition at the Museum of the African Diaspora in San Francisco.</p>',
                    'cover_image' => 'works/amara-osei-bonsu/homegoing-portraits-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/homegoing-portraits-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => 'Market Day',
                    'short_description' => 'Risograph prints capturing the energy and color of West African marketplaces.',
                    'description' => '<p>Market Day is a set of twelve risograph prints inspired by Amara\'s memories of Makola Market in Accra. The limited color palette of risograph printing — here, fluorescent pink, teal, and gold — perfectly captures the vivid sensory overload of a market in full swing: stacked pyramids of fruit, bolts of printed fabric, and the animated gestures of traders and shoppers.</p><p>The prints were produced in a limited edition of 100 and sold out within a week of release.</p>',
                    'cover_image' => 'works/amara-osei-bonsu/market-day-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/market-day-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Ink & Indigo',
                    'short_description' => 'Linocut explorations of traditional West African indigo dyeing techniques.',
                    'description' => '<p>Ink & Indigo pairs Amara\'s printmaking practice with her research into the centuries-old tradition of indigo dyeing in West Africa. The linocuts use deep blues and stark whites to depict the dyeing process itself — hands dipping cloth into vats, patterns emerging through resist techniques, fabrics drying in the harmattan wind.</p><p>The project was supported by a grant from the Harlem Studio Museum and exhibited alongside actual indigo textiles.</p>',
                    'cover_image' => 'works/amara-osei-bonsu/ink-indigo-cover.jpg',
                    'thumbnail_image' => 'works/amara-osei-bonsu/ink-indigo-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Viktor Holm' => [
                [
                    'title' => 'The Bear Who Found the Sea',
                    'short_description' => 'A picture book about a small bear\'s journey from the forest to the ocean.',
                    'description' => '<p>"The Bear Who Found the Sea" follows Bjorn, a young bear who has never seen the ocean, as he travels from the deep birch forests of northern Sweden to the rocky coastline. Along the way, he meets a philosophical moose, a nervous hedgehog, and a seagull who speaks only in riddles.</p><p>The book\'s illustrations are painted in gouache on textured paper, with a palette that shifts gradually from forest greens to oceanic blues as Bjorn\'s journey progresses. Published by Bonnier Carlsen, it became a bestseller in Sweden and has been translated into fourteen languages.</p>',
                    'cover_image' => 'works/viktor-holm/bear-sea-cover.jpg',
                    'thumbnail_image' => 'works/viktor-holm/bear-sea-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Winter Kitchen',
                    'short_description' => 'Cozy interior scenes and recipes illustrated for a Scandinavian cookbook.',
                    'description' => '<p>Winter Kitchen pairs Viktor\'s warm illustration style with traditional Scandinavian comfort food recipes. Each spread features a full-page illustration of a kitchen scene — steaming pots, frosted windows, candlelit tables — alongside a recipe for dishes like cinnamon buns, pea soup, and saffron bread.</p><p>The book captures the concept of "mys" (the Swedish cousin of hygge) through carefully observed details: a pair of wool socks by the stove, a cat curled on a chair, snow falling outside. It was nominated for the Swedish Design Award.</p>',
                    'cover_image' => 'works/viktor-holm/winter-kitchen-cover.jpg',
                    'thumbnail_image' => 'works/viktor-holm/winter-kitchen-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Carmen Reyes' => [
                [
                    'title' => 'Muros Vivos',
                    'short_description' => 'Documentation of large-scale murals painted across Latin American cities.',
                    'description' => '<p>Muros Vivos (Living Walls) is both a mural project and a photographic record. Over two years, Carmen painted twelve monumental walls in Mexico City, Oaxaca, Bogota, and Lima — each one a collaboration with the local community, incorporating neighborhood stories and regional folklore into her signature style of layered pattern and surrealist figuration.</p><p>The accompanying art book includes process photography, interviews with community members, and essays on the social role of public art in Latin America.</p>',
                    'cover_image' => 'works/carmen-reyes/muros-vivos-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/muros-vivos-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => 'Alebrijes Reimagined',
                    'short_description' => 'Fantastical spirit animals from Oaxacan folk art, translated into mixed-media collage.',
                    'description' => '<p>Alebrijes — the brightly painted fantastical creatures of Oaxacan folk art — have always captivated Carmen. In this series, she reimagines the tradition through her own mixed-media lens: part screen print, part painted paper collage, part digital manipulation.</p><p>The resulting creatures are wilder and stranger than their folk-art ancestors, combining animal, plant, and mechanical elements in compositions that feel both ancient and futuristic. The series was exhibited at MUAC in Mexico City.</p>',
                    'cover_image' => 'works/carmen-reyes/alebrijes-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/alebrijes-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Frontera',
                    'short_description' => 'A visual essay on borders, migration, and belonging in the Americas.',
                    'description' => '<p>Frontera is Carmen\'s most personal work — a large-scale collage series exploring the experiences of migration across the US-Mexico border. Using fragments of maps, legal documents, family photographs, and hand-painted elements, she constructs layered narratives that resist simple categorization.</p><p>The series was developed during a residency at the Headlands Center for the Arts in San Francisco and has been exhibited at the Museum of Contemporary Art in Los Angeles.</p>',
                    'cover_image' => 'works/carmen-reyes/frontera-cover.jpg',
                    'thumbnail_image' => 'works/carmen-reyes/frontera-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Theo Blackwell' => [
                [
                    'title' => 'The Lamplighter',
                    'short_description' => 'A brooding graphic novel set in the gaslit streets of Victorian Manchester.',
                    'description' => '<p>"The Lamplighter" follows Elias Crowe, the last gas lamplighter in a rapidly electrifying Manchester, who discovers that the creatures living in the city\'s shadows depend on the old gaslight to survive. As electric lamps spread through the streets, the shadow creatures grow desperate — and dangerous.</p><p>Rendered entirely in brush and ink with no gray tones, the book creates an oppressive chiaroscuro atmosphere that perfectly matches its gothic narrative. It won the British Comic Award and was adapted for BBC Radio 4.</p>',
                    'cover_image' => 'works/theo-blackwell/lamplighter-cover.jpg',
                    'thumbnail_image' => 'works/theo-blackwell/lamplighter-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Soot & Sparrows',
                    'short_description' => 'Short comics exploring the hidden wildlife of industrial Northern England.',
                    'description' => '<p>Soot & Sparrows is a collection of short-form comics, each between four and twelve pages, that document the wildlife surviving in the post-industrial landscapes of Northern England. Foxes in abandoned factories, peregrine falcons nesting on mill chimneys, otters returning to once-polluted rivers.</p><p>Theo\'s stark ink style lends an unexpected grandeur to these small, resilient creatures. The collection was serialized in The Guardian\'s weekend magazine before being published as a standalone volume.</p>',
                    'cover_image' => 'works/theo-blackwell/soot-sparrows-cover.jpg',
                    'thumbnail_image' => 'works/theo-blackwell/soot-sparrows-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Suki Patel' => [
                [
                    'title' => 'Draped',
                    'short_description' => 'Fashion illustrations exploring the art of the sari across generations.',
                    'description' => '<p>Draped is a deeply personal project in which Suki illustrates the many ways a sari can be worn — from her grandmother\'s traditional Gujarati draping to contemporary fashion-forward interpretations by young designers in Mumbai and London.</p><p>The illustrations use flowing ink lines and transparent watercolor washes to capture the movement and weight of six yards of fabric. Each illustration is accompanied by a short text about the wearer and her relationship to the garment. The series was exhibited at the V&A as part of their textiles program.</p>',
                    'cover_image' => 'works/suki-patel/draped-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/draped-thumb.jpg',
                    'year' => 2024,
                ],
                [
                    'title' => 'Runway Ink',
                    'short_description' => 'Live fashion-week drawings capturing the energy of the catwalk in real time.',
                    'description' => '<p>Runway Ink collects Suki\'s best live drawings from three years of fashion weeks in London, Milan, Paris, and Mumbai. Working with brush pen and a pocket watercolor set, she captures models in motion — the swing of a coat, the flash of an embroidered hem — in sketches that take between thirty seconds and three minutes.</p><p>The resulting drawings have an energy and spontaneity that fashion photography often lacks. Selected pieces were commissioned by Hermès for their store windows in London.</p>',
                    'cover_image' => 'works/suki-patel/runway-ink-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/runway-ink-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Thread & Memory',
                    'short_description' => 'Mixed-media works linking South Asian textile heritage with contemporary fashion.',
                    'description' => '<p>Thread & Memory combines Suki\'s illustration practice with actual textile fragments — swatches of vintage sari silk, hand-embroidered patches, block-printed cotton — collaged into large-format mixed-media works. Each piece pairs a fashion illustration of a contemporary outfit with the historical textile that inspired it.</p><p>The series was shown at the Design Museum in London and featured in Wallpaper magazine\'s annual design awards.</p>',
                    'cover_image' => 'works/suki-patel/thread-memory-cover.jpg',
                    'thumbnail_image' => 'works/suki-patel/thread-memory-thumb.jpg',
                    'year' => 2024,
                ],
            ],
            'Oscar Lindgren' => [
                [
                    'title' => 'Stockholm in Ink',
                    'short_description' => 'A year-long visual diary of Stockholm drawn entirely on location.',
                    'description' => '<p>Stockholm in Ink is Oscar\'s most ambitious sketchbook project — a complete visual year of his home city, drawn on location in every season and every kind of weather. From the frozen archipelago in January to the endless midsummer light, the book captures the character of Stockholm\'s neighborhoods through hundreds of pen-and-ink drawings.</p><p>The project was published by Norstedts and became a bestseller in Sweden, praised for offering a more intimate and personal portrait of the city than any guidebook or photograph.</p>',
                    'cover_image' => 'works/oscar-lindgren/stockholm-ink-cover.jpg',
                    'thumbnail_image' => 'works/oscar-lindgren/stockholm-ink-thumb.jpg',
                    'year' => 2023,
                ],
                [
                    'title' => 'Bridges of Europe',
                    'short_description' => 'Architectural sketches of iconic and forgotten bridges across the continent.',
                    'description' => '<p>Bridges of Europe documents fifty bridges across fifteen countries — from the Ponte Vecchio to a crumbling Soviet-era footbridge in rural Latvia. Oscar\'s detailed pen-and-ink renderings capture not just the engineering but the personality of each structure: the patina of age, the graffiti, the way light falls through the arches.</p><p>The project was supported by a travel grant from the Swedish Arts Council and exhibited at the Architecture Museum in Stockholm.</p>',
                    'cover_image' => 'works/oscar-lindgren/bridges-europe-cover.jpg',
                    'thumbnail_image' => 'works/oscar-lindgren/bridges-europe-thumb.jpg',
                    'year' => 2024,
                ],
            ],
        ];

        $illustrators = Illustrator::all();

        foreach ($illustrators as $illustrator) {
            if (isset($worksByIllustrator[$illustrator->name])) {
                $works = $worksByIllustrator[$illustrator->name];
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
