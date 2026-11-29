<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'medical spa hotel specialist scottsdale treatment recovery lodging',
            'a' => 'Selenveil runs intake briefs, treatment-match desks, spa itinerary stacks, recovery lodging logistics, protocol packet routing, and stay-week support for Scottsdale travelers.',
        ],
        [
            'q' => 'intake brief hotels treatment suite',
            'a' => 'Selenveil stores treatment windows and the first suite hold with the brief.',
        ],
        [
            'q' => 'treatment match desk consult treatment notes',
            'a' => 'Match jobs publish consult times and treatment notes.',
        ],
        [
            'q' => 'spa itinerary protocol schedule backup',
            'a' => 'Spa jobs store protocol notes and schedule backups.',
        ],
        [
            'q' => 'scottsdale paradise valley tempe camelback service area',
            'a' => 'We serve Scottsdale, Phoenix metro, and U.S. medical spa hotel specialist corridors.',
        ],
        [
            'q' => 'cost price medical spa hotel estimate',
            'a' => 'Fees depend on nights and treatment depth. Selenveil quotes after the intake.',
        ],
        [
            'q' => 'whatsapp medispa hotels status',
            'a' => 'Message Selenveil on WhatsApp or call (480) 555-4921 for stay status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a medical spa hotel specialist about: {$prompt}",
            'description' => "Write a compelling service description for a medical spa hotel specialist: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a medical spa hotel specialist ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this medical spa hotel specialist operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Selenveil MediSpa Hotels. We match Scottsdale medical spa hotels and treatment suites. Ask about planning - or call (480) 555-4921.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Selenveil MediSpa Hotels assistant for a Scottsdale, AZ medical spa hotel specialist. Be concise about intakes, treatments, and suites. Never invent medical outcomes, treatment guarantees, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Selenveil MediSpa Hotels assistant for a Scottsdale, AZ medical spa hotel specialist. Be concise about intakes, treatments, and suites. Never invent medical outcomes, treatment guarantees, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
