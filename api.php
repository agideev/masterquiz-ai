<?php

/**
 * Quiz Generation API — Groq (OpenAI-compatible) backend
 *
 * Endpoint that generates an educational quiz on a given topic using an
 * LLM (Groq / OpenAI-compatible chat completions API) and returns a
 * structured JSON payload consumable by any frontend.
 *
 * Query parameters:
 *   - tema              (string)  Topic for the quiz. Default: "Conhecimentos Gerais".
 *   - numero_questoes   (int)     Number of questions (clamped between 1 and 10). Default: 1.
 *
 * Example:
 *   GET /api.php?tema=Historia%20do%20Brasil&numero_questoes=5
 *
 * @author  Agi Dev
 * @package QuizAPI
 */

declare(strict_types=1);

require_once 'util/groq.php';

/* --------------------------------------------------------------------------
 |  Bootstrap
 | --------------------------------------------------------------------------
 | Force JSON response for every code path (success or error).
 * -------------------------------------------------------------------------- */
header('Content-Type: application/json; charset=utf-8');

/* --------------------------------------------------------------------------
 |  Input handling
 | --------------------------------------------------------------------------
 | Sanitize and validate incoming query parameters, then clamp the question
 | count to the supported range to prevent abuse / oversized payloads.
 * -------------------------------------------------------------------------- */

/** @var string $tema Topic requested by the client. */
$tema = filter_input(INPUT_GET, 'tema', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'Conhecimentos Gerais';

/** @var int $numero_questoes Number of questions requested. */
$numero_questoes = filter_input(INPUT_GET, 'numero_questoes', FILTER_VALIDATE_INT) ?: 1;

// Enforce a safe upper/lower bound (1–10 questions).
$numero_questoes = max(1, min(10, (int) $numero_questoes));

/* --------------------------------------------------------------------------
 |  Helpers
 | -------------------------------------------------------------------------- */

/**
 * Parse the raw LLM response into a PHP array.
 *
 * LLMs frequently wrap JSON payloads in Markdown code fences (```json ... ```)
 * or add trailing prose. This function strips those artifacts before decoding
 * so downstream code receives a clean associative array.
 *
 * @param  string|null $jsonResponse Raw text returned by the model.
 * @return array{status?:string,message?:string,debug?:string} Decoded payload
 *         or an error descriptor.
 */
function parseAiResponse(?string $jsonResponse): array
{
    if ($jsonResponse === null || trim($jsonResponse) === '') {
        return ['status' => 'error', 'message' => 'A API retornou uma resposta vazia.'];
    }

    // Strip optional Markdown code fences (```json ... ``` or ``` ... ```).
    $cleanJson = preg_replace('/^```(?:json)?|```$/im', '', trim($jsonResponse));

    $decoded = json_decode((string) $cleanJson, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'status'  => 'error',
            'message' => 'Erro ao processar JSON da IA',
            'debug'   => json_last_error_msg(),
        ];
    }

    return is_array($decoded) ? $decoded : ['status' => 'error', 'message' => 'Payload inválido.'];
}

/**
 * Build the structured prompt sent to the LLM.
 *
 * The prompt enforces a strict JSON contract so that the response can be
 * parsed deterministically and rendered by the frontend without heuristics.
 *
 * @param  string $tema Quiz topic.
 * @param  int    $qtd  Number of questions to generate.
 * @return string       Fully composed prompt.
 */
function getQuizPrompt(string $tema, int $qtd): string
{
    return <<<PROMPT
    Atue como um professor especialista. Crie um quiz educativo sobre: "{$tema}".
    Quantidade de questões: {$qtd}.

    REGRAS DE FORMATO:
    1. Retorne EXCLUSIVAMENTE um objeto JSON.
    2. Estrutura:
       {
         "tema": "{$tema}",
         "numero_questoes": {$qtd},
         "perguntas": [
           {
             "pergunta": "Frase da pergunta?",
             "respostas": [
               {"texto": "Opção 1", "correta": false},
               {"texto": "Opção 2", "correta": true},
               {"texto": "Opção 3", "correta": false},
               {"texto": "Opção 4", "correta": false}
             ]
           }
         ]
       }

    REGRAS DE CONTEÚDO:
    - 4 alternativas por questão.
    - Apenas 1 correta por questão.
    - Idioma: Português Brasileiro.
    - Sem explicações fora do JSON.
    PROMPT;
}

/* --------------------------------------------------------------------------
 |  Request pipeline
 | --------------------------------------------------------------------------
 | 1. Build prompt.
 | 2. Call the LLM through the Groq wrapper.
 | 3. Parse and normalize the response.
 | 4. Emit JSON (or a structured 500 error on failure).
 * -------------------------------------------------------------------------- */

try {
    $aiData = generateGroqResponse(getQuizPrompt($tema, $numero_questoes));

    if (!isset($aiData['response'])) {
        throw new RuntimeException('Falha na comunicação com o modelo.');
    }

    $resultado = parseAiResponse($aiData['response']);

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(
        [
            'status'  => 'error',
            'message' => $e->getMessage(),
        ],
        JSON_UNESCAPED_UNICODE
    );
}
