# Design notes

Short record of the look so later sessions keep it. Tokens live in `resources/css/app.css` under `:root`; content lives in `config/portfolio.php`.

## Tone and signature

- **Tone**: calm, precise, information-first. Nothing decorative that does not carry meaning.
- **Signature**: one typeface (Plus Jakarta Sans) and one accent (sky blue `#00A7E1`). Weight and size carry the hierarchy; there is no second font, no serif, no monospace.

## Who it is for

- Recruiters, teachers and mentors reading the page once, mostly on a phone. The job: understand who Nugraha is, see real work, and reach him (Download CV or Contact).

## Colour roles

| Role | Token | Value |
| --- | --- | --- |
| Background | `--bg` | `#ffffff` |
| Tinted section | `--paper` | `#f5fafd` |
| Border | `--border` | `#dde9f0` |
| Border strong | `--border-strong` | `#bcd4e1` |
| Text | `--text` | `#00171f` |
| Muted text | `--text-muted` | `#44575f` |
| Faint text | `--text-faint` | `#5a6e78` |
| Accent fill | `--accent` | `#00a7e1` |
| Accent hover | `--accent-hover` | `#0090c9` |
| Accent text on white | `--accent-strong` | `#0079a6` |
| Accent hover text | `--accent-deep` | `#005b7d` |
| Accent tint | `--accent-soft` | `#e4f5fc` |
| Text on accent | `--on-accent` | `#00171f` |
| Danger | `--danger` / `--danger-soft` | `#b3261e` / `#fbeceb` |
| Success | `--success` / `--success-soft` | `#17613a` / `#e6f3eb` |

Contrast checked: ink on accent 6.67; accent-strong on white 4.90. Do **not** put `--accent-strong` text on `--accent-soft` (4.38, below 4.5).

## Type

- Family: Plus Jakarta Sans only, self-hosted variable font, two files (`latin`, `latin-ext`) in `public/fonts/`.
- Scale: `--fs-xs` .8125rem, `--fs-sm` .875rem, `--fs-base` 1rem, `--fs-md` 1.125rem, `--fs-lg` 1.375rem, `--fs-xl` 1.75rem, `--fs-2xl` clamp(1.625rem, 2.6vw, 2.25rem), `--fs-3xl` clamp(2rem, 4vw, 3rem), `--fs-hero` clamp(2.5rem, 5vw, 4.25rem).
- Weights: 400 body, 500/600 emphasis and buttons, 600/700 headings, 800 hero name.
- Line height: `--lh-tight` 1.1 (hero), `--lh-heading` 1.2, `--lh-body` 1.65.
- Hero name: line-height 1.1, letter-spacing -0.02em, two lines, surname in `--accent-strong`.

## Space, shape, motion

- Section padding: `--section-y` 100px, `--section-y-sm` 64px. Wrap: `--wrap` 1180px. Header: `--header-h` 72px.
- Radii: `--radius-sm` 8px, `--radius` 12px, `--radius-lg` 20px, `--radius-xl` 28px, `--radius-pill` 999px.
- Motion: `--dur-fast` 160ms, `--dur` 240ms, `--dur-slow` 720ms, `--ease-out`. Only `transform` and `opacity`; all reveal animation is disabled under `prefers-reduced-motion`.

## Layout rules

- Hero grid `minmax(0, 55fr) minmax(0, 45fr)` on desktop; below 900px one column with the photo above the name (`order: -1`).
- The hero photo is 4:5, capped at 360px so the 354×438 portrait is never upscaled, with a soft blob and a thin ring behind it.
- Navbar is sticky and opaque, and `scroll-padding-top` keeps anchor targets clear of it. Four links (Home, About, Projects, Contact), centred with `position: absolute; left: 50%` inside `.header-bar`.
- About holds two sub-blocks, Skills (`#skills`) and Journey (`#journey`), separated by a top border. They are not separate nav sections.
- Touch targets are at least 44px in both directions.

## Component rules

- Buttons: primary filled accent, secondary outlined, tertiary text only, plus `.btn-sm` and the disabled `.btn-pending` (for Demo soon / Repo soon). Focus ring is a 2px `--accent-strong` outline with 2px offset.
- Cards: white surface, 1px `--border`, radius `--radius-lg`, hover lifts 2px with the soft shadow at `0 14px 32px rgb(0 23 31 / 0.08)`.
- Project cards show Problem, Solution, Role and Stack labels in uppercase, small, `--accent-strong`.
- Stack cards are links (`a.stack-item`) to the official docs of each technology, with an ↗ glyph next to the name.
- Footer shows the identity, copyright and a back-to-top link only.
- Contact is a centred column (`max-width: 760px`): centred heading, two direct-contact cards (email, GitHub), then one full-width form panel. No side-by-side column, so nothing is left hanging.
- Certificates are cover-only; the first four are `data-extra="false"` and the rest are hidden until the *See all* toggle. Tabs default to *Web*.
