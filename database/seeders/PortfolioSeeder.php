<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Journey;
use App\Models\Interest;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::query()->delete();
        Skill::query()->delete();
        Journey::query()->delete();
        Interest::query()->delete();

        Project::create([
            'slug'=>'kedai-kopi-senja','title'=>'Kedai Kopi Senja','title_id'=>'Kedai Kopi Senja',
            'category'=>'Full-Stack / Mobile','status'=>'Main project','development_status'=>'In development',
            'summary'=>'An integrated coffee shop management project with a Laravel web system and an Ionic Android customer application.',
            'summary_id'=>'Proyek manajemen kedai kopi terintegrasi dengan sistem web Laravel dan aplikasi pelanggan Android berbasis Ionic.',
            'description'=>'Kedai Kopi Senja consists of a Laravel-based web management system and an Ionic-based Android customer application. The project explores administrative workflows, order management, database integration, and cross-platform application development.',
            'description_id'=>'Kedai Kopi Senja terdiri dari sistem manajemen web berbasis Laravel dan aplikasi pelanggan Android berbasis Ionic. Proyek ini mengeksplorasi alur administrasi, manajemen pesanan, integrasi database, dan pengembangan aplikasi lintas platform.',
            'tech'=>['Laravel 13','PHP 8.3','MySQL','Filament 5','Tailwind CSS','Ionic','TypeScript','Vite','Android'],
            'features'=>['Manager dashboard','Filament admin panel','Custom login using phone number','Role-based users: Manager and Cashier','Order statuses: New, Processing, Completed, Cancelled','Custom dashboard widgets','Supplier data integration through API endpoint'],
            'features_id'=>['Dashboard manajer','Panel admin Filament','Login custom memakai nomor HP','Manajemen pengguna berbasis role: Manajer dan Kasir','Status pesanan: Baru, Diproses, Selesai, Batal','Widget dashboard kustom','Integrasi data supplier melalui endpoint API'],
            'screenshots'=>[],'github_url'=>null,'featured'=>true,'sort_order'=>1,
        ]);
        Project::create([
            'slug'=>'katapangchannel','title'=>'KatapangChannel','title_id'=>'KatapangChannel',
            'category'=>'Frontend Experiment','status'=>'To be verified','development_status'=>'To be verified',
            'summary'=>'A student dashboard front-end project for exploring interface structure and dashboard presentation.',
            'summary_id'=>'Proyek front-end dashboard siswa untuk mengeksplorasi struktur antarmuka dan presentasi dashboard.',
            'description'=>'Repository: Tiannn-r/KatapangChannel. Previous branch: feature/frontend.',
            'description_id'=>'Repository: Tiannn-r/KatapangChannel. Branch sebelumnya: feature/frontend.',
            'tech'=>['Frontend','Dashboard UI'],'features'=>['Student dashboard interface'],'features_id'=>['Antarmuka dashboard siswa'],
            'screenshots'=>[],'github_url'=>null,'featured'=>false,'sort_order'=>2,
        ]);
        Project::create([
            'slug'=>'cek-kodam','title'=>'Cek Kodam','title_id'=>'Cek Kodam',
            'category'=>'Creative Experiment','status'=>'To be verified','development_status'=>'To be verified',
            'summary'=>'A humorous creative website experiment that produces random results.',
            'summary_id'=>'Eksperimen website kreatif dan humoris yang menghasilkan hasil acak.',
            'description'=>'A small creative web experiment, presented as an experiment rather than a large application.',
            'description_id'=>'Eksperimen web kreatif kecil yang diposisikan sebagai eksperimen, bukan aplikasi besar.',
            'tech'=>['Web','Creative coding'],'features'=>['Randomized result experience'],'features_id'=>['Pengalaman hasil acak'],
            'screenshots'=>[],'github_url'=>null,'featured'=>false,'sort_order'=>3,
        ]);

        $skills=[
            'Frontend'=>[['HTML','Used'],['CSS','Used'],['JavaScript','Used'],['React','Used'],['Vite','Used'],['Tailwind CSS','Used']],
            'Backend'=>[['PHP','Used'],['Laravel','Used'],['REST API (fundamental)','Used']],
            'Database'=>[['MySQL','Used'],['Database design','Used'],['ERD','Used']],
            'Mobile'=>[['Ionic','Learning'],['TypeScript','Learning'],['Android','Used']],
            'Learning'=>[['Kotlin (Android Studio)','Learning'],['Next.js','Learning']],
            'Tools'=>[['VS Code','Used'],['Git','Used'],['GitHub','Used'],['Laragon','Used'],['Node.js','Used'],['Filament','Used']],
            'Analysis & Documentation'=>[['Use Case Diagram','Used'],['Flowchart','Used'],['System Flow','Used'],['Class Diagram','Used']],
            'Soft Skills'=>[['Critical Thinking','Used'],['Time Management','Used'],['Communication','Used'],['Problem Solving','Used'],['Independent Learning','Used'],['Adaptability','Used']],
        ];
        $order=1;
        foreach($skills as $category=>$items){
            foreach($items as [$name,$status]){
                Skill::create(['category'=>$category,'name'=>$name,'status'=>$status,'sort_order'=>$order++]);
            }
        }

        $journeys=[
            ['Education','SMKN 1 Katapang','SMKN 1 Katapang',null,'Studying Software Engineering (RPL).','Belajar di jurusan Rekayasa Perangkat Lunak (RPL).'],
            ['Achievement','Coding Camp powered by DBS Foundation 2026','Coding Camp powered by DBS Foundation 2026','2026','Participant, CFS 19, CC26-PS072.','Peserta, CFS 19, CC26-PS072.'],
            ['Achievement','Tahfidz Juz 30 Certificate','Sertifikat Tahfidz Juz 30',null,'Certificate documenting completion of Tahfidz Juz 30.','Sertifikat pencapaian Tahfidz Juz 30.'],
            ['Milestone','Building integrated web and mobile systems','Membangun sistem web dan mobile terintegrasi',null,'Learning how Laravel, APIs, databases, and Ionic application development connect in one project.','Belajar menghubungkan Laravel, API, database, dan pengembangan aplikasi Ionic dalam satu proyek.'],
            ['Target','Keep learning and build useful digital products','Terus belajar dan membangun produk digital yang berguna',null,'Continue improving full-stack fundamentals, Android development, and technical communication.','Terus meningkatkan fundamental full-stack, pengembangan Android, dan komunikasi teknis.'],
        ];
        foreach($journeys as $i=>[$type,$title,$titleId,$period,$description,$descriptionId]){
            Journey::create(['type'=>$type,'title'=>$title,'title_id'=>$titleId,'period'=>$period,'description'=>$description,'description_id'=>$descriptionId,'sort_order'=>$i+1]);
        }

        $interests=[
            ['Gaming','Valorant','Valorant','Enjoys competitive play, often playing Controller agents, previously Raze and Clove, and is interested in game and character design.','Suka bermain kompetitif, sering memakai agent Controller, pernah memakai Raze dan Clove, serta tertarik pada desain game dan karakter.','cyan'],
            ['Gaming','Persona series','Seri Persona','Interested in visual identity, music, atmosphere, and interface design.','Tertarik pada identitas visual, musik, atmosfer, dan desain UI.','purple'],
            ['Culture','Anime & Japanese culture','Anime & budaya Jepang','Interested in anime, Japanese design aesthetics, and the Japanese language.','Tertarik pada anime, estetika desain Jepang, dan bahasa Jepang.','pink'],
            ['Music','BABYMONSTER','BABYMONSTER','Asa is my favorite member. This remains a personal interest, not a professional skill.','Asa adalah idola favorit. Ini minat pribadi, bukan skill profesional.','cream'],
            ['Fitness','Running & bodyweight training','Lari & latihan bodyweight','A practice for discipline and personal development.','Latihan untuk disiplin dan pengembangan diri.','purple'],
        ];
        foreach($interests as $i=>[$category,$title,$titleId,$description,$descriptionId,$accent]){
            Interest::create(['category'=>$category,'title'=>$title,'title_id'=>$titleId,'description'=>$description,'description_id'=>$descriptionId,'accent'=>$accent,'sort_order'=>$i+1]);
        }
    }
}
