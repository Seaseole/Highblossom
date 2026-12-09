<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollVote;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Handle poll voting and results retrieval.
 */
class PollController extends Controller
{
    /**
     * Cast a vote on the given poll.
     *
     * @return JsonResponse
     */
    public function vote(Request $request, Poll $poll)
    {
        Log::info('Poll vote attempt', [
            'poll_id' => $poll->id,
            'request_options' => $request->options,
            'poll_options' => $poll->options,
            'ip' => $request->ip(),
        ]);

        $validator = Validator::make($request->all(), [
            'options' => 'required|array|min:1',
            'options.*' => [
                'integer',
                'min:0',
                'max:'.(count($poll->options) - 1),
            ],
        ]);

        if ($validator->fails()) {
            Log::error('Poll vote validation failed', [
                'errors' => $validator->errors()->toArray(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'error' => 'Validation failed',
                'details' => $validator->errors(),
            ], 422);
        }

        if (! $poll->allow_multiple && count($request->options) > 1) {
            return response()->json([
                'error' => 'This poll only allows one answer.',
            ], 422);
        }

        $ipAddress = $request->ip();
        $userId = auth()->id();

        if (! $poll->isActive()) {
            return response()->json(['error' => 'This poll is no longer accepting votes.'], 403);
        }

        try {
            DB::transaction(function () use ($poll, $request, $ipAddress, $userId) {
                foreach ($request->options as $optionIndex) {
                    $index = (int) $optionIndex;
                    PollVote::create([
                        'poll_id' => $poll->id,
                        'option_index' => $index,
                        'ip_address' => $ipAddress,
                        'user_id' => $userId,
                    ]);
                }
            });
        } catch (UniqueConstraintViolationException $e) {
            Log::warning('Poll vote rejected: already voted', ['poll_id' => $poll->id, 'ip' => $ipAddress]);

            return response()->json([
                'error' => 'You have already voted in this poll.',
                'results' => $poll->results,
            ], 422);
        } catch (\Exception $e) {
            Log::error('Poll vote transaction failed', ['error' => $e->getMessage(), 'poll_id' => $poll->id]);

            return response()->json(['error' => 'An error occurred while processing your vote.'], 500);
        }

        Log::info('Poll voting complete', [
            'poll_id' => $poll->id,
            'votes_count' => count($request->options),
        ]);

        cache()->forget("poll_results_{$poll->id}");
        cache()->forget("poll_counts_{$poll->id}");

        session(["poll_voted_{$poll->id}" => true]);

        return response()->json([
            'success' => true,
            'results' => $poll->show_results ? $poll->results : [],
        ]);
    }

    /**
     * Return the results for the given poll.
     *
     * @return JsonResponse
     */
    public function results(Poll $poll)
    {
        return response()->json([
            'results' => $poll->show_results ? $poll->results : [],
        ]);
    }
}
