<?php
/* Template Name: Projets */
get_header();

/*
 * Tableau des projets WordPress OpenClassrooms
 */
$projets_wordpress = [
    [
        'numero' => 1,
        'titre' => 'Démarrez votre formation de Développeur WordPress',
        'duree' => '23 heures supervisées',
        'resume' => 'Ce projet vise à familiariser l\'étudiant avec le parcours OpenClassrooms et à planifier sa formation.',
        'objectifs' => [
            'Définir le cadre de sa formation'
        ],
        'scenario' => 'Découvrir les projets et planifier sa formation.',
        'technologies' => ['Compréhension générale du Web'],
        'methodes' => ['Engagement dans la formation', 'Réalisation d\'un premier projet guidé'],
        'competences' => [
            'Définir le cadre de votre formation'
        ],
    ],
    [
        'numero' => 2,
        'titre' => 'Premiers pas sur le langage HTML',
        'duree' => '20 heures supervisées',
        'resume' => 'Démarrer sur HTML et CSS en analysant et en complétant une page internet.',
        'objectifs' => [
            'Intégrer des éléments sur une page web en utilisant les fondamentaux de HTML'
        ],
        'scenario' => 'Analyse et complétion d\'une page internet.',
        'technologies' => ['HTML', 'CSS'],
        'methodes' => ['Mise en place d\'un environnement front-end', 'Création de site web avec HTML5 et CSS3'],
        'competences' => [
            'Intégrer des éléments sur une page web en utilisant les fondamentaux de HTML'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/RIDING-CITIES'
    ],
    [
        'numero' => 3,
        'titre' => 'Créez la page d\'accueil d\'une agence de voyage avec HTML & CSS',
        'duree' => '70 heures supervisées',
        'resume' => 'Intégrer la page Web de Booki, une plateforme de réservation de vacances, en utilisant HTML et CSS.',
        'objectifs' => [
            'Intégrer du contenu conformément à une maquette avec HTML et CSS'
        ],
        'scenario' => 'Création de la page d\'accueil d\'une agence de voyage (Booki).',
        'technologies' => ['HTML', 'CSS', 'Figma'],
        'methodes' => ['Intégration d\'une maquette Figma en HTML/CSS', 'Débogage de code'],
        'competences' => [
            'Intégrer du contenu conformément à une maquette avec HTML et CSS'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Booki'
    ],
    [
        'numero' => 4,
        'titre' => 'Créez un site complet avec WordPress sans utiliser de code',
        'duree' => '50 heures supervisées',
        'resume' => 'Créer le site d\'une marque de vêtements grâce à WordPress et Elementor, sans utiliser de code.',
        'objectifs' => [
            'Configurer un site WordPress grâce à un thème',
            'Créer une page web avec un page builder',
            'Installer un environnement de développement WordPress'
        ],
        'scenario' => 'Création d\'un site pour une marque de vêtements.',
        'technologies' => ['WordPress', 'Elementor'],
        'methodes' => ['Utilisation d\'un CMS (WordPress)', 'Utilisation d\'un page builder (Elementor)'],
        'competences' => [
            'Configurer un site WordPress grâce à un thème',
            'Créer une page web avec un page builder',
            'Installer un environnement de développement WordPress'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Simpl-Vintage'
    ],
    [
        'numero' => 5,
        'titre' => 'Premiers pas sur le langage PHP',
        'duree' => '20 heures supervisées',
        'resume' => 'Améliorer la maintenabilité d\'un site de galerie d\'art en automatisant la création des pages et en retirant le code dupliqué avec PHP.',
        'objectifs' => [
            'Développer en PHP en utilisant les fondamentaux du langage'
        ],
        'scenario' => 'Optimisation d\'un site de galerie d\'art.',
        'technologies' => ['PHP', 'MySQL'],
        'methodes' => ['Programmation PHP pour la création de sites dynamiques'],
        'competences' => [
            'Développer en PHP en utilisant les fondamentaux du langage'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/The-Artbox'
    ],
    [
        'numero' => 6,
        'titre' => 'Personnalisez un thème WordPress pour une startup avec HTML, CSS et PHP',
        'duree' => '70 heures supervisées',
        'resume' => 'Développer le site WordPress d\'une jeune marque de boissons énergisantes en utilisant PHP, les hooks et les filtres, et versionner le code avec GitHub.',
        'objectifs' => [
            'Versionner son projet avec Git et GitHub',
            'Personnaliser un template WordPress avec HTML et CSS',
            'Personnaliser un thème enfant sur WordPress avec PHP'
        ],
        'scenario' => 'Développement d\'un site WordPress pour une startup de boissons énergisantes.',
        'technologies' => ['HTML', 'CSS', 'PHP', 'WordPress', 'Git', 'GitHub'],
        'methodes' => ['Gestion de version avec Git/GitHub', 'Développement de thèmes WordPress personnalisés'],
        'competences' => [
            'Versionner son projet avec Git et Github',
            'Personnaliser un template WordPress conformément à une maquette avec HTML et CSS',
            'Personnaliser un thème enfant sur WordPress avec PHP'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Planty'
    ],
    [
        'numero' => 7,
        'titre' => 'Optimisez un site WordPress existant pour une marque de vêtements',
        'duree' => '50 heures supervisées',
        'resume' => 'Réaliser un audit et des recommandations pour améliorer un site WordPress existant (Chic Dressing), en optimisant ses performances et son SEO.',
        'objectifs' => [
            'Optimiser les performances et le référencement d\'un site WordPress'
        ],
        'scenario' => 'Audit et optimisation d\'un site WordPress pour la marque Chic Dressing.',
        'technologies' => ['WordPress', 'Outils d\'analyse SEO', 'Outils de performance'],
        'methodes' => ['Référencement naturel (SEO)', 'Optimisation technique', 'Conception de contenu web accessible (WCAG)'],
        'competences' => [
            'Optimiser les performances et le référencement d\'un site Wordpress'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Chic-Dressing'
    ],
    [
        'numero' => 8,
        'titre' => 'Premiers pas sur le langage JavaScript',
        'duree' => '20 heures supervisées',
        'resume' => 'Réaliser un carrousel pour le site Internet d\'une imprimerie avec JavaScript.',
        'objectifs' => [
            'Programmer en utilisant les fondamentaux de JavaScript'
        ],
        'scenario' => 'Création d\'un carrousel pour un site d\'imprimerie.',
        'technologies' => ['JavaScript'],
        'methodes' => ['Algorithmique', 'Programmation JavaScript pour des sites web dynamiques'],
        'competences' => [
            'Programmer en utilisant les fondamentaux de JavaScript'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Print-it'
    ],
    [
        'numero' => 9,
        'titre' => 'Améliorez le site d\'un studio d\'animation avec JavaScript et des animations CSS',
        'duree' => '60 heures supervisées',
        'resume' => 'Ajouter des éléments animés (vidéo, carrousel, effets de parallaxe, apparition) au site WordPress du studio Koukaki en utilisant JavaScript et des animations CSS.',
        'objectifs' => [
            'Manipuler des éléments du DOM avec JavaScript',
            'Mettre en œuvre des animations CSS'
        ],
        'scenario' => 'Amélioration du site d\'un studio d\'animation (Koukaki).',
        'technologies' => ['JavaScript', 'CSS', 'Sass'],
        'methodes' => ['Création d\'animations CSS modernes', 'Simplification du CSS avec Sass', 'Programmation JavaScript'],
        'competences' => [
            'Manipuler des éléments du DOM avec JavaScript',
            'Mettre en œuvre des animations CSS'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/KOUKAKI'
    ],
    [
        'numero' => 10,
        'titre' => 'Débuggez et testez un site WordPress d\'outillage médical',
        'duree' => '40 heures supervisées',
        'resume' => 'Remettre en état de marche et résoudre les problèmes d\'un site WordPress d\'outillage médical (MedIT) suite à une mise à jour.',
        'objectifs' => [
            'Débugger le code d\'un site WordPress grâce à wp-debug',
            'Tester le fonctionnement et la performance d\'un site WordPress'
        ],
        'scenario' => 'Débogage et test d\'un site WordPress existant (MedIT).',
        'technologies' => ['WordPress', 'wp-debug', 'Outils de débogage', 'Outils de test de performance'],
        'methodes' => ['Méthodologie de débogage efficace', 'Utilisation d\'outils de débogage', 'Création de thèmes WordPress (Gutenberg)'],
        'competences' => [
            'Débugger le code d\'un site WordPress grâce à wp-debug',
            'Tester le fonctionnement et la performance d\'un site WordPress'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Med-it'
    ],
    [
        'numero' => 11,
        'titre' => 'Créez un site WordPress complexe pour une photographe freelance',
        'duree' => '90 heures supervisées',
        'resume' => 'Créer un site personnalisé et léger pour une photographe freelance à partir de maquettes, en utilisant les custom post types et les champs ACF avec PHP.',
        'objectifs' => [
            'Mettre en place des structures de données et des champs configurables',
            'Rendre des templates de contenu dynamiques en utilisant les données du back-office'
        ],
        'scenario' => 'Création d\'un site pour une photographe freelance.',
        'technologies' => ['WordPress', 'Custom Post Types', 'ACF', 'PHP'],
        'methodes' => ['Création de thèmes WordPress de zéro', 'Personnalisation de types de contenu', 'Dynamisation avec Ajax et WP Query', 'Principes du Green IT'],
        'competences' => [
            'Mettre en place des structures de données et des champs configurables',
            'Rendre des templates de contenu dynamiques en utilisant les données du back-office'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Nathalie-Mota'
    ],
    [
        'numero' => 12,
        'titre' => 'Planifiez le développement d\'un site de vente de vélos électriques',
        'duree' => '60 heures supervisées',
        'resume' => 'Définir les spécifications techniques et planifier le développement d\'un nouveau site e-commerce de vente de vélos électriques pour une start-up.',
        'objectifs' => [
            'Rédiger les spécifications techniques d\'un projet WordPress',
            'Mettre en place une méthode de veille technologique',
            'Suivre le déroulement du projet avec un outil de gestion de projet',
            'Découper des fonctionnalités en tâches',
            'Présenter la solution technique au client'
        ],
        'scenario' => 'Planification du développement d\'un site e-commerce de vélos électriques.',
        'technologies' => ['Outils de gestion de projet', 'Outils de veille technologique'],
        'methodes' => ['Gestion de projet agile (Kanban,GANTT)', 'Méthodologies en cascade', 'Veille informationnelle', 'Développement agile ()'],
        'competences' => [
            'Rédiger les spécifications techniques d\'un projet Wordpress',
            'Mettre en place une méthode de veille technologique',
            'Suivre le déroulement du projet grâce à un outil de gestion de projet',
            'Découper une fonctionnalité en tâches pour préparer le développement',
            'Présenter la solution technique au client'
        ],
        'github_url' => 'https://github.com/Bibi-OCR/Emoving'
    ],
    [
        'numero' => 13,
        'titre' => 'Créez et publiez votre portfolio de développeur',
        'duree' => '30 heures supervisées',
        'resume' => 'Déployer un portfolio en ligne avec WordPress pour présenter ses projets et donner de la visibilité.',
        'objectifs' => [
            'Déployer un site WordPress sur un hébergeur pour le rendre accessible en ligne'
        ],
        'scenario' => 'Création et publication d\'un portfolio de développeur.',
        'technologies' => ['WordPress', 'Hébergement web', 'Nom de domaine', 'Client FTP'],
        'methodes' => ['Mise en ligne de site web', 'Recherche d\'emploi'],
        'competences' => [
            'Déployer un site WordPress sur un hébergeur pour le rendre accessible en ligne'
        ],
    ]
];

/*
 * Fonction pour afficher un projet
 */
function afficher_projet($projet) {
    ?>
    <div class="projet-card">
        <div class="projet-header">
            <h3 class="projet-titre">
                <?php if (!empty($projet['numero'])): ?>
                    <span class="projet-numero">Projet <?php echo htmlspecialchars($projet['numero']); ?></span>
                <?php endif; ?>
                <?php echo htmlspecialchars($projet['titre']); ?>
            </h3>
            <?php if (!empty($projet['duree'])): ?>
                <div class="projet-duree"><?php echo htmlspecialchars($projet['duree']); ?></div>
            <?php endif; ?>
        </div>

        <div class="projet-content">
            <?php if (!empty($projet['resume'])): ?>
                <div class="projet-section">
                    <h4>Résumé</h4>
                    <p><?php echo htmlspecialchars($projet['resume']); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['scenario'])): ?>
                <div class="projet-section">
                    <h4>Scénario</h4>
                    <p><?php echo htmlspecialchars($projet['scenario']); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['objectifs'])): ?>
                <div class="projet-section">
                    <h4>Objectifs</h4>
                    <ul class="projet-liste">
                        <?php 
                        $objectifs = is_array($projet['objectifs']) ? $projet['objectifs'] : explode("\n", $projet['objectifs']);
                        foreach ($objectifs as $objectif): ?>
                            <li><?php echo htmlspecialchars($objectif); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['competences'])): ?>
                <div class="projet-section">
                    <h4>Compétences acquises</h4>
                    <ul class="projet-liste">
                        <?php 
                        $competences = is_array($projet['competences']) ? $projet['competences'] : explode("\n", $projet['competences']);
                        foreach ($competences as $competence): ?>
                            <li><?php echo htmlspecialchars($competence); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['technologies'])): ?>
                <div class="projet-section">
                    <h4>Technologies utilisées</h4>
                    <div class="technologies-tags">
                        <?php 
                        $technologies = is_array($projet['technologies']) ? $projet['technologies'] : explode("\n", $projet['technologies']);
                        foreach ($technologies as $tech): ?>
                            <span class="tech-tag"><?php echo htmlspecialchars($tech); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['methodes'])): ?>
                <div class="projet-section">
                    <h4>Méthodes utilisées</h4>
                    <ul class="projet-liste">
                        <?php 
                        $methodes = is_array($projet['methodes']) ? $projet['methodes'] : explode("\n", $projet['methodes']);
                        foreach ($methodes as $methode): ?>
                            <li><?php echo htmlspecialchars($methode); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($projet['github_url'])): ?>
                <div class="projet-section github-link-section">
                    <a href="<?php echo esc_url($projet['github_url']); ?>" target="_blank" rel="noopener noreferrer" class="github-button">
                        Voir sur GitHub
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/*
 * Fonction pour afficher tous les projets
 */
