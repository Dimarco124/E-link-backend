<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InitialContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Hero Content
        $hero = \App\Models\HeroContent::create([
            'title_part1' => 'architecte de la tech',
            'title_part2' => "L'avenir de la digitalisation commence ici",
            'subtitle' => "Construisez votre transformation digitale afin de simplifier et optimiser vos opérations grâce à nos systèmes robustes scalabes en microservice.",
            'video_path' => '/assets/videos/hero-video.mp4',
            'ticker_badge' => 'Logiciel de paie',
            'ticker_text' => "Notre logiciel de paie s'impose comme une solution de référence qui défie toute concurrence, déjà adoptée avec succès par plus de 20 sociétés et 2 cabinets comptables, témoignant de sa fiabilité, de sa performance et de la confiance qu'il inspire au quotidien — contactez‑nous dès maintenant pour une séance de présentation.   ★   ",
            'is_active' => true,
        ]);

        $hero->stats()->createMany([
            ['value' => '2026', 'label' => 'Fondée à Abidjan', 'order' => 1],
            ['value' => '100%', 'label' => 'Ivoirien', 'order' => 2],
            ['value' => '∞', 'label' => 'Ambition', 'order' => 3],
        ]);

        // 2. Services
        $services = [
            [
                'title' => 'Conseil en SI',
                'short_desc' => 'Ingénierie des Systèmes d\'Information',
                'desc' => 'Nous alignons votre infrastructure technologique sur vos ambitions stratégiques pour créer un avantage compétitif durable.',
                'long_desc' => 'Notre approche du conseil dépasse la simple recommandation technique. Nous analysons vos flux métiers pour concevoir des architectures qui anticipent les défis de demain.',
                'icon_name' => 'FiCompass',
                'image' => '/assets/images/services-conseil.jpg',
                'color' => '#002fff',
                'items' => [
                    'Audits flash & schémas directeurs',
                    'Urbanisation des SI complexes',
                    'Assistance à Maîtrise d\'Ouvrage (AMOA)',
                    'Gouvernance & gestion du changement'
                ]
            ],
            [
                'title' => 'Développement',
                'short_desc' => 'Solutions Logicielles Critiques',
                'desc' => 'Nous construisons des solutions logicielles robustes, scalables et centrées sur l\'utilisateur final.',
                'long_desc' => 'Nous utilisons les standards les plus élevés du développement moderne (Clean Architecture, TDD) pour garantir que votre logiciel reste performant et maintenable.',
                'icon_name' => 'FiSettings',
                'image' => '/assets/images/services-dev.jpg',
                'color' => '#00fbff',
                'items' => [
                    'Applications Web & SaaS innovantes',
                    'Plateformes Mobiles natives',
                    'API Management & Microservices',
                    'Modernisation de legacy systems'
                ]
            ],
            [
                'title' => 'Cybersécurité',
                'short_desc' => 'Résilience & Protection Avancée',
                'desc' => 'Bâtissez une forteresse numérique autour de vos actifs les plus précieux.',
                'long_desc' => 'Dans un paysage de menaces en constante évolution, nous adoptons une approche "Security by Design". Nous intégrons la sécurité dès les premières étapes.',
                'icon_name' => 'FiShield',
                'image' => '/assets/images/services-security.jpg',
                'color' => '#f31505',
                'items' => [
                    'Tests d\'intrusion (Pentesting)',
                    'Compliance (ISO 27001, RGPD)',
                    'Sécurisation des environnements Cloud',
                    'SOC & Réponse aux incidents'
                ]
            ],
            [
                'title' => 'Cloud & Data',
                'short_desc' => 'Infrastructure & Intelligence',
                'desc' => 'Exploitez le plein potentiel de vos données dans un environnement sécurisé et scalable.',
                'long_desc' => 'Le Cloud n\'est pas une destination, c\'est un moteur. Nous optimisons vos coûts d\'infrastructure et transformons vos données brutes en insights stratégiques.',
                'icon_name' => 'FiCloud',
                'image' => '/assets/images/services-cloud.jpg',
                'color' => '#002fff',
                'items' => [
                    'Migration Cloud (AWS, Azure, GCP)',
                    'Infrastructures Kubernetes & DevOps',
                    'Data Engineering & ETL',
                    'IA Décisionnelle & Big Data'
                ]
            ],
            [
                'title' => 'Formation',
                'short_desc' => 'Culture de l\'Excellence Tech',
                'desc' => 'Accélérez la montée en compétences de vos talents sur les technologies les plus critiques du marché.',
                'long_desc' => 'Nos cursus intensifs sont conçus par des architectes chevronnés pour transmettre un savoir-faire immédiatement applicable en production.',
                'icon_name' => 'FiBookOpen',
                'image' => '/assets/images/services-training.jpg',
                'color' => '#00fbff',
                'items' => [
                    'Masterclass IA & Data Science',
                    'Développement Web & Mobile Apps',
                    'Réseaux & Sécurité Informatique',
                    'Bases de Données & BI'
                ]
            ],
            [
                'title' => 'Infogérance',
                'short_desc' => 'Disponibilité & Proactivité',
                'desc' => 'Assurez la pérennité et la performance continue de vos outils de travail.',
                'long_desc' => 'Libérez-vous des contraintes techniques courantes. Nos équipes veillent sur votre SI en permanence pour garantir un taux de disponibilité maximal.',
                'icon_name' => 'FiMonitor',
                'image' => '/assets/images/services-hardware.jpg',
                'color' => '#f31505',
                'items' => [
                    'Maintien en Condition Opérationnelle',
                    'Support 24/7 & Incident Management',
                    'Monitoring & Performance Tracking',
                    'Gestion de parc informatique'
                ]
            ],
            [
                'title' => 'Technologies de pointe',
                'short_desc' => 'Innovation & Rupture Technologique',
                'desc' => 'Propulsez votre entreprise vers le futur avec les outils de demain, dès aujourd\'hui.',
                'long_desc' => 'Nous ne nous contentons pas de suivre les tendances ; nous les anticipons. Nous vous accompagnons dans l\'intégration de solutions émergentes.',
                'icon_name' => 'FiSettings',
                'image' => '/assets/images/services-innovation.jpg',
                'color' => '#002fff',
                'items' => [
                    'Edge Computing & Low Latency',
                    'Architectures Serverless avancées',
                    'Web3 & Smart Contracts',
                    'Green IT & Optimisation énergétique'
                ]
            ],
            [
                'title' => 'Audit & Stratégie',
                'short_desc' => 'Diagnostic & Vision Long Terme',
                'desc' => 'Une vision claire pour des décisions technologiques éclairées et rentables.',
                'long_desc' => 'Chaque transformation réussie commence par une analyse lucide de l\'existant. Nous plongeons au cœur de votre infrastructure pour identifier les leviers de croissance.',
                'icon_name' => 'FiCompass',
                'image' => '/assets/images/services-audit.jpg',
                'color' => '#00fbff',
                'items' => [
                    'Audit SI & Sécurité complet',
                    'Élaboration de Schémas Directeurs',
                    'Accompagnement à la Transformation',
                    'Expertise Conseil en Innovation'
                ]
            ],
        ];

        foreach ($services as $index => $sData) {
            $items = $sData['items'];
            unset($sData['items']);
            $sData['order_index'] = $index + 1;
            $service = \App\Models\Service::create($sData);
            foreach ($items as $i => $item) {
                $service->items()->create(['content' => $item, 'order' => $i]);
            }
        }

        // 3. Site Stats
        $siteStats = [
            ['label' => 'Projets Livrés', 'value' => 150, 'suffix' => '+', 'color' => '#f31505', 'order_index' => 1],
            ['label' => 'Clients Heureux', 'value' => 98, 'suffix' => '%', 'color' => '#ff8a00', 'order_index' => 2],
            ['label' => 'Support Actif', 'value' => 24, 'suffix' => '/7', 'color' => '#f31505', 'order_index' => 3],
            ['label' => 'Croissance Tech', 'value' => 85, 'suffix' => '%', 'color' => '#ff8a00', 'order_index' => 4],
        ];

        foreach ($siteStats as $ss) {
            \App\Models\Stat::create($ss);
        }

        // 4. Team Members
        $team = [
            [
                'name' => "N'GUESSAN JEROME",
                'role' => 'Fondateur & CEO',
                'bio' => "Ex responsable des systèmes d'information dans une grande société en Côte d'Ivoire et au Maroc, Jerome N'guessan a fondé e-link avec la vision de démocratiser les architectures cloud-natives en Afrique de l'Ouest.",
                'image' => '/assets/images/monsieur.png',
                'order_index' => 1,
                'is_active' => true
            ],
            [
                'name' => 'FATOUMATA DIABATE',
                'role' => 'Directrice Cybersécurité',
                'bio' => 'Experte reconnue en sécurité offensive (OSCP), Fatoumata dirige le pôle SecOps pour garantir que chaque ligne de code produite est robuste face aux menaces.',
                'image' => '/assets/images/team-cyber.jpg',
                'order_index' => 2,
                'is_active' => true
            ],
            [
                'name' => 'JEAN-MARC SERY',
                'role' => 'Lead Architect Cloud',
                'bio' => "Spécialiste certifié AWS/GCP, Jean-Marc orchestre les migrations complexes et s'assure que les infrastructures de nos clients scalent sans compromis.",
                'image' => '/assets/images/team-cloud.jpg',
                'order_index' => 3,
                'is_active' => true
            ],
            [
                'name' => 'KOUASSI VALDES MOAYE',
                'role' => 'Spécialiste Web',
                'bio' => "Spécialiste Web de la société e-link, Valdes pilote l'excellence digitale et l'innovation technologique au sein de la société.",
                'image' => '/assets/images/valdes.png',
                'order_index' => 4,
                'is_active' => true
            ]
        ];

        foreach ($team as $member) {
            \App\Models\TeamMember::create($member);
        }

        // 4. Training
        $training = \App\Models\TrainingTrack::create([
            'badge' => 'Cursus Expert',
            'title' => 'Intelligence Artificielle',
            'description' => 'Maîtrisez les fondamentaux et les applications avancées du Machine Learning.',
            'target_audience' => 'Ingénieurs, Data Scientists',
            'image' => '/assets/images/training-ia.jpg',
            'is_active' => true
        ]);

        $training->modules()->createMany([
            ['title' => 'Python for Data Science', 'detail' => 'Pandas, NumPy, Scikit-learn', 'order' => 1],
            ['title' => 'Deep Learning', 'detail' => 'Neural Networks, TensorFlow', 'order' => 2]
        ]);

        // 5. Projects
        $allProjects = [
            [
                'title' => "Migration Cloud Native - Banque Panafricaine",
                'client' => "Secteur Bancaire",
                'category' => "Cloud",
                'excerpt' => "Refonte complète de l'architecture Core Banking vers une solution microservices déployée sur AWS, garantissant une haute disponibilité.",
                'challenge' => "L'infrastructure legacy de la banque souffrait de lenteurs, de coûts de maintenance élevés, et d'un manque d'agilité pour lancer de nouveaux produits.",
                'solution' => "Nous avons audité l'existant puis conçu une architecture cloud-native sur AWS. L'application monolithique a été découpée en microservices conteneurisés via Docker.",
                'results' => [
                    "Réduction des coûts d'infrastructure de 40%",
                    "Temps de déploiement passé de 2 semaines à 4 heures",
                    "Disponibilité du système portée à 99.99%",
                    "Capacité à absorber des pics de transactions x10"
                ],
                'technologies' => ["AWS (EKS, RDS, S3)", "Docker", "Kubernetes", "Terraform", "GitLab CI/CD", "Spring Boot", "React"],
                'image' => "/assets/images/blog-cloud.jpg",
                'video' => "/assets/videos/project-demo.mp4",
                'year' => "2025"
            ],
            [
                'title' => "Plateforme de Télémédecine Décentralisée",
                'client' => "Ministère de la Santé",
                'category' => "Web",
                'excerpt' => "Développement d'une application web progressive (PWA) sécurisée permettant des consultations vidéo en temps réel.",
                'challenge' => "L'accès aux soins dans les zones reculées était limité. Il fallait une solution fiable avec une faible bande passante.",
                'solution' => "Conception d'une PWA avec support hors-ligne. L'intégration WebRTC avec compression vidéo adaptative garantit la fluidité des appels.",
                'results' => [
                    "+50 000 consultations réalisées en 6 mois",
                    "Fonctionnement assuré même sur réseau 3G instable",
                    "Conformité totale aux normes HDS"
                ],
                'technologies' => ["React", "Node.js", "WebRTC", "PostgreSQL", "Redis", "Docker"],
                'image' => "/assets/images/project-telemed.jpg",
                'year' => "2025"
            ],
            [
                'title' => "Application Mobile de Paiement B2B",
                'client' => "Fintech Leader UEMOA",
                'category' => "Mobile",
                'excerpt' => "Création d'une application iOS/Android fluide et intuitive avec intégration de multiples moyens de paiement locaux.",
                'challenge' => "Les entreprises perdaient énormément de temps dans le traitement manuel de leurs facturations et les réconciliations multi-pays.",
                'solution' => "Développement d'une application mobile cross-platform avec React Native, intégration plus de 15 APIs de mobile money locaux.",
                'results' => [
                    "Réduction des délais d'encaissement de 12 jours à 2 jours",
                    "Adoption par +5 000 PME dans la sous-région",
                    "Taux d'erreur de réconciliation réduit à 0.01%"
                ],
                'technologies' => ["React Native", "TypeScript", "Go", "GraphQL", "AWS"],
                'image' => "/assets/images/project-fintech.jpg",
                'year' => "2024"
            ],
            [
                'title' => "Analyse Prédictive pour la Supply Chain",
                'client' => "Logistique Internationale",
                'category' => "IA",
                'excerpt' => "Mise en place d'un modèle de Machine Learning pour optimiser les routes de livraison et anticiper les ruptures de stock.",
                'challenge' => "Les coûts opérationnels étaient alourdis par des itinéraires de livraison sous-optimaux et des stocks dormants.",
                'solution' => "Ingestion de 5 années de données couplées avec les flux météorologiques. Entrainement de modèles de Random Forest.",
                'results' => [
                    "Précision de la demande améliorée à 94%",
                    "Baisse de 15% des coûts de carburant",
                    "Réduction de 30% des ruptures de stock critiques"
                ],
                'technologies' => ["Python", "TensorFlow", "Pandas", "Apache Kafka", "Snowflake", "PowerBI"],
                'image' => "/assets/images/project-supply.jpg",
                'year' => "2024"
            ],
            [
                'title' => "Sécurisation d'Infrastructure Gouvernementale",
                'client' => "Secteur Public",
                'category' => "Sécurité",
                'excerpt' => "Audit complet, remédiation des vulnérabilités et déploiement d'un SOC (Security Operations Center) 24/7.",
                'challenge' => "Les réseaux subissaient des tentatives d'intrusion sophistiquées. Manque de visibilité globale sur les actifs numériques.",
                'solution' => "Pentesting intensif, segmentation réseau (Zero Trust), déploiement d'un SIEM (Splunk), et mise en conformité ISO 27001.",
                'results' => [
                    "Visibilité totale sur 100% du parc informatique",
                    "Temps moyen de détection (MTTD) passé de 14 jours à 4 heures",
                    "Zéro incident majeur post-remaniement"
                ],
                'technologies' => ["Splunk", "Palo Alto", "CrowdStrike", "Nessus", "Ansible"],
                'image' => "/assets/images/services-security.jpg",
                'year' => "2023"
            ],
            [
                'title' => "Portail E-Commerce Haute Performance",
                'client' => "Retailer National",
                'category' => "Web",
                'excerpt' => "Conception d'une plateforme e-commerce headless capable de supporter des pics de trafic intenses.",
                'challenge' => "L'ancien site s'effondrait sous la charge lors des Black Fridays. Le frontend était couplé au backend.",
                'solution' => "Migration vers une architecture Headless e-commerce (Next.js + Shopify Plus). Mise en cache agressive via Vercel Edge Network.",
                'results' => [
                    "Temps de chargement des pages divisé par 3",
                    "Taux de conversion augmenté de 25%",
                    "Uptime de 100% lors du dernier Black Friday"
                ],
                'technologies' => ["Next.js", "Shopify Plus", "Algolia", "Vercel", "TailwindCSS"],
                'image' => "/assets/images/project-ecommerce.jpg",
                'year' => "2023"
            ],
            [
                'title' => "Système de Gestion de Flotte IoT",
                'client' => "Transport Logistique CI",
                'excerpt' => "Application de paiement sécurisée permettant les transactions en temps réel avec intégration multi-opérateurs.",
                'challenge' => "Besoin d'interopérabilité entre différents opérateurs mobiles tout en garantissant une sécurité de niveau bancaire (PCI-DSS).",
                'solution' => "Développement d'une stack Flutter/Node.js avec passerelle de paiement agnostique et moteur de fraude temps réel.",
                'results' => [
                    "500k+ utilisateurs actifs",
                    "Transaction moyenne en moins de 2s",
                    "Zéro faille de sécurité majeure détectée"
                ],
                'technologies' => ["Flutter", "Node.js", "Redis", "PostgreSQL", "RabbitMQ"],
                'image' => "/assets/images/project-mobile.jpg",
                'year' => "2023"
            ],
            [
                'title' => "Réseau Social d'Entreprise Sécurisé",
                'client' => "Groupe Industriel",
                'category' => "Web",
                'excerpt' => "Développement d'un intranet collaboratif avec messagerie instantanée, partage de documents sous Zero Trust.",
                'challenge' => "Communication interne fragmentée entre les différents sites de production et risques de fuites de données confidentielles.",
                'solution' => "Développement d'une plateforme unifiée avec chiffrement end-to-end et authentification multi-facteurs (MFA).",
                'results' => [
                    "Taux d'engagement interne de 85%",
                    "Suppression des emails internes non sécurisés",
                    "Facilitation du travail hybride"
                ],
                'technologies' => ["React", "Express.js", "MongoDB", "Keycloak", "Rocket.Chat API"],
                'image' => "/assets/images/project-intranet.jpg",
                'year' => "2022"
            ]
        ];

        foreach ($allProjects as $index => $project) {
            $project['is_active'] = true;
            $project['is_featured'] = $index < 3;
            $project['order_index'] = $index;
            \App\Models\Project::create($project);
        }

        // 6. Blog Posts
        $allPosts = [
            [
                'title' => "L'avenir du Cloud Native en Afrique de l'Ouest",
                'slug' => 'avenir-cloud-native-afrique',
                'excerpt' => "Découvrez comment les architectures distribuées révolutionnent la scalabilité des entreprises ivoiriennes.",
                'content' => '<h2>Le changement de paradigme</h2><p>L\'adoption du cloud public et hybride n\'est plus une option pour les entreprises cherchant à se développer rapidement sur le continent africain.</p><h3>Les avantages immédiats</h3><ul><li><strong>Scalabilité et flexibilité</strong></li><li><strong>Résilience</strong></li><li><strong>Vitesse de déploiement</strong></li></ul>',
                'category' => 'Cloud',
                'author_details' => [
                    'name' => 'Jean-Marc Sery',
                    'role' => 'Architecte Cloud Solutions',
                    'avatar' => '/assets/images/team-cloud.jpg'
                ],
                'tags' => ['Cloud Native', 'AWS', 'Innovation'],
                'read_time' => '5 min',
                'is_featured' => true,
                'image' => '/assets/images/blog-cloud.jpg'
            ],
            [
                'title' => "Cybersécurité : Les 5 menaces à surveiller en 2026",
                'slug' => 'cybersecurite-menaces-2026',
                'excerpt' => "Anticipez les risques liés à l'IA générative et protégez vos actifs numériques avec nos stratégies.",
                'content' => '<p>La cybersécurité est devenue un enjeu majeur pour toutes les organisations en 2026. Voici les 5 menaces critiques à surveiller.</p>',
                'category' => 'Sécurité',
                'author_details' => [
                    'name' => 'Fatoumata Diabaté',
                    'role' => 'Lead SecOps',
                    'avatar' => '/assets/images/team-cyber.jpg'
                ],
                'tags' => ['Sécurité', 'IA', 'Threat Intel'],
                'read_time' => '8 min',
                'is_featured' => false,
                'image' => '/assets/images/services-security.jpg'
            ],
            [
                'title' => "IA Générative : Transformer la productivité métier",
                'slug' => 'ia-generative-productivite',
                'excerpt' => "Au-delà du buzz, comment intégrer concrètement l'IA dans vos processus opérationnels.",
                'content' => '<p>L\'IA générative transforme radicalement la façon dont nous travaillons. Découvrez comment l\'intégrer efficacement.</p>',
                'category' => 'IA',
                'author_details' => [
                    'name' => "N'GUESSAN JEROME",
                    'role' => 'CEO e-link',
                    'avatar' => '/assets/images/monsieur.png'
                ],
                'tags' => ['IA', 'Productivité', 'Innovation'],
                'read_time' => '6 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-ia.jpg'
            ],
            [
                'title' => "Architecture Microservices : Guide de survie",
                'slug' => 'architecture-microservices-guide',
                'excerpt' => "Pourquoi et comment passer d'un monolithe à une architecture distribuée sans perdre le contrôle.",
                'content' => '<p>Transitionner vers les microservices est un défi complexe mais nécessaire pour la scalabilité moderne.</p>',
                'category' => 'Ingénierie',
                'author_details' => [
                    'name' => 'Jean-Marc Sery',
                    'role' => 'Lead Architect',
                    'avatar' => '/assets/images/team-cloud.jpg'
                ],
                'tags' => ['Microservices', 'Docker', 'Kubernetes'],
                'read_time' => '10 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-data.jpg'
            ],
            [
                'title' => "Le DevOps en 2026 : Vers l'automatisation totale",
                'slug' => 'devops-2026-automatisation',
                'excerpt' => "Les nouveaux outils et paradigmes qui redéfinissent la collaboration entre dévs et ops.",
                'content' => '<p>Le DevOps évolue vers une automatisation poussée par l\'IA et le self-service infrastructure.</p>',
                'category' => 'Cloud',
                'author_details' => [
                    'name' => 'KOUASSI VALDES MOAYE',
                    'role' => 'Tech Lead',
                    'avatar' => '/assets/images/valdes.png'
                ],
                'tags' => ['DevOps', 'CI/CD', 'Automation'],
                'read_time' => '7 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-devops.jpg'
            ],
            [
                'title' => "Data Governance : Le pilier de l'IA",
                'slug' => 'data-governance-pilier-ia',
                'excerpt' => "Pourquoi une stratégie de données solide est indispensable avant tout projet d'IA.",
                'content' => '<p>Sans données de haute qualité, vos modèles d\'IA ne pourront jamais atteindre leur plein potentiel.</p>',
                'category' => 'IA',
                'author_details' => [
                    'name' => "N'GUESSAN JEROME",
                    'role' => 'CEO e-link',
                    'avatar' => '/assets/images/monsieur.png'
                ],
                'tags' => ['Data', 'Governance', 'IA'],
                'read_time' => '9 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-analysis.jpg'
            ],
            [
                'title' => "Blockchain et Supply Chain en Côte d'Ivoire",
                'slug' => 'blockchain-supply-chain-ci',
                'excerpt' => "Cas d'usage concrets de la traçabilité décentralisée pour l'exportation.",
                'content' => '<p>La blockchain apporte une transparence inégalée dans le suivi des flux de marchandises.</p>',
                'category' => 'Innovation',
                'author_details' => [
                    'name' => 'KOUASSI VALDES MOAYE',
                    'role' => 'Innovation Lead',
                    'avatar' => '/assets/images/valdes.png'
                ],
                'tags' => ['Blockchain', 'Supply Chain', 'Logistique'],
                'read_time' => '6 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-blockchain.jpg'
            ],
            [
                'title' => "Le futur du télétravail technique",
                'slug' => 'futur-teletravail-technique',
                'excerpt' => "Comment maintenir une culture d'ingénierie forte dans des équipes distribuées.",
                'content' => '<p>Le travail à distance nécessite de nouveaux rituels et outils pour préserver la cohésion technique.</p>',
                'category' => 'Management',
                'author_details' => [
                    'name' => 'Fatoumata Diabaté',
                    'role' => 'Manager SecOps',
                    'avatar' => '/assets/images/team-cyber.jpg'
                ],
                'tags' => ['Remote', 'Management', 'Culture'],
                'read_time' => '5 min',
                'is_featured' => false,
                'image' => '/assets/images/blog-future.jpg'
            ]
        ];

        foreach ($allPosts as $pData) {
            $pData['is_published'] = true;
            $pData['published_at'] = now();
            \App\Models\BlogPost::create($pData);
        }

        // 7. Job Offers
        \App\Models\JobOffer::create([
            'title' => 'Développeur Fullstack Laravel/React',
            'department' => 'Ingénierie',
            'location' => 'Abidjan / Hybride',
            'description' => 'Rejoignez notre équipe pour concevoir et développer des plateformes Cloud Native innovantes pour nos clients.',
            'requirements' => '- 3 ans d\'expérience avec Laravel et un framework JS (React/Vue)
- Solides connaissances en SQL et conception d\'API REST
- Bonne compréhension des principes CI/CD',
            'is_active' => true
        ]);
    }
}
