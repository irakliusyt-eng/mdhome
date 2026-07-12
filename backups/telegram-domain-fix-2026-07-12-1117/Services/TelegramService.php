<?php

namespace App\Services;

use App\Models\LandingLead;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function sendNewOrderNotification(Order $order): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            Log::warning('Telegram notification skipped: token or chat_id missing.');
            return;
        }

        $title = $order->type === 'installment' ? '🔥 NEW LEAD' : '🛒 NEW ORDER';

        $adminUrl = url('/mdadmin/orders/' . $order->id . '/edit');

        $message = $title . "\n\n"
            . "🆔 ID: #" . $order->id . "\n"
            . "👤 Name: " . ($order->customer_name ?: '-') . "\n"
            . "📞 Phone: " . ($order->customer_phone ?: '-') . "\n"
            . "🏙 City: " . ($order->customer_city ?: '-') . "\n"
            . "🛍 Product: " . ($order->product_title ?: '-') . "\n"
            . "💳 Type: " . ucfirst($order->type ?: '-') . "\n"
            . "🏦 Bank: " . ($order->bank ?: '-') . "\n"
            . "🗓 Months: " . ($order->months ?: '-') . "\n"
            . "🌐 Source: " . ($order->source ?: 'website') . "\n"
            . "🕒 Date: " . optional($order->created_at)->format('Y-m-d H:i') . "\n"
            . "💬 Comment: " . ($order->comment ?: '-') . "\n\n"
            . "──────────────\n"
            . "✏️ Open Lead:\n"
            . $adminUrl;

        try {
            Http::timeout(8)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'disable_web_page_preview' => true,
            ]);
        } catch (\Throwable $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
        }
    }

    public function sendNewLandingLeadNotification(LandingLead $lead): void
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            Log::warning('Telegram notification skipped: token or chat_id missing.');
            return;
        }

        $message = "🔔 ახალი მოთხოვნა ლენდინგიდან\n\n"
            . "სახელი: " . ($lead->name ?: '-') . "\n"
            . "ტელეფონი: " . ($lead->phone ?: '-') . "\n"
            . "ლენდინგი: " . ($lead->landing_title ?: '-') . "\n"
            . "პროდუქტი: " . ($lead->product_title ?: '-') . "\n"
            . "ბმული: " . ($lead->page_url ?: '-') . "\n"
            . "თარიღი: " . optional($lead->created_at)->format('Y-m-d H:i');

        try {
            Http::timeout(8)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'disable_web_page_preview' => true,
            ]);
        } catch (\Throwable $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
        }
    }
}
