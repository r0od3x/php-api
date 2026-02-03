<?php

namespace App\Services;

class ClientService
{
    public function search(array $sites, ?string $email, ?string $key): array
    {
        $response = [];

        foreach ($sites as $site) {
            if ($this->clientExistsOnSite($site)) {
                $response[$site] = $this->fakeClient($email);
            } else {
                $response[$site] = [
                    'error' => 'Client non trouvé'
                ];
            }
        }

        return $response;
    }

    private function clientExistsOnSite(string $site): bool
    {
        // Mock rule: client exists only on FR sites
        return str_contains($site, 'fr');
    }

    private function fakeClient(?string $email): array
    {
        return [
            'status' => [
                'subscription' => 'subscribed',
                'ban' => false,
                'quarantine' => false,
            ],
            'dates' => [
                'signup' => '2023-04-12',
                'unsubscribe' => null,
                'resubscribe' => null,
            ],
            'affiliate' => 'AFF-239',
            'orders' => [
                'count' => rand(1, 20),
                'ca' => number_format(rand(500, 3000), 2),
            ],
            'emails' => [
                'sent' => rand(100, 500),
                'opened' => rand(50, 300),
                'clicked' => rand(10, 120),
            ],
            'profile' => [
                'email' => $email ?? 'client@example.com',
                'firstname' => 'John',
                'lastname' => 'Doe',
                'country' => 'FR',
            ],
        ];
    }
}
