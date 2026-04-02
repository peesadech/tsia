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
            'title' => 'About TSIA',
            'slug' => 'about',
            'type' => 'about',
            'short_description' => 'Learn about TSIA and our mission to celebrate illustration art worldwide.',
            'content' => '<p>TSIA (The Society of Illustrators and Artists) was founded with a singular vision: to champion the art of illustration and bring together the most talented visual storytellers from around the globe.</p>
<p>For over a decade, we have curated exhibitions, published collections, and fostered a vibrant community where illustrators can share their craft, inspire one another, and push the boundaries of visual narrative.</p>
<p>Our annual showcase highlights outstanding works across editorial illustration, children\'s book art, concept design, and digital painting. Each selected piece represents not only technical mastery but a unique perspective that enriches our cultural landscape.</p>
<p>We believe that illustration is more than decoration — it is a powerful form of communication that transcends language and connects people through shared imagery and emotion.</p>',
            'cover_image' => 'pages/about-cover.jpg',
            'meta_title' => 'About Us - TSIA Showcase',
            'meta_description' => 'Discover the mission and history behind TSIA, a community dedicated to celebrating illustration art and visual storytelling worldwide.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Page::create([
            'title' => 'Our Concept',
            'slug' => 'concept',
            'type' => 'concept',
            'short_description' => 'The creative philosophy and curatorial approach behind TSIA Showcase.',
            'content' => '<p>The TSIA Showcase is built on three pillars: discovery, diversity, and dialogue. We seek out emerging voices alongside established masters, ensuring that every edition of our showcase reflects the full spectrum of contemporary illustration.</p>
<p>Our curatorial process begins with an open call for submissions, reviewed by an international panel of art directors, publishers, and fellow illustrators. Works are evaluated on originality, narrative strength, and artistic execution.</p>
<p>We deliberately cross boundaries between genres — mixing editorial, fantasy, scientific, and autobiographical illustration — because we believe the most exciting conversations happen at the intersections of style and subject matter.</p>
<p>Each showcase cycle culminates in a traveling exhibition and a printed annual that serves as both an archive and an inspiration for the next generation of visual artists.</p>',
            'cover_image' => 'pages/concept-cover.jpg',
            'meta_title' => 'Our Concept - TSIA Showcase',
            'meta_description' => 'Explore the creative philosophy and curatorial vision behind the TSIA Showcase, bridging discovery, diversity, and dialogue in illustration.',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
