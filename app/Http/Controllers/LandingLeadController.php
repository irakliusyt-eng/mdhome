<?php

namespace App\Http\Controllers;

use App\Models\LandingLead;
use App\Models\LandingPage;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LandingLeadController extends Controller
{
    public function store(Request $request, TelegramService $telegram): JsonResponse
    {
        $data = $request->validate([
            'landing_page_id' => ['required', 'integer', 'exists:landing_pages,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+995)?5\d{8}$/'],
            'page_url' => ['nullable', 'string', 'max:2048'],
        ], [
            'phone.regex' => 'ტელეფონის ნომერი არასწორია. მიუთითეთ ქართული ნომერი, მაგ: 5XXXXXXXX ან +9955XXXXXXXX',
        ]);

        $landing = LandingPage::with('product')->where('is_active', 1)->find($data['landing_page_id']);

        if (!$landing || !$landing->lead_form_enabled) {
            return response()->json([
                'message' => 'ფორმა მიუწვდომელია.',
            ], 422);
        }

        $lead = LandingLead::create([
            'landing_page_id' => $landing->id,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'landing_title' => $landing->title,
            'landing_slug' => $landing->slug,
            'product_title' => optional($landing->product)->name,
            'page_url' => $data['page_url'] ?? url()->previous(),
            'status' => LandingLead::STATUS_NEW,
        ]);

        // Lead is already saved above. A Telegram failure must never undo that
        // or break the response the customer sees, so it's isolated here.
        try {
            $telegram->sendNewLandingLeadNotification($lead);
        } catch (\Throwable $e) {
            Log::error('Landing lead Telegram notification failed: ' . $e->getMessage(), [
                'lead_id' => $lead->id,
            ]);
        }

        return response()->json([
            'message' => $landing->leadFormSuccessDisplayText(),
        ]);
    }
}
