<?php

/*
 | Mission, Vision & Educational Philosophy: the school's own text.
 | Used by the homepage section (components/home/mission-vision.blade.php)
 | and the page /mission-vision (components/about/mission-vision-corevalues.blade.php).
 */

return [
    'mission' => [
        'title' => 'Our Mission',
        'icon' => 'fa-bullseye',
        'photo' => 'facilities/smart-class.jpg',
        'pos' => '50% 50%',
        'statement' => 'Our mission is to provide quality education in an environment that promotes knowledge, discipline, creativity and respect for others.',
        'label' => 'We strive to:',
        'points' => [
            ['fa-book-open-reader', 'Provide meaningful learning opportunities to every child.'],
            ['fa-lightbulb', 'Encourage curiosity, independent thinking and problem-solving.'],
            ['fa-comments', 'Strengthen communication skills and confidence.'],
            ['fa-hand-holding-heart', 'Develop honesty, empathy, responsibility and respect.'],
            ['fa-child-reaching', 'Support the academic, physical, social and emotional development of students.'],
        ],
    ],
    'vision' => [
        'title' => 'Our Vision',
        'icon' => 'fa-eye',
        'photo' => 'facilities/library-1.jpg',
        'pos' => '50% 40%',
        'statement' => 'To nurture knowledgeable, confident and value-driven individuals who contribute positively to society.',
        'text' => 'We envision a learning community where every child is encouraged to discover their abilities, explore new ideas and develop the confidence to pursue their aspirations.',
    ],
    'philosophy' => [
        'title' => 'Our Educational Philosophy',
        'icon' => 'fa-lightbulb',
        'photo' => 'facilities/painting.jpg',
        'pos' => '50% 35%',
        'points' => [
            ['fa-seedling', 'At Sudarshan Central School, we believe that every child deserves the opportunity to learn, and every lesson should help a child grow.'],
            ['fa-shapes', 'Our educational approach combines academic learning with practical experiences, creative expression, physical activities and moral values.'],
            ['fa-hand', 'We encourage students to ask questions, explore their interests, communicate confidently and learn through participation.'],
        ],
    ],
];
