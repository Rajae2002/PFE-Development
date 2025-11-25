<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Personne;
use App\Models\Compte;
use App\Models\Personnel;
use App\Models\Enseignant;
use App\Services\MoodleService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    protected $moodle;

    public function __construct(MoodleService $moodle)
    {
        $this->moodle = $moodle;
    }

    /**
     * POST /admin/register-role (personnel and enseignant)
     */
    public function registerRole(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'adresse' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'dateNaissance' => 'required|date',
            'email' => 'required|email|unique:comptes,email',
            'motDePass' => 'required|string|min:6',
            'role' => 'required|in:enseignant,personnel',
            'poste' => 'required_if:role,personnel',
            'specialite' => 'required_if:role,enseignant',
            'dateRecrute' => 'sometimes|date',
        ]);

        // Check admin authorization
        if (auth()->user()?->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        Log::info('Admin creating user', [
            'admin_id' => auth()->id(),
            'role' => $validated['role'],
            'email' => $validated['email']
        ]);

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

            // 2️⃣ Create Moodle user
            $moodleUser = $this->moodle->createUser([
                'firstname' => $validated['prenom'],
                'lastname' => $validated['nom'],
                'email' => $validated['email'],
                'username' => $validated['email'],
                'password' => $validated['motDePass'],
            ]);

            // 3️⃣ Create Compte
            $compte = Compte::create([
                'email' => $validated['email'],
                'motDePass' => Hash::make($validated['motDePass']),
                'role' => $validated['role'],
                'personne_id' => $personne->id,
                'moodle_id' => $moodleUser['id'] ?? null,
            ]);

            // 4️⃣ Create role-specific entity
            if ($validated['role'] === 'personnel') {
                Personnel::create([
                    'id' => $personne->id,
                    'poste' => $validated['poste'],
                ]);
            }

            if ($validated['role'] === 'enseignant') {
                Enseignant::create([
                    'id' => $personne->id,
                    'specialiste' => $validated['specialite'],
                    'dateRecrute' => $validated['dateRecrute'] ?? now(),
                ]);
            }

            DB::commit();

            Log::info('User registration completed', [
                'compte_id' => $compte->id,
                'moodle_id' => $moodleUser['id'] ?? null,
                'role' => $validated['role']
            ]);

            return response()->json([
                'message' => 'Utilisateur enregistré avec succès',
                'user' => [
                    'id' => $compte->id,
                    'email' => $compte->email,
                    'role' => $compte->role,
                    'moodle_id' => $moodleUser['id'] ?? null,
                    'moodle_created' => isset($moodleUser['id']),
                    'nom' => $personne->nom,
                    'prenom' => $personne->prenom,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('User registration failed', [
                'error' => $e->getMessage(),
                'user_data' => $validated
            ]);
            
            return response()->json([
                'error' => 'Registration failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}