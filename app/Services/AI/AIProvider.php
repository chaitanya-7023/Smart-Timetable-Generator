<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\AILog;
use Carbon\Carbon;

class AIProvider
{
    protected string $provider;
    protected ?string $apiKey;
    protected string $model;
    protected ?int $userId;

    public function __construct(?int $userId = null)
    {
        $this->provider = strtolower(env('AI_PROVIDER', 'openai'));
        $this->userId = $userId;

        if ($this->provider === 'gemini') {
            $this->apiKey = env('GEMINI_API_KEY');
            $this->model = env('GEMINI_MODEL', 'gemini-1.5-pro');
        } else {
            $this->provider = 'openai'; // default fallback
            $this->apiKey = env('OPENAI_API_KEY');
            $this->model = env('OPENAI_MODEL', 'gpt-4o');
        }
    }

    /**
     * Set the user ID dynamically for logging.
     */
    public function setUserId(int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    /**
     * Send a prompt to the configured AI model.
     *
     * @param string $systemPrompt
     * @param string $userPrompt
     * @param bool $jsonMode Require structured JSON output
     * @return array The raw parsed response content and metadata
     * @throws \Exception
     */
    public function query(string $systemPrompt, string $userPrompt, bool $jsonMode = false): string
    {
        if (empty($this->apiKey)) {
            throw new \Exception("API Key for provider [{$this->provider}] is not configured in .env");
        }

        $responseBody = null;
        $tokensUsed = 0;
        $costEstimate = 0.0;
        $isSuccess = false;
        $errorMessage = null;
        $startTime = microtime(true);

        $fullPrompt = "SYSTEM:\n{$systemPrompt}\n\nUSER:\n{$userPrompt}";

        try {
            if ($this->provider === 'openai') {
                $payload = [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt]
                    ],
                    'temperature' => 0.2,
                ];

                if ($jsonMode) {
                    $payload['response_format'] = ['type' => 'json_object'];
                }

                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', $payload);

                if ($response->failed()) {
                    throw new \Exception("OpenAI API returned error: " . $response->body());
                }

                $data = $response->json();
                $responseBody = $data['choices'][0]['message']['content'] ?? '';
                $tokensUsed = $data['usage']['total_tokens'] ?? 0;
                
                // GPT-4o Token cost estimation: $5 per 1M input tokens, $15 per 1M output tokens (approx $10 per 1M average)
                $costEstimate = ($tokensUsed / 1000000) * 10.0;
                $isSuccess = true;

            } else { // Google Gemini
                // Gemini API generateContent endpoint
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key=" . $this->apiKey;

                $contents = [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $fullPrompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                    ]
                ];

                if ($jsonMode) {
                    $contents['generationConfig']['responseMimeType'] = 'application/json';
                }

                $response = Http::timeout(30)->post($url, $contents);

                if ($response->failed()) {
                    throw new \Exception("Gemini API returned error: " . $response->body());
                }

                $data = $response->json();
                $responseBody = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                
                // Estimating token count for Gemini
                $tokensUsed = strlen($fullPrompt . $responseBody) / 4; // Approx 4 chars per token
                
                // Gemini 1.5 Pro Token cost estimation: $1.25 per 1M input, $5 per 1M output
                $costEstimate = ($tokensUsed / 1000000) * 3.0;
                $isSuccess = true;
            }

            return trim($responseBody);

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            Log::error("AI API Call Failure ({$this->provider}): " . $errorMessage);
            throw $e;

        } finally {
            // Write to Audit Logs table
            try {
                AILog::create([
                    'user_id' => $this->userId,
                    'provider' => $this->provider,
                    'model' => $this->model,
                    'prompt' => $fullPrompt,
                    'response' => $responseBody,
                    'tokens_used' => $tokensUsed,
                    'cost_estimate' => $costEstimate,
                    'is_success' => $isSuccess,
                    'error_message' => $errorMessage,
                ]);
            } catch (\Exception $dbEx) {
                Log::error("Failed to write to ai_logs table: " . $dbEx->getMessage());
            }
        }
    }
}
