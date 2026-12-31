<?php

/*
|--------------------------------------------------------------------------
| Portfolio Content
|--------------------------------------------------------------------------
| Single source of truth for the profile, tech stack, projects, journey
| (certificates) and contact data. Translatable strings use ['en' => ..., 'id' => ...]
| pairs; everything else is language-neutral.
*/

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
            'en' => 'Indonesia',
            'id' => 'Indonesia',
        ],
        'hero_description' => [
            'en' => 'I am a junior programmer who is still learning — a Software Engineering (RPL) student at SMKN 1 Katapang building web apps with HTML, CSS, PHP, Blade, React and MySQL.',
            'id' => 'Saya junior programmer yang masih belajar — siswa Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang yang membangun aplikasi web dengan HTML, CSS, PHP, Blade, React, dan MySQL.',
        ],
        'about' => [
            'en' => [
                'I am Kaka Kendra Nugraha, a junior programmer and Software Engineering (Rekayasa Perangkat Lunak) student at SMKN 1 Katapang. I am still learning, and I enjoy turning what I learn into small, working web applications.',
                'I build with HTML, CSS, PHP, Laravel Blade, React and MySQL, and keep everything on GitHub. I also use Figma to plan interfaces before I code them.',
                'In early 2026 I completed a series of Dicoding classes — from web basics and JavaScript to React, back-end and cloud — and graduated from the Coding Camp 2026 programme powered by DBS Foundation as a Full-Stack Web Developer.',
            ],
            'id' => [
                'Saya Kaka Kendra Nugraha, junior programmer dan siswa Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang. Saya masih belajar, dan saya senang mengubah apa yang saya pelajari menjadi aplikasi web kecil yang berfungsi.',
                'Saya membangun aplikasi dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL, lalu menyimpannya di GitHub. Saya juga memakai Figma untuk merancang antarmuka sebelum menulis kode.',
                'Awal 2026 saya menyelesaikan serangkaian kelas Dicoding — dari dasar web dan JavaScript hingga React, back-end, dan cloud — serta lulus dari program Coding Camp 2026 powered by DBS Foundation sebagai Full-Stack Web Developer.',
            ],
        ],
        'facts' => [
            [
                'label' => ['en' => 'Status', 'id' => 'Status'],
                'value' => ['en' => 'Junior programmer — still learning', 'id' => 'Junior programmer — masih belajar'],
            ],
            [
                'label' => ['en' => 'Education', 'id' => 'Pendidikan'],
                'value' => [
                    'en' => 'SMKN 1 Katapang — Software Engineering (RPL)',
                    'id' => 'SMKN 1 Katapang — Rekayasa Perangkat Lunak (RPL)',
                ],
            ],
            [
                'label' => ['en' => 'Focus', 'id' => 'Fokus'],
                'value' => ['en' => 'Web development (front-end & back-end)', 'id' => 'Pengembangan web (front-end & back-end)'],
            ],
            [
                'label' => ['en' => 'Location', 'id' => 'Lokasi'],
                'value' => ['en' => 'Indonesia', 'id' => 'Indonesia'],
            ],
        ],
        'cv_summary' => [
            'en' => 'Junior programmer and Software Engineering (RPL) student at SMKN 1 Katapang. Builds web applications with HTML, CSS, PHP, Laravel Blade, React and MySQL; has completed Dicoding classes on web, JavaScript, React, back-end and cloud, and graduated from Coding Camp 2026 powered by DBS Foundation (Full-Stack Web Developer).',
            'id' => 'Junior programmer dan siswa Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang. Membangun aplikasi web dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL; telah menyelesaikan kelas Dicoding tentang web, JavaScript, React, back-end, dan cloud, serta lulus dari Coding Camp 2026 powered by DBS Foundation (Full-Stack Web Developer).',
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
    | Projects — real repositories from github.com/mokoi01.
    | `link` is the repository, `details` are kept short and factual.
    */
    'projects' => [
        [
            'id' => 'minishop',
            'title' => 'MiniShop',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['React', 'Vite'],
            'summary' => [
                'en' => 'A simple e-commerce front-end: browse products, search by name, filter by category, view product detail and add items to a cart.',
                'id' => 'Front-end e-commerce sederhana: melihat produk, mencari berdasarkan nama, memfilter kategori, melihat detail produk, dan menambahkan ke keranjang.',
            ],
            'details' => [
                'en' => 'Built with React and Vite, with product data from the Fake Store API, category filters, pagination and a shopping cart. Repository: minishop.',
                'id' => 'Dibangun dengan React dan Vite, memakai data produk dari Fake Store API, filter kategori, pagination, dan keranjang belanja. Repositori: minishop.',
            ],
            'link' => 'https://github.com/mokoi01/minishop',
        ],
        [
            'id' => 'kafe-ukk',
            'title' => 'Kafe Senja',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'summary' => [
                'en' => 'A café management system for a UKK school assessment: manager, cashier and customer roles, with a customer app.',
                'id' => 'Sistem manajemen kafe untuk penilaian UKK sekolah: peran manajer, kasir, dan pelanggan, dengan aplikasi pelanggan.',
            ],
            'details' => [
                'en' => 'Roles for Manager, Cashier and Customer, a Laravel web app with Blade and Tailwind CSS plus a customer app and APK build. Repository: Kafe-UKK.',
                'id' => 'Tiga peran (Manajer, Kasir, Pelanggan), aplikasi web Laravel dengan Blade dan Tailwind CSS beserta aplikasi pelanggan dan build APK. Repositori: Kafe-UKK.',
            ],
            'link' => 'https://github.com/mokoi01/Kafe-UKK',
        ],
        [
            'id' => 'simplepos',
            'title' => 'SimplePOS',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'summary' => [
                'en' => 'A Laravel point-of-sale app for product catalog, stock, promos, cashier sales and sales summaries.',
                'id' => 'Aplikasi kasir berbasis Laravel untuk katalog produk, stok, promo, penjualan kasir, dan ringkasan penjualan.',
            ],
            'details' => [
                'en' => 'Blade + Tailwind CSS interface with role-based access, server-side DataTables and cashier transactions. Repository: SimplePOS.',
                'id' => 'Antarmuka Blade + Tailwind CSS dengan akses berbasis role, DataTables server-side, dan transaksi kasir. Repositori: SimplePOS.',
            ],
            'link' => 'https://github.com/mokoi01/SimplePOS',
        ],
        [
            'id' => 'sabung',
            'title' => 'SaBung',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['React', 'TypeScript', 'Tailwind CSS'],
            'summary' => [
                'en' => 'SaBung (Saving and Tabung) — a goal-based savings and personal balance tracker in Rupiah.',
                'id' => 'SaBung (Saving and Tabung) — pencatat saldo dan tabungan bertarget dalam Rupiah.',
            ],
            'details' => [
                'en' => 'Built with React, Vite, TypeScript, Tailwind CSS, Lucide and Recharts. Runs entirely in the browser: data is stored in localStorage with no account or server. Repository: sabung.',
                'id' => 'Dibangun dengan React, Vite, TypeScript, Tailwind CSS, Lucide, dan Recharts. Berjalan sepenuhnya di browser: data disimpan di localStorage tanpa akun atau server. Repositori: sabung.',
            ],
            'link' => 'https://github.com/mokoi01/sabung',
        ],
        [
            'id' => 'djapang',
            'title' => 'Djapang',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['Laravel'],
            'summary' => [
                'en' => 'A Laravel web application built for a PKK assignment.',
                'id' => 'Aplikasi web Laravel yang dibuat untuk tugas PKK.',
            ],
            'details' => [
                'en' => 'A Laravel project exploring routing, Blade views, controllers and MySQL. Repository: Djapang.',
                'id' => 'Proyek Laravel untuk mendalami routing, view Blade, controller, dan MySQL. Repositori: Djapang.',
            ],
            'link' => 'https://github.com/mokoi01/Djapang',
        ],
        [
            'id' => 'omnichat-fe',
            'title' => 'Omnichat-FE',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['Next.js'],
            'summary' => [
                'en' => 'The front-end of an omnichannel chat app, built as a school inquiry dashboard.',
                'id' => 'Front-end aplikasi chat omnichannel, dibangun sebagai dasbor pertanyaan sekolah.',
            ],
            'details' => [
                'en' => 'A Next.js front-end project (built with v0). Repository: Omnichat-FE.',
                'id' => 'Proyek front-end Next.js (dibangun dengan v0). Repositori: Omnichat-FE.',
            ],
            'link' => 'https://github.com/mokoi01/Omnichat-FE',
        ],
        [
            'id' => 'kasku',
            'title' => 'Kasku',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['JavaScript'],
            'summary' => [
                'en' => 'A cash-record web app experiment made for a school assignment.',
                'id' => 'Eksperimen aplikasi web pencatatan kas untuk tugas sekolah.',
            ],
            'details' => [
                'en' => 'Repository: Kasku.',
                'id' => 'Repositori: Kasku.',
            ],
            'link' => 'https://github.com/mokoi01/Kasku',
        ],
        [
            'id' => 'game',
            'title' => 'Game',
            'type' => ['en' => 'Experiment', 'id' => 'Eksperimen'],
            'stack' => ['TypeScript'],
            'summary' => [
                'en' => 'A small "full AI" game experiment written in TypeScript.',
                'id' => 'Eksperimen game kecil "full ai" yang ditulis dengan TypeScript.',
            ],
            'details' => [
                'en' => 'Repository: game.',
                'id' => 'Repositori: game.',
            ],
            'link' => 'https://github.com/mokoi01/game',
        ],
        [
            'id' => 'jadwal-pelajaran',
            'title' => 'Jadwal Pelajaran',
            'type' => ['en' => 'Web app', 'id' => 'Aplikasi web'],
            'stack' => ['Laravel', 'React'],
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
    ],
    /*
    | Journey — lifetime line built from the certificates and programmes.
    | `link` is a public verification URL when available.
    */
    'journey' => [
        'items' => [
            [
                'id' => 'smkn',
                'date' => ['en' => 'Now', 'id' => 'Sekarang'],
                'sort' => '0000-00-00',
                'kind' => ['en' => 'Education', 'id' => 'Pendidikan'],
                'title' => ['en' => 'SMKN 1 Katapang — Software Engineering (RPL)', 'id' => 'SMKN 1 Katapang — Rekayasa Perangkat Lunak (RPL)'],
                'issuer' => ['en' => 'SMKN 1 Katapang', 'id' => 'SMKN 1 Katapang'],
                'description' => [
                    'en' => 'Studying Software Engineering (Rekayasa Perangkat Lunak) — where the programming basics come from.',
                    'id' => 'Belajar Rekayasa Perangkat Lunak (RPL) — tempat dasar-dasar pemrograman dipelajari.',
                ],
                'link' => null,
            ],
            [
                'id' => 'coding-camp',
                'date' => ['en' => 'Jan – May 2026', 'id' => 'Jan – Mei 2026'],
                'sort' => '2026-05-11',
                'kind' => ['en' => 'Programme', 'id' => 'Program'],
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
                'date' => ['en' => '16 Apr 2026', 'id' => '16 Apr 2026'],
                'sort' => '2026-04-16',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
                'title' => ['en' => 'Dicoding SMK 2026', 'id' => 'Dicoding SMK 2026'],
                'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
                'description' => [
                    'en' => 'Overall score 78%.',
                    'id' => 'Skor keseluruhan 78%.',
                ],
                'link' => null,
            ],
            [
                'id' => 'back-end-js',
                'date' => ['en' => '15 Mar 2026', 'id' => '15 Mar 2026'],
                'sort' => '2026-03-15',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '9 Mar 2026', 'id' => '9 Mar 2026'],
                'sort' => '2026-03-09',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '26 Feb 2026', 'id' => '26 Feb 2026'],
                'sort' => '2026-02-26',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '11 Feb 2026', 'id' => '11 Feb 2026'],
                'sort' => '2026-02-11',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '29 Jan 2026', 'id' => '29 Jan 2026'],
                'sort' => '2026-01-29',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '19 Jan 2026', 'id' => '19 Jan 2026'],
                'sort' => '2026-01-19',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '17 Jan 2026', 'id' => '17 Jan 2026'],
                'sort' => '2026-01-17',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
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
                'date' => ['en' => '13 Jan 2026', 'id' => '13 Jan 2026'],
                'sort' => '2026-01-13',
                'kind' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
                'title' => ['en' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software', 'id' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software'],
                'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
                'description' => [
                    'en' => 'First step into software development with HTML, CSS and JavaScript basics.',
                    'id' => 'Langkah awal menjadi pengembang software dengan dasar HTML, CSS, dan JavaScript.',
                ],
                'link' => 'https://www.dicoding.com/certificates/QLZ96W687Z5D',
            ],
        ],
    ],

    'contact' => [
        'email' => 'kenzoferdinan1@gmail.com',
        'github' => 'https://github.com/mokoi01',
        'github_label' => 'github.com/mokoi01',
    ],
];
