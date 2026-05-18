<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::first();

        $categories = [
            [
                'name' => 'Youth Programs',
                'slug' => 'youth-programs',
                'description' => 'Stories and updates from our youth-focused music and mentorship programmes.',
                'color' => '#3b82f6',
                'order' => 1,
            ],
            [
                'name' => 'Success Stories',
                'slug' => 'success-stories',
                'description' => 'Inspiring journeys from community members who have transformed through Beat Street.',
                'color' => '#f59e0b',
                'order' => 2,
            ],
            [
                'name' => 'Community News',
                'slug' => 'community-news',
                'description' => 'Events, announcements, and news from the Beat Street community.',
                'color' => '#10b981',
                'order' => 3,
            ],
        ];

        foreach ($categories as $catData) {
            PostCategory::updateOrCreate(['slug' => $catData['slug']], array_merge($catData, ['is_active' => true]));
        }

        $youthCat = PostCategory::where('slug', 'youth-programs')->first();
        $successCat = PostCategory::where('slug', 'success-stories')->first();
        $newsCat = PostCategory::where('slug', 'community-news')->first();

        $posts = [
            // Youth Programs
            [
                'category_id' => $youthCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'Summer Beat Camp 2025: Registration Now Open',
                'slug' => 'summer-beat-camp-2025',
                'excerpt' => 'Our flagship summer programme returns with 6 weeks of intensive music production, performance, and mentorship for young people aged 14–24.',
                'body' => "We're excited to announce that registration for Summer Beat Camp 2025 is now open!\n\nRunning every weekday from 9am to 4pm throughout July and August, this intensive programme gives young people hands-on experience in beat production, songwriting, vocal performance, and music business basics.\n\n**What's included:**\n- Daily studio sessions with professional producers\n- Weekly open-mic showcases\n- One-on-one mentoring sessions\n- Industry panel talks\n- A final recorded EP released on streaming platforms\n\nSpaces are limited to 20 participants per cohort to ensure personal attention. Priority is given to young people from underserved communities.\n\nApply through our programmes page before 30 June 2025.",
                'cover_image' => null,
                'tags' => ['summer', 'music production', 'youth', 'registration'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
                'published_at' => now()->subDays(3),
            ],
            [
                'category_id' => $youthCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'Introducing Our New Songwriting Mentorship Track',
                'slug' => 'songwriting-mentorship-track',
                'excerpt' => 'Beat Street launches a dedicated 12-week songwriting and lyric-writing pathway, guided by award-winning songwriters.',
                'body' => "After months of development and feedback from our community, we're proud to launch the Beat Street Songwriting Mentorship Track.\n\nThis 12-week pathway pairs each participant with an experienced songwriter for weekly one-on-one sessions, supplemented by group workshops on melody, structure, and storytelling through music.\n\nThe programme is open to all ages and experience levels — whether you've never written a song or you're looking to sharpen your craft for a professional career.",
                'cover_image' => null,
                'tags' => ['songwriting', 'mentorship', 'new programme'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 2,
                'published_at' => now()->subDays(10),
            ],
            // Success Stories
            [
                'category_id' => $successCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'From the Studio to Spotify: Jordan\'s Journey',
                'slug' => 'jordan-spotify-journey',
                'excerpt' => 'How one 19-year-old from our youth programme went from writing his first beat at Beat Street to reaching 100k streams on Spotify.',
                'body' => "Jordan joined Beat Street at 16 with no prior music experience. Within three years, he has released two EPs, performed at local festivals, and hit 100,000 streams on Spotify.\n\n\"Beat Street gave me the tools and the belief,\" Jordan says. \"Before I joined, music felt like a dream. Now it's my career.\"\n\nJordan credits our Saturday studio sessions and the mentorship of resident producer Marcus for setting him on his path. He now volunteers as a junior mentor himself, giving back to the next generation.",
                'cover_image' => null,
                'tags' => ['success story', 'music career', 'spotify'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
                'published_at' => now()->subDays(15),
            ],
            [
                'category_id' => $successCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'Aisha Wins Young Entrepreneur of the Year',
                'slug' => 'aisha-young-entrepreneur',
                'excerpt' => 'Former Beat Street participant Aisha wins national award after launching her music management company.',
                'body' => "We're incredibly proud to share that Aisha, who completed our Business of Music module in 2023, has been named Young Entrepreneur of the Year at the National Youth Enterprise Awards.\n\nAisha launched her music management company at 21, representing five independent artists across the UK. She credits Beat Street's entrepreneurship workshops for giving her the confidence and practical knowledge to take the leap.\n\n\"The Business of Music module changed how I thought about the industry,\" she told us. \"I learned that you don't have to wait for someone to give you a chance — you can build the table yourself.\"",
                'cover_image' => null,
                'tags' => ['award', 'entrepreneur', 'music business'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 2,
                'published_at' => now()->subDays(22),
            ],
            // Community News
            [
                'category_id' => $newsCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'Beat Street Open Day — 15 February 2025',
                'slug' => 'open-day-february-2025',
                'excerpt' => 'Come and visit our studios, meet the team, and find out how our programmes can support you or your young person.',
                'body' => "We're throwing open our doors for a free Open Day on Saturday, 15 February 2025, from 10am to 4pm.\n\nCome and explore our recording studios, rehearsal spaces, and community rooms. Chat with our programme leaders and meet young people who have benefited from our work.\n\nActivities on the day include:\n- Live performances from current participants\n- Studio taster sessions (first-come, first-served)\n- Q&A with our founders\n- Information stalls on all current programmes\n- Free food and refreshments\n\nNo booking required — just turn up! All ages and backgrounds welcome.",
                'cover_image' => null,
                'tags' => ['open day', 'community', 'event'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $newsCat->id,
                'author_id' => $adminUser?->id,
                'title' => 'New Partnership with City Arts Council',
                'slug' => 'city-arts-council-partnership',
                'excerpt' => 'Beat Street is proud to announce a three-year strategic partnership with the City Arts Council, unlocking new funding and facilities.',
                'body' => "We are delighted to announce a three-year strategic partnership with the City Arts Council that will significantly expand our capacity to serve young people in our community.\n\nThe partnership provides Beat Street with:\n- Access to the Council's performance venues for showcases and graduations\n- Match-funding for equipment and studio upgrades\n- Joint programming on cultural events throughout the year\n- Dedicated internship and apprenticeship pathways in arts administration\n\nThis partnership represents a major milestone in our mission and reflects the growing recognition of music as a powerful vehicle for youth development.",
                'cover_image' => null,
                'tags' => ['partnership', 'funding', 'arts council'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 2,
                'published_at' => now()->subDays(30),
            ],
        ];

        foreach ($posts as $postData) {
            Post::updateOrCreate(['slug' => $postData['slug']], $postData);
        }
    }
}
