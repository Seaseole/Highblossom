<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\QuoteStatusRequest;
use App\Models\Quote;
use App\Services\QuoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Manage CRUD operations for quote requests.
 */
final class QuoteController
{
    public function __construct(
        private readonly QuoteService $quoteService,
    ) {}

    /**
     * Display the quote request list.
     *
     * Filtering, sorting and pagination are the RecordTable component's job —
     * it reads the columns from the schema, so this action only has to hand
     * the page over.
     */
    public function index(): View
    {
        return view('admin.quotes.index');
    }

    /**
     * Display the specified quote.
     */
    public function show(Quote $quote): View
    {
        $quote->load(['glassType', 'serviceType']);

        return view('admin.quotes.show', compact('quote'));
    }

    /**
     * Update the status of the specified quote.
     *
     * @return RedirectResponse
     */
    public function updateStatus(QuoteStatusRequest $request, Quote $quote)
    {
        $this->quoteService->updateStatus($quote, $request->input('status'));

        return redirect()->back()->with('success', __('messages.quote_status_updated'));
    }

    /**
     * Remove the specified quote from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Quote $quote)
    {
        $this->quoteService->delete($quote);

        return redirect()->route('admin.quotes.index')->with('success', __('messages.quote_deleted'));
    }
}
