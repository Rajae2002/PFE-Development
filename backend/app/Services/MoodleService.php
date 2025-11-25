<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MoodleService
{
    protected $token;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = env('MOODLE_API_TOKEN');
        $this->baseUrl = env('MOODLE_API_URL');
    }

    public function getCourses()
    {
        $response = Http::get($this->baseUrl, [
            'wstoken' => $this->token,
            'wsfunction' => 'core_course_get_courses',
            'moodlewsrestformat' => 'json',
        ]);

        if ($response->successful()) {
            $courses = collect($response->json())
                ->filter(fn($course) => $course['id'] == 2)
                ->values();
            return $courses;
        }

        return [
            'error' => true,
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }

    /**
     * Create a new Moodle user - simplified version
     *
     * @param array $data ['username', 'firstname', 'lastname', 'email', 'password']
     * @return array Moodle user info or error
     */
    public function createUser(array $data): array
    {
        // Validate required fields
        $requiredFields = ['username', 'firstname', 'lastname', 'email'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                Log::error("Missing required field: $field", $data);
                return ['error' => true, 'message' => "Missing required field: $field"];
            }
        }

        // Build parameters exactly as they worked in curl
        $params = [
            'wstoken' => $this->token,
            'wsfunction' => 'core_user_create_users',
            'moodlewsrestformat' => 'json',
            'users[0][username]' => $data['username'],
            'users[0][firstname]' => $data['firstname'],
            'users[0][lastname]' => $data['lastname'],
            'users[0][email]' => $data['email'],
            'users[0][auth]' => 'manual',
            'users[0][password]' => $data['password'] ?? 'TempPass123!',
            'users[0][createpassword]' => 0,
            'users[0][mailformat]' => 1,
            'users[0][maildisplay]' => 2,
        ];

        Log::info('Moodle createUser - sending request', [
            'url' => $this->baseUrl,
            'params_count' => count($params),
            'user_email' => $data['email']
        ]);

        try {
            // Use the simplest HTTP client approach with timeout
            $response = Http::timeout(30)
                ->asForm()
                ->post($this->baseUrl, $params);

            $statusCode = $response->status();
            $responseBody = $response->body();
            $isSuccessful = $response->successful();

            Log::info('Moodle createUser - response received', [
                'status' => $statusCode,
                'successful' => $isSuccessful,
                'body_length' => strlen($responseBody),
                'body_preview' => substr($responseBody, 0, 200)
            ]);

            // Check HTTP status
            if (!$isSuccessful) {
                Log::error('Moodle createUser - HTTP error', [
                    'status' => $statusCode,
                    'body' => $responseBody
                ]);
                return [
                    'error' => true,
                    'status' => $statusCode,
                    'message' => "HTTP $statusCode error from Moodle",
                    'body' => $responseBody,
                ];
            }

            // Check for empty response
            if (empty($responseBody)) {
                Log::error('Moodle createUser - empty response');
                return [
                    'error' => true,
                    'message' => 'Empty response from Moodle API'
                ];
            }

            // Parse JSON response
            $jsonData = json_decode($responseBody, true);
            $jsonError = json_last_error();

            if ($jsonError !== JSON_ERROR_NONE) {
                Log::error('Moodle createUser - JSON parse error', [
                    'json_error' => json_last_error_msg(),
                    'raw_body' => $responseBody
                ]);
                return [
                    'error' => true,
                    'message' => 'Invalid JSON response: ' . json_last_error_msg(),
                    'raw_response' => $responseBody
                ];
            }

            Log::info('Moodle createUser - parsed JSON', [
                'response_type' => gettype($jsonData),
                'response_structure' => is_array($jsonData) ? array_keys($jsonData) : 'not array'
            ]);

            // Check for Moodle API errors
            if (isset($jsonData['exception'])) {
                Log::error('Moodle createUser - API exception', [
                    'exception' => $jsonData['exception'],
                    'message' => $jsonData['message'] ?? 'No message',
                    'debuginfo' => $jsonData['debuginfo'] ?? 'No debug info'
                ]);
                
                return [
                    'error' => true,
                    'message' => $jsonData['message'] ?? 'Moodle API error',
                    'exception' => $jsonData['exception'],
                    'debuginfo' => $jsonData['debuginfo'] ?? null
                ];
            }

            // Check for successful user creation
            if (is_array($jsonData) && isset($jsonData[0]['id'])) {
                Log::info('Moodle createUser - SUCCESS', [
                    'moodle_user_id' => $jsonData[0]['id'],
                    'moodle_username' => $jsonData[0]['username'] ?? 'unknown'
                ]);
                return $jsonData[0];
            }

            // Handle direct user object (not in array)
            if (is_array($jsonData) && isset($jsonData['id'])) {
                Log::info('Moodle createUser - SUCCESS (direct)', [
                    'moodle_user_id' => $jsonData['id'],
                    'moodle_username' => $jsonData['username'] ?? 'unknown'
                ]);
                return $jsonData;
            }

            // Log unexpected response format
            Log::warning('Moodle createUser - unexpected response format', [
                'response' => $jsonData
            ]);

            return [
                'error' => true,
                'message' => 'Unexpected response format from Moodle',
                'response' => $jsonData
            ];

        } catch (\Exception $e) {
            Log::error('Moodle createUser - exception', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return [
                'error' => true,
                'message' => 'Request exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Test connection to Moodle
     */
    public function testConnection(): array
    {
        try {
            $response = Http::timeout(30)->get($this->baseUrl, [
                'wstoken' => $this->token,
                'wsfunction' => 'core_webservice_get_site_info',
                'moodlewsrestformat' => 'json',
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'error' => true,
                'status' => $response->status(),
                'body' => $response->body(),
            ];
        } catch (\Exception $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if a user exists by email
     */
    public function getUserByEmail(string $email): array
    {
        try {
            $response = Http::timeout(30)->get($this->baseUrl, [
                'wstoken' => $this->token,
                'wsfunction' => 'core_user_get_users_by_field',
                'moodlewsrestformat' => 'json',
                'field' => 'email',
                'values[0]' => $email
            ]);

            if ($response->successful()) {
                $result = $response->json();
                return [
                    'success' => true,
                    'users' => $result
                ];
            }

            return [
                'error' => true,
                'status' => $response->status(),
                'body' => $response->body(),
            ];
        } catch (\Exception $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }
}