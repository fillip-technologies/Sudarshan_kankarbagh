<?php

/*
 * Academics pages (added 2026-12-15): Activity Calendar, Education Policy, Educational Excursions, Fee Structure.
 * Each page is drawn by resources/views/pages/academics/info.blade.php; routes in routes/web.php;
 * menu links in components/layout/header.blade.php and shared/menu.blade.php.
 *
 * To update a page, change its text here:
 *   title, icon (Font Awesome), intro (paragraphs), sections (heading + paragraphs and/or points),
 *   table (optional: head row + rows), note (small box at the bottom).
 * Placeholder text: replace with the school's final content.
 */

return [
    'activity-calendar' => [
        'title' => 'Activity Calendar',
        'icon' => 'fa-calendar-days',
        'intro' => [
            'Learning at Sudarshan Central School goes beyond the classroom. Through the year, students take part in celebrations, competitions, sports and cultural programmes that build confidence, teamwork and creativity.',
            'The month-wise activity calendar for the current session will be published here soon.',
        ],
        'table' => [
            'head' => ['Month', 'Activities'],
            'rows' => [
                ['April', 'To be updated'],
                ['May', 'To be updated'],
                ['June', 'Summer vacation'],
                ['July', 'To be updated'],
                ['August', 'Raksha Bandhan, Independence Day, Janmashtami'],
                ['September', 'To be updated'],
                ['October', 'Navratri'],
                ['November', 'To be updated'],
                ['December', 'Science Fair and Art Exhibition'],
                ['January', 'Republic Day'],
                ['February', 'To be updated'],
                ['March', 'Annual examinations and results'],
            ],
        ],
        'sections' => [],
        'note' => 'Dates and activities may change. Please follow the school notices for the latest schedule.',
    ],

    'education-policy' => [
        'title' => 'Education Policy',
        'icon' => 'fa-book-open-reader',
        'intro' => [
            'Sudarshan Central School follows the CBSE curriculum and the spirit of the National Education Policy, with a focus on concept clarity, values and the all-round growth of every child.',
            'Full details of our education policy will be published here soon.',
        ],
        'sections' => [
            [
                'heading' => 'Our Approach',
                'points' => [
                    'Child-centred, activity-based learning.',
                    'Strong foundation in languages, mathematics and science.',
                    'Smart classes, laboratories and library to support learning.',
                    'Values, discipline and respect for all.',
                ],
            ],
            [
                'heading' => 'Assessment',
                'paragraphs' => [
                    'Students are assessed regularly through class work, projects, periodic tests and term examinations. Details will be updated soon.',
                ],
            ],
        ],
        'note' => 'This page will be updated with the school\'s complete education policy.',
    ],

    'educational-excursions' => [
        'title' => 'Educational Excursions',
        'icon' => 'fa-bus',
        'intro' => [
            'Educational excursions give students the chance to learn by seeing and doing: visits to museums, science centres, historical places and nature spots bring classroom lessons to life.',
            'Details and photos of our excursions will be published here soon.',
        ],
        'sections' => [
            [
                'heading' => 'Why Excursions Matter',
                'points' => [
                    'Learning through first-hand experience.',
                    'Curiosity about science, history and nature.',
                    'Teamwork, responsibility and independence.',
                ],
            ],
            [
                'heading' => 'Our Excursions',
                'paragraphs' => ['To be updated.'],
            ],
        ],
        'note' => 'All excursions are planned with teachers in charge and with the written consent of parents.',
    ],

    'fee-structure' => [
        'title' => 'Fee Structure',
        'icon' => 'fa-indian-rupee-sign',
        'intro' => [
            'The fee structure for the current academic session, class-wise, will be published here soon.',
            'For fee details, please contact the school office.',
        ],
        'table' => [
            'head' => ['Class', 'Admission Fee', 'Monthly Fee'],
            'rows' => [
                ['Pre-Nursery to UKG', 'To be updated', 'To be updated'],
                ['Class I to V', 'To be updated', 'To be updated'],
                ['Class VI to VIII', 'To be updated', 'To be updated'],
            ],
        ],
        'sections' => [],
        'note' => 'Fees are subject to revision as decided by the school management.',
    ],
];
