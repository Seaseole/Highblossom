<?php

declare(strict_types=1);

namespace App\Actions;

use App\Events\QuoteRequested;
use App\Models\Quote;
use App\Services\IdempotencyService;
use Illuminate\Http\Request;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Log;

/**
 * Handle the submission of a windshield repair quote request.
 *
 * Processes incoming quote requests with idempotency protection,
 * handles image uploads, creates the quote record, and triggers
 * email notifications.
 */
class StoreQuoteAction
{
    public function __construct(
        protected Quote $quote,
        protected IdempotencyService $idempotencyService,
        protected SendQuoteEmailNotificationsAction $sendEmailNotificationsAction
    ) {}

    /**
     * Execute the full quote submission flow.
     *
     * @return array<string, mixed>
     */
    public function execute(Request $request): array
    {
        $idempotencyResult = $this->checkIdempotency($request);
        if ($idempotencyResult) {
            return $idempotencyResult;
        }

        try {
            $imagePath = $this->handleImageUpload($request);

            $quote = DB::transaction(function () use ($request, $imagePath) {
                $this->markIdempotencyProcessed($request);
                $quote = $this->createQuote($request, $imagePath);

                return $quote;
            });

            // Trigger notification outside transaction but only if successful
            $this->sendEmailNotificationsAction->execute($quote);

            // A broadcast outage must not turn a saved quote into an error page.
            try {
                event(new QuoteRequested($quote));
            } catch (\Exception $e) {
                Log::error('Quote broadcast error: '.$e->getMessage());
            }

            return [
                'success' => true,
                'message' => 'Your quote request has been submitted successfully. We will contact you within 24 hours.',
                'quote' => $quote,
            ];
        } catch (\Exception $e) {
            Log::error('Quote submission error: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'There was an error submitting your quote request. Please try again.',
            ];
        }
    }

    /**
     * Check for duplicate submission using idempotency token.
     */
    private function checkIdempotency(Request $request): ?array
    {
        $token = $request->input('_idempotency_token');

        if (! empty($token) && $this->idempotencyService->isProcessed($token)) {
            return [
                'success' => true,
                'duplicate' => true,
                'message' => 'Your quote request has already been submitted. Please wait a moment before submitting another.',
            ];
        }

        return null;
    }

    /**
     * Mark idempotency token as processed.
     */
    private function markIdempotencyProcessed(Request $request): void
    {
        $token = $request->input('_idempotency_token');
        if (! empty($token)) {
            $this->idempotencyService->markProcessed($token);
        }
    }

    /**
     * Handle image upload from request.
     */
    private function handleImageUpload(Request $request): ?string
    {
        // Handle traditional file upload only - the public form never adopts
        // caller-supplied storage paths.
        if ($request->hasFile('image')) {
            try {
                $file = $request->file('image');
                if ($file && $file->isValid()) {
                    return Image::fromUpload($file)
                        ->scale(width: 1920, height: 1920)
                        ->toWebp()
                        ->quality(82)
                        ->store('quotes', 'public');
                }
            } catch (ImageException $e) {
                Log::error('Failed to process quote image: '.$e->getMessage());
            }
        }

        return null;
    }

    /**
     * Create quote record in database.
     */
    private function createQuote(Request $request, ?string $imagePath): Quote
    {
        $quote = $this->quote->create([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'vehicle_type' => $request->input('vehicle_type'),
            'make_model' => $request->input('make_model'),
            'reg_number' => $request->input('reg_number'),
            'year' => $request->input('year'),
            'glass_type_id' => $request->input('glass_type_id'),
            'glass_sub_category_id' => $request->input('glass_sub_category_id'),
            'service_type_id' => $request->input('service_type_id'),
            'image_path' => $imagePath,
            'mobile_service' => $request->boolean('mobile_service', false),
            'status' => 'pending',
        ]);

        // Load relationships for email
        $quote->load(['glassType', 'glassSubCategory', 'serviceType']);

        return $quote;
    }

    /**
     * Invoke the action as a callable.
     *
     * @return array<string, mixed>
     */
    public function __invoke(Request $request): array
    {
        return $this->execute($request);
    }
}
