<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function index()
    {
        $items = Generation::latest()->take(10)->get();
        return view("welcome", compact("items"));
    }

    public function generate(Request $request)
    {
        $request->validate([
            "prompt" => "required|string|max:1000",
            "style" => "required|string",
        ]);

        $response = Http::withToken(env("OPENAI_API_KEY"))
            ->timeout(30)
            ->post("https://api.openai.com/v1/chat/completions", [
                "model" => "gpt-4o-mini",
                "messages" => [
                    ["role" => "system", "content" => "Отвечай на русском языке. Стиль ответа: {$request->style}. Будь креативным и лаконичным."],
                    ["role" => "user", "content" => $request->prompt],
                ],
            ]);

        if ($response->failed()) {
            return back()->withErrors(["api" => "Ошибка OpenAI API: " . $response->body()]);
        }

        $answer = $response->json("choices.0.message.content") ?? "Пустой ответ от ИИ";

        Generation::create([
            "style" => $request->style,
            "prompt" => $request->prompt,
            "result" => $answer,
        ]);

        return redirect("/");
    }
}
