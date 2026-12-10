<?php

/*
 | School photos for the Gallery page (/gallery-view), grouped by category.
 | Used when Admin > Manage Gallery has no photos yet. Once the admin gallery has photos,
 | the page shows those instead (grouped by their "gallery type").
 | Each photo: [path in public/, caption, focus (which part stays in view)]
 */

return [
    'Campus' => [
        ['facilities/campus-1.jpg', 'School Courtyard', '50% 50%'],
        ['facilities/campus-2.jpg', 'School Building', '50% 40%'],
        ['facilities/safety-fit.jpg', 'Safety & Security', '50% 50%'],
        ['facilities/transportaion.jpg', 'School Transport', '15% 50%'],
    ],
    'Academics' => [
        ['facilities/smart-class.jpg', 'Smart Classes', '50% 50%'],
        ['facilities/laboratory.jpg', 'Science Laboratory', '50% 50%'],
        ['facilities/labrotart-1.jpg', 'Practical Learning', '50% 35%'],
        ['facilities/computer-lab-2.jpg', 'Computer Lab', '50% 50%'],
        ['facilities/library.jpg', 'Library', '50% 50%'],
        ['facilities/library-1.jpg', 'Reading Session', '50% 50%'],
    ],
    'Activities' => [
        ['facilities/activities.jpg', 'Planting Activity', '50% 60%'],
        ['facilities/activities-1.jpg', 'Eco Club', '50% 55%'],
        ['facilities/painting.jpg', 'Art and Craft', '50% 40%'],
        ['facilities/painting-1.jpg', 'Drawing and Painting', '50% 40%'],
        ['facilities/needle.jpg', 'Embroidery', '50% 50%'],
        ['facilities/needle-1.jpg', 'Needle Work', '50% 50%'],
        ['facilities/fun-activities.jpg', 'Learning Through Play', '50% 55%'],
    ],
    'Sports & Culture' => [
        ['facilities/karate.jpg', 'Karate', '50% 40%'],
        ['facilities/games-1.jpg', 'Chess', '50% 55%'],
        ['facilities/dancing.jpg', 'Cultural Dance', '50% 40%'],
    ],
];
