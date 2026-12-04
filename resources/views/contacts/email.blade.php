<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Nova mensagem de contacto</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h1 style="color: #333333;">Nova mensagem de contacto - SoundBase</h1>
    <p><strong>De:</strong> {{ $name }}</p>
    <hr>
    <p>{{ $body }}</p>
    <hr>
    <p style="color: #666; font-size: 12px;">Recebido em: {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>
