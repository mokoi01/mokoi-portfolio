<?php

namespace App\Support;

class PortfolioContent
{
    /**
     * Raw, untranslated portfolio configuration.
     *
     * @return array<string, mixed>
     */
    public function raw(): array
    {
        return config('portfolio', []);
    }

    /**
     * Portfolio configuration localized for the given (or current) locale.
     *
     * Any array shaped exactly like ['en' => ..., 'id' => ...] is treated as a
     * translation pair and replaced by the value for the active locale.
     *
     * @return array<string, mixed>
     */
    public function localized(?string $locale = null): array
    {
        $locale = $this->resolveLocale($locale);

        return $this->translate($this->raw(), $locale);
    }

    /**
     * UI strings for the given (or current) locale.
     *
     * @return array<string, mixed>
     */
    public function ui(?string $locale = null): array
    {
        $locale = $this->resolveLocale($locale);
        $path = lang_path("{$locale}/ui.php");

        if (! is_file($path)) {
            $path = lang_path('en/ui.php');
        }

        /** @var array<string, mixed> $strings */
        $strings = require $path;

        return $strings;
    }

    public function hasProject(string $slug): bool
    {
        foreach ($this->raw()['projects'] ?? [] as $project) {
            if (($project['id'] ?? null) === $slug) {
                return true;
            }
        }

        return false;
    }

    private function resolveLocale(?string $locale): string
    {
        $locale ??= app()->getLocale();

        return in_array($locale, ['en', 'id'], true) ? $locale : 'en';
    }

    private function translate(mixed $value, string $locale): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if ($this->isTranslationPair($value)) {
            return $this->translate($value[$locale] ?? $value['en'], $locale);
        }

        $translated = [];

        foreach ($value as $key => $item) {
            $translated[$key] = $this->translate($item, $locale);
        }

        return $translated;
    }

    /**
     * @param  array<mixed>  $value
     */
    private function isTranslationPair(array $value): bool
    {
        return count($value) === 2
            && array_key_exists('en', $value)
            && array_key_exists('id', $value);
    }
}
