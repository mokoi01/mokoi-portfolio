<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Rina Pratama',
            'email' => 'rina@example.com',
            'subject' => 'Hello from the test suite',
            'message' => 'This is a long enough message for the contact form validation.',
        ], $overrides);
    }

    public function test_home_page_renders_all_sections_and_navigation(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('Kaka Kendra Nugraha');

        foreach (['home', 'about', 'skills', 'journey', 'projects', 'contact'] as $section) {
            $response->assertSee('id="'.$section.'"', false);
        }

        // The navbar links every section in the primary nav and the mobile menu.
        $html = $response->getContent();
        $nav = substr($html, strpos($html, '<nav class="primary-nav"'), strpos($html, '</nav>', strpos($html, '<nav class="primary-nav"')) - strpos($html, '<nav class="primary-nav"'));
        foreach (['home', 'about', 'projects', 'contact'] as $section) {
            $this->assertStringContainsString('href="#'.$section.'"', $nav);
        }

        // Only four links in the top nav: Skills and Journey live inside About.
        $this->assertSame(4, substr_count($nav, 'data-nav-link'));
        $this->assertStringNotContainsString('href="#skills"', $nav);
        $this->assertStringNotContainsString('href="#journey"', $nav);
        $this->assertSame(4, substr_count($html, 'data-mobile-link'));

        // Skills and Journey are sub-blocks of About, not separate sections.
        $about = substr($html, strpos($html, 'id="about"'), strpos($html, 'id="projects"') - strpos($html, 'id="about"'));
        $this->assertStringContainsString('id="skills"', $about);
        $this->assertStringContainsString('id="journey"', $about);
        $this->assertSame(1, substr_count($html, 'data-section="about"'));
        $this->assertStringNotContainsString('data-section="skills"', $html);
        $this->assertStringNotContainsString('data-section="journey"', $html);

        // Hero buttons stay: Download CV + Contact me.
        $response->assertSee(route('cv.download'), false);
        $response->assertSee('href="#contact"', false);
        $response->assertSee('Contact me');
        $response->assertSee('Download CV');
    }

    public function test_home_page_has_no_games_or_old_theme_leftovers(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('data-module', $html);
        $this->assertStringNotContainsString('data-skip-btn', $html);
        $this->assertStringNotContainsString('minigame', strtolower($html));
        $this->assertStringNotContainsString('<canvas', $html);
        $this->assertStringNotContainsString('id="lab"', $html);
        $this->assertStringNotContainsString('id="interests"', $html);

        // Old fonts and hero caption are gone.
        $this->assertStringNotContainsString('Instrument Serif', $html);
        $this->assertStringNotContainsString('JetBrains Mono', $html);
        $this->assertStringNotContainsString('Inter Tight', $html);
        $this->assertStringNotContainsString('SEJAK 2011', $html);
        $this->assertStringNotContainsString('SINCE 2011', $html);
        $this->assertStringNotContainsString('images/kenn.jpg', $html);
    }

    public function test_one_font_family_and_self_hosted_assets(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        $html = $this->get('/')->assertOk()->getContent();

        // A single @font-face family, Plus Jakarta Sans, self-hosted.
        $this->assertSame(2, substr_count($css, '@font-face'));
        $this->assertStringContainsString("font-family: 'Plus Jakarta Sans'", $css);
        $this->assertStringNotContainsString('Instrument Serif', $css);
        $this->assertStringNotContainsString('JetBrains Mono', $css);
        $this->assertStringNotContainsString('Inter Tight', $css);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);

        $this->assertStringContainsString('--font-sans: \'Plus Jakarta Sans\'', $css);
        $this->assertStringContainsString('--fs-hero: clamp(2.5rem, 5vw, 4.25rem)', $css);
        $this->assertStringContainsString('--fw-black: 800', $css);
        $this->assertFileExists(public_path('fonts/plus-jakarta-sans-latin.woff2'));
        $this->assertFileExists(public_path('fonts/plus-jakarta-sans-latin-ext.woff2'));
        $this->assertStringContainsString('fonts/plus-jakarta-sans-latin.woff2', $html);
    }

    public function test_hero_has_greeting_accent_surname_role_and_photo(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('hero-greeting', false);
        $response->assertSee('Hello, I’m');
        $response->assertSee('<span class="hero-name-line">Kaka Kendra</span>', false);
        $response->assertSee('<span class="hero-name-line hero-name-accent">Nugraha</span>', false);
        $response->assertSee('hero-role', false);
        $response->assertSee('Junior Full-Stack Developer');
        $response->assertSee('images/kenn.png');
        $response->assertSee('alt="Portrait of Kaka Kendra Nugraha"', false);
        $this->assertFileExists(public_path('images/kenn.png'));

        $css = file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('grid-template-columns: minmax(0, 55fr) minmax(0, 45fr)', $css);
        $this->assertStringContainsString('aspect-ratio: 4 / 5', $css);
        $this->assertStringContainsString('line-height: var(--lh-tight)', $css);
        $this->assertStringContainsString('--lh-tight: 1.1', $css);
    }

    public function test_footer_has_no_email_or_github_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $footer = substr($html, strpos($html, '<footer'), strpos($html, '</footer>') - strpos($html, '<footer'));

        $this->assertStringNotContainsString('mailto:', $footer);
        $this->assertStringNotContainsString('kenzoferdinan1@gmail.com', $footer);
        $this->assertStringNotContainsString('github.com/mokoi01', $footer);
        $this->assertStringNotContainsString('footer-links', $html);

        // The name, role and back-to-top link stay.
        $this->assertStringContainsString('Kaka Kendra Nugraha', $footer);
        $this->assertStringContainsString('Back to top', $footer);

        // Contact section still carries the real details.
        $this->assertStringContainsString('mailto:kenzoferdinan1@gmail.com', $html);
        $this->assertStringContainsString('https://github.com/mokoi01', $html);
    }

    public function test_home_page_shows_real_contact_details_logo_and_photo(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('kenzoferdinan1@gmail.com');
        $response->assertSee('mailto:kenzoferdinan1@gmail.com', false);
        $response->assertSee('https://github.com/mokoi01', false);
        $response->assertSee('images/logo-mk-ink.png');
        $response->assertDontSee('TODO@example.com');
        $response->assertDontSee('github.com/TODO');
    }

    public function test_copy_is_trimmed_and_confident(): void
    {
        $en = $this->get('/')->assertOk()->getContent();
        $id = $this->withSession(['locale' => 'id'])->get('/')->assertOk()->getContent();

        // "masih belajar" / "still learning" repetition is gone.
        $this->assertStringNotContainsString('masih belajar', strtolower($id));
        $this->assertStringNotContainsString('still learning', strtolower($en));
        $this->assertStringNotContainsString('Masih belajar, satu proyek', $id);

        // The old four-school timeline is replaced by a short SMK timeline.
        $this->assertStringNotContainsString('Dari TK sampai kelas 12', $id);
        $this->assertStringNotContainsString('From kindergarten to Grade 12', $en);
        $this->assertStringNotContainsString('lifetime-years', $en);

        // Journey is focused on SMK, earlier schools are one footnote.
        foreach (['2024', '2025', '2026', 'Now', '2027', 'SMKN 1 Katapang', 'PKL', 'Graduating'] as $needle) {
            $this->assertStringContainsString($needle, $en);
        }
        $this->assertStringContainsString('Not graduated yet', $en);
        $this->assertStringContainsString('still in the PKL phase', $en);
        $this->assertStringContainsString('Graduating from SMKN 1 Katapang in 2027', $en);
        $this->assertStringContainsString('Before SMK', $en);
        $this->assertSame(1, substr_count($en, 'TK Darussalam'));

        $idResponse = $this->withSession(['locale' => 'id'])->get('/')->assertOk();
        $idResponse->assertSee('Tentang');
        $idResponse->assertSee('Tech stack &amp; tools', false);
        $idResponse->assertSee('Perjalanan sejauh ini.');
        $idResponse->assertSee('PKL — praktik kerja lapangan');
        $idResponse->assertSee('masih di fase PKL');
        $idResponse->assertSee('Belum lulus');
        $idResponse->assertSee('Lulus dari SMKN 1 Katapang pada 2027.');
        $idResponse->assertSee('Halo, saya');
        $idResponse->assertSee('Yang sudah saya bangun.');
        $idResponse->assertSee('Junior Full-Stack Developer');
    }

    public function test_tech_stack_is_listed_with_logos(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['HTML', 'CSS', 'PHP', 'Laravel Blade', 'React', 'MySQL', 'Git', 'GitHub', 'Figma'] as $name) {
            $response->assertSee($name);
        }

        foreach (['html5', 'css', 'php', 'blade', 'react', 'mysql', 'git', 'github', 'figma'] as $logo) {
            $response->assertSee('images/logos/'.$logo.'.svg');
            $this->assertFileExists(public_path('images/logos/'.$logo.'.svg'));
        }

        // Every stack card links out to the official docs or home page.
        $html = $response->getContent();
        $links = [
            'HTML' => 'https://developer.mozilla.org/en-US/docs/Web/HTML',
            'CSS' => 'https://developer.mozilla.org/en-US/docs/Web/CSS',
            'PHP' => 'https://www.php.net/docs.php',
            'Laravel Blade' => 'https://laravel.com/docs/blade',
            'React' => 'https://react.dev/',
            'MySQL' => 'https://dev.mysql.com/doc/',
            'Git' => 'https://git-scm.com/doc',
            'GitHub' => 'https://docs.github.com/',
            'Figma' => 'https://help.figma.com/',
        ];

        foreach ($links as $name => $url) {
            $pattern = '/<a class="stack-item" href="'.preg_quote($url, '/').'" target="_blank" rel="noopener noreferrer">/';
            $this->assertMatchesRegularExpression($pattern, $html, "{$name} should link to {$url}");
        }

        $this->assertSame(9, substr_count($html, 'class="stack-item"'));
    }

    public function test_projects_show_problem_solution_role_stack_and_buttons(): void
    {
        $response = $this->get('/')->assertOk();

        foreach ([
            'SaBung', 'SimplePOS', 'Kafe Senja', 'MiniShop', 'Aetherbound', 'Kasku', 'Omnichat-FE',
        ] as $title) {
            $response->assertSee($title);
        }

        $html = $response->getContent();
        $this->assertSame(7, substr_count($html, 'class="project reveal"'));
        $this->assertSame(7, substr_count($html, 'class="project-label">Problem<'));
        $this->assertSame(7, substr_count($html, 'class="project-label">Solution<'));
        $this->assertStringContainsString('Problem', $html);
        $this->assertStringContainsString('Solution', $html);
        $this->assertStringContainsString('>Role<', $html);
        $this->assertStringContainsString('>Stack<', $html);

        // No "coming soon" placeholders any more: every project has its own demo
        // and/or repository, and only projects without a live URL omit the Demo button.
        $this->assertSame(0, substr_count($html, 'btn-pending'));
        $this->assertStringNotContainsString('Demo soon', $html);
        $this->assertStringNotContainsString('Repo soon', $html);

        // Live demos for the projects that have a domain.
        foreach ([
            'https://sabung-kendra.vercel.app/',
            'https://warung-kendra.vercel.app/',
            'https://aetherbound-kendra.vercel.app/',
        ] as $url) {
            $response->assertSee('href="'.$url.'"', false);
        }
        $this->assertSame(3, substr_count($html, '>Demo ↗<'));

        // Real repositories are linked on every project.
        foreach ([
            'https://github.com/mokoi01/sabung',
            'https://github.com/mokoi01/SimplePOS',
            'https://github.com/mokoi01/Kafe-UKK',
            'https://github.com/mokoi01/minishop',
            'https://github.com/mokoi01/Aetherbound',
            'https://github.com/mokoi01/Kasku',
            'https://github.com/mokoi01/Omnichat-FE',
        ] as $url) {
            $response->assertSee($url, false);
        }
        $this->assertSame(7, substr_count($html, 'GitHub ↗'));

        // Honest roles from the repositories.
        $response->assertSee('Team of two (mokoi01 &amp; kkrifqi)', false);
        $response->assertSee('Solo — design and development');
        $response->assertSee('Front-end — built with v0');

        // Every project now has a real screenshot — no monogram fallback left.
        foreach ([
            'sabung', 'simplepos', 'kafe-senja', 'minishop', 'aetherbound', 'kasku', 'omnichat',
        ] as $shot) {
            $response->assertSee('images/projects/'.$shot.'.jpg');
            $this->assertFileExists(public_path('images/projects/'.$shot.'.jpg'));
        }
        $this->assertSame(7, substr_count($html, 'class="project-visual"'));
        $this->assertSame(0, preg_match_all('/class="project-visual tone-/', $html));
        $this->assertSame(0, substr_count($html, 'class="project-monogram"'));
        $this->assertStringNotContainsString('Preview not available yet', $html);

        // Projects that are not built yet are not listed.
        $response->assertDontSee('Djapang');
        $response->assertDontSee('Jadwal Pelajaran');

        // Old placeholders are gone.
        $response->assertDontSee('KatapangChannel');
        $response->assertDontSee('Cek Kodam');
        $response->assertDontSee('Portofolio showcase');
    }

    public function test_web_tab_is_the_default_and_certificates_are_capped(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $response = $this->get('/')->assertOk();
        $response->assertSee('role="tablist"', false);
        $response->assertSee('data-tab="web"', false);
        $response->assertSee('data-tab="certificates"', false);

        // Web tab is selected by default; certificates panel starts hidden.
        $this->assertMatchesRegularExpression('/id="tab-web"[^>]*aria-selected="true"/s', $html);
        $this->assertMatchesRegularExpression('/id="panel-web"[^>]*role="tabpanel"/s', $html);
        $this->assertStringNotContainsString('id="panel-web" role="tabpanel" aria-labelledby="tab-web" data-panel="web" hidden', $html);
        $this->assertMatchesRegularExpression('/id="panel-certificates"[^>]*hidden/s', $html);

        // Only two tabs, with counts.
        $this->assertSame(2, substr_count($html, 'data-tab='));
        $response->assertSee('Web <span class="tab-count"', false);
        $response->assertSee('Certificates <span class="tab-count"', false);

        // Certificates: 10 rendered, first 4 visible, the rest hidden behind "See all".
        $this->assertSame(10, substr_count($html, 'class="cert-card reveal"'));
        $this->assertSame(4, substr_count($html, 'data-extra="false"'));
        $this->assertSame(6, substr_count($html, 'data-extra="true"'));
        $this->assertStringContainsString('data-certs-toggle', $html);
        $response->assertSee('See all (10)');
        $response->assertSee('Show less');
    }

    public function test_certificates_are_cover_only_with_verification_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Covers only — PDFs are no longer linked from the page.
        $this->assertStringNotContainsString('.pdf', $html);
        $this->assertSame(10, substr_count($html, 'class="cert-cover"'));
        $this->assertSame(10, substr_count($html, 'certificate cover"'));

        foreach ([
            'certificates/covers/coding-camp.png',
            'certificates/covers/react.png',
            'certificates/covers/back-end-js.png',
        ] as $cover) {
            $this->assertStringContainsString($cover, $html);
            $this->assertFileExists(public_path($cover));
        }

        foreach ([
            'Coding Camp 2026 powered by DBS Foundation',
            'Dicoding SMK 2026',
            'Belajar Back-End Pemula dengan JavaScript',
            'Belajar Membuat Aplikasi Web dengan React',
            'Belajar Membuat Front-End Web untuk Pemula',
            'Belajar Dasar Pemrograman JavaScript',
            'Belajar Dasar Pemrograman Web',
            'Belajar Dasar Cloud dan Gen AI di AWS',
            'Pengenalan ke Logika Pemrograman (Programming Logic 101)',
            'Memulai Dasar Pemrograman untuk Menjadi Pengembang Software',
        ] as $title) {
            $this->assertStringContainsString($title, $html);
        }

        $response = $this->get('/')->assertOk();
        $response->assertSee('https://www.dicoding.com/certificates/NVP7NOVWVZR0', false);
        $response->assertSee('Verify');

        // No "Open certificate" PDF button anymore.
        $response->assertDontSee('Open certificate');
    }

    public function test_locale_switch_stores_locale_and_keeps_fragment(): void
    {
        $this->get(route('locale.switch', ['locale' => 'id', 'fragment' => 'about']))
            ->assertRedirect(route('home').'#about')
            ->assertSessionHas('locale', 'id');

        $this->get(route('locale.switch', ['locale' => 'en']))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('locale.switch', ['locale' => 'fr']))->assertNotFound();

        // Unsafe fragments are dropped instead of being appended to the URL.
        $this->get(route('locale.switch', ['locale' => 'id', 'fragment' => 'x" onclick="alert(1)']))
            ->assertRedirect(route('home'));
    }

    public function test_cv_download_returns_a_pdf(): void
    {
        $response = $this->get(route('cv.download'));

        $response->assertOk();
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Kaka-Kendra-Nugraha-CV.pdf', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('kenzoferdinan1@gmail.com', $response->getContent());
        $this->assertStringContainsString('github.com/mokoi01', $response->getContent());
    }

    public function test_own_cv_file_is_served_when_present(): void
    {
        $dir = public_path('cv');
        $file = $dir.'/kaka-kendra-nugraha-cv.pdf';
        @mkdir($dir, 0777, true);
        $marker = "%PDF-1.4\n% own cv test marker\n%%EOF";
        file_put_contents($file, $marker);

        try {
            $response = $this->get(route('cv.download'));

            $response->assertOk();
            $this->assertSame($marker, $response->getContent());
        } finally {
            @unlink($file);
        }
    }

    public function test_project_route_redirects_to_projects_section(): void
    {
        $this->get('/projects/kasku')->assertRedirect(route('home').'#projects');
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_contact_form_requires_valid_input(): void
    {
        $this->from('/')->post(route('contact.store'), [])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->from('/')->post(route('contact.store'), $this->validPayload([
            'email' => 'not-an-email',
            'message' => 'short',
        ]))->assertSessionHasErrors(['email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_stores_a_valid_message(): void
    {
        $response = $this->from('/')->post(route('contact.store'), $this->validPayload());

        $response->assertRedirect(route('home').'#contact');
        $response->assertSessionHas('contact_success');
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('contact_messages', 1);

        $message = ContactMessage::first();
        $this->assertSame('Rina Pratama', $message->name);
        $this->assertSame('rina@example.com', $message->email);
        $this->assertSame('Hello from the test suite', $message->subject);
        $this->assertNotNull($message->ip_address);
    }

    public function test_contact_form_shows_success_and_error_states(): void
    {
        // Success state message.
        $this->followingRedirects()->from('/')->post(route('contact.store'), $this->validPayload())
            ->assertOk()
            ->assertSee('class="form-success"', false)
            ->assertSee('Thanks. Your message has been saved.');

        // Error state message.
        $this->followingRedirects()->from('/')->post(route('contact.store'), $this->validPayload([
            'email' => 'not-an-email',
        ]))->assertOk()
            ->assertSee('class="form-errors"', false)
            ->assertSee('Please fix the following:')
            ->assertSee('Please enter a valid email address.');

        // Localized versions too.
        $this->withSession(['locale' => 'id'])->followingRedirects()->from('/')->post(route('contact.store'), $this->validPayload())
            ->assertOk()
            ->assertSee('Terima kasih. Pesan Anda telah tersimpan.');
    }

    public function test_contact_form_rejects_honeypot_submissions(): void
    {
        $this->from('/')->post(route('contact.store'), $this->validPayload([
            'website' => 'https://spam.example',
        ]))->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_is_throttled_after_five_submissions_per_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $this->validPayload([
                'subject' => 'Message number '.$i,
            ]))->assertRedirect(route('home').'#contact');
        }

        $this->assertDatabaseCount('contact_messages', 5);

        $this->post(route('contact.store'), $this->validPayload([
            'subject' => 'One too many',
        ]))->assertStatus(429);

        $this->assertDatabaseCount('contact_messages', 5);
    }
}
