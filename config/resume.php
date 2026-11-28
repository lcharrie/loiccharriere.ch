<?php

/*
|--------------------------------------------------------------------------
| Resume content
|--------------------------------------------------------------------------
|
| Single source of the resume content. It is rendered as semantic HTML for
| search engines, screen readers and visitors without JavaScript, and passed
| as JSON to the interactive terminal.
|
*/

return [

    'last_updated' => '2022-02-15',

    /* Shown in search results and link previews, keep it under about 160 characters. */
    'seo' => [
        'description' => 'Loïc Charrière, software engineer and deputy group lead at the University of Bern: integration solutions with Java, Spring Boot, Apache Camel and DevOps.',
    ],

    'person' => [
        'name' => 'Loïc Charrière',
        'job_title' => 'Software Engineer',
        'email' => 'loic.charriere@ik.me',
        'phone' => '+41795788641',
        'phone_display' => '0795788641',
        'postal_code' => '2502',
        'locality' => 'Biel/Bienne',
        'country' => 'CH',
        'linkedin' => 'https://www.linkedin.com/in/loiccharriere/',
        'github' => 'https://github.com/lcharrie',
    ],

    'introduction' => 'Hello I’m Loïc Charrière. After my studies, I founded my start-up with an architect friend in the field of augmented reality. I enjoy the raw beauty of clean and optimized code, and the satisfaction of seeing my work exceed my client’s expectations.',

    'experience' => [
        [
            'period' => '2019-Current',
            'title' => 'co-founder Argon Studio snc',
            'organization' => 'Argon Studio snc',
            'description' => 'As co-director and main work force, I am confronted with all the challenges of starting a company, from production to business strategy, promotion, accounting and annual reports. I develop mobile applications allowing users to discover plans of apartments and buildings in 3D though augmented reality, as well as low cost virtual reality immersion using Google Cardboard. I support different actors in the field of architecture and real estate in their creation and promotion process. I also conducted workshops on the creation of artworks in augmented reality for students at the HES-SO.',
        ],
    ],

    'projects' => [
        [
            'title' => 'Argon XR - Mixed Reality',
            'link' => [
                'url' => 'https://github.com/ArgonStudioSNC/ArgonXR',
                'label' => 'github.com/ArgonStudioSNC/ArgonXR',
            ],
            'summary' => 'Mobile platform for augmented reality and virtual reality projects for architecture, art and education',
            'points' => [
                'Main product of our start-up',
                'I receive 3D models, I am then in charge of all the steps until the app publication.',
                'Used: Unity3D, Vuforia, C#, Unity CCD',
            ],
        ],
        [
            'title' => 'Mobile application for a wedding',
            'link' => null,
            'summary' => null,
            'points' => [
                'With backend and API, and features such as registration and communication with guests, accommodation solutions, interactive schedule, news feed, games and quizzes, photo album.',
                'I was responsible for the whole production process from the moment I received the layouts',
                'Used: Unity3D, C#, HTML5, PHP, MySQL, Laravel',
            ],
        ],
        [
            'title' => 'Various websites and web applications',
            'link' => null,
            'summary' => null,
            'points' => [
                'Full Stack development for private clients and universities',
                'Used: HTML5, PHP, JavaScript, Node.js, Composer, npm, MySQL, Laravel, Foundation',
            ],
        ],
        [
            'title' => 'Bachelor Thesis - VarroApp',
            'link' => null,
            'summary' => 'Application for Varroa Mites detection',
            'points' => [
                'Helps beekeepers in the fight against the Varroa parasite by counting dead mites based on a photo and using automated image processing techniques',
                'Used: Python, Java, C++, Android Studio',
            ],
        ],
    ],

    'education' => [
        [
            'period' => '2016-2018',
            'degree' => 'B.S. in Computer Science with specialisation in “Computer Perception and Virtual Reality”',
            'school' => 'Bern University of Applied Sciences',
            'note' => null,
        ],
        [
            'period' => '2013-2016',
            'degree' => 'Computer Science with track “Visual Computing”',
            'school' => 'École Polytechnique Fédérale de Lausanne',
            'note' => 'incomplete with 148 ECTS',
        ],
    ],

    /* Each inner list is one column of the terminal "skills" command. */
    'skills' => [
        ['Java', 'C#', 'Python', 'Unity3D'],
        ['Vuforia', 'Git', 'Scrum'],
        ['HTML5', 'CSS', 'PHP', 'JavaScript'],
        ['jQuery', 'MySQL', 'Laravel', 'VueJS'],
    ],

    'languages' => [
        ['name' => 'French', 'level' => 100],
        ['name' => 'German and Swiss-German', 'level' => 74],
        ['name' => 'English', 'level' => 81],
    ],

    'interests' => [
        'items' => [
            'Clarinet since I was 8 - Ensemble Clarmonics',
            'Badminton - Committee & Club Treasurer',
            'Politics - Les Vert·e·s, member and city council candidate',
            'PC gaming',
        ],
        'summary' => 'Through several community engagements, I have acquired a solid experience in planning and managing large projects',
    ],

];
