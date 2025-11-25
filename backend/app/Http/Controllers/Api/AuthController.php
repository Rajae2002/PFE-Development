<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Apprenant;
use App\Models\Tuteur;
use App\Models\Personne;
use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\Services\MoodleService;

class AuthController extends Controller
{
    protected $moodle;

    public function __construct(MoodleService $moodle)
    {
        $this->moodle = $moodle;
    }

    /**
     * Register a new user: create Personne + Compte + Moodle user, return OAuth2 token
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'dateNaissance' => 'required|date',
            'email' => 'required|email|unique:comptes,email',
            'motDePass' => 'required|string|min:6',
            'role' => 'required|in:tuteur,apprenant',
            'cin' => 'sometimes|string|max:20',
        ]);

        // Log the registration attempt
        Log::info('User registration attempt', [
            'email' => $validated['email'],
            'role' => $validated['role']
        ]);

        // First, test Moodle connection
        $connectionTest = $this->moodle->testConnection();
        if (isset($connectionTest['error'])) {
            Log::error('Moodle connection test failed', $connectionTest);
            return response()->json([
                'error' => 'Moodle service unavailable',
                'details' => $connectionTest
            ], 500);
        }

        Log::info('Moodle connection test passed', $connectionTest);

        // Check if user already exists in Moodle
        $existingUser = $this->moodle->getUserByEmail($validated['email']);
        if (isset($existingUser['users']) && count($existingUser['users']) > 0) {
            Log::warning('User already exists in Moodle', [
                'email' => $validated['email'],
                'existing_users' => $existingUser['users']
            ]);
            return response()->json([
                'error' => 'User already exists in Moodle system'
            ], 409);
        }

        DB::beginTransaction();

        try {
            // 1️⃣ Create Personne
            $personne = Personne::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'adresse' => $validated['adresse'],
                'telephone' => $validated['telephone'],
                'dateNaissance' => $validated['dateNaissance'],
            ]);

            Log::info('Personne created', ['id' => $personne->id]);

            // 2️⃣ Create Moodle user
            $moodleUserData = [
                'firstname' => $validated['prenom'],
                'lastname' => $validated['nom'],
                'email' => $validated['email'],
                'username' => $validated['email'], // Using email as username
                'password' => $validated['motDePass'],
            ];

            Log::info('Attempting to create Moodle user', $moodleUserData);

            $moodleUser = $this->moodle->createUser($moodleUserData);

            // Enhanced error checking for Moodle user creation
            if (isset($moodleUser['error']) || !isset($moodleUser['id'])) {
                Log::error('Moodle user creation failed', [
                    'user_data' => $moodleUserData,
                    'moodle_response' => $moodleUser
                ]);
                
                throw new \Exception('Moodle user creation failed: ' . json_encode($moodleUser));
            }

            Log::info('Moodle user created successfully', [
                'moodle_id' => $moodleUser['id'],
                'moodle_user' => $moodleUser
            ]);

            // 3️⃣ Create Compte
            $compte = Compte::create([
                'email' => $validated['email'],
                'motDePass' => Hash::make($validated['motDePass']),
                'role' => $validated['role'],
                'personne_id' => $personne->id,
                'moodle_id' => $moodleUser['id'],
            ]);

            Log::info('Compte created', ['id' => $compte->id]);

            // 4️⃣ Create role-specific entity
            if ($validated['role'] === 'apprenant') {
                $birthDate = Carbon::parse($validated['dateNaissance']);
                Apprenant::create([
                    'id' => $personne->id,
                    'estMineur' => $birthDate->age < 18,
                ]);
                Log::info('Apprenant created', ['id' => $personne->id]);
            } elseif ($validated['role'] === 'tuteur') {
                Tuteur::create([
                    'id' => $personne->id,
                    'CIN' => $validated['cin'] ?? null,
                ]);
                Log::info('Tuteur created', ['id' => $personne->id]);
            }

            DB::commit();

            // 5️⃣ Issue OAuth2 access token (Passport)
            $token = $compte->createToken('auth_token')->accessToken;

            Log::info('User registration completed successfully', [
                'compte_id' => $compte->id,
                'moodle_id' => $moodleUser['id']
            ]);

            return response()->json([
                'token' => $token,
                'compte' => $compte,
                'moodle_user' => $moodleUser
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_data' => $validated
            ]);
            
            return response()->json([
                'error' => 'Registration failed',
                'message' => $e->getMessage(),
                'details' => [
                    'step' => 'Moodle user creation or database transaction',
                    'user_email' => $validated['email']
                ]
            ], 500);
        }
    }

    /**
     * Login function using OAuth2 token
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'motDePass' => 'required|string',
        ]);

        $compte = Compte::where('email', $credentials['email'])->first();

        if (!$compte || !Hash::check($credentials['motDePass'], $compte->motDePass)) {
            Log::warning('Login attempt failed', [
                'email' => $credentials['email'],
                'compte_exists' => $compte ? 'yes' : 'no'
            ]);
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $compte->createToken('auth_token')->accessToken;

        Log::info('User logged in successfully', [
            'compte_id' => $compte->id,
            'email' => $compte->email
        ]);

        return response()->json([
            'token' => $token,
            'compte' => $compte,
        ], 200);
    }

    /**
     * Logout: revoke all OAuth2 tokens
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();

        Log::info('User logged out', [
            'compte_id' => $user->id
        ]);

        return response()->json(['message' => 'Logged out successfully'], 200);
    }

    /**
     * Debug endpoint to test Moodle connection
     */
    public function testMoodle()
    {
        $connectionTest = $this->moodle->testConnection();
        
        return response()->json([
            'connection_test' => $connectionTest,
            'config' => [
                'moodle_url' => env('MOODLE_API_URL'),
                'token_set' => !empty(env('MOODLE_API_TOKEN'))
            ]
        ]);
    }

