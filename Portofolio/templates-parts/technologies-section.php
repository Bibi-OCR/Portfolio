<?php
/**
 * Section Technologies avec Swiper
 */

$technologies = [
    [
        'name' => 'HTML5',
        'logo' => 'logo_html.png',
        'description' => 'Le langage de balisage standard pour créer des pages web. HTML5 offre une structure sémantique moderne avec de nouvelles balises comme &lt;header&gt;, &lt;nav&gt;, &lt;article&gt; et &lt;section&gt;.',
        'skills' => [
            'Structure et contenu des pages web',
            'Sémantique moderne avec HTML5',
            'Accessibilité et référencement optimisés',
            'Compatible avec tous les navigateurs'
        ]
    ],
    [
        'name' => 'CSS3',
        'logo' => 'logo_css.webp',
        'description' => 'Feuilles de style en cascade pour la mise en forme et le design des pages web. CSS3 apporte des animations, transitions, grilles et flexbox pour des designs modernes et responsives.',
        'skills' => [
            'Design responsive et adaptatif',
            'Animations et transitions fluides',
            'Layouts modernes (Grid, Flexbox)',
            'Préprocesseurs (Sass)'
        ]
    ],
    [
        'name' => 'JavaScript',
        'logo' => 'logo_js.webp',
        'description' => 'Langage de programmation dynamique pour créer des interfaces interactives et des applications web modernes. Maîtrise d\'ES6+, DOM manipulation, et frameworks populaires.',
        'skills' => [
            'Interactivité et dynamisme des pages',
            'Manipulation du DOM en temps réel',
            'Requêtes AJAX et fetch API',
            'Frameworks modernes '
        ]
    ],
    [
        'name' => 'PHP',
        'logo' => 'logo_php.png',
        'description' => 'Langage de programmation côté serveur puissant pour développer des applications web dynamiques. Expertise en PHP orienté objet, frameworks, et intégration base de données.',
        'skills' => [
            'Développement back-end robuste',
            'Gestion des bases de données (MySQL)',
            'APIs REST et services web',
            
        ]
    ],
    [
        'name' => 'WordPress',
        'logo' => 'logo_wordpress.png',
        'description' => 'CMS le plus populaire au monde permettant de créer des sites web professionnels. Développement de thèmes personnalisés, plugins, et maîtrise de l\'écosystème WordPress.',
        'skills' => [
            'Développement de thèmes sur mesure',
            'maitrise des plugins essentiels',
            'maîtrise des modifications du core WordPress',
            'Gutenberg et éditeur de blocs',
            'WooCommerce pour e-commerce'
        ]
    ]
];
?>

<section class="technologies-section">
    <div class="container">
        <h2 class="section-title">Mes Technologies</h2>
        
        <!-- Swiper -->
        <div class="swiper technologies-swiper">
            <div class="swiper-wrapper">
                <?php foreach ($technologies as $index => $tech) : 
                    $tech_id = strtolower(str_replace([' ', '.'], ['', ''], $tech['name']));
                ?>
                <div class="swiper-slide technology-slide" data-tech="<?php echo esc_attr($tech_id); ?>">
                    <div class="tech-logo" data-tech-id="<?php echo esc_attr($tech_id); ?>">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/<?php echo esc_attr($tech['logo']); ?>" 
                             alt="<?php echo esc_attr($tech['name']); ?>" 
                             class="logo-img">
                        <div class="logo-overlay">
                            <span>Cliquer pour en savoir plus</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Navigation -->
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <!-- Zone d'affichage du contenu -->
        <div class="tech-details" id="tech-details">
            <div class="tech-placeholder active">
                <h3>Découvrez mes compétences</h3>
                <p>Cliquez sur un logo pour découvrir en détail mes compétences dans cette technologie.</p>
            </div>
            
            <?php foreach ($technologies as $tech) : 
                $tech_id = strtolower(str_replace([' ', '.'], ['', ''], $tech['name']));
            ?>
            <div class="tech-content" id="content-<?php echo esc_attr($tech_id); ?>" style="display: none;">
                <h3><?php echo esc_html($tech['name']); ?></h3>
                <p><?php echo $tech['description']; ?></p>
                <div class="skills-list">
                    <h4>Compétences clés :</h4>
                    <ul>
                        <?php foreach ($tech['skills'] as $skill) : ?>
                            <li><?php echo esc_html($skill); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

