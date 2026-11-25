<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function index()
    {
        return view('chatbot.index');
    }

    public function tanya(Request $request, ChatbotService $bot)
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'min:2', 'max:500'],
        ]);

        return response()
            ->json($bot->jawab($data['pertanyaan']))
            ->header('Cache-Control', 'no-store');
    }
}
