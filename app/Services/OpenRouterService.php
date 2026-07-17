<?php

namespace App\Services;

use App\Models\Venture;
use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    protected $apiKey;
    protected $baseUrl;
    protected $model;

    public function __construct()
    {
        $this->apiKey = env('OPENROUTER_API_KEY');
        $this->baseUrl = env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1');
        $this->model = env('OPENROUTER_DEFAULT_MODEL', 'openrouter/free');
    }

    /**
     * Tembak API OpenRouter dan hasilkan array data yang bersih.
     */
    public function generateContent(string $type, Venture $venture): array
    {
        $prompt = $this->getPromptForType($type, $venture);
        $endpoint = "{$this->baseUrl}/chat/completions";

        $response = Http::timeout(120)->withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
            // Direkomendasikan oleh OpenRouter untuk mencatat nama aplikasi Anda
            'HTTP-Referer' => config('app.url', 'http://localhost'), 
            'X-Title' => config('app.name', 'Laravel Startup Planner'),
        ])->post($endpoint, [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            // Memaksa output berupa JSON murni
            'response_format' => ['type' => 'json_object']
        ]);

        if ($response->status() === 429) {
            throw new \Exception('Batas kuota OpenRouter terlampaui atau Anda terkena rate limit.', 429);
        }

        if ($response->failed()) {
            throw new \Exception('API OpenRouter Gagal: ' . $response->body());
        }

        // Membaca payload respons standar format OpenAI
        $aiContentString = $response->json('choices.0.message.content');
        
        return $this->cleanAndParseJson($aiContentString);
    }

  
    protected function cleanAndParseJson(?string $jsonString): array
    {
        if (empty($jsonString)) {
            throw new \Exception('AI tidak memberikan respons (kosong). Silakan coba Regenerate sekali lagi.');
        }

        $jsonString = trim($jsonString);

        $jsonString = preg_replace('/^```json\s*/', '', $jsonString);$jsonString = preg_replace('/```$/', '', $jsonString);

        if (preg_match('/\{.*\}/s', $jsonString, $matches)) {
            $jsonString = $matches[0];
        }

        $array = json_decode($jsonString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Gagal mem-parsing JSON: ' . json_last_error_msg() . '. Respons AI: ' . substr($jsonString, 0, 50));
        }

        return $array;
    }

   
    protected function getPromptForType(string $type, Venture $venture): string
    {
        $base = "Anda adalah konsultan startup profesional. Startup klien bernama '{$venture->name}' di industri '{$venture->industry}'. Visi/Deskripsi: '{$venture->description}'. ";
        $suffix = " Jawab dengan sangat singkat, padat, dan tegas. Batasi setiap list/array maksimal hanya 3 atau 4 poin terpenting saja. Berikan jawaban HANYA dalam format JSON valid tanpa teks pembuka atau penutup.";

        switch ($type) {
            case 'swot':
                return $base . "Buat analisis SWOT. JSON: {\"strengths\":[], \"weaknesses\":[], \"opportunities\":[], \"threats\":[], \"ai_insight\": \"Berikan 1 paragraf insight strategis tajam berdasarkan SWOT ini.\"}" . $suffix;
            
            case 'bmc':
                return $base . "Buat BMC. JSON: {\"key_partners\":[], \"key_activities\":[], \"key_resources\":[], \"value_propositions\":[], \"customer_relationships\":[], \"channels\":[], \"customer_segments\":[], \"cost_structure\":[], \"revenue_streams\":[], \"ai_insight\": \"Berikan 1 paragraf insight strategis mengenai model bisnis ini.\"}" . $suffix;
            
            case 'business-analysis':
                return $base . "Buat Business Analysis. JSON: {\"executive_summary\": \"\", \"target_markets\": [{\"name\": \"\", \"description\": \"\"}], \"competitor_analysis\": [{\"name\": \"\", \"strength\": \"\", \"our_edge\": \"\"}], \"ai_insight\": \"Berikan 1 paragraf insight tajam mengenai peluang pasar dan kompetisi.\"}" . $suffix;
            
            case 'mvp-planner':
                return $base . "Rancang MVP. JSON: {\"mvp_goal\": \"\", \"must_have\": [], \"should_have\": [], \"future_scope\": [], \"success_criteria\": [{\"title\": \"\", \"description\": \"\"}], \"ai_insight\": \"Berikan 1 paragraf insight strategis mengenai MVP dan fokus validasi pasar.\"}" . $suffix;
            
            case 'feature-planner':
                return $base . "Rancang fitur produk. JSON: {\"epics\": [{\"name\": \"Nama Epic\", \"features\": [{\"title\": \"Judul Fitur\", \"description\": \"Penjelasan singkat\", \"priority\": \"High/Medium\"}]}], \"ai_insight\": \"Berikan insight strategis tentang prioritas fitur.\"}" . $suffix;
            
            case 'roadmap':
                return $base . "Rancang Roadmap 3 fase. JSON: {\"phase_1\": {\"title\": \"\", \"description\": \"\", \"milestones\": []}, \"phase_2\": {\"title\": \"\", \"description\": \"\", \"milestones\": []}, \"phase_3\": {\"title\": \"\", \"description\": \"\", \"milestones\": []}, \"ai_insight\": \"Berikan 1 paragraf insight strategis mengenai timeline dan eksekusi roadmap ini.\"}" . $suffix;
            
            default:
                return $base . "Berikan saran strategis JSON: {\"data\": [], \"ai_insight\": \"Saran strategis\"}" . $suffix;
        }
    }
}