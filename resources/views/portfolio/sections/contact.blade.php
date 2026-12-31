@php
    $contact = $p['contact'];
@endphp
<section class="section" id="contact" data-section="contact">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.contact.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.contact.heading') }}</h2>
            <p class="section-lead">{{ __('ui.contact.lead') }}</p>
        </header>

        <div class="contact-layout">
            <ul class="contact-cards reveal">
                <li>
                    <a class="contact-card" href="mailto:{{ $contact['email'] }}">
                        <span class="contact-card-label">{{ __('ui.contact.email_label') }}</span>
                        <span class="contact-card-value">{{ $contact['email'] }}</span>
                        <span class="contact-card-arrow" aria-hidden="true">↗</span>
                    </a>
                </li>
                <li>
                    <a class="contact-card" href="{{ $contact['github'] }}" target="_blank" rel="noopener noreferrer">
                        <span class="contact-card-label">{{ __('ui.contact.github_label') }}</span>
                        <span class="contact-card-value">{{ $contact['github_label'] }}</span>
                        <span class="contact-card-arrow" aria-hidden="true">↗</span>
                    </a>
                </li>
            </ul>

            <div class="contact-form-wrap reveal" style="--reveal-delay: 80ms">
                <h3>{{ __('ui.contact.form_title') }}</h3>

                @if(session('contact_success'))
                    <div class="form-success" role="status">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ session('contact_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="form-errors" role="alert">
                        <strong>{{ __('ui.contact.error_title') }}</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="contact-form" method="POST" action="{{ route('contact.store') }}" aria-label="{{ __('ui.contact.form_aria') }}">
                    @csrf
                    <div class="hp-field" aria-hidden="true">
                        <label for="contact-website">Website</label>
                        <input id="contact-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label for="contact-name">{{ __('ui.contact.name') }}</label>
                            <input id="contact-name" name="name" type="text" value="{{ old('name') }}" required minlength="2" maxlength="80" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
                            @error('name')<span class="field-error" id="contact-name-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="contact-email">{{ __('ui.contact.email') }}</label>
                            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" required maxlength="120" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
                            @error('email')<span class="field-error" id="contact-email-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field-full">
                            <label for="contact-subject">{{ __('ui.contact.subject') }}</label>
                            <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" required minlength="3" maxlength="150" @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
                            @error('subject')<span class="field-error" id="contact-subject-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field-full">
                            <label for="contact-message">{{ __('ui.contact.message') }}</label>
                            <textarea id="contact-message" name="message" rows="5" required minlength="10" maxlength="3000" @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message')<span class="field-error" id="contact-message-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-foot">
                        <button class="btn btn-primary" type="submit">{{ __('ui.contact.send') }}</button>
                        <span class="form-required-note">{{ __('ui.contact.required_note') }}</span>
                    </div>
                </form>
            </div>

            <p class="contact-note reveal">{{ __('ui.contact.privacy_note') }}</p>
        </div>
    </div>
</section>