    /**
     * Debug endpoint to test Moodle user creation
     */
    public function testMoodleUserCreation()
    {
        $testUserData = [
            'firstname' => 'TestFirstName',
            'lastname' => 'TestLastName',
            'email' => 'test.user.' . time() . '@example.com', // Unique email
            'username' => 'testuser' . time(),
            'password' => 'TestPassword123!',
        ];

        Log::info('Testing Moodle user creation with data:', $testUserData);

        $result = $this->moodle->createUser($testUserData);

        return response()->json([
            'test_data' => $testUserData,
            'moodle_result' => $result,
            'success' => !isset($result['error'])
        ]);
    }

    /**
     * Debug endpoint to show what parameters would be sent to Moodle
     */
    public function debugMoodleParams()
    {
        $testUserData = [
            'firstname' => 'TestFirstName',
            'lastname' => 'TestLastName',
            'email' => 'test.user.' . time() . '@example.com',
            'username' => 'testuser' . time(),
            'password' => 'TestPassword123!',
        ];

        // Build the same parameters that MoodleService would build
        $params = [
            'wstoken' => env('MOODLE_API_TOKEN'),
            'wsfunction' => 'core_user_create_users',
            'moodlewsrestformat' => 'json',
        ];

        $userIndex = 0;
        $params["users[{$userIndex}][username]"] = $testUserData['username'];
        $params["users[{$userIndex}][firstname]"] = $testUserData['firstname'];
        $params["users[{$userIndex}][lastname]"] = $testUserData['lastname'];
        $params["users[{$userIndex}][email]"] = $testUserData['email'];
        $params["users[{$userIndex}][auth]"] = 'manual';
        $params["users[{$userIndex}][password]"] = $testUserData['password'];
        $params["users[{$userIndex}][createpassword]"] = 0;
        $params["users[{$userIndex}][mailformat]"] = 1;
        $params["users[{$userIndex}][maildisplay]"] = 2;
        // Removed invalid parameters: maildigest, autosubscribe, trackforums

        // Create the curl command for manual testing
        $curlCommand = "curl -X POST \"" . env('MOODLE_API_URL') . "\" \\\n";
        $curlCommand .= "  -H \"Content-Type: application/x-www-form-urlencoded\" \\\n";
        foreach ($params as $key => $value) {
            $curlCommand .= "  -d '$key=" . addslashes($value) . "' \\\n";
        }
        $curlCommand = rtrim($curlCommand, " \\\n");

        return response()->json([
            'moodle_url' => env('MOODLE_API_URL'),
            'parameters' => $params,
            'parameter_count' => count($params),
            'curl_command' => $curlCommand,
            'test_data' => $testUserData
        ]);
    }
}