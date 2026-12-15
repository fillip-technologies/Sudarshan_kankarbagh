<?php

/*
 | Leadership messages: used by the homepage section (components/home/authority.blade.php)
 | and the full pages /manager-message and /principal-message (components/about/leader-message.blade.php).
 | Photos: public/home/manager.jpg, public/home/principal.jpg. `focus` = which part of the photo stays in view.
 | `title` + `tagline` = homepage message section (components/home/authority.blade.php).
 */

return [
    // Founder: full page /founder-message only (the homepage has its own Founder's Message section,
    // components/home/founder-message.blade.php, with the same text). Not shown in the homepage Manager/Principal section.
    'founder' => [
        'slug' => 'founder-message',
        'label' => "Founder's Message",
        'name' => 'Acharya Shri Sudarshan Ji Maharaj',
        'role' => 'Founder, Sudarshan Central School',
        'photo' => 'home/founder-image.jpg',
        'focus' => '50% 20%',
        'intro' => 'Sudarshan Central School, Kankarbagh, Patna, was established on 1st November 2002.',
        'heading' => 'Acharya Shri Sudarshan Ji Maharaj',
        'greeting' => null,
        'paragraphs' => [
            'Education is the foundation of a progressive and enlightened society. Established on 1st November 2002, Sudarshan Central School, Kankarbagh, Patna, was founded with a vision to provide quality education to every child, irrespective of academic abilities or background.',
            'The institution believes that every child deserves equal opportunities to learn, grow, and achieve their fullest potential. With a commitment to knowledge, values, discipline, and holistic development, Sudarshan Central School continues to nurture young minds and shape a brighter future.',
        ],
        'quote' => null,
        'closing' => null,
        'signoff' => [null, 'Acharya Shri Sudarshan Ji Maharaj', 'Founder'],
    ],

    'managing-trustee' => [
        'slug' => 'managing-trustee-message',
        'label' => "Managing Trustee's Message",
        'name' => 'Sri Prem Chand Singh',
        'role' => 'Managing Trustee, Acharya Sudarshan Foundation',
        'photo' => 'home/truste-3.jpg',
        'focus' => '50% 20%',
        'intro' => 'Sudarshan Central School is run and managed by Acharya Sudarshan Foundation, a trust committed to supporting the school’s educational objectives and the development of its students.',
        'heading' => 'A Vision Beyond Classrooms',
        'greeting' => null,
        'paragraphs' => [
            'We believe that a school is not merely a place where children learn lessons—it is a place where they discover who they are and what they can become.',
            'At Sudarshan Central School, our vision is to create an environment where every child is given the freedom to learn, the values to live by, and the confidence to move forward. We want education to reach beyond books and examinations—to shape character, build discipline, nurture empathy and awaken a sense of responsibility towards society.',
            'We believe that every child has a unique potential, and our responsibility is to provide the right environment, guidance and opportunities for that potential to flourish. We strive to create a culture where children learn to respect differences, value relationships, embrace challenges and grow with confidence.',
            'Our endeavor is to ensure that a child leaves our school with more than academic knowledge, with curiosity to learn, courage to dream, discipline to achieve and compassion to care. Because the success of education is not measured only by what a child achieves, but also by the person they become along the way.',
        ],
        'quote' => 'For us, true education is when a child grows not only into a successful individual, but into a good human being with a strong mind, a kind heart and the courage to make a difference.',
        'closing' => 'This is the legacy we wish to build—one child, one value and one brighter future at a time.',
        'signoff' => ['Warm Regards,', 'Sri Prem Chand Singh', 'Managing Trustee, Acharya Sudarshan Foundation'],
    ],

    'manager' => [
        'slug' => 'manager-message',
        'label' => "From the Manager's Desk",
        'name' => 'Mr. Uday Shankar',
        'role' => 'Manager, Acharya Sudarshan Foundation',
        'photo' => 'home/manager.jpg',
        'focus' => '60% 15%',
        'intro' => 'The management works towards supporting the institution’s educational mission and maintaining an environment conducive to learning and student development.',
        'heading' => '24 Years of Excellence – Inspiring Minds, Shaping Futures',
        'greeting' => null,
        'paragraphs' => [
            'At Sudarshan Central School, we proudly celebrate 24 years of excellence in education, growth, and commitment. Our journey has been driven by a strong vision: to make quality education accessible to every child and to ensure that no student is left behind, regardless of their background.',
            'We believe that every child is unique and possesses extraordinary potential. Education, therefore, should go beyond textbooks and examinations. It should inspire curiosity, encourage creativity, build confidence, develop strong values, and help every student discover their hidden talents.',
            'With changing times, we continuously strive to adopt modern teaching techniques, innovative learning practices, and student-centered approaches that make learning meaningful, engaging, and effective. Our aim is not just to prepare students for examinations but to equip them with the knowledge, skills, discipline, and confidence to face real-life challenges and become responsible citizens.',
            'To our students, we promise an environment where dreams are encouraged and abilities are nurtured. To our teachers, we value your dedication as the foundation of every achievement. To our parents, we consider your trust and cooperation an essential part of our journey.',
            'As we look towards the future, our commitment remains stronger than ever – to provide equal opportunities, nurture individual talent, uphold moral values, and create lifelong learners who can make a positive difference in society.',
        ],
        'quote' => 'Our vision is simple yet powerful: To educate every child, discover every talent, nurture every dream, and empower every individual to achieve their fullest potential.',
        'closing' => 'Together, let us continue this journey of learning, excellence, and transformation.',
        'signoff' => ['Warm Regards,', 'The Manager', 'Acharya Sudarshan Foundation'],
        'preview' => 1,
        'title' => 'The Manager - Message',
        'tagline' => 'To educate every child, discover every talent, nurture every dream.',
    ],

    'principal' => [
        'slug' => 'principal-message',
        'label' => "From the Principal's Desk",
        'name' => 'Ms. Divya Sharma',
        'role' => 'Principal, Sudarshan Central School',
        'photo' => 'home/principal.jpg',
        'focus' => '68% 30%',
        'intro' => null,
        'heading' => null,
        'greeting' => 'Dear Parents and Students,',
        'paragraphs' => [
            "Education is not limited to academic achievement; it is a journey of discovering one's abilities, developing good values and learning to face life with confidence.",
            'At Sudarshan Central School, our endeavor is to create an environment where every child feels encouraged to learn, express ideas, ask questions and participate in new experiences. We believe that strong academic foundations, effective communication, creativity and discipline together help children grow into responsible individuals.',
            'Inspired by the ideals of Acharya Shri Sudarshan Ji Maharaj, we remain committed to promoting knowledge, equal learning opportunities and the holistic development of every student.',
            'I invite parents to work in partnership with us as we guide our children towards a brighter, more confident and meaningful future.',
        ],
        'quote' => null,
        'closing' => null,
        'signoff' => ['Warm regards,', 'Ms. Divya Sharma', 'Principal'],
        'preview' => 2,
        'title' => 'The Principal - Message',
        'tagline' => "Education is not limited to academic achievement; it is a journey of discovering one's abilities.",
    ],
];
