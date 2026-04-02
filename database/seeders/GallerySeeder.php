<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\IllustratorWork;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $works = IllustratorWork::with('illustrator')->get();

        foreach ($works as $work) {
            $slug = $work->slug;
            $illustratorSlug = $work->illustrator->slug;
            $galleryCount = rand(3, 4);

            for ($i = 1; $i <= $galleryCount; $i++) {
                Gallery::create([
                    'work_id' => $work->id,
                    'image_path' => "galleries/{$illustratorSlug}/{$slug}/image{$i}.jpg",
                    'image_alt' => "{$work->title} - Detail {$i}",
                    'caption' => $this->getCaption($work->title, $i),
                    'sort_order' => $i,
                ]);
            }
        }
    }

    /**
     * Generate a contextual caption for a gallery image.
     */
    private function getCaption(string $workTitle, int $index): string
    {
        $captions = [
            1 => [
                'Full composition view showing the complete artwork in its intended presentation.',
                'Overview of the finished piece with all elements in their final arrangement.',
                'The complete work as exhibited, capturing the full scope of the composition.',
            ],
            2 => [
                'Close-up detail revealing the intricate brushwork and texture.',
                'A detail shot highlighting the precision of the rendering technique.',
                'Zoomed view showcasing the layered detail and color relationships.',
            ],
            3 => [
                'Process photograph showing the work at an intermediate stage of development.',
                'Behind-the-scenes look at the artist\'s working method and materials.',
                'Work in progress, revealing the underlying structure and early color decisions.',
            ],
            4 => [
                'Installation view from the gallery exhibition.',
                'The piece displayed in its exhibition context, showing scale and presentation.',
                'Gallery installation photograph capturing the artwork in situ.',
            ],
        ];

        $options = $captions[$index] ?? $captions[1];

        return $options[array_rand($options)];
    }
}
