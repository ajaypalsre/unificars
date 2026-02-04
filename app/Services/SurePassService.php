<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Response;
use Exception;
class SurePassService
{
    /**
     * unified method to handle all SurePass API endpoints.
     *
     * @param string $endpoint The API endpoint (e.g., 'rc/rc-full')
     * @param array $data The payload data for the request
     * @param mixed $file Optional file for OCR endpoints (UploadedFile instance or file path)
     * @return array
     * @throws Exception
     */
    public function sendRequest(string $endpoint, array $data = [], $file = null): array
    {
        $baseUrl = config('services.surepass.base_url');
        $token = config('services.surepass.token');
        if (!$baseUrl || !$token) {
            throw new Exception('SurePass configuration (Base URL or Token) is missing.');
        }
        // Clean endpoint to ensure valid URL
        $url = rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/');
        try {
            // Initialize the HTTP client with the Bearer token
            $http = Http::withToken($token);
            // Handle Multipart Request (if file is provided)
            if ($file) {
                // Determine file contents and name
                if (is_string($file) && file_exists($file)) {
                    $fileContent = file_get_contents($file);
                    $fileName = basename($file);
                } elseif ($file instanceof \Illuminate\Http\UploadedFile) {
                    $fileContent = $file->get();
                    $fileName = $file->getClientOriginalName();
                } else {
                    throw new Exception('Invalid file provided for SurePass upload.');
                }
                // Attach the file parameter (SurePass expects 'file')
                $http->attach('file', $fileContent, $fileName);

                // Add any other data fields as form params
                foreach ($data as $key => $value) {
                    $http->attach($key, $value);
                }

                $response = $http->post($url);
            }
            // Handle Standard JSON Request
            else {
                $response = $http->contentType('application/json')
                    ->post($url, $data);
            }
            // Log failures for debugging
            if ($response->failed()) {
                Log::error('SurePass API Error', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new Exception('SurePass API Request Failed: ' . $response->reason());
            }
            return $response->json();
        } catch (Exception $e) {
            Log::error('SurePass Service Exception', ['message' => $e->getMessage()]);
            throw $e;
        }
    }
}