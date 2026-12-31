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

    public function test_home_page_renders_the_four_main_parts_in_english(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('Kaka Kendra Nugraha');
        $response->assertSee('Junior Programmer');
        $response->assertSee('<span class="hero-name-line">Nugraha</span>', false);
        $response->assertDontSee('hero-name-italic', false);
        $response->assertDontSee('No. 01');

        foreach (['home', 'about', 'skills', 'journey', 'projects', 'contact'] as $section) {
            $response->assertSee('id="'.$section.'"', false);
        }

        // Hero buttons: Download CV + Contact me (link to #contact).
        $response->assertSee(route('cv.download'), false);
        $response->assertSee('href="#contact"', false);
        $response->assertSee('Contact me');
    }

    public function test_home_page_has_no_games_or_old_theme_leftovers(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('data-module', $html);
        $this->assertStringNotContainsString('data-skip-btn', $html);
        $this->assertStringNotContainsString('minigame', strtolower($html));
        $this->assertStringNotContainsString('data-achievements', $html);
        $this->assertStringNotContainsString('data-sound-toggle', $html);
        $this->assertStringNotContainsString('<canvas', $html);
        $this->assertStringNotContainsString('id="lab"', $html);
        $this->assertStringNotContainsString('id="interests"', $html);
    }

    public function test_home_page_shows_real_contact_details_logo_and_photo(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('kenzoferdinan1@gmail.com');
        $response->assertSee('mailto:kenzoferdinan1@gmail.com', false);
        $response->assertSee('https://github.com/mokoi01', false);
        $response->assertSee('images/kenn.jpg');
        $response->assertSee('images/logo-mk-ink.png');
        $response->assertDontSee('TODO@example.com');
        $response->assertDontSee('github.com/TODO');

        $this->assertFileExists(public_path('images/kenn.jpg'));
        $this->assertFileExists(public_path('images/logo-mk-ink.png'));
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
    }

    public function test_journey_is_a_lifetime_line_of_schools(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('class="lifetime"', false);

        foreach ([
            'TK Darussalam',
            'SDN Cangkuang 02',
            'MTs Nurul Iman',
            'SMKN 1 Katapang',
            'Software Engineering (RPL)',
            'Grade 12 · graduating 2027',
        ] as $entry) {
            $response->assertSee($entry);
        }

        // Years are computed in config, so the four stages stay in order.
        $html = $response->getContent();
        $positions = array_map(fn ($school) => strpos($html, 'lifetime-name">'.$school), [
            'TK Darussalam', 'SDN Cangkuang 02', 'MTs Nurul Iman', 'SMKN 1 Katapang',
        ]);
        $sorted = $positions;
        sort($sorted);
        $this->assertSame($sorted, $positions);
        $this->assertNotContains(false, $positions);

        foreach (['2011', '2013', '2019', '2024', '2027'] as $year) {
            $response->assertSee($year);
        }
    }

    public function test_projects_have_only_two_filters(): void
    {
        $response = $this->get('/')->assertOk();
        $html = $response->getContent();

        foreach (['web', 'certificates'] as $key) {
            $response->assertSee('data-filter="'.$key.'"', false);
        }

        // Exactly two toggles: Web and Certificates.
        $this->assertSame(2, substr_count($html, 'data-filter='));
        $this->assertStringNotContainsString('data-filter="all"', $html);
        $response->assertDontSee('data-filter="website"', false);
        $response->assertSee('class="showcase-toggle reveal"', false);
        $response->assertSee('role="group"', false);
        $response->assertSee('aria-pressed="true"', false);
        $this->assertSame(9, substr_count($html, 'data-cats="web"'));
        $this->assertSame(9, substr_count($html, 'class="showcase-card reveal"'));
    }

    public function test_showcase_cards_show_screenshots_and_certificate_covers(): void
    {
        $response = $this->get('/')->assertOk();

        // Project screenshots that exist on disk are rendered.
        foreach (['images/projects/sabung.jpg', 'images/projects/simplepos.png'] as $image) {
            $response->assertSee($image, false);
            $this->assertFileExists(public_path($image));
        }

        // Certificates have a cover image, a PDF and (mostly) a verify link.
        $html = $response->getContent();
        $this->assertSame(10, substr_count($html, 'certificates/covers/'));
        $this->assertSame(10, preg_match_all('~certificates/[a-z0-9-]+\.pdf~', $html));

        foreach ([
            'certificates/covers/react.png',
            'certificates/covers/coding-camp.png',
            'certificates/react.pdf',
        ] as $file) {
            $response->assertSee($file, false);
            $this->assertFileExists(public_path($file));
        }

        // Projects without a screenshot fall back to a monogram, not a broken image.
        $response->assertSee('class="showcase-monogram"', false);
        $response->assertDontSee('images/projects/kafe', false);
    }

    public function test_certificates_live_inside_the_showcase(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('data-filter="certificates"', false);
        $response->assertSee('data-certificate-list', false);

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
        ] as $entry) {
            $response->assertSee($entry);
        }

        $this->assertSame(10, substr_count($response->getContent(), 'class="showcase-card showcase-cert reveal'));
        $response->assertSee('https://www.dicoding.com/certificates/NVP7NOVWVZR0', false);
    }

    public function test_projects_list_the_new_websites_with_learn_more(): void
    {
        $response = $this->get('/')->assertOk();

        foreach ([
            'MiniShop',
            'Kafe Senja',
            'SimplePOS',
            'SaBung',
            'Djapang',
            'Omnichat-FE',
            'Kasku',
            'Game',
            'Jadwal Pelajaran',
        ] as $title) {
            $response->assertSee($title);
        }

        $this->assertSame(9, substr_count($response->getContent(), '<details class="showcase-more">'));
        $response->assertSee('Learn more');
        $response->assertSee('Link not available yet');

        // Real repositories are linked, the unfinished one is not.
        $response->assertSee('https://github.com/mokoi01/sabung', false);
        $response->assertSee('https://github.com/mokoi01/Kafe-UKK', false);
        $response->assertSee('https://github.com/mokoi01/SimplePOS', false);

        // Old placeholder projects are gone.
        $response->assertDontSee('KatapangChannel');
        $response->assertDontSee('Cek Kodam');
        $response->assertDontSee('Kedai Kopi Senja');
        $response->assertDontSee('E-commerce React');
    }
    public function test_home_page_renders_indonesian_translation(): void
    {
        $response = $this->withSession(['locale' => 'id'])->get('/');

        $response->assertOk();
        $response->assertSee('lang="id"', false);
        $response->assertSee('Tentang saya');
        $response->assertSee('Keahlian &amp; tools', false);
        $response->assertSee('Dari TK sampai kelas 12');
        $response->assertSee('Portofolio showcase');
        $response->assertSee('Hubungi saya');
        $response->assertSee('Kaka Kendra Nugraha');
    }

    public function test_locale_switch_stores_locale_and_keeps_fragment(): void
    {
        $this->get(route('locale.switch', ['locale' => 'id', 'fragment' => 'skills']))
            ->assertRedirect(route('home').'#skills')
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
