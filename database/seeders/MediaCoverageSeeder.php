<?php

namespace Database\Seeders;

use App\Models\MediaCoverage;
use Illuminate\Database\Seeder;

/**
 * Newspaper clippings about the school, kept in public/press-clippings/ (web-sized copies of the
 * scans in public/mediai_images/). Safe to run again: each clipping is matched by its image path
 * and updated, not duplicated. The older sample entries (uploaded stock photos, not clippings)
 * are hidden, not deleted: switch them back on in Admin > Manage Media Coverage if needed.
 *
 *   php artisan db:seed --class=MediaCoverageSeeder
 */
class MediaCoverageSeeder extends Seeder
{
    public function run(): void
    {
        // newest first; sort_order follows this list
        $items = [
            [
                'image' => 'press-clippings/2025-03-hindi-sahitya-sammelan-anandotsav.jpg',
                'title' => 'Sammelan Strengthens the Rashtrabhasha Movement: Anandotsav-2025',
                'media_name' => 'Jagran Inext',
                'published_date' => '2025-03-03',
                'description' => '43rd convention of the Bihar Hindi Sahitya Sammelan celebrated with dance, song and music. Former Sikkim Governor Ganga Prasad inaugurated Anandotsav-2025, and several guests were honoured.',
            ],
            [
                'image' => 'press-clippings/2023-03-sports-prize-distribution-aaj.jpg',
                'title' => 'Sports Build Brotherhood Among Children: Ganga Prasad',
                'media_name' => 'Aaj',
                'published_date' => '2023-03-02',
                'description' => 'Prize distribution of the five-day sports competition (24–28 February) of Sudarshan Central School, Kankarbagh. Former Governor Ganga Prasad and former Chief Minister Jitan Ram Manjhi lit the lamp with Managing Trustee Dr. Kumar Arunoday; students from Nursery to Class 8 took part.',
            ],
            [
                'image' => 'press-clippings/2023-03-sports-prize-distribution-jagran.jpg',
                'title' => 'Sports Develop Cooperation and Brotherhood',
                'media_name' => 'Dainik Jagran',
                'published_date' => '2023-03-02',
                'description' => 'Former Governor Ganga Prasad at the prize distribution of the school\'s five-day sports competition. Dr. Kumar Arunoday said the school family is ready to give every support to develop children\'s sporting talent.',
            ],
            [
                'image' => 'press-clippings/2018-05-teachers-seminar-bhaskar.jpg',
                'title' => 'Teachers Should Adapt to Modern Methods',
                'media_name' => 'Dainik Bhaskar',
                'published_date' => '2018-05-29',
                'description' => 'Seminar-cum-workshop by Acharya Sudarshan Foundation at Sudarshan Central School on academic development and parent relationships, with chief guest Santosh Kumar and speakers Upasana and Nagmani Ojha.',
            ],
            [
                'image' => 'press-clippings/annual-sports-meet-pataliputra.jpg',
                'title' => 'Children Show Their Strength at the Annual Sports Meet',
                'media_name' => null,
                'published_date' => null,
                'description' => 'Annual sports competition of Sudarshan Central School, Kankarbagh at the Pataliputra Sports Complex, inaugurated by Minister Vijay Kumar Sinha. Races, colourful cultural programmes, and prizes for the winners.',
            ],
            [
                'image' => 'press-clippings/spic-macay-rajasthani-folk-dance.jpg',
                'title' => 'Rajasthani Folk Dance Performed at Sudarshan Central School',
                'media_name' => null,
                'published_date' => null,
                'description' => 'SPIC MACAY presented Rajasthani folk dance and singing, including Kalbeliya dance, closing with the Sufi song "Dama Dam Mast Qalandar".',
            ],
            [
                'image' => 'press-clippings/spic-macay-sufi-songs-aaj.jpg',
                'title' => 'Students Enjoy Sufi Songs at SPIC MACAY Programme',
                'media_name' => 'Aaj',
                'published_date' => null,
                'description' => 'SPIC MACAY, an organisation devoted to Indian culture and music, held a Rajasthani folk dance and song programme on the school campus. Principal Neeta Singh introduced students to SPIC MACAY.',
            ],
            [
                'image' => 'press-clippings/book-launch-maa-tum-bahut-yaad-aati-ho.jpg',
                'title' => 'Book Launch: "Maa Tum Bahut Yaad Aati Ho"',
                'media_name' => 'Inext',
                'published_date' => null,
                'description' => 'Book written in memory of Maa Krishna Singh released at the Acharya Sudarshan Krishna Niketan auditorium. Students welcomed the guests with the song "Shubh Swagatam Satya Swagatam".',
            ],
            [
                'image' => 'press-clippings/hindustan-inter-exam-report.jpg',
                'title' => 'Inter Examination Day Report',
                'media_name' => 'Hindustan',
                'published_date' => null,
                'description' => 'Report from the Inter examination centre at Bankipur Girls High School, Patna.',
            ],
        ];

        foreach ($items as $i => $item) {
            MediaCoverage::updateOrCreate(
                ['image' => $item['image']],
                $item + ['sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // hide the earlier sample entries (stock photos uploaded before the real clippings)
        MediaCoverage::whereIn('image', [
            'uploads/media-coverage/20261215-070053-5kfAy-award.jpg',
            'uploads/media-coverage/20261215-071138-8dNtq-dancing.jpg',
            'uploads/media-coverage/20261215-071138-kqhoV-labrotart-1.jpg',
            'uploads/media-coverage/20261215-071138-D9uX1-karate.jpg',
            'uploads/media-coverage/20261215-071139-gkwKj-campus-1.jpg',
            'uploads/media-coverage/20261215-071139-V3FEF-painting.jpg',
        ])->update(['is_active' => false]);
    }
}
