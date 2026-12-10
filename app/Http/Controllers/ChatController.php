<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\Chat\Knowledge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/** The chat assistant: takes a visitor question, asks Groq with the website data, returns the answer. */
class ChatController extends Controller
{
    /** Questions one visitor may ask per day, so one person cannot use up the whole quota. */
    private const PER_DAY = 30;

    public function send(Request $request)
    {
        $key = config('services.groq.key');
        abort_unless($key, 404);

        $data = $request->validate([
            'message' => 'required|string|max:400',
            'history' => 'array|max:6',
            'history.*.role' => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:1200',
        ]);

        if (!RateLimiter::attempt('chat-day:' . $request->ip(), self::PER_DAY, fn () => true, 86400)) {
            return $this->unavailable('You have reached today’s chat limit. Please continue with us on WhatsApp.', 429);
        }

        $history = array_map(fn ($m) => ['role' => $m['role'], 'content' => mb_substr($m['content'], 0, 600)], array_slice($data['history'] ?? [], -4));
        // A short follow up ("how does it work?") takes its subject from the visitor's previous question.
        $matches = Knowledge::match($data['message']);
        if ($matches->isEmpty()) {
            $previous = collect($history)->where('role', 'user')->last()['content'] ?? '';
            $matches = Knowledge::match($previous);
        }

        try {
            $response = Http::withToken($key)->timeout(25)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model'),
                'messages' => array_merge(
                    [['role' => 'system', 'content' => Knowledge::systemPrompt($matches)]],
                    $history,
                    [['role' => 'user', 'content' => $data['message']]],
                ),
                'temperature' => 0.3,
                'max_completion_tokens' => 700,
                'reasoning_effort' => 'low',
                'include_reasoning' => false,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Chat: Groq unreachable', ['error' => $e->getMessage()]);
            return $this->unavailable('The assistant cannot be reached right now. Please ask us on WhatsApp.');
        }

        if ($response->status() === 429) {
            return $this->unavailable('The assistant is busy right now. Please try again in a minute, or ask us on WhatsApp.', 429);
        }

        $reply = trim((string) $response->json('choices.0.message.content'));
        if (!$response->successful() || $reply === '') {
            Log::warning('Chat: Groq answered with an error', ['status' => $response->status(), 'body' => mb_substr($response->body(), 0, 500)]);
            return $this->unavailable('The assistant cannot answer right now. Please ask us on WhatsApp.');
        }

        // Plain text only: drop markdown marks and long dashes the model may still add.
        $reply = str_replace(['**', '__', '`'], '', $reply);
        $reply = preg_replace('/\s*[\x{2013}\x{2014}]\s*/u', ', ', $reply);
        $reply = str_replace("\u{2011}", '-', $reply);

        return response()->json([
            'reply' => $reply,
            'links' => $matches->map(fn ($p) => ['name' => $p->name, 'url' => $p->url()])->values(),
        ]);
    }

    private function unavailable(string $message, int $status = 503)
    {
        $phone = preg_replace('/[^0-9]/', '', Setting::where('status', 1)->value('phone_number') ?? '');

        return response()->json(['reply' => __($message), 'links' => $phone ? [['name' => 'WhatsApp', 'url' => 'https://wa.me/' . $phone]] : []], $status);
    }
}
