<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\MyHelper;
use App\Models\Document;
use App\Services\OllamaService;

class ChatController extends Controller
{
    public function home()
    {
        return view('index');
    }


    public function chat(Request $request, OllamaService $ollama)
    {
        $question = $request->message;
        $questionEmbedding = $ollama->embedding($question);

        $documents = Document::all();

        $bestMatch = null;
        $bestScore = -1;

        foreach ($documents as $doc) {

            $score = MyHelper::cosineSimilarity(
                $questionEmbedding['embedding'],
                json_decode($doc->embedding, true)
            );

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $doc;
            }
        }

        $prompt = "
Context:
{$bestMatch->content}

Question:
{$question}

Answer:
";

        $response = $ollama->generate($prompt);
        return response()->json($response);
    }
}
