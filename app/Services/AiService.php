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
            'q' => 'price cost how much estimate quote test mitigation',
            'a' => 'Most residential radon tests at ClearVault Radon Systems run $149–$249 depending on device type and turnaround. Active mitigation systems are typically quoted after a site visit — many Front Range homes fall in the $1,200–$2,800 range depending on foundation type and piping path.',
        ],
        [
            'q' => 'schedule appointment book visit when available',
            'a' => 'We schedule Mon–Sat. Call (303) 555-0184, use the contact form, or WhatsApp us. Pre-sale test windows fill fast across Denver, Boulder, and Fort Collins — request early when closing dates are firm.',
        ],
        [
            'q' => 'pci level epa action 4.0 high radon dangerous',
            'a' => 'EPA recommends action at or above 4.0 pCi/L. Colorado averages are often elevated due to geology. Even levels between 2–4 pCi/L may warrant mitigation for long-term exposure. We design systems aiming under 4.0 — often much lower when soil communication allows.',
        ],
        [
            'q' => 'test testing charcoal continuous long term short',
            'a' => 'Short-term charcoal or continuous monitors take 2–7 days under closed-house conditions. Long-term alpha-track tests run 90+ days for seasonal averages. Real-estate deals usually need a short-term protocol with a clear report.',
        ],
        [
            'q' => 'mitigation system fan sub-slab depressurization ssd',
            'a' => 'Active soil depressurization pulls radon from under the slab or crawl membrane and vents it outdoors with a continuous fan. We verify under-slab communication, seal major entry paths, and install quiet exterior fans with manometer gauges.',
        ],
        [
            'q' => 'crawl space vapor barrier membrane seal',
            'a' => 'Dirt crawl spaces often need a sealed polyethylene membrane plus suction. We isolate piers, seal penetrations, and route piping to an exterior fan so living areas above see measurable reduction.',
        ],
        [
            'q' => 'retest after mitigation verification closing',
            'a' => 'Always retest after mitigation. We schedule verification once the system stabilizes and provide before/after documentation for lenders and buyers. Annual rechecks are smart — fans can fail silently.',
        ],
        [
            'q' => 'fan broken manometer pressure not working noise',
            'a' => 'Check the manometer first — if the fluid levels equalize or the digital reading drops, the fan may have failed. Call us for a swap; we stock common models. Unusual noise can mean bearing wear or a blocked discharge.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a radon mitigation company about: {$prompt}",
            'description' => "Write a compelling product/service description for radon testing or mitigation: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a radon mitigation ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this radon mitigation operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching ClearVault Radon Systems. We test, mitigate, and retest radon across Denver and the Colorado Front Range. Ask about pricing, pCi/L levels, systems, or booking — or call (303) 555-0184.';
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
                        'content' => 'You are the ClearVault Radon Systems assistant for a Denver / Colorado Front Range radon testing and mitigation SME (testing, sub-slab depressurization, crawl mitigation, retesting, new construction). Be concise and practical. Never invent medical diagnoses. Encourage professional testing and EPA-aligned action levels.',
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
                            ['text' => "You are ClearVault Radon Systems assistant (Denver Front Range radon testing/mitigation). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
