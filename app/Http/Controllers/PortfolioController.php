<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Support\CvBuilder;
use App\Support\PortfolioContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(PortfolioContent $content): View
    {
        $locale = app()->getLocale();

        return view('portfolio.home', [
            'p' => $content->localized($locale),
            'ui' => $content->ui($locale),
            'locale' => $locale,
        ]);
    }

    public function project(string $slug, PortfolioContent $content): RedirectResponse
    {
        abort_unless($content->hasProject($slug), 404);

        return redirect()->to(route('home').'#projects');
    }

    public function cv(PortfolioContent $content, CvBuilder $pdf): Response
    {
        $filename = 'Kaka-Kendra-Nugraha-CV.pdf';
        $ownFile = $content->raw()['profile']['cv_file'] ?? null;

        // The owner's own CV wins when it has been dropped into public/cv.
        if (filled($ownFile) && is_file(public_path($ownFile))) {
            $output = file_get_contents(public_path($ownFile));

            return response($output, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename,
                'Content-Length' => (string) strlen($output),
                'Cache-Control' => 'private, max-age=300',
            ]);
        }

        $output = $pdf->make($content->localized(), $content->ui());

        return response($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename,
            'Content-Length' => (string) strlen($output),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function contact(StoreContactRequest $request): RedirectResponse
    {
        ContactMessage::create([
            ...$request->safe()->except(['website']),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->to(route('home').'#contact')
            ->with('contact_success', __('messages.contact_success'));
    }
}
