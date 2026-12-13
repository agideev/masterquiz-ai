<?php

/**
 * Load variables from .env (no external dependency).
 * Cached after the first call.
 */
function loadEnv(?string $path = null): array
{
    static $vars = null;

    if ($vars !== null) {
        return $vars;
    }

    $vars = [];
    // .env lives one level above util/
    $path = $path ?? __DIR__ . '/../.env';

    if (!is_readable($path)) {
        return $vars;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value, "\"'");

        $vars[$key] = $value;
    }

    return $vars;
}

/**
 * Get a .env variable (or fallback).
 */
function env(string $key, ?string $default = null): ?string
{
    $vars = loadEnv();
    return $vars[$key] ?? $default;
}

function generateGroqResponse(
    string $promptUsuario,
    ?string $apiKey = null,
    ?string $model = null,
): array {

    // Load from .env only if not passed explicitly
    $apiKey = $apiKey ?? env('GROQ_API_KEY', '');
    $model  = $model  ?? env('GROQ_MODEL', 'openai/gpt-oss-120b');

    // Ajusta o prompt
    $promptFinal = trim($promptUsuario);

    $url = "https://api.groq.com/openai/v1/chat/completions";

    $data = [
        "model" => $model,
        "messages" => [
            [
                "role" => "user",
                "content" => $promptFinal
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $apiKey,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            "status" => "error",
            "message" => $error
        ];
    }

    curl_close($ch);
    $decoded = json_decode($response, true);

    if ($httpCode === 200 && isset($decoded['choices'][0]['message']['content'])) {
        return [
            "status" => "success",
            "prompt" => $promptFinal,
            "response" => $decoded['choices'][0]['message']['content']
        ];
    }

    return [
        "status" => "error",
        "http_code" => $httpCode,
        "details" => $decoded
    ];
}
