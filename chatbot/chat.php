<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$messages = $data['messages'] ?? [];

$apiKey = '';

$payload = [
    'model' => 'llama-3.3-70b-versatile',
    'messages' => array_merge(
        [['role' => 'system', 'content' => 'Sos un asistente útil que responde en español.']],
        $messages
    )
];

$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$reply = $result['choices'][0]['message']['content'] ?? 'Error al obtener respuesta.';

echo json_encode(['reply' => $reply]);