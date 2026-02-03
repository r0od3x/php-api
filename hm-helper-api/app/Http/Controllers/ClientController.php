<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function search(Request $request)
    {
        // 🔐 Validation (email OR key required)
        $validated = $request->validate([
            'email' => 'required_without:key|email',
            'key'   => 'required_without:email|string',
            'sites' => 'required|array',
            'sites.*' => 'string',
        ]);

        // 🌍 If no sites selected → all sites
        $sites = empty($validated['sites'])
            ? ['site_fr', 'site_ma', 'site_us']
            : $validated['sites'];

        $response = [];

        foreach ($sites as $site) {

            // 🎯 MOCK RULE:
            // john@doe.com OR KEY_123 exists
            $clientExists =
                ($validated['email'] ?? null) === 'john@doe.com'
                || ($validated['key'] ?? null) === 'KEY_123';

            if (!$clientExists) {
                $response[$site] = [
                    'message' => 'Client non trouvé'
                ];
                continue;
            }

            // 🎲 MOCK DATA (different per site)
            $response[$site] = [
                'statuts' => [
                    'abonnement' => 'actif',
                    'ban'        => false,
                    'quarantaine'=> false,
                ],

                'dates' => [
                    'inscription'   => '2024-01-15',
                    'desabonnement' => null,
                    'reabonnement'  => null,
                ],

                'activite_commerciale' => [
                    'nombre_commandes' => rand(1, 20),
                    'ca_genere'        => round(rand(500, 5000) + rand(0, 99) / 100, 2),
                ],

                'activite_emails' => [
                    'envoyes'  => rand(20, 200),
                    'ouverts'  => rand(10, 150),
                    'cliques'  => rand(1, 80),
                ],

                'profil' => [
                    'prenom' => 'John',
                    'nom'    => 'Doe',
                    'email'  => 'john@doe.com',
                    'telephone' => '0600000000',
                    'pays'   => strtoupper(substr($site, -2)),
                ],
            ];
        }

        return response()->json($response);
    }
}
