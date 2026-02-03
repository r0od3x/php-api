<?php

namespace App\Services;

class OrderMockService
{
    public static function search(array $sites, array $criteria): array
    {
        $response = [];

        foreach ($sites as $site) {
            if ($site === 'site_fr') {
                $response[$site] = [
                    [
                        'statut' => 'livrée',
                        'reference_interne' => 'CMD-FR-001',
                        'reference_paiement' => 'PP-445566',
                        'dates' => [
                            'achat' => '2025-01-10 10:20:00',
                            'livraison' => '2025-01-13',
                            'ouverture' => '2025-01-14 08:30:00',
                        ],
                        'produit' => [
                            'nom' => 'Pack SEO Avancé',
                            'lien' => 'https://site.fr/produit/seo-avance',
                        ],
                        'tracking' => [
                            'ip_achat' => '10.0.0.5',
                            'ip_ouverture' => '10.0.0.8',
                            'statut_ouverture' => 'ouvert',
                        ],
                    ],
                ];
            } else {
                $response[$site] = [
                    [
                        'statut' => 'en_cours',
                        'reference_interne' => 'CMD-MA-778',
                        'reference_paiement' => 'PP-998877',
                        'dates' => [
                            'achat' => '2025-01-18 18:45:00',
                            'livraison' => null,
                            'ouverture' => null,
                        ],
                        'produit' => [
                            'nom' => 'Formation Dropshipping',
                            'lien' => 'https://site.ma/produit/dropshipping',
                        ],
                        'tracking' => [
                            'ip_achat' => '41.99.12.2',
                            'ip_ouverture' => null,
                            'statut_ouverture' => 'non_ouvert',
                        ],
                    ],
                ];
            }
        }

        return $response;
    }
}
