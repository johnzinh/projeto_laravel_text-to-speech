<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SpeechController extends Controller
{
    public function index()
    {
        return view('speech');
    }

    public function speak(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:500',
        ]);


        $apiKey = env('IBM_TTS_API_KEY');
        $url = env('IBM_TTS_URL') . '/v1/synthesize';


        if (empty($apiKey) || empty(env('IBM_TTS_URL'))) {
            return back()->withErrors(['error' => 'Chave ou URL da API IBM não configuradas']);
        }

        

        // Requisição para IBM Watson
        $response = Http::withBasicAuth('apikey', $apiKey)
            ->withHeaders([
                'Accept' => 'audio/mp3',
                'Content-Type' => 'application/json',
            ])
            ->post($url, [
                'text' => $request->text,
                'voice' => 'pt-BR_IsabelaV3Voice',
                'accept' => 'audio/mp3'
            ]);

        if (!$response->successful()) {
            return back()->withErrors(['error' => 'Erro ao gerar áudio: ' . $response->body()]);
        }

        // Criar pasta se não existir
        if (!file_exists(public_path('audios'))) {
            mkdir(public_path('audios'), 0777, true);
        }

        // Salvar o arquivo MP3
        $fileName = 'audio_' . time() . '.mp3';
        $filePath = public_path('audios/' . $fileName);
        file_put_contents($filePath, $response->body());

        return redirect('/')
            ->with('audio', asset('audios/' . $fileName))
            ->with('text', $request->text);
    }
}
