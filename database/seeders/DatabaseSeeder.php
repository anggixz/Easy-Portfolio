<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@portfolio.local'],
            [
                'name' => 'Portfolio Owner',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Project Categories
        $catWeb = Category::create([
            'name' => 'Web Application',
            'slug' => 'web-application',
            'description' => 'Modern fullstack web platforms and interactive applications.',
            'sort_order' => 1,
        ]);

        $catBackend = Category::create([
            'name' => 'Backend & API',
            'slug' => 'backend-api',
            'description' => 'High-throughput microservices, background pipelines, and APIs.',
            'sort_order' => 2,
        ]);

        $catSystem = Category::create([
            'name' => 'System Architecture',
            'slug' => 'system-architecture',
            'description' => 'Scalable distributed systems, databases, and DevOps setups.',
            'sort_order' => 3,
        ]);

        // 3. Skill Categories and Skills
        $catLang = SkillCategory::create(['name' => 'Languages & Core', 'slug' => 'languages-core', 'sort_order' => 1]);
        $catFw = SkillCategory::create(['name' => 'Frameworks & Frontend', 'slug' => 'frameworks-frontend', 'sort_order' => 2]);
        $catData = SkillCategory::create(['name' => 'Database & Infrastructure', 'slug' => 'database-infra', 'sort_order' => 3]);
        $catTool = SkillCategory::create(['name' => 'Tools & Architecture', 'slug' => 'tools-architecture', 'sort_order' => 4]);

        $skillPhp = Skill::create(['skill_category_id' => $catLang->id, 'name' => 'PHP 8.2+', 'icon_name' => 'code-2', 'sort_order' => 1]);
        $skillTs = Skill::create(['skill_category_id' => $catLang->id, 'name' => 'TypeScript', 'icon_name' => 'file-code', 'sort_order' => 2]);
        $skillJs = Skill::create(['skill_category_id' => $catLang->id, 'name' => 'JavaScript (ES6+)', 'icon_name' => 'code', 'sort_order' => 3]);
        $skillSql = Skill::create(['skill_category_id' => $catLang->id, 'name' => 'SQL', 'icon_name' => 'database', 'sort_order' => 4]);

        $skillLaravel = Skill::create(['skill_category_id' => $catFw->id, 'name' => 'Laravel 11/12', 'icon_name' => 'layers', 'sort_order' => 1]);
        $skillTailwind = Skill::create(['skill_category_id' => $catFw->id, 'name' => 'Tailwind CSS v4', 'icon_name' => 'palette', 'sort_order' => 2]);
        $skillLivewire = Skill::create(['skill_category_id' => $catFw->id, 'name' => 'Livewire & Alpine.js', 'icon_name' => 'sparkles', 'sort_order' => 3]);
        $skillFilament = Skill::create(['skill_category_id' => $catFw->id, 'name' => 'Filament PHP v3/v5', 'icon_name' => 'layout-dashboard', 'sort_order' => 4]);

        $skillMysql = Skill::create(['skill_category_id' => $catData->id, 'name' => 'MySQL / MariaDB', 'icon_name' => 'server', 'sort_order' => 1]);
        $skillRedis = Skill::create(['skill_category_id' => $catData->id, 'name' => 'Redis Caching', 'icon_name' => 'zap', 'sort_order' => 2]);
        $skillDocker = Skill::create(['skill_category_id' => $catData->id, 'name' => 'Docker & Containers', 'icon_name' => 'container', 'sort_order' => 3]);

        $skillGit = Skill::create(['skill_category_id' => $catTool->id, 'name' => 'Git & GitHub Actions', 'icon_name' => 'git-branch', 'sort_order' => 1]);
        $skillRest = Skill::create(['skill_category_id' => $catTool->id, 'name' => 'RESTful API Design', 'icon_name' => 'network', 'sort_order' => 2]);

        // 4. Sample Featured Projects
        $proj1 = Project::create([
            'category_id' => $catWeb->id,
            'title' => 'Nexus Orchestrator - Enterprise Asset & Workflow Management',
            'slug' => 'nexus-orchestrator',
            'summary' => 'Platform manajemen workflow dan alokasi resource perusahaan dengan live updates, audit trail lengkap, dan dashboard analitik terpadu.',
            'case_study' => "### Latar Belakang Masalah\nSistem manajemen proyek lama mengalami bottleneck saat menangani lebih dari 10.000 concurrent update status tugas per jam, mengakibatkan race conditions pada database dan UI delay yang signifikan.\n\n### Solusi & Arsitektur\n- Dirancang ulang menggunakan Laravel dengan strategi event-driven queuing via Redis.\n- Antarmuka reaktif menggunakan Tailwind CSS dan Livewire untuk memastikan rendering data instan tanpa refresh.\n- Optimasi query SQL dengan eager loading dan komposit indeks mengurangi latency response hingga 72%.\n\n### Hasil & Metrik\n- 99.98% uptime sepanjang pengujian beban.\n- Reduksi waktu pemrosesan laporan bulanan dari 15 menit menjadi 23 detik.",
            'thumbnail' => null,
            'live_url' => 'https://demo.example.com/nexus',
            'repository_url' => 'https://github.com/example/nexus-orchestrator',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 1,
            'published_at' => now()->subMonths(2),
        ]);
        $proj1->skills()->sync([$skillPhp->id, $skillLaravel->id, $skillTailwind->id, $skillMysql->id, $skillRedis->id]);

        $proj2 = Project::create([
            'category_id' => $catBackend->id,
            'title' => 'Vanguard Stream - High-Throughput Event Processing Engine',
            'slug' => 'vanguard-stream',
            'summary' => 'Mesin pemrosesan event terdistribusi yang menyerap log telemetri skala besar dengan enkripsi end-to-end dan failover otomatis.',
            'case_study' => "### Latar Belakang Masalah\nKebutuhan analitik real-time menuntut pemrosesan data sensor IoT dengan throughput minimum 5.000 request per detik tanpa kehilangan paket data saat lonjakan beban.\n\n### Pendekatan Teknis\n- Membangun middleware pipeline stateless di atas PHP 8.2 dengan connection pooling.\n- Partisi database otomatis per bulan dan query caching berlapis.\n- Implementasi graceful shutdown dan idempotent background workers.",
            'thumbnail' => null,
            'live_url' => null,
            'repository_url' => 'https://github.com/example/vanguard-stream',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 2,
            'published_at' => now()->subMonths(5),
        ]);
        $proj2->skills()->sync([$skillPhp->id, $skillLaravel->id, $skillMysql->id, $skillRedis->id, $skillRest->id]);

        $proj3 = Project::create([
            'category_id' => $catSystem->id,
            'title' => 'Aether Cloud Infrastructure Automation',
            'slug' => 'aether-cloud-automation',
            'summary' => 'Infrastruktur otomatisasi deployment zero-downtime, continuous security scanning, dan pemantauan metrik berbasis container.',
            'case_study' => "### Tantangan Teknis\nDeployment manual sebelumnya memerlukan downtime hingga 10 menit setiap rilis dan rentan terhadap human error dalam sinkronisasi variabel lingkungan.\n\n### Solusi Otomatisasi\n- Membangun pipeline CI/CD GitHub Actions terstandarisasi dengan testing otomatis, static analysis Pint/PHPStan, dan blue-green deployment.\n- Monitoring kesehatan server dengan webhook alerting instan.",
            'thumbnail' => null,
            'live_url' => 'https://aether.example.com',
            'repository_url' => 'https://github.com/example/aether-infra',
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 3,
            'published_at' => now()->subMonths(8),
        ]);
        $proj3->skills()->sync([$skillDocker->id, $skillGit->id, $skillRest->id]);

        // 5. Work Experience Timeline
        Experience::create([
            'company' => 'Aetheria Systems Corp',
            'role' => 'Senior Full Stack Engineer',
            'location' => 'Jakarta / Remote',
            'employment_type' => 'Full-time',
            'description' => "Memimpin pengembangan arsitektur core platform SaaS berbasis Laravel dan Tailwind CSS.\nMengoptimalkan skema database MySQL dan pipeline Redis untuk menangani 2 juta+ transaksi per bulan.\nMelakukan code review dan menetapkan standar pengujian automated test untuk tim beranggotakan 8 engineer.",
            'start_date' => now()->subYears(2)->format('Y-m-d'),
            'end_date' => null,
            'is_current' => true,
            'sort_order' => 1,
        ]);

        Experience::create([
            'company' => 'Innovatech Digital Solution',
            'role' => 'Backend & API Developer',
            'location' => 'Bandung, Indonesia',
            'employment_type' => 'Full-time',
            'description' => "Membangun 15+ RESTful microservices dengan integrasi gateway pembayaran dan webhook pihak ketiga.\nMerancang struktur database relasional kompleks dengan indeks performa tinggi.\nMenurunkan waktu respon endpoint kunci hingga 40% melalui caching strategis.",
            'start_date' => now()->subYears(4)->format('Y-m-d'),
            'end_date' => now()->subYears(2)->format('Y-m-d'),
            'is_current' => false,
            'sort_order' => 2,
        ]);

        // 6. Default Settings
        $settings = [
            'site_name' => 'Anggi Setia Anggara | Full Stack Engineer',
            'site_tagline' => 'Anggi Setia Anggara',
            'owner_name' => 'Anggi Setia Anggara',
            'site_location' => 'Indonesia • Available for selective contracts & opportunities',
            'profile_photo' => 'images/contoh.png',
            'site_bio' => 'Full Stack Software Engineer yang berfokus pada arsitektur sistem yang skalabel, performa tinggi, dan pengalaman antarmuka yang presisi. Berpengalaman dalam ekosistem Laravel, Tailwind CSS, dan database relasional modern tanpa kompromi kualitas.',
            'site_footer_bio' => 'Full Stack Software Engineer committed to clean architecture, high throughput performance, and human-centered design craft.',
            'social_github' => 'https://github.com',
            'social_linkedin' => 'https://linkedin.com',
            'social_email' => 'contact@example.com',
            'meta_description' => 'Portofolio profesional Full Stack Software Engineer dengan keahlian khusus pada ekosistem Laravel, arsitektur web modern, dan sistem berkinerja tinggi.',
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val, 'general', 'text');
        }

        // 7. Mail & SMTP Configuration
        $mailSettings = [
            'mail_driver' => ['value' => 'smtp', 'type' => 'select'],
            'mail_host' => ['value' => 'smtp.gmail.com', 'type' => 'text'],
            'mail_port' => ['value' => '587', 'type' => 'text'],
            'mail_encryption' => ['value' => 'tls', 'type' => 'select'],
            'mail_username' => ['value' => '', 'type' => 'text'],
            'mail_password' => ['value' => '', 'type' => 'password'],
            'mail_from_address' => ['value' => 'noreply@portfolio.local', 'type' => 'text'],
            'mail_from_name' => ['value' => 'Portfolio Contact', 'type' => 'text'],
            'mail_recipient_email' => ['value' => 'contact@example.com', 'type' => 'text'],
        ];

        foreach ($mailSettings as $key => $cfg) {
            Setting::set($key, $cfg['value'], 'mail', $cfg['type']);
        }

        // 8. Social Links
        $socialLinks = [
            [
                'platform' => 'GitHub',
                'url' => 'https://github.com',
                'icon' => 'github',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'platform' => 'LinkedIn',
                'url' => 'https://linkedin.com',
                'icon' => 'linkedin',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'platform' => 'Instagram',
                'url' => 'https://instagram.com',
                'icon' => 'instagram',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($socialLinks as $linkData) {
            SocialLink::updateOrCreate(
                ['platform' => $linkData['platform']],
                $linkData
            );
        }
    }
}
