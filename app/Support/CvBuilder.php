<?php

namespace App\Support;

/**
 * Builds a small, dependency-free one-page PDF CV from the localized
 * portfolio configuration. Uses the built-in Helvetica fonts so no external
 * binaries or packages are required. It is only used as a fallback when the
 * owner's own CV file is not present in public/cv.
 */
class CvBuilder
{
    private const PAGE_WIDTH = 595;

    private const PAGE_HEIGHT = 842;

    private const MARGIN_X = 50;

    private const CONTENT_WIDTH = 495;

    private const BOTTOM_LIMIT = 46;

    /** Sky blue accent (#00A7E1) in PDF rgb units. */
    private const ACCENT = [0.0, 0.655, 0.882];

    /** Deep ink (#00171F) in PDF rgb units. */
    private const INK = [0.0, 0.09, 0.122];

    /** Muted grey-blue (#44575F) in PDF rgb units. */
    private const MUTED = [0.267, 0.341, 0.373];

    /** @var list<string> */
    private array $ops = [];

    private float $y = 0.0;

    /**
     * @param  array<string, mixed>  $p  Localized portfolio data.
     * @param  array<string, mixed>  $ui  Localized UI strings.
     */
    public function make(array $p, array $ui): string
    {
        $this->ops = [];
        $this->y = 796.0;

        $profile = $p['profile'];
        $cv = $ui['cv'] ?? [];

        $this->setFill(self::INK);

        // Accent bar
        $this->setFill(self::ACCENT);
        $this->ops[] = sprintf(
            '%.3F %.3F %.3F rg 50 812 495 4 re f',
            self::ACCENT[0],
            self::ACCENT[1],
            self::ACCENT[2],
        );
        $this->setFill(self::INK);

        $this->text($profile['name'], 23, true);
        $this->text($profile['role'].' · '.($profile['facts'][1]['value'] ?? ''), 10.5);
        $this->text(($cv['contact'] ?? 'Contact').': '.$p['contact']['email'].' · '.$p['contact']['github'], 9);
        $this->text($profile['location'].' · '.($cv['portfolio'] ?? 'Portfolio').': '.rtrim(config('app.url'), '/'), 9);
        $this->gap(6);

        $this->section($cv['summary'] ?? 'Summary');
        $this->paragraph($profile['cv_summary'], 10);
        $this->gap(4);

        $this->section($cv['stack'] ?? 'Tech stack');
        $names = array_map(static fn (array $item): string => $item['name'], $p['stack'] ?? []);
        $this->paragraph(implode(', ', $names), 10);
        $this->gap(4);

        $this->section($cv['education'] ?? 'Education');
        $this->paragraph(($profile['facts'][1]['value'] ?? '').' · '.($profile['facts'][2]['label'] ?? '').' '.($profile['facts'][2]['value'] ?? ''), 10);
        if (! empty($p['previous_schools'])) {
            $this->paragraph($p['previous_schools'], 9);
        }
        $this->gap(4);

        $this->section($cv['journey'] ?? 'Journey');
        foreach ($p['journey'] ?? [] as $step) {
            $this->paragraph($step['year'].' — '.$step['title'].'. '.$step['text'], 9.5);
        }
        if (! empty($p['previous_schools'])) {
            $this->paragraph($p['previous_schools'], 9);
        }
        $this->gap(4);

        $this->section($cv['projects'] ?? 'Selected Projects');

        foreach ($p['projects'] as $project) {
            if ($this->y < 120) {
                break;
            }

            $this->text($project['title'].' — '.implode(', ', $project['stack']), 11, true);
            $this->paragraph($project['solution'], 9.5);
            $this->gap(2);
        }

        $this->gap(2);

        if ($this->y > 110) {
            $this->section($cv['certificates'] ?? 'Certificates & programmes');
            foreach ($p['certificates'] ?? [] as $item) {
                if ($this->y < self::BOTTOM_LIMIT + 24) {
                    break;
                }

                $date = $item['date'] ? ' ('.$item['date'].')' : '';
                $this->paragraph('• '.$item['title'].$date.' — '.$item['issuer'], 9);
            }
        }

        return $this->assemble();
    }

    private function setFill(array $color): void
    {
        $this->ops[] = sprintf('%.3F %.3F %.3F rg', $color[0], $color[1], $color[2]);
    }

    private function section(string $title): void
    {
        if ($this->y < self::BOTTOM_LIMIT + 40) {
            return;
        }

        $this->gap(2);
        $this->text(strtoupper($title), 9.5, true, self::ACCENT);

        $this->ops[] = sprintf(
            '%.3F %.3F %.3F RG 0.6 w 50 %.2F m 545 %.2F l S',
            0.86,
            0.91,
            0.94,
            $this->y + 2,
            $this->y + 2,
        );
        $this->y -= 3;
    }

    /**
     * @param  array{0: float, 1: float, 2: float}|null  $color
     */
    private function text(string $text, float $size, bool $bold = false, ?array $color = null): void
    {
        $text = $this->clean($text);
        $font = $bold ? '/F2' : '/F1';
        $lineHeight = $size * 1.35;

        if ($this->y - $lineHeight < self::BOTTOM_LIMIT) {
            return;
        }

        $this->y -= $lineHeight;

        if ($color !== null) {
            $this->setFill($color);
        }

        $this->ops[] = sprintf(
            'BT %s %.1F Tf %.1F %.2F Td (%s) Tj ET',
            $font,
            $size,
            self::MARGIN_X,
            $this->y,
            $this->escape($text),
        );

        if ($color !== null) {
            $this->setFill(self::INK);
        }
    }

    private function paragraph(string $text, float $size, bool $muted = false): void
    {
        $maxChars = max(20, (int) floor(self::CONTENT_WIDTH / ($size * ($muted ? 0.5 : 0.515))));
        $wrapped = wordwrap($this->clean($text), $maxChars, "\n", true);

        foreach (explode("\n", $wrapped) as $line) {
            if ($muted) {
                $this->text($line, $size, false, self::MUTED);
            } else {
                $this->text($line, $size);
            }
        }
    }

    private function gap(float $points): void
    {
        $this->y -= $points;
    }

    private function clean(string $text): string
    {
        $text = str_replace(["\r", "\n", "\t"], ' ', $text);
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

        if ($converted === false) {
            $converted = preg_replace('/[^\x20-\x7E]/', '', $text) ?? $text;
        }

        return trim($converted);
    }

    private function escape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private function assemble(): string
    {
        $stream = implode("\n", $this->ops)."\n";
        $length = strlen($stream);

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %d %d] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>',
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
            ),
            4 => "<< /Length {$length} >>\nstream\n{$stream}endstream",
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            6 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];

        foreach ($objects as $number => $body) {
            $offsets[$number] = strlen($pdf);
            $pdf .= "{$number} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
