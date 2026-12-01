<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Services\SiteSourceResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function __construct(
        private readonly SiteSourceResolver $sourceResolver,
    ) {
    }

    /**
     * Display the contact page.
     */
    public function index(): View
    {
        return view('pages.contact.index', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Store a new contact inquiry.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        return redirect()
            ->route('contact.index')
            ->with('contact_success', 'Mesajınız başarıyla alındı. En kısa sürede sizinle iletişime geçeceğiz.');
    }
}
