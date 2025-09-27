<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>IBM Watson TTS</title>
</head>
<body style="font-family: Arial; max-width: 600px; margin: 40px auto;">
    <h1>Conversor de Texto para Fala (IBM Watson)</h1>

    @if($errors->any())
        <div style="color: red;">
            <strong>Erro:</strong> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('speak') }}" method="POST">
        @csrf
        <textarea name="text" rows="5" style="width: 100%;" placeholder="Digite o texto aqui">{{ session('text') }}</textarea>
        <br><br>
        <button type="submit" style="padding: 10px 20px; background: #007BFF; color: white; border: none;">
            Converter em voz
        </button>
    </form>

    @if(session('audio'))
        <h3>Resultado:</h3>
        <audio controls autoplay style="width: 100%;">
            <source src="{{ session('audio') }}" type="audio/mp3">
            Seu navegador não suporta áudio.
        </audio>
    @endif
</body>
</html>
