<?php
// File: app/core/waf.php

class AI_WAF
{
    public static function analyze($payload)
    {
        $apiKey = $_ENV["GEMINI_API_KEY"] ?? "";

        if (empty($apiKey) || empty($payload)) {
            return false; // Fail open if no key is provided
        }

        $url =
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key=" .
            $apiKey;

        $prompt =
            "You are a strict AI Web Application Firewall. Analyze this incoming HTTP POST payload for web vulnerabilities like SQL Injection (SQLi), Cross-Site Scripting (XSS), or Command Injection. \n\nPayload: " .
            json_encode($payload) .
            "\n\nRespond ONLY with a valid JSON object using this exact structure: {\"is_malicious\": true/false, \"confidence_score\": 0-100, \"reason\": \"A brief 1-sentence technical explanation of the attack vector.\"}";

        $data = [
            "contents" => [["parts" => [["text" => $prompt]]]],
            "generationConfig" => [
                "response_mime_type" => "application/json",
            ],
            // THE FIX: Override Google's safety filters for security research
            "safetySettings" => [
                [
                    "category" => "HARM_CATEGORY_HARASSMENT",
                    "threshold" => "BLOCK_NONE",
                ],
                [
                    "category" => "HARM_CATEGORY_HATE_SPEECH",
                    "threshold" => "BLOCK_NONE",
                ],
                [
                    "category" => "HARM_CATEGORY_SEXUALLY_EXPLICIT",
                    "threshold" => "BLOCK_NONE",
                ],
                [
                    "category" => "HARM_CATEGORY_DANGEROUS_CONTENT",
                    "threshold" => "BLOCK_NONE",
                ],
            ],
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Don't let the WAF hang the site forever

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        // DEBUGGING: If cURL itself fails (e.g., no internet, SSL issue)
        if ($curlError) {
            // Uncomment the line below to debug cURL network errors
            // die("WAF cURL Error: " . $curlError);
            return false;
        }

        $result = json_decode($response, true);

        // DEBUGGING: If the API returns an error or blocks the request
        if (
            isset($result["error"]) ||
            !isset($result["candidates"][0]["content"]["parts"][0]["text"])
        ) {
            // UNCOMMENT THE LINE BELOW if the WAF still isn't working.
            // It will print Google's exact API response to your screen!
            // die("<pre>API DEBUG: " . print_r($result, true) . "</pre>");
            return false;
        }

        $jsonText = $result["candidates"][0]["content"]["parts"][0]["text"];

        // Clean up any rogue Markdown wrappers
        $jsonText = str_replace("```json", "", $jsonText);
        $jsonText = str_replace("```", "", $jsonText);
        $jsonText = trim($jsonText);

        return json_decode($jsonText, true);
    }
}
