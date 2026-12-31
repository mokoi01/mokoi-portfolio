<?php

/*
|--------------------------------------------------------------------------
| Portfolio Content
|--------------------------------------------------------------------------
| Single source of truth for the profile, journey, tech stack, projects,
| certificates and contact data. Translatable strings use
| ['en' => ..., 'id' => ...] pairs; everything else is language-neutral.
*/

$now = (int) date('Y');

return [

    'profile' => [
        'name' => 'Kaka Kendra Nugraha',
        'first' => [
            'en' => 'Kaka Kendra',
            'id' => 'Kaka Kendra',
        ],
        'last' => [
            'en' => 'Nugraha',
            'id' => 'Nugraha',
        ],
        'nickname' => 'mokoi',
        'role' => [
            'en' => 'Junior Full-Stack Developer',
            'id' => 'Junior Full-Stack Developer',
        ],
        'photo' => 'images/kenn.png',
        'photo_alt' => [
            'en' => 'Portrait of Kaka Kendra Nugraha',
            'id' => 'Foto Kaka Kendra Nugraha',
        ],
        'logo' => 'images/logo-mk-ink.png',
        'logo_white' => 'images/logo-mk-white.png',
        // Drop your own CV here and it will be served instead of the generated PDF.
        'cv_file' => 'cv/kaka-kendra-nugraha-cv.pdf',
        'location' => [
            'en' => 'Katapang, Bandung Regency',
            'id' => 'Katapang, Kabupaten Bandung',
        ],
        'tagline' => [
            'en' => 'I build web apps from the interface to the database.',
            'id' => 'Saya membangun aplikasi web dari antarmuka sampai basis data.',
        ],
        'about' => [
            'en' => [
                'I am Kaka Kendra Nugraha, a Junior Full-Stack Developer and Grade 12 Software Engineering (RPL) student at SMKN 1 Katapang, graduating in 2027.',
                'I work with HTML, CSS, PHP, Laravel Blade, React and MySQL, keep my code on GitHub, and plan interfaces in Figma before writing code. I have finished Dicoding classes on web, JavaScript, React, back-end and cloud, and completed the Full-Stack Web Developer learning path at Coding Camp 2026 powered by DBS Foundation.',
            ],
            'id' => [
                'Saya Kaka Kendra Nugraha, Junior Full-Stack Developer dan siswa kelas 12 Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang, lulus 2027.',
                'Saya bekerja dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL, menyimpan kode di GitHub, dan merancang antarmuka di Figma sebelum menulis kode. Saya telah menyelesaikan kelas Dicoding tentang web, JavaScript, React, back-end, dan cloud, serta menuntaskan jalur belajar Full-Stack Web Developer di Coding Camp 2026 powered by DBS Foundation.',
            ],
        ],
        'facts' => [
            [
                'label' => ['en' => 'Focus', 'id' => 'Fokus'],
                'value' => ['en' => 'Web apps, front-end & back-end', 'id' => 'Aplikasi web, front-end & back-end'],
            ],
            [
                'label' => ['en' => 'Education', 'id' => 'Pendidikan'],
                'value' => [
                    'en' => 'SMKN 1 Katapang — Software Engineering (RPL)' . ($now < 2027 ? ', Grade 12' : ''),
                    'id' => 'SMKN 1 Katapang — Rekayasa Perangkat Lunak (RPL)' . ($now < 2027 ? ', kelas 12' : ''),
                ],
            ],
            [
                'label' => ['en' => 'Graduating', 'id' => 'Lulus'],
                'value' => ['en' => '2027', 'id' => '2027'],
            ],
            [
                'label' => ['en' => 'Based in', 'id' => 'Domisili'],
                'value' => ['en' => 'Katapang, Bandung Regency', 'id' => 'Katapang, Kabupaten Bandung'],
            ],
        ],
        'cv_summary' => [
            'en' => 'Junior Full-Stack Developer and Grade 12 Software Engineering (RPL) student at SMKN 1 Katapang (graduating 2027). Builds web applications with HTML, CSS, PHP, Laravel Blade, React and MySQL. Completed Dicoding classes on web, JavaScript, React, back-end and cloud, and the Full-Stack Web Developer learning path at Coding Camp 2026 powered by DBS Foundation.',
            'id' => 'Junior Full-Stack Developer dan siswa kelas 12 Rekayasa Perangkat Lunak (RPL) di SMKN 1 Katapang (lulus 2027). Membangun aplikasi web dengan HTML, CSS, PHP, Laravel Blade, React, dan MySQL. Menyelesaikan kelas Dicoding tentang web, JavaScript, React, back-end, dan cloud, serta jalur belajar Full-Stack Web Developer di Coding Camp 2026 powered by DBS Foundation.',
        ],
    ],

    /*
    | Journey — focused on SMK. `previous_schools` keeps the earlier schools
    | as a single footnote so the timeline stays short.
    */
    'journey' => [
        [
            'year' => '2024',
            'title' => ['en' => 'Started SMKN 1 Katapang', 'id' => 'Masuk SMKN 1 Katapang'],
            'text' => [
                'en' => 'Software Engineering (RPL). HTML, CSS and PHP at the start; Git and GitHub from the first project.',
                'id' => 'Rekayasa Perangkat Lunak (RPL). Mulai dari HTML, CSS, dan PHP; Git dan GitHub sejak proyek pertama.',
            ],
        ],
        [
            'year' => '2025',
            'title' => ['en' => 'Laravel and React projects', 'id' => 'Proyek Laravel dan React'],
            'text' => [
                'en' => 'Built SimplePOS, MiniShop and Kafe Senja — Blade, Tailwind CSS, MySQL and React.',
                'id' => 'Membangun SimplePOS, MiniShop, dan Kafe Senja — Blade, Tailwind CSS, MySQL, dan React.',
            ],
        ],
        [
            'year' => '2026',
            'title' => ['en' => 'Coding Camp 2026 & Dicoding', 'id' => 'Coding Camp 2026 & Dicoding'],
            'text' => [
                'en' => 'Completed the Full-Stack Web Developer path at Coding Camp 2026 powered by DBS Foundation (capstone BeinBout) and eight Dicoding classes.',
                'id' => 'Menuntaskan jalur Full-Stack Web Developer di Coding Camp 2026 powered by DBS Foundation (capstone BeinBout) dan delapan kelas Dicoding.',
            ],
        ],
        [
            'year' => '2027',
            'title' => ['en' => 'Graduating', 'id' => 'Lulus'],
            'text' => [
                'en' => 'Graduating from SMKN 1 Katapang, ready for the next step.',
                'id' => 'Lulus dari SMKN 1 Katapang, siap ke langkah berikutnya.',
            ],
        ],
    ],
    'previous_schools' => [
        'en' => 'TK Darussalam, SDN Cangkuang 02, MTs Nurul Iman.',
        'id' => 'TK Darussalam, SDN Cangkuang 02, MTs Nurul Iman.',
    ],

    /*
    | Tech stack with logos. Logos live in public/images/logos/*.svg.
    | Each item links to the official documentation or home page.
    */
    'stack' => [
        [
            'name' => 'HTML',
            'logo' => 'images/logos/html5.svg',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/HTML',
            'note' => ['en' => 'Semantic page structure', 'id' => 'Struktur halaman semantik'],
        ],
        [
            'name' => 'CSS',
            'logo' => 'images/logos/css.svg',
            'url' => 'https://developer.mozilla.org/en-US/docs/Web/CSS',
            'note' => ['en' => 'Responsive layout & styling', 'id' => 'Tata letak responsif & styling'],
        ],
        [
            'name' => 'PHP',
            'logo' => 'images/logos/php.svg',
            'url' => 'https://www.php.net/docs.php',
            'note' => ['en' => 'Server-side logic', 'id' => 'Logika sisi server'],
        ],
        [
            'name' => 'Laravel Blade',
            'logo' => 'images/logos/blade.svg',
            'url' => 'https://laravel.com/docs/blade',
            'note' => ['en' => 'Templating for web apps', 'id' => 'Templating untuk aplikasi web'],
        ],
        [
            'name' => 'React',
            'logo' => 'images/logos/react.svg',
            'url' => 'https://react.dev/',
            'note' => ['en' => 'Component-based UI', 'id' => 'Antarmuka berbasis komponen'],
        ],
        [
            'name' => 'MySQL',
            'logo' => 'images/logos/mysql.svg',
            'url' => 'https://dev.mysql.com/doc/',
            'note' => ['en' => 'Relational database', 'id' => 'Database relasional'],
        ],
        [
            'name' => 'Git',
            'logo' => 'images/logos/git.svg',
            'url' => 'https://git-scm.com/doc',
            'note' => ['en' => 'Version control', 'id' => 'Kontrol versi'],
        ],
        [
            'name' => 'GitHub',
            'logo' => 'images/logos/github.svg',
            'url' => 'https://docs.github.com/',
            'note' => ['en' => 'Repositories & collaboration', 'id' => 'Repositori & kolaborasi'],
        ],
        [
            'name' => 'Figma',
            'logo' => 'images/logos/figma.svg',
            'url' => 'https://help.figma.com/',
            'note' => ['en' => 'Interface design before coding', 'id' => 'Desain antarmuka sebelum coding'],
        ],
    ],

    /*
    | Projects — real repositories from github.com/mokoi01. `problem` and
    | `solution` describe what it does, `role` states who built it, `demo`
    | stays null until a real live URL exists.
    */
    'projects' => [
        [
            'id' => 'sabung',
            'title' => 'SaBung',
            'cats' => ['web'],
            'stack' => ['React', 'TypeScript', 'Tailwind CSS', 'Vite'],
            'year' => 2026,
            'image' => 'images/projects/sabung.jpg',
            'image_alt' => ['en' => 'SaBung dashboard screenshot', 'id' => 'Tangkapan layar dasbor SaBung'],
            'problem' => [
                'en' => 'Saving goals are hard to track in a spreadsheet — you cannot tell what money is already set aside and what is still free.',
                'id' => 'Target tabungan sulit dilacak di spreadsheet — sulit membedakan uang yang sudah disisihkan dan yang masih bebas.',
            ],
            'solution' => [
                'en' => 'A browser-only app (Saving and Tabung) that separates free balance from money set aside per goal, with charts, export and import through localStorage.',
                'id' => 'Aplikasi browser (Saving and Tabung) yang memisahkan saldo bebas dan dana tersisih per target, lengkap dengan grafik serta ekspor/impor lewat localStorage.',
            ],
            'role' => ['en' => 'Solo — design and development', 'id' => 'Solo — desain dan pengembangan'],
            'link' => 'https://github.com/mokoi01/sabung',
            'demo' => null,
        ],
        [
            'id' => 'simplepos',
            'title' => 'SimplePOS',
            'cats' => ['web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'MySQL'],
            'year' => 2025,
            'image' => 'images/projects/simplepos.png',
            'image_alt' => ['en' => 'SimplePOS dashboard screenshot', 'id' => 'Tangkapan layar dasbor SimplePOS'],
            'problem' => [
                'en' => 'A shop needs products, stock, promos and daily sales records in one place instead of separate notes.',
                'id' => 'Toko butuh data produk, stok, promo, dan catatan penjualan harian di satu tempat, bukan di catatan terpisah.',
            ],
            'solution' => [
                'en' => 'A Laravel point-of-sale app: role-based access, product and stock management, scheduled promos, cashier cart with discounts and change, receipts, and Excel export.',
                'id' => 'Aplikasi kasir Laravel: akses berbasis role, kelola produk dan stok, promo terjadwal, keranjang kasir dengan diskon dan kembalian, struk, serta ekspor Excel.',
            ],
            'role' => ['en' => 'Team of two (mokoi01 & kkrifqi)', 'id' => 'Tim dua orang (mokoi01 & kkrifqi)'],
            'link' => 'https://github.com/mokoi01/SimplePOS',
            'demo' => null,
        ],
        [
            'id' => 'kafe-ukk',
            'title' => 'Kafe Senja',
            'cats' => ['web'],
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'Sanctum'],
            'year' => 2026,
            'problem' => [
                'en' => 'A café takes orders and refills ingredients by hand, so stock is often out of date.',
                'id' => 'Kafe menerima pesanan dan mencatat bahan secara manual, sehingga stok sering tidak sesuai.',
            ],
            'solution' => [
                'en' => 'Manager, cashier and customer roles: recipes reduce ingredient stock automatically, service tax is calculated, and customers order and track their order from an Android app.',
                'id' => 'Tiga peran (manajer, kasir, pelanggan): resep mengurangi stok bahan otomatis, pajak layanan dihitung, dan pelanggan memesan serta memantau pesanannya dari aplikasi Android.',
            ],
            'role' => ['en' => 'Solo — school assessment (UKK)', 'id' => 'Solo — penilaian sekolah (UKK)'],
            'link' => 'https://github.com/mokoi01/Kafe-UKK',
            'demo' => null,
        ],
        [
            'id' => 'minishop',
            'title' => 'MiniShop',
            'cats' => ['web'],
            'stack' => ['React', 'Vite', 'Tailwind CSS', 'React Router'],
            'year' => 2025,
            'problem' => [
                'en' => 'Practice fetching product data from an API and turning it into a usable catalogue.',
                'id' => 'Latihan mengambil data produk dari API dan mengubahnya menjadi katalog yang bisa dipakai.',
            ],
            'solution' => [
                'en' => 'An e-commerce front-end with search, category filter, pagination, a product detail page, a cart with quantity control, and a simple login stored in localStorage.',
                'id' => 'Front-end e-commerce dengan pencarian, filter kategori, pagination, halaman detail produk, keranjang dengan pengatur jumlah, dan login sederhana lewat localStorage.',
            ],
            'role' => ['en' => 'Solo — school assignment', 'id' => 'Solo — tugas sekolah'],
            'link' => 'https://github.com/mokoi01/minishop',
            'demo' => null,
        ],
        [
            'id' => 'kasku',
            'title' => 'Kasku',
            'cats' => ['web'],
            'stack' => ['JavaScript', 'PHP', 'MySQL'],
            'year' => 2025,
            'problem' => [
                'en' => 'Class cash was recorded on paper, so the balance was hard to check.',
                'id' => 'Kas kelas dicatat di buku, sehingga saldonya sulit dicek.',
            ],
            'solution' => [
                'en' => 'A class cash web app: PIN login, income and expense entries, and a history page for students and admins.',
                'id' => 'Aplikasi web kas kelas: login PIN, catat pemasukan dan pengeluaran, serta halaman riwayat untuk siswa dan admin.',
            ],
            'role' => ['en' => 'Team of two (mokoi01 & Tiannn-r)', 'id' => 'Tim dua orang (mokoi01 & Tiannn-r)'],
            'link' => 'https://github.com/mokoi01/Kasku',
            'demo' => null,
        ],
        [
            'id' => 'omnichat-fe',
            'title' => 'Omnichat-FE',
            'cats' => ['web'],
            'stack' => ['Next.js', 'TypeScript'],
            'year' => 2025,
            'problem' => [
                'en' => 'Questions from prospective students arrive from several channels and are easy to lose track of.',
                'id' => 'Pertanyaan calon siswa masuk dari beberapa kanal dan mudah terlewat.',
            ],
            'solution' => [
                'en' => 'A school inquiry dashboard front-end built in Next.js with help from v0, ready to connect to a chat back-end.',
                'id' => 'Front-end dasbor pertanyaan sekolah dengan Next.js, dibangun dengan bantuan v0, siap disambungkan ke back-end chat.',
            ],
            'role' => ['en' => 'Front-end — built with v0', 'id' => 'Front-end — dibangun dengan v0'],
            'link' => 'https://github.com/mokoi01/Omnichat-FE',
            'demo' => null,
        ],
        [
            'id' => 'djapang',
            'title' => 'Djapang',
            'cats' => ['web'],
            'stack' => ['Laravel', 'Blade', 'MySQL'],
            'year' => 2025,
            'problem' => [
                'en' => 'A school assignment to build a Laravel web app from scratch.',
                'id' => 'Tugas sekolah untuk membangun aplikasi web Laravel dari nol.',
            ],
            'solution' => [
                'en' => 'A Laravel project covering routing, Blade views, controllers and MySQL for a PKK assignment.',
                'id' => 'Proyek Laravel yang mencakup routing, view Blade, controller, dan MySQL untuk tugas PKK.',
            ],
            'role' => ['en' => 'Solo — PKK assignment', 'id' => 'Solo — tugas PKK'],
            'link' => 'https://github.com/mokoi01/Djapang',
            'demo' => null,
        ],
        [
            'id' => 'jadwal-pelajaran',
            'title' => 'Jadwal Pelajaran',
            'cats' => ['web'],
            'stack' => ['Laravel', 'React'],
            'year' => 2026,
            'problem' => [
                'en' => 'A school timetable is printed once and is hard to change when lessons move.',
                'id' => 'Jadwal pelajaran dicetak sekali dan sulit diubah saat jam pelajaran bergeser.',
            ],
            'solution' => [
                'en' => 'A Laravel API with a React front-end for viewing and editing class timetables — still in progress, so no repository yet.',
                'id' => 'API Laravel dengan front-end React untuk melihat dan menyunting jadwal kelas — masih dikerjakan, repositori belum tersedia.',
            ],
            'role' => ['en' => 'Solo — in progress', 'id' => 'Solo — masih dikerjakan'],
            'link' => null,
            'demo' => null,
        ],
        [
            'id' => 'game',
            'title' => 'Game',
            'cats' => ['web'],
            'stack' => ['TypeScript', 'Vite'],
            'year' => 2025,
            'problem' => [
                'en' => 'A way to learn how a game loop, physics and canvas rendering work together.',
                'id' => 'Cara mempelajari bagaimana game loop, fisika, dan render canvas bekerja bersama.',
            ],
            'solution' => [
                'en' => 'A small browser game written in TypeScript with its own engine, levels and on-screen touch controls.',
                'id' => 'Game browser kecil dengan TypeScript, punya engine, level, dan kontrol sentuh di layar.',
            ],
            'role' => ['en' => 'Solo — experiment', 'id' => 'Solo — eksperimen'],
            'link' => 'https://github.com/mokoi01/game',
            'demo' => null,
        ],
    ],

    /*
    | Certificates & programmes. Shown as covers only; `link` opens the
    | public verification page on dicoding.com when available.
    */
    'certificates' => [
        [
            'id' => 'coding-camp',
            'cover' => 'certificates/covers/coding-camp.png',
            'date' => ['en' => 'Jan – May 2026', 'id' => 'Jan – Mei 2026'],
            'sort' => '2026-05-11',
            'type' => 'programme',
            'title' => ['en' => 'Coding Camp 2026 powered by DBS Foundation', 'id' => 'Coding Camp 2026 powered by DBS Foundation'],
            'issuer' => ['en' => 'DBS Foundation · Full-Stack Web Developer', 'id' => 'DBS Foundation · Full-Stack Web Developer'],
            'link' => null,
        ],
        [
            'id' => 'dicoding-smk',
            'cover' => 'certificates/covers/dicoding-smk-2026.png',
            'date' => ['en' => '16 Apr 2026', 'id' => '16 Apr 2026'],
            'sort' => '2026-04-16',
            'type' => 'certificate',
            'title' => ['en' => 'Dicoding SMK 2026', 'id' => 'Dicoding SMK 2026'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => null,
        ],
        [
            'id' => 'back-end-js',
            'cover' => 'certificates/covers/back-end-js.png',
            'date' => ['en' => '15 Mar 2026', 'id' => '15 Mar 2026'],
            'sort' => '2026-03-15',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Back-End Pemula dengan JavaScript', 'id' => 'Belajar Back-End Pemula dengan JavaScript'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/GRX5WD1YKZ0M',
        ],
        [
            'id' => 'react',
            'cover' => 'certificates/covers/react.png',
            'date' => ['en' => '9 Mar 2026', 'id' => '9 Mar 2026'],
            'sort' => '2026-03-09',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Membuat Aplikasi Web dengan React', 'id' => 'Belajar Membuat Aplikasi Web dengan React'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/NVP7NOVWVZR0',
        ],
        [
            'id' => 'front-end-pemula',
            'cover' => 'certificates/covers/front-end-pemula.png',
            'date' => ['en' => '26 Feb 2026', 'id' => '26 Feb 2026'],
            'sort' => '2026-02-26',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Membuat Front-End Web untuk Pemula', 'id' => 'Belajar Membuat Front-End Web untuk Pemula'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/MEPJOKVNWZ3V',
        ],
        [
            'id' => 'javascript',
            'cover' => 'certificates/covers/javascript.png',
            'date' => ['en' => '11 Feb 2026', 'id' => '11 Feb 2026'],
            'sort' => '2026-02-11',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Pemrograman JavaScript', 'id' => 'Belajar Dasar Pemrograman JavaScript'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/L4PQ9RGJOPO1',
        ],
        [
            'id' => 'web-dasar',
            'cover' => 'certificates/covers/web-dasar.png',
            'date' => ['en' => '29 Jan 2026', 'id' => '29 Jan 2026'],
            'sort' => '2026-01-29',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Pemrograman Web', 'id' => 'Belajar Dasar Pemrograman Web'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/GRX5JVJNYX0M',
        ],
        [
            'id' => 'cloud-aws',
            'cover' => 'certificates/covers/cloud-aws.png',
            'date' => ['en' => '19 Jan 2026', 'id' => '19 Jan 2026'],
            'sort' => '2026-01-19',
            'type' => 'certificate',
            'title' => ['en' => 'Belajar Dasar Cloud dan Gen AI di AWS', 'id' => 'Belajar Dasar Cloud dan Gen AI di AWS'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/QLZ96W617Z5D',
        ],
        [
            'id' => 'logic-101',
            'cover' => 'certificates/covers/logic-101.png',
            'date' => ['en' => '17 Jan 2026', 'id' => '17 Jan 2026'],
            'sort' => '2026-01-17',
            'type' => 'certificate',
            'title' => ['en' => 'Pengenalan ke Logika Pemrograman (Programming Logic 101)', 'id' => 'Pengenalan ke Logika Pemrograman (Programming Logic 101)'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/NVP7J0J1OXR0',
        ],
        [
            'id' => 'dasar-pemrograman',
            'cover' => 'certificates/covers/dasar-pemrograman.png',
            'date' => ['en' => '13 Jan 2026', 'id' => '13 Jan 2026'],
            'sort' => '2026-01-13',
            'type' => 'certificate',
            'title' => ['en' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software', 'id' => 'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software'],
            'issuer' => ['en' => 'Dicoding Indonesia', 'id' => 'Dicoding Indonesia'],
            'link' => 'https://www.dicoding.com/certificates/QLZ96W687Z5D',
        ],
    ],

    'contact' => [
        'email' => 'kenzoferdinan1@gmail.com',
        'github' => 'https://github.com/mokoi01',
        'github_label' => 'github.com/mokoi01',
    ],
];
