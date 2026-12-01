<?php

namespace App\Services;

class GeminiService
{
    private string $apiKey;

    public function __construct()
    {
        // Pega a chave que foi carregada manualmente pelo index.php
        $this->apiKey = $_ENV['GROQ_API_KEY'] ?? getenv('GROQ_API_KEY');
        
        // Se por algum motivo a chave estiver vazia, define um erro claro
        if (empty($this->apiKey)) {
            throw new \Exception("A chave GROQ_API_KEY não foi encontrada. Verifique o arquivo .env");
        }
    }

    public function analyzeReceipt(string $filePath): array
    {
        try {
            // Converte a imagem para Base64
            $imageData = base64_encode(file_get_contents($filePath));
            $extensao = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            
            $mimeType = match($extensao) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                default => 'image/jpeg',
            };

            $prompt = "Você é um assistente financeiro. Analise esta imagem de uma conta ou recibo e extraia as informações.
            Retorne APENAS um JSON válido, sem formatação markdown, com os seguintes campos:
            {
                \"description\": \"Nome da empresa ou descrição curta\",
                \"amount\": \"Valor total da conta (apenas números, use ponto para decimais, ex: 150.50)\",
                \"type\": \"expense\",
                \"date\": \"Data de vencimento ou emissão no formato YYYY-MM-DD\"
            }
            Se não for uma conta ou recibo, retorne um JSON com campo \"error\": \"Documento não reconhecido\".";

            $payload = json_encode([
                "model" => "qwen/qwen3.8-27b",
                "messages" => [
                    [
                        "role" => "user",
                        "content" => [
                            ["type" => "text", "text" => $prompt],
                            [
                                "type" => "image_url",
                                "image_url" => [
                                    "url" => "data:" . $mimeType . ";base64," . $imageData
                                ]
                            ]
                        ]
                    ]
                ],
                "temperature" => 0.1
            ]);

            $url = "https://api.groq.com/openai/v1/chat/completions";
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            
            // O Header de autorização da Groq exige o "Bearer "
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey
            ]);

            // --- CORREÇÃO DO SSL ---
            $cacertPath = 'C:\Users\Maicondouglas\Documents\AinReis Finance\php\extras\ssl\cacert.pem';
            if (file_exists($cacertPath)) {
                curl_setopt($ch, CURLOPT_CAINFO, $cacertPath);
            } else {
                // Ignora SSL apenas se o arquivo não existir (fallback)
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            }
            // -----------------------

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($response === false) {
                return ['error' => 'Falha na conexão cURL: ' . $curlError];
            }

            // Mostra o erro detalhado se a Groq recusar a chave
            if ($httpCode !== 200) {
                return ['error' => 'Groq recusou (Código ' . $httpCode . '). Verifique se a chave está correta. Resposta: ' . $response];
            }

            $result = json_decode($response, true);
            $text = $result['choices'][0]['message']['content'] ?? '';

            // Limpa formatação markdown
            $text = preg_replace('/```json|```/i', '', $text);
            $text = trim($text);

            $data = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return ['error' => 'A IA não retornou um JSON válido. Texto: ' . $text];
            }

            return $data;

        } catch (\Exception $e) {
            return ['error' => 'Erro ao processar com a IA: ' . $e->getMessage()];
        }
    }
}