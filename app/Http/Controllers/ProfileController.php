<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProfileController extends Controller
{
    public function show()
    {
        try {

            $response = Http::get('https://catfact.ninja/fact');

            if ($response->failed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to fetch cat fact',
                ], 500);
            }

            $catFact = $response->json()['fact'] ?? 'Cats are awesome!';

            $profile = [
                'name' => 'Jimoh Rukayat Temitope',
                'role' => 'Backend Developer',
                'skills' => 'PHP', 'Laravel', 'MySQL', 'APIs',
                'email' => 'temitopeoluwa423@gmail.com',
            ];

            return response()->json([
                'status' => true,
                'message' => 'Profile fetched successfully',
                'data' => [
                    'profile' => $profile,
                    'cat_fact' => $catFact,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

}
