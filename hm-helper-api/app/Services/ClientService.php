<?php

namespace App\Services;

/**
 * Mock implementation of the "client info" module.
 *
 * A single fake customer (configured in config/hm.php) exists on every site;
 * any other email/key returns "Client non trouvé".
 */
class ClientService
{
    public function search(array $sites, ?string $email, ?string $key): array
    {
        $response = [];

        foreach ($sites as $site) {
            $response[$site] = $this->clientExists($email, $key)
                ? $this->fakeClient($site)
                : ['message' => 'Client non trouvé'];
        }

        return $response;
    }

    private function clientExists(?string $email, ?string $key): bool
    {
        $mock = config('hm.mock');

        return ($email !== null && strcasecmp($email, $mock['client_email']) === 0)
            || ($key !== null && $key === $mock['client_key']);
    }

    private function fakeClient(string $site): array
    {
        return [
            'statuts' => [
                'abonnement' => 'actif',
                'ban' => false,
                'quarantaine' => false,
            ],
            'dates' => [
                'inscription' => '2024-01-15',
                'desabonnement' => null,
                'reabonnement' => null,
            ],
            'activite_commerciale' => [
                'nombre_commandes' => rand(1, 20),
                'ca_genere' => round(rand(500, 5000) + rand(0, 99) / 100, 2),
            ],
            'activite_emails' => [
                'envoyes' => rand(20, 200),
                'ouverts' => rand(10, 150),
                'cliques' => rand(1, 80),
            ],
            'profil' => [
                'prenom' => 'John',
                'nom' => 'Doe',
                'email' => config('hm.mock.client_email'),
                'telephone' => '0600000000',
                'pays' => strtoupper(substr($site, -2)),
            ],
        ];
    }
}
