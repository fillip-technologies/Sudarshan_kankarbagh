<?php

/*
|--------------------------------------------------------------------------
| School facilities: one list used by the homepage section, every facility
| page, the facilities sidebar and the menus.
|--------------------------------------------------------------------------
| Each facility:
|   slug      URL of its page (/slug)
|   title     name shown on cards, menus and the page
|   tagline   short line under the title
|   icon      Font Awesome icon
|   home      photo for the homepage card   (public/facilities/...)
|   home_pos  optional: which part of the home photo stays in view on the card (x% y%)
|   page      photo for the facility page   (public/facilities/...)
|   summary   1-2 lines for the homepage card
|   blocks    page content, in order:
|               ['lead', text]            larger intro paragraph
|               ['p', text]               paragraph
|               ['h', text]               sub heading
|               ['cards', [[title, text], ...]]   grid of small cards
|               ['list', [text, ...]]     tick list
|               ['chips', [text, ...]]    pills
|               ['quote', text]           highlighted line
|               ['image', path, caption]  extra photo
|               ['split', title, text, path]  card with a photo beside it
| If a photo file does not exist yet, a blue icon placeholder is shown instead;
| just add the file with the same name to show it.
*/

return [

    [
        'slug' => 'our-campus',
        'title' => 'Our Campus',
        'tagline' => 'A Space Designed for Comfort & Inspiration',
        'icon' => 'fa-school',
        'home' => 'facilities/campus-1.jpg',
        'page' => 'facilities/campus-2.jpg',
        'summary' => 'A pleasant, welcoming and lively campus that encourages exploration, interaction and joyful experiences.',
        'blocks' => [
            ['lead', 'Every great experience begins with the right environment. The campus of Sudarshan Central School, Chandmari Road, Kankarbagh, Patna-20, offers a pleasant, welcoming and lively atmosphere surrounded by positivity and a spirit of togetherness.'],
            ['p', 'Its well-maintained surroundings and thoughtfully organized spaces create a comfortable setting that encourages exploration, interaction and joyful experiences. With an ambience that blends calmness, energy and enthusiasm, the campus provides a refreshing space where students can enjoy each day, build connections and create beautiful memories.'],
        ],
    ],

    [
        'slug' => 'safety-security',
        'title' => 'Safety & Security',
        'tagline' => "Your Child's Safety Comes First",
        'icon' => 'fa-shield-halved',
        'home' => 'facilities/safety-fit.jpg', // copy of safety.jpg with the black band at the top removed
        'page' => 'facilities/safety-1.jpg',
        'summary' => 'A safe, secure and well-monitored campus, with CCTV surveillance across the school and in every classroom.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, Kankarbagh, Chandmari Road, Patna-20, we understand that the safety and security of children are among the greatest concerns of every parent. We are committed to providing a safe, secure and well-monitored environment where every child can learn, grow and explore with confidence.'],
            ['p', 'To ensure the highest level of vigilance, our entire school campus is equipped with CCTV surveillance, and every classroom is under CCTV monitoring. From classrooms to corridors and other important areas of the school premises, continuous CCTV monitoring helps us maintain a close watch on daily activities and ensures a disciplined and secure atmosphere.'],
            ['p', 'Our safety measures reflect our commitment to protecting students, maintaining discipline and creating a sense of trust among parents. We believe that children learn best when they feel safe, comfortable and cared for. At Sudarshan Central School, we don\'t just educate children; we care for their safety, security and well-being every step of the way.'],
            ['quote', 'Safe Campus. Secure Classrooms. Happy Students. Reassured Parents.'],
        ],
    ],

    [
        'slug' => 'transportation',
        'title' => 'Transportation',
        'tagline' => 'Safe, Comfortable & Reliable School Transportation',
        'icon' => 'fa-van-shuttle',
        'home' => 'facilities/transportaion.jpg',
        'home_pos' => '12% 50%', // wide photo: keep the first van in view on the tall homepage card
        'page' => 'facilities/transportation-1.jpg',
        'summary' => 'School van transportation for convenient, punctual and comfortable daily travel between home and school.',
        'blocks' => [
            ['lead', 'Sudarshan Central School provides van transportation facilities to ensure convenient and comfortable commuting for students.'],
            ['p', 'The school vans help students travel between their homes and the school, making their daily journey easier and more accessible. The transportation service focuses on punctuality, proper coordination and the comfort of students, ensuring a smooth travel experience for both students and parents.'],
        ],
    ],

    [
        'slug' => 'laboratory',
        'title' => 'Laboratory',
        'tagline' => 'Exploring Science Through Practical Learning',
        'icon' => 'fa-flask',
        'home' => 'facilities/laboratory.jpg',
        'page' => 'facilities/labrotart-1.jpg',
        'summary' => 'Physics, Chemistry and Biology laboratories where students explore, experiment and learn by doing.',
        'blocks' => [
            ['lead', 'The Science Laboratory at Sudarshan Central School provides students with an opportunity to explore, experiment, and learn through practical experiences.'],
            ['p', 'Equipped with essential scientific instruments and learning resources, it encourages curiosity, critical thinking, and a scientific approach to understanding the world. Our laboratory makes learning science engaging, interactive, and meaningful.'],
            ['h', 'Our Laboratories'],
            ['cards', [
                ['Physics Laboratory', 'Provides students with hands-on learning experiences to understand the fundamental principles of physics. Through practical experiments and demonstrations, students explore concepts related to motion, force, light, electricity, and energy, fostering scientific curiosity and analytical thinking.'],
                ['Chemistry Laboratory', 'Offers students an engaging environment to explore the fascinating world of chemical reactions and substances. Equipped with essential laboratory apparatus and materials, it enables students to perform experiments, observe chemical changes, and develop practical skills while promoting scientific thinking and laboratory safety.'],
                ['Biology Laboratory', 'Provides students with opportunities to explore the wonders of life through practical learning and scientific observation. Students study plant and animal specimens, observe microscopic structures, and understand biological processes, developing a deeper appreciation of living organisms and the natural world.'],
            ]],
        ],
    ],

    [
        'slug' => 'library',
        'title' => 'Library',
        'tagline' => 'Where Every Book Opens a New World',
        'icon' => 'fa-book-open',
        'home' => 'facilities/library-1.jpg',
        'page' => 'facilities/library-inside-photo.png',
        'summary' => 'Age-wise collections for every class group, building a lifelong love for reading.',
        'blocks' => [
            ['lead', 'The library at Sudarshan Central School is a space for knowledge, exploration and independent learning. It offers students a variety of books carefully selected according to their age groups, learning levels and interests.'],
            ['p', 'To make reading more meaningful and enjoyable, individual books and reading materials are provided for different class groups.'],
            ['h', 'Our Class-Wise Reading Collection'],
            ['cards', [
                ['Nursery to Class 2 – Early Learning Books', 'Alphabet books, picture books, rhymes, colourful storybooks and activity-based books to develop early language skills and imagination.'],
                ['Classes 3 to 5 – Developing Young Readers', "Moral stories, illustrated storybooks, general knowledge books, children's encyclopedias and vocabulary-building books to encourage curiosity and reading habits."],
                ['Classes 6 to 8 – Knowledge and Exploration', 'Subject-related reference books, biographies, informative literature, general knowledge books and other reading materials to develop independent learning and critical thinking.'],
            ]],
            ['quote', 'Our aim is to cultivate a lifelong love for reading, encourage independent thinking and help every student discover the joy of learning beyond textbooks.'],
        ],
    ],

    [
        'slug' => 'computer-lab',
        'title' => 'Computer Lab',
        'tagline' => 'Empowering Young Minds Through Digital Learning',
        'icon' => 'fa-computer',
        'home' => 'facilities/computer-lab-2.jpg',
        'page' => 'facilities/computer-lab.png',
        'summary' => 'A technology-enabled lab building computer literacy, technical knowledge and digital confidence.',
        'blocks' => [
            ['lead', 'The Computer Lab at Sudarshan Central School provides students with an enriching and technology-enabled learning environment. Equipped with computers and essential digital learning resources, the laboratory helps students develop computer literacy, technical knowledge, and practical skills.'],
            ['p', 'Through hands-on activities and interactive sessions, students learn computer fundamentals, typing, digital applications, programming concepts, and responsible use of technology. The laboratory encourages logical thinking, creativity, problem-solving abilities, and digital confidence.'],
            ['chips', ['Computer Fundamentals', 'Typing', 'Digital Applications', 'Programming Concepts', 'Responsible Use of Technology']],
            ['p', 'Our Computer Laboratory plays an important role in preparing students for the digital world by making learning engaging, practical, and future-oriented.'],
        ],
    ],

    [
        'slug' => 'smart-classes',
        'title' => 'Smart Classes',
        'tagline' => 'Interactive Learning with Smart Boards',
        'icon' => 'fa-chalkboard-user',
        'home' => 'facilities/smart-class.jpg',
        'page' => 'facilities/smart-class-1.jpg',
        // PLACEHOLDER TEXT: replace with the school's own Smart Classes content when it is ready.
        'summary' => 'Classrooms with smart boards that make lessons visual, interactive and engaging.',
        'blocks' => [
            ['lead', 'Our smart classrooms are equipped with interactive smart boards that bring lessons to life through pictures, videos and digital content.'],
            ['p', 'Visual and interactive teaching helps students understand concepts more clearly, stay attentive and enjoy learning, while teachers can explain difficult topics in a simple and engaging way.'],
        ],
    ],

    [
        'slug' => 'sports',
        'title' => 'Sports',
        'tagline' => 'Building Fitness, Teamwork & Sportsmanship',
        'icon' => 'fa-basketball',
        'home' => 'facilities/games.jpg',
        'page' => 'facilities/games-1.jpg',
        'summary' => 'Badminton, cricket, volleyball, basketball, chess, carrom and ludo for fitness, teamwork and sportsmanship.',
        'blocks' => [
            ['chips', ['Badminton', 'Cricket', 'Volleyball', 'Basketball', 'Chess', 'Carrom', 'Ludo']],
            ['lead', 'At Sudarshan Central School, sports and recreational activities play an important role in the holistic development of students. They promote physical fitness, teamwork, concentration, discipline, and sportsmanship while providing opportunities for students to explore their interests and talents.'],
            ['cards', [
                ['Badminton', 'Improves agility, coordination, reflexes, and concentration through an exciting game of speed and precision.'],
                ['Cricket', 'Develops teamwork, strategic thinking, patience, and physical endurance while encouraging fair play and leadership.'],
                ['Volleyball', 'Encourages teamwork, communication, coordination, and quick decision-making through energetic team play.'],
                ['Basketball', 'Enhances stamina, balance, coordination, and teamwork while developing strategic thinking and confidence.'],
                ['Chess', 'Sharpens concentration, logical reasoning, patience, and problem-solving skills through strategic thinking.'],
                ['Carrom', 'Develops precision, focus, hand-eye coordination, and tactical skills through an engaging indoor game.'],
                ['Ludo', 'Promotes social interaction, patience, strategic thinking, and friendly competition in a fun recreational setting.'],
            ]],
            ['p', 'At Sudarshan Central School, sports are an integral part of holistic education. We encourage every student to participate, explore their interests, and develop confidence, discipline, teamwork, and a spirit of sportsmanship. Through regular sports activities, we aim to nurture healthy, active, and responsible individuals who are ready to succeed both on and off the field.'],
        ],
    ],

    [
        'slug' => 'music-dance',
        'title' => 'Music & Dance',
        'tagline' => 'Where Creativity Finds Its Rhythm',
        'icon' => 'fa-music',
        'home' => 'facilities/dancing.jpg',
        'page' => 'facilities/dancing-1.jpg',
        'summary' => 'Guitar, drums, tabla and many dance styles, with a stage for every talent.',
        'blocks' => [
            ['lead', 'At Sudarshan Central School, we believe that every child has a unique talent waiting to be discovered. Music and dance are an important part of our co-curricular activities, providing students with opportunities to express themselves, explore their creativity and build confidence. We encourage every student to discover the joy of artistic expression and develop their abilities beyond academics.'],
            ['h', 'Music – Discover the Rhythm Within'],
            ['p', 'Our music section provides students with opportunities to explore the world of melodies, beats and musical instruments. We encourage young learners to develop an interest in music through practice, creativity and participation.'],
            ['cards', [
                ['Guitar', 'An opportunity to explore melodies, chords and musical expressions.'],
                ['Drums', 'Developing rhythm, timing and coordination through beats.'],
                ['Tabla', 'Introducing students to the beauty of traditional Indian percussion and classical rhythms.'],
            ]],
            ['p', 'Through musical activities, students learn to appreciate different styles of music while developing concentration, creativity and self-expression.'],
            ['h', 'Dance – Let Every Move Tell a Story'],
            ['p', 'At SCS, dance is a celebration of energy, expression and imagination. We encourage students to explore their dancing abilities through different dance styles, movements and choreographed performances. From graceful traditional dances to lively Bollywood and western dance forms, students get opportunities to express their emotions, showcase their creativity and enjoy the art of movement.'],
            ['h', 'Beyond Music & Dance – A Platform to Shine'],
            ['p', 'We believe that talent grows when it receives the right encouragement and opportunities. Students are motivated to participate in:'],
            ['list', [
                'Cultural celebrations and festive performances.',
                'School functions and special events.',
                'Group dance and musical performances.',
                'Stage presentations and talent showcases.',
                'Creative activities that promote teamwork and confidence.',
            ]],
            ['quote', "At Sudarshan Central School, we don't just teach students to sing or dance; we inspire them to express, explore and shine. Because every child has a rhythm, and every talent deserves a stage!"],
        ],
    ],

    [
        'slug' => 'karate',
        'title' => 'Karate',
        'tagline' => 'Building Strength, Discipline & Confidence',
        'icon' => 'fa-hand-fist',
        'home' => 'facilities/karate.jpg',
        'page' => 'facilities/karate-1.jpg',
        'summary' => 'Training that builds physical fitness, self-discipline, confidence and personal safety.',
        'blocks' => [
            ['lead', 'Karate helps students develop physical fitness, self-discipline, concentration, confidence, and self-control.'],
            ['p', 'Through regular training, students learn basic techniques, balance, coordination, and respect for others. Karate encourages mental strength, perseverance, and a positive attitude while promoting personal safety and responsible behavior.'],
            ['chips', ['Physical Fitness', 'Self-Discipline', 'Concentration', 'Confidence', 'Self-Control', 'Personal Safety']],
            ['quote', 'Karate training empowers students to become confident, disciplined, and resilient individuals, helping them face challenges with courage, respect, and determination.'],
        ],
    ],

    [
        'slug' => 'skills-development',
        'title' => 'Skills Development',
        'tagline' => 'Building Confidence, Communication & Creativity',
        'icon' => 'fa-lightbulb',
        'home' => 'facilities/painting.jpg',
        'page' => 'facilities/painting-1.jpg',
        'summary' => 'English communication, foreign languages, motor skills, and art & craft for creative thinking.',
        'blocks' => [
            ['h', 'English Communication & Personality Development'],
            ['p', 'Building Confidence, Communication & Character.'],
            ['cards', [
                ['Communication & Personality Development', 'Students develop effective communication, good manners, and positive personality traits.'],
                ['Public Speaking and Storytelling', 'Activities improve speaking skills, creativity, imagination, and stage confidence.'],
                ['Group Discussions and Debates', 'Students learn to express opinions, listen to others, and think logically.'],
                ['Communication in English', 'Interactive conversations improve vocabulary, pronunciation, and English fluency.'],
                ['Confidence and Stage Presentation', 'Presentations and performances help students overcome hesitation and build confidence.'],
            ]],
            ['h', 'Foreign Languages'],
            ['p', 'Foreign Language Programme – Exploring Languages, Embracing Cultures.'],
            ['cards', [
                ['French Language', 'Students learn basic French vocabulary, greetings, expressions, and simple conversations, developing communication skills and cultural awareness.'],
                ['German Language', 'Students explore German words, greetings, pronunciation, and everyday phrases through interactive activities and engaging language lessons.'],
            ]],
            ['h', 'Motor Skills Development'],
            ['p', 'Strengthening Coordination, Balance & Movement.'],
            ['split', 'Fine Motor Skills', 'Activities like colouring, cutting, drawing, threading, and clay modelling improve hand-eye coordination and finger control.', 'facilities/fun-activities.jpg'],
            ['h', 'Art & Craft and Creative Thinking'],
            ['p', 'Inspiring Imagination, Creativity & Innovation.'],
            ['cards', [
                ['Drawing and Painting', 'Students express creativity through colours, drawings, and artistic designs.'],
                ['Best Out of Waste', 'Students create useful and decorative items from reusable materials.'],
                ['Origami and Handicrafts', 'Paper folding and craft activities improve creativity and fine motor skills.'],
                ['DIY Projects and Model Making', 'Hands-on projects encourage innovation, imagination, and practical learning.'],
            ]],
        ],
    ],

    [
        'slug' => 'classroom-activity',
        'title' => 'Classroom Activity',
        'tagline' => 'Creative & Vocational Skill Development Activities',
        'icon' => 'fa-palette',
        'home' => 'facilities/activities.jpg',
        'page' => 'facilities/activities-1.jpg',
        'summary' => 'Hands-on creative and vocational activities, from Madhubani painting to gardening and calligraphy.',
        'blocks' => [
            ['cards', [
                ['Best Out of Waste', 'Creating useful and decorative items from recycled and waste materials.'],
                ['Wool Weaving', 'Making colourful patterns and designs using wool and simple weaving techniques.'],
                ['Knitting & Crochet', 'Learning to create handmade items using wool, yarn and needles or hooks.'],
                ['Madhubani Painting', 'Exploring traditional Indian folk art through colourful patterns and designs.'],
                ['Rangoli Designing', 'Creating beautiful patterns using colours, flowers and other decorative materials.'],
                ['Soap Making', 'Learning to make decorative handmade soaps under teacher supervision.'],
                ['Candle Decoration', 'Decorating candles with colours, designs and decorative materials.'],
                ['No-Fire Cooking', 'Preparing simple and healthy snacks without using fire or heating appliances.'],
                ['Gift Wrapping', 'Learning creative ways to wrap, decorate and present gifts.'],
                ['Gardening & Seed Planting', 'Learning to plant seeds, care for plants and understand nature.'],
                ['Calligraphy', 'Developing beautiful handwriting through creative lettering and writing techniques.'],
                ['Bookmark Making', 'Designing handmade bookmarks using paper, colours, ribbons and craft materials.'],
            ]],
        ],
    ],

    [
        'slug' => 'needle-work',
        'title' => 'Needle Work & Embroidery',
        'tagline' => 'Developing Creativity, Patience & Practical Skills',
        'icon' => 'fa-scissors',
        'home' => 'facilities/needle.jpg',
        'page' => 'facilities/needle-1.jpg',
        'summary' => 'Hand embroidery, button stitching, fabric decoration and basic sewing skills.',
        'blocks' => [
            ['cards', [
                ['Basic Hand Embroidery', 'Students learn simple embroidery patterns and decorative stitching.'],
                ['Button Stitching', 'Students practice attaching buttons and develop practical life skills.'],
                ['Simple Fabric Decoration', 'Students decorate fabrics using creative designs and patterns.'],
                ['Basic Sewing Skills', 'Students learn simple sewing techniques and safe handling of sewing tools.'],
            ]],
        ],
    ],

];
