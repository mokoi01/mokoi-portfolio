<?php

/*
|--------------------------------------------------------------------------
| Portfolio Content
|--------------------------------------------------------------------------
| Single source of truth for the profile, school history, tech stack,
| projects, certificates and contact data. Translatable strings use
| ['en' => ..., 'id' => ...] pairs; everything else is language-neutral.
| Years for the schooling are computed from the current date, so the
| timeline stays correct without editing this file.
*/

$now = (int) date('Y');
$isSeniorHigh = $now >= 2024;

return [

    'profile' => [
        'name' => 'Kaka Kendra Nugraha',
        'nickname' => 'mokoi',
        'role' => [
            'en' => 'Junior Programmer',
            'id' => 'Junior Programmer',
        ],
        'tagline' => [
            'en' => 'Still learning, one project at a time.',
            'id' => 'Masih belajar, satu proyek demi satu proyek.',
        ],
        'photo' => 'images/kenn.jpg',
        'photo_alt' => [
            'en' => 'Portrait of Kaka Kendra Nugraha',
            'id' => 'Foto Kaka Kendra Nugraha',
        ],
        'logo' => 'images/logo-mk-ink.png',
        'logo_white' => 'images/logo-mk-white.png',
        // Drop your own CV here and it will be served instead of the generated PDF.
        'cv_file' => 'cv/kaka-kendra-nugraha-cv.pdf',
        'location' => [
            'en' => 'Katapang, Bandung Regency, Indonesia',
            'id' => 'Katapang, Kabupaten Bandung, Indonesia',
        ],
        'hero_description' => [
            'en' => 'A junior programmer who is still learning — Grade 12 Software Engineering (RPL) student at SMKN 1 Katapang, building web apps with HTML, CSS, PHP, Blade, React and MySQL.',
            'id' => 'Junior programmer yang masih belajar — siswa kelas 12 Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang, membangun aplikasi web dengan HTML, CSS, PHP, Blade, React, dan MySQL.',
        ],
        'about' => [
            'en' => [
                'I am Kaka Kendra Nugraha, a junior programmer and Grade 12 Software Engineering (Rekayasa Perangkat Lunak) student at SMKN 1 Katapang. I am still learning, and I enjoy turning what I learn into small, working web applications.',
                'I build with HTML, CSS, PHP, Laravel Blade, React and MySQL, and keep everything on GitHub. I also use Figma to plan interfaces before I code them.',
                'Before SMKN 1 Katapang I studied at TK Darussalam, SDN Cangkuang 02 and MTs Nurul Iman — the schools that led me here.',
            ],
            'id' => [
                'Saya Kaka Kendra Nugraha, junior programmer dan siswa kelas 12 Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang. Saya masih belajar, dan saya senang mengubah apa yang saya pelajari menjadi aplikasi web kecil yang berfungsi.',
                'Saya membangun aplikasi dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL, lalu menyimpannya di GitHub. Saya juga memakai Figma untuk merancang antarmuka sebelum menulis kode.',
                'Sebelum SMKN 1 Katapang, saya bersekolah di TK Darussalam, SDN Cangkuang 02, dan MTs Nurul Iman — sekolah-sekolah yang membawa saya sampai di sini.',
            ],
        ],
        'facts' => [
            [
                'label' => ['en' => 'Status', 'id' => 'Status'],
                'value' => ['en' => 'Junior programmer — still learning', 'id' => 'Junior programmer — masih belajar'],
            ],
            [
                'label' => ['en' => 'School', 'id' => 'Pendidikan'],
                'value' => [
                    'en' => $isSeniorHigh ? 'SMKN 1 Katapang — Grade 12, Software Engineering (RPL)' : 'SMKN 1 Katapang — Software Engineering (RPL)',
                    'id' => $isSeniorHigh ? 'SMKN 1 Katapang — kelas 12, Rekayasa Perangkat Lunak (RPL)' : 'SMKN 1 Katapang — Rekayasa Perangkat Lunak (RPL)',
                ],
            ],
            [
                'label' => ['en' => 'Graduating', 'id' => 'Lulus'],
                'value' => ['en' => '2027', 'id' => '2027'],
            ],
            [
                'label' => ['en' => 'Focus', 'id' => 'Fokus'],
                'value' => ['en' => 'Web development (front-end & back-end)', 'id' => 'Pengembangan web (front-end & back-end)'],
            ],
        ],
        'cv_summary' => [
            'en' => 'Junior programmer and Grade 12 Software Engineering (RPL) student at SMKN 1 Katapang (graduating 2027). Builds web applications with HTML, CSS, PHP, Laravel Blade, React and MySQL; has completed Dicoding classes on web, JavaScript, React, back-end and cloud, and graduated from Coding Camp 2026 powered by DBS Foundation (Full-Stack Web Developer).',
            'id' => 'Junior programmer dan siswa kelas 12 Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang (lulus 2027). Membangun aplikasi web dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL; telah menyelesaikan kelas Dicoding tentang web, JavaScript, React, back-end, dan cloud, serta lulus dari Coding Camp 2026 powered by DBS Foundation (Full-Stack Web Developer).',
        ],
    ],

    /*
    | Schooling — earliest first. `end` is null for the current school,
    | `status` marks the in-progress entry and `note` adds the class/year.
    */
    'schooling' => [
        [
            'name' => 'TK Darussalam',
            'level' => ['en' => 'Kindergarten', 'id' => 'TK'],
            'start' => 2011,
            'end' => 2013,
            'note' => null,
        ],
        [
            'name' => 'SDN Cangkuang 02',
            'level' => ['en' => 'Elementary school', 'id' => 'SD'],
            'start' => 2013,
            'end' => 2019,
            'note' => null,
        ],
        [
            'name' => 'MTs Nurul Iman',
            'level' => ['en' => 'Junior high school', 'id' => 'MTs'],
            'start' => 2018,
            'end' => 2024,
            'note' => null,
        ],
        [
            'name' => 'SMKN 1 Katapang',
            'level' => ['en' => 'Vocational high school', 'id' => 'SMK'],
            'major' => ['en' => 'Software Engineering (RPL)', 'id' => 'Rekayasa Perangkat Lunak (RPL)'],
            'start' => 2024,
            'end' => 2027,
            'status' => ['en' => 'Grade 12 · graduating 2027', 'id' => 'Kelas 12 · lulus 2027'],
            'note' => null,
        ],
    ],

    /*
    | Tech stack with logos. Logos live in public/images/logos/*.svg.
    | `note` is a short honest description of how each one is used.
    */
    'stack' => [
        [
            'name' => 'HTML',
            'logo' => 'images/logos/html5.svg',
            'note' => ['en' => 'Semantic page structure', 'id' => 'Struktur halaman semantik'],
        ],
        [
            'name' => 'CSS',
            'logo' => 'images/logos/css.svg',
            'note' => ['en' => 'Responsive layout & styling', 'id' => 'Tata letak responsif & styling'],
        ],
        [
            'name' => 'PHP',
            'logo' => 'images/logos/php.svg',
            'note' => ['en' => 'Server-side logic', 'id' => 'Logika sisi server'],
        ],
        [
            'name' => 'Laravel Blade',
            'logo' => 'images/logos/blade.svg',
            'note' => ['en' => 'Templating for web apps', 'id' => 'Templating untuk aplikasi web'],
        ],
        [
            'name' => 'React',
            'logo' => 'images/logos/react.svg',
            'note' => ['en' => 'Component-based UI', 'id' => 'Antarmuka berbasis komponen'],
        ],
        [
            'name' => 'MySQL',
            'logo' => 'images/logos/mysql.svg',
            'note' => ['en' => 'Relational database', 'id' => 'Database relasional'],
        ],
        [
            'name' => 'Git',
            'logo' => 'images/logos/git.svg',
            'note' => ['en' => 'Version control', 'id' => 'Kontrol versi'],
        ],
        [
            'name' => 'GitHub',
            'logo' => 'images/logos/github.svg',
            'note' => ['en' => 'Repositories & collaboration', 'id' => 'Repositori & kolaborasi'],
        ],
        [
            'name' => 'Figma',
            'logo' => 'images/logos/figma.svg',
            'note' => ['en' => 'Interface design before coding', 'id' => 'Desain antarmuka sebelum coding'],
        ],
    ],

    /*
    | Projects — real repositories from github.com/mokoi01, plus one that is
    | still being built. `cats` drive the filter toggle; `year` sorts them.
    */
    'projects' => [
        [
            'id' => 'sabung',
            'title' => 'SaBung',
            'cats' => ['web'],
            'stack' => ['React', 'TypeScript', 'Tailwind CSS'],
            'year' => 2026,
            'image' => 'images/projects/sabung.jpg',
            'image_alt' => ['en' => 'SaBung dashboard screenshot', 'id' => 'Tangkapan layar dasbor SaBung'],
            'summary' => [
                'en' => 'SaBung (Saving and Tabung) — a goal-based savings and personal balance tracker in Rupiah.',
                'id' => 'SaBung (Saving and Tabung) — pencatat saldo dan tabungan bertarget dalam Rupiah.',
            ],
            'details' => [
                'en' => 'Built with React, Vite, TypeScript, Tailwind CSS, Lucide and Recharts. Runs entirely in the browser: data is stored in localStorage with no account or server.',
                'id' => 'Dibangun dengan React, Vite, TypeScript, Tailwind CSS, Lucide, dan Recharts. Berjalan sepenuhnya di browser: data disimpan di localStorage tanpa akun atau server.',
            ],
            'link' => 'https://github.com/mokoi01/sabung',
        ],
        [
            'id' => 'jadwal-pelajaran',
            'title' => 'Jadwal Pelajaran',
            'cats' => ['web'],
            'stack' => ['Laravel', 'React'],
            'year' => 2026,
            'summary' => [
                'en' => 'A school lesson-schedule app with a Laravel back-end and a React front-end — still in progress.',
                'id' => 'Aplikasi jadwal pelajaran sekolah dengan back-end Laravel dan front-end React — masih dikerjakan.',
            ],
            'details' => [
                'en' => 'Details, screenshots and the repository link will be added later.',
                'id' => 'Detail, tangkapan layar, dan tautan repositori akan ditambahkan kemudian.',
            ],
            'link' => null,
        ],
        [
            'id' => 'kafe-ukk',
            'title' => 'Kafe Senja',
            'cats' => ['web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'year' => 2026,
            'summary' => [
                'en' => 'A café management system for a UKK school assessment: manager, cashier and customer roles, with a customer app.',
                'id' => 'Sistem manajemen kafe untuk penilaian UKK sekolah: peran manajer, kasir, dan pelanggan, dengan aplikasi pelanggan.',
            ],
            'details' => [
                'en' => 'Roles for Manager, Cashier and Customer, a Laravel web app with Blade and Tailwind CSS plus a customer app and APK build.',
                'id' => 'Tiga peran (Manajer, Kasir, Pelanggan), aplikasi web Laravel dengan Blade dan Tailwind CSS beserta aplikasi pelanggan dan build APK.',
            ],
            'link' => 'https://github.com/mokoi01/Kafe-UKK',
        ],
        [
            'id' => 'minishop',
            'title' => 'MiniShop',
            'cats' => ['web'],
            'stack' => ['React', 'Vite'],
            'year' => 2025,
            'summary' => [
                'en' => 'A simple e-commerce front-end: browse products, search by name, filter by category, view product detail and add items to a cart.',
                'id' => 'Front-end e-commerce sederhana: melihat produk, mencari berdasarkan nama, memfilter kategori, melihat detail produk, dan menambahkan ke keranjang.',
            ],
            'details' => [
                'en' => 'Built with React and Vite, with product data from the Fake Store API, category filters, pagination and a shopping cart.',
                'id' => 'Dibangun dengan React dan Vite, memakai data produk dari Fake Store API, filter kategori, pagination, dan keranjang belanja.',
            ],
            'link' => 'https://github.com/mokoi01/minishop',
        ],
        [
            'id' => 'simplepos',
            'title' => 'SimplePOS',
            'cats' => ['web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'year' => 2025,
            'image' => 'images/projects/simplepos.png',
            'image_alt' => ['en' => 'SimplePOS dashboard screenshot', 'id' => 'Tangkapan layar dasbor SimplePOS'],
            'summary' => [
                'en' => 'A Laravel point-of-sale app for product catalog, stock, promos, cashier sales and sales summaries.',
                'id' => 'Aplikasi kasir berbasis Laravel untuk katalog produk, stok, promo, penjualan kasir, dan ringkasan penjualan.',
            ],
            'details' => [
                'en' => 'Blade + Tailwind CSS interface with role-based access, server-side DataTables and cashier transactions.',
                'id' => 'Antarmuka Blade + Tailwind CSS dengan akses berbasis role, DataTables server-side, dan transaksi kasir.',
            ],
            'link' => 'https://github.com/mokoi01/SimplePOS',
        ],
        [
            'id' => 'omnichat-fe',
            'title' => 'Omnichat-FE',
            'cats' => ['web'],
            'stack' => ['Next.js'],
            'year' => 2025,
            'summary' => [
                'en' => 'The front-end of an omnichannel chat app, built as a school inquiry dashboard.',
                'id' => 'Front-end aplikasi chat omnichannel, dibangun sebagai dasbor pertanyaan sekolah.',
            ],
            'details' => [
                'en' => 'A Next.js front-end project (built with v0).',
                'id' => 'Proyek front-end Next.js (dibangun dengan v0).',
            ],
            'link' => 'https://github.com/mokoi01/Omnichat-FE',
        ],
        [
            'id' => 'djapang',
            'title' => 'Djapang',
            'cats' => ['web'],
            'stack' => ['Laravel'],
            'year' => 2025,
            'summary' => [
                'en' => 'A Laravel web application built for a PKK assignment.',
                'id' => 'Aplikasi web Laravel yang dibuat untuk tugas PKK.',
            ],
            'details' => [
                'en' => 'A Laravel project exploring routing, Blade views, controllers and MySQL.',
                'id' => 'Proyek Laravel untuk mendalami routing, view Blade, controller, dan MySQL.',
            ],
            'link' => 'https://github.com/mokoi01/Djapang',
        ],
        [
            'id' => 'kasku',
            'title' => 'Kasku',
            'cats' => ['web'],
            'stack' => ['JavaScript'],
            'year' => 2025,
            'summary' => [
                'en' => 'A cash-record web app experiment made for a school assignment.',
                'id' => 'Eksperimen aplikasi web pencatatan kas untuk tugas sekolah.',
            ],
            'details' => [
                'en' => 'A small browser-based cash book; the repository holds the source.',
                'id' => 'Buku kas kecil berbasis browser; sumbernya ada di repositori.',
            ],
            'link' => 'https://github.com/mokoi01/Kasku',
        ],
        [
            'id' => 'game',
            'title' => 'Game',
            'cats' => ['web'],
            'stack' => ['TypeScript'],
            'year' => 2025,
            'summary' => [
                'en' => 'A small "full AI" game experiment written in TypeScript.',
                'id' => 'Eksperimen game kecil "full ai" yang ditulis dengan TypeScript.',
            ],
            'details' => [
                'en' => 'An experiment with TypeScript and browser game loops.',
                'id' => 'Eksperimen dengan TypeScript dan game loop di browser.',
            ],
            'link' => 'https://github.com/mokoi01/game',
        ],
    ],

    /*
    | Certificates & programmes. `type` is `certificate` or `programme`;
    | `link` is a public verification URL when available. Sorted newest first.
    */
    'certificates' => [
        [
            'id' => 'coding-camp',
            'cover' => 'certificates/covers/coding-camp.png',
            'file' => 'certificates/coding-camp.pdf',
            'date' => ['en' => 'Jan – May 2026', 'id' => 'Jan – Mei 2026'],
            'sort' => '2026-05-11',
            'type' => 'programme',
            'title' => ['en' => 'Coding Camp 2026 powered by DBS Foundation', 'id' => 'Coding Camp 2026 powered by DBS Foundation'],
            'issuer' => ['en' => 'DBS Foundation · Full-Stack Web Developer learning path', 'id' => 'DBS Foundation · Jalur belajar Full-Stack Web Developer'],
            'description' => [
                'en' => 'Graduated (Full) after the Full-Stack Web Developer learning path, with the capstone project BeinBout (team CC26-PS072).',
                'id' => 'Lulus (Full) dari jalur belajar Full-Stack Web Developer dengan proyek capstone BeinBout (tim CC26-PS072).',
            ],
            'link' => null,
        ],
        [
            'id' => 'dicoding-smk',
            'cover' => 'certificates/covers/dicoding-smk-2026.png',
            'file' => 'certificates/dicoding-smk-2026.pdf',
            'date' => ['en' => '16 Apr 2026', 'id' => '16 Apr 2026'],
            'sort' => '2026-04-16',
            'type' => 'certificate',
            'title' => ['en' => 'Dicoding SMK 2026', 'id' => 'Dicoding SMK 2026'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'Short course “English for Business Communication” (3 hours) — overall score 78%.',
                'id' => 'Kursus singkat “English for Business Communication” (3 jam) — skor keseluruhan 78%.',
            ],
            'link' => null,
        ],
        [
            'id' => 'back-end-js',
            'cover' => 'certificates/covers/back-end-js.png',
            'file' => 'certificates/back-end-js.pdf',
            'date' => ['en' => '15 Mar 2026', 'id' => '15 Mar 2026'],
            'sort' => '2026-03-15',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Back-End Pemula dengan JavaScript', 'id' => 'Belajar Back-End Pemula dengan JavaScript'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'Building a simple RESTful API and understanding how client and server communicate.',
                'id' => 'Membuat RESTful API sederhana dan memahami cara client dan server berkomunikasi.',
            ],
            'link' => 'https://www.dicoding.com/certificates/GRX5WD1YKZ0M',
        ],
        [
            'id' => 'react',
            'cover' => 'certificates/covers/react.png',
            'file' => 'certificates/react.pdf',
            'date' => ['en' => '9 Mar 2026', 'id' => '9 Mar 2026'],
            'sort' => '2026-03-09',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Membuat Aplikasi Web dengan React', 'id' => 'Belajar Membuat Aplikasi Web dengan React'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'Reusable components, state, and reactive web applications with React.',
                'id' => 'Komponen yang dapat dipakai ulang, state, dan aplikasi web reaktif dengan React.',
            ],
            'link' => 'https://www.dicoding.com/certificates/NVP7NOVWVZR0',
        ],
        [
            'id' => 'front-end-pemula',
            'cover' => 'certificates/covers/front-end-pemula.png',
            'file' => 'certificates/front-end-pemula.pdf',
            'date' => ['en' => '26 Feb 2026', 'id' => '26 Feb 2026'],
            'sort' => '2026-02-26',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Membuat Front-End Web untuk Pemula', 'id' => 'Belajar Membuat Front-End Web untuk Pemula'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'Interactive front-end apps with DOM manipulation and web storage.',
                'id' => 'Aplikasi front-end interaktif dengan manipulasi DOM dan web storage.',
            ],
            'link' => 'https://www.dicoding.com/certificates/MEPJOKVNWZ3V',
        ],
        [
            'id' => 'javascript',
            'cover' => 'certificates/covers/javascript.png',
            'file' => 'certificates/javascript.pdf',
            'date' => ['en' => '11 Feb 2026', 'id' => '11 Feb 2026'],
            'sort' => '2026-02-11',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Pemrograman JavaScript', 'id' => 'Belajar Dasar Pemrograman JavaScript'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'JavaScript fundamentals for web development with Node.js.',
                'id' => 'Dasar JavaScript untuk pengembangan web dengan Node.js.',
            ],
            'link' => 'https://www.dicoding.com/certificates/L4PQ9RGJOPO1',
        ],
        [
            'id' => 'web-dasar',
            'cover' => 'certificates/covers/web-dasar.png',
            'file' => 'certificates/web-dasar.pdf',
            'date' => ['en' => '29 Jan 2026', 'id' => '29 Jan 2026'],
            'sort' => '2026-01-29',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Pemrograman Web', 'id' => 'Belajar Dasar Pemrograman Web'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'HTML and CSS foundations for building websites.',
                'id' => 'Fondasi HTML dan CSS untuk membangun website.',
            ],
            'link' => 'https://www.dicoding.com/certificates/GRX5JVJNYX0M',
        ],
        [
            'id' => 'cloud-aws',
            'cover' => 'certificates/covers/cloud-aws.png',
            'file' => 'certificates/cloud-aws.pdf',
            'date' => ['en' => '19 Jan 2026', 'id' => '19 Jan 2026'],
            'sort' => '2026-01-19',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Cloud dan Gen AI di AWS', 'id' => 'Belajar Dasar Cloud dan Gen AI di AWS'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'AWS Cloud basics: services, global infrastructure and pricing.',
                'id' => 'Dasar AWS Cloud: layanan, infrastruktur global, dan harga.',
            ],
            'link' => 'https://www.dicoding.com/certificates/QLZ96W617Z5D',
        ],
        [
            'id' => 'logic-101',
            'cover' => 'certificates/covers/logic-101.png',
            'file' => 'certificates/logic-101.pdf',
            'date' => ['en' => '17 Jan 2026', 'id' => '17 Jan 2026'],
            'sort' => '2026-01-17',
            'type' => 'certificate',
            'title' => ['en' => 'Pengenalan ke Logika Pemrograman (Programming Logic 101)', 'id' => 'Pengenalan ke Logika Pemrograman (Programming Logic 101)'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'Basic programming logic and problem solving.',
                'id' => 'Logika pemrograman dasar dan pemecahan masalah.',
            ],
            'link' => 'https://www.dicoding.com/certificates/NVP7J0J1OXR0',
        ],
        [
            'id' => 'dasar-pemrograman',
            'cover' => 'certificates/covers/dasar-pemrograman.png',
            'file' => 'certificates/dasar-pemrograman.pdf',
            'date' => ['en' => '13 Jan 2026', 'id' => '13 Jan 2026'],
            'sort' => '2026-01-13',
            'type' => 'certificate',
            'title' => ['en' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software', 'id' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'description' => [
                'en' => 'First step into software development with HTML, CSS and JavaScript basics.',
                'id' => 'Langkah awal menjadi pengembang software dengan dasar HTML, CSS, dan JavaScript.',
            ],
            'link' => 'https://www.dicoding.com/certificates/QLZ96W687Z5D',
        ],
    ],

    'contact' => [
        'email' => 'kenzoferdinan1@gmail.com',
        'github' => 'https://github.com/mokoi01',
        'github_label' => 'github.com/mokoi01',
    ],
];
