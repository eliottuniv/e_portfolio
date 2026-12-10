<?php
// Déclare l'espace de noms (namespace) pour que Symfony retrouve automatiquement cette classe
namespace App\Service;

// Classe finale (non héritable) qui centralise toutes les données affichées sur le portfolio
final class PortfolioDataService
{
    // Retourne le tableau associatif de tes compétences classées par grand domaine
    public function getSkills(): array
    {
        return [
            'Réseaux & Télécoms' => ['Cisco IOS', 'VLAN / 802.1Q', 'Routage IPv4/IPv6', 'Wireshark', 'Modèle OSI / TCP-IP'],
            'Systèmes & Infra' => ['Linux (Debian/Ubuntu)', 'Docker', 'NFS / SSH', 'Bash / PowerShell', 'Sécurité réseau'],
            'Développement' => ['Python (Scapy, PySide6)', 'PHP / Symfony', 'Langage C', 'HTML5 / CSS3 / Twig', 'Git / GitHub'],
        ];
    }

// Retourne les étapes chronologiques de ta formation pour la section Parcours
    public function getTimeline(): array
    {
        return [
            [
                'period' => '2026 — Présent',
                'title' => 'BUT Réseaux & Télécommunications',
                'place' => 'I.U.T. de Roanne',
                'description' => 'Administration systèmes et réseaux, architecture Cisco, programmation C/Python, développement web et préparation d’une alternance pour la 2e année.',
            ],
            [
                'period' => '2026',
                'title' => 'Baccalauréat',
                'place' => 'Lycée',
                'description' => 'Acquisition des bases scientifiques et techniques avant la spécialisation en réseaux, télécommunications et développement.',
            ],
        ];
    }

    public function getProjects(): array
    {
        return [
            [
                'slug' => 'architecture-reseau-vlan',
                'title' => 'Architecture Réseau Multi-VLAN',
                'category' => 'reseau',
                'categoryLabel' => 'Réseaux & Infra',
                'date' => '2026',
                'context' => 'Travaux pratiques d’architecture réseau',
                'description' => 'Conception et configuration d’une infrastructure segmentée avec routage inter-VLAN, trunking 802.1Q et sécurisation des ports sur équipements Cisco.',
                'objectives' => [
                    'Segmenter le réseau local en plusieurs VLANs distincts (administration, utilisateurs, serveurs).',
                    'Configurer les liens trunks 802.1Q entre commutateurs Cisco.',
                    'Mettre en place le routage inter-VLAN et vérifier la connectivité via des captures de trames.',
                ],
                'tags' => ['Cisco IOS', 'VLAN', '802.1Q', 'IPv4'],
            ],
            [
                'slug' => 'analyseur-paquets-python',
                'title' => 'Sniffer & Analyseur de Trames',
                'category' => 'dev',
                'categoryLabel' => 'Développement',
                'date' => '2026',
                'context' => 'Projet logiciel & réseau',
                'description' => 'Outil développé en Python permettant de capturer, filtrer et analyser le trafic réseau en temps réel.',
                'objectives' => [
                    'Intercepter les paquets Ethernet, IP, TCP et UDP à l’aide de la bibliothèque Scapy.',
                    'Filtrer les flux par protocole ou port pour diagnostiquer des anomalies.',
                    'Afficher un résumé lisible des en-têtes directement dans le terminal.',
                ],
                'tags' => ['Python', 'Scapy', 'TCP/IP', 'Wireshark'],
            ],
            [
                'slug' => 'deploiement-serveur-linux',
                'title' => 'Infrastructure Linux & Partage NFS',
                'category' => 'systeme',
                'categoryLabel' => 'Systèmes',
                'date' => '2026',
                'context' => 'Administration système Linux',
                'description' => 'Administration d’un environnement client-serveur sous Linux : gestion des droits, montages automatiques (/etc/fstab) et conteneurisation.',
                'objectives' => [
                    'Configurer un serveur NFS et exporter des répertoires sécurisés sur le réseau local.',
                    'Automatiser le montage côté client via le fichier /etc/fstab.',
                    'Déployer des services isolés sous Docker.',
                ],
                'tags' => ['Linux', 'NFS', 'Docker', 'Sysadmin'],
            ],
        ];
    }

    public function getProjectBySlug(string $slug): ?array
    {
        foreach ($this->getProjects() as $project) {
            if ($project['slug'] === $slug) {
                return $project;
            }
        }

        return null;
    }
}