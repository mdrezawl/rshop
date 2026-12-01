<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryOption;
use App\Services\DeliveryDispatchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeliveryWebhookController extends Controller
{
    protected DeliveryDispatchService $dispatchService;

    public function __construct(DeliveryDispatchService $dispatchService)
    {
        $this->dispatchService = $dispatchService;
    }

    /**
     * Webhook verification endpoint (GET).
     */
    public function verifyWebhook(Request $request, ?string $provider = null): JsonResponse
    {
        // Pathao / Custom webhooks challenge response if provided
        if ($request->has('challenge')) {
            return response()->json(['challenge' => $request->get('challenge')]);
        }

        return response()->json([
            'status' => 'active',
            'provider' => $provider ?: 'all',
            'timestamp' => now()->toIso8601String(),
            'message' => 'Delivery webhook listener is operational.'
        ]);
    }

    /**
     * Handle inbound webhook payload from delivery company (POST).
     */
    public function handleWebhook(Request $request, ?string $provider = null): JsonResponse
    {
        $payload = $request->all();

        // Optional Webhook Token Verification
        $token = $request->query('token') ?: $request->header('X-Webhook-Token');
        if ($token) {
            $matchingOption = DeliveryOption::where('webhook_token', $token)->first();
            if (!$matchingOption && $provider && $provider !== 'all') {
                $matchingOption = DeliveryOption::where('provider', $provider)
                    ->whereNotNull('webhook_token')
                    ->where('webhook_token', $token)
                    ->first();
            }
        }

        $result = $this->dispatchService->processWebhook($payload, $provider);

        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'data' => $result,
            ], 200);
        }

        return response()->json([
            'status' => 'ignored',
            'message' => $result['message'] ?? 'Could not process status update',
        ], 200);
    }
}
