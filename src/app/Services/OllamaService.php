<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OllamaService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('OLLAMA_URL');
    }

    public function generate($prompt)
    {
        $response = Http::post($this->baseUrl . '/api/generate', [
            'model' => env('OLLAMA_MODEL'),
            'prompt' => $prompt,
            'stream' => false,
        ]);

        return $response->json();
    }

    public function embedding($text)
    {
        $response = Http::post($this->baseUrl . '/api/embeddings', [
            'model' => env('OLLAMA_EMBED_MODEL'),
            'prompt' => $text,
        ]);

        return $response->json();
    }
}