function afficher_tous_les_projets() {
    global $projets_wordpress;

    echo '<div class="projets-wordpress-container">';
    echo '<div class="projets-header">
            <h2>Formation Développeur WordPress - OpenClassrooms</h2>
            <p class="formation-description">
                Cette formation de 9 mois (603 heures supervisées) m\'a permis d\'acquérir les compétences 
                nécessaires pour devenir développeur WordPress. Découvrez les 13 projets professionnalisants 
                que j\'ai effectués pendant ce parcours diplômant de niveau 5 (bac +2).
            </p>
          </div>';

    echo '<div class="projets-grid">';
    
    // Projets OpenClassrooms
    foreach ($projets_wordpress as $projet) {
        afficher_projet($projet);
    }

    // Projets WordPress personnalisés (si vous en ajoutez via l'admin)
    $args = array(
        'post_type' => 'projets',
        'posts_per_page' => -1,
        'order' => 'ASC'
    );
    $loop = new WP_Query($args);

    if ($loop->have_posts()) :
        while ($loop->have_posts()) : $loop->the_post();
            $projet_wp = array(
                'titre'       => get_the_title(),
                'duree'       => get_post_meta(get_the_ID(), 'duree', true),
                'resume'      => get_the_excerpt(),
                'scenario'    => get_post_meta(get_the_ID(), 'scenario', true),
                'objectifs'   => get_post_meta(get_the_ID(), 'objectifs', true) ?: [],
                'competences' => get_post_meta(get_the_ID(), 'competences', true) ?: [],
                'technologies'=> get_post_meta(get_the_ID(), 'technologies', true) ?: [],
                'methodes'    => get_post_meta(get_the_ID(), 'methodes', true) ?: [],
                'github_url'  => get_post_meta(get_the_ID(), 'github_url', true),
            );
            afficher_projet($projet_wp);
        endwhile;
        wp_reset_postdata();
    endif;

    echo '</div>'; // .projets-grid
    echo '</div>'; // .projets-wordpress-container
}
?>

<section class="projets">
    <div class="container">
        <?php afficher_tous_les_projets(); ?>
    </div>
</section>

<!-- Footer de formation - UN SEUL à la bonne place -->
<div class="formation-footer">
    <p><strong>Diplôme obtenu :</strong> Développeur Informatique (niveau 5 - bac +2)</p>
    <p><strong>Durée totale :</strong> 603 heures supervisées sur 9 mois à temps plein</p>
    <p><strong>Modalités :</strong> Formation 100% en ligne avec accompagnement personnalisé</p>
</div>

<?php get_footer(); ?>
