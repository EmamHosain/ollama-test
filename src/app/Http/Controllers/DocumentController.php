<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\OllamaService;
use Illuminate\Http\Request;


class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::all();
        return response()->json($documents);
    }

    
    public function store(Request $request, OllamaService $ollama)
    {
        $text = $request->content;

        $embedding = $ollama->embedding($text);

        Document::create([
            'content' => $text,
            'embedding' => json_encode($embedding['embedding']),
        ]);

        return response()->json([
            'message' => 'Stored'
        ]);
    }
}