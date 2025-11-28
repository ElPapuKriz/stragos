<?php
// proxy_gemini.php
header('Content-Type: application/json');
// En desarrollo permite CORS (en producción restringe a tu dominio)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$raw = file_get_contents('php://input');
$json = json_decode($raw, true);
$message = $json['message'] ?? '';
$context = $json['context'] ?? '';
$hint = $json['hint'] ?? '';

if (!$message) {
  echo json_encode(['reply' => 'Envía un mensaje.']);
  exit;
}

// Obtener API key (recomendado: desde variable de entorno)
$apiKey = getenv('GEMINI_API_KEY') ?: 'AIzaSyDn85icOgt63vp4k_Y0fsIRXPAvOmLsJpE';
if (!$apiKey) {
  echo json_encode(['reply' => 'API key no configurada en el servidor.']);
  exit;
}

// Construir prompt: incluye un system prompt claro + contexto + usuario
$system = "Eres un asistente útil para la licorería S'Tragos. Responde en español, breve y con pasos concretos cuando aplique.";
$prompt = $system . "\n\nContexto extraído de la página:\n" . ($context ?: 'No hay contexto detectado.') . "\n\nUsuario: " . $message . "\n\nRespuesta:";

// payload a Gemini (formato similar al del cURL que probaste)
$payload = [
  "contents" => [
    [
      "parts" => [
        ["text" => $prompt]
      ]
    ]
  ]
];

$endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . urlencode($apiKey);

$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
  echo json_encode(['reply' => "Error en la petición: {$err}"]);
  exit;
}

$resp = json_decode($response, true);

// intentar extraer texto de varias rutas (según posible estructura)
$reply = null;
if (!empty($resp['candidates'][0]['content']['parts'][0]['text'])) {
  $reply = $resp['candidates'][0]['content']['parts'][0]['text'];
} elseif (!empty($resp['candidates'][0]['content'][0]['text'])) {
  $reply = $resp['candidates'][0]['content'][0]['text'];
} elseif (!empty($resp['output'][0]['content'][0]['text'])) {
  $reply = $resp['output'][0]['content'][0]['text'];
} elseif (!empty($resp['candidates'][0]['text'])) {
  $reply = $resp['candidates'][0]['text'];
} else {
  // si no hay ruta esperada, devolvemos el objeto para depuración (producción: quitar)
  $reply = "No pude parsear la respuesta del modelo. Respuesta raw: " . substr(json_encode($resp),0,1000);
}

echo json_encode(['reply' => trim($reply)]);
