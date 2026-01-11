
<?php
// =============================
// Chargement des données JSON au début du script
// =============================
$json_path = 'data/data.json'; // Chemin du fichier JSON contenant les données
if (file_exists($json_path)) {
    $json_data = file_get_contents($json_path); // Lecture du contenu du fichier JSON
    $donnees = json_decode($json_data, true); // Décodage du JSON en tableau associatif
} else {
    // Affichage d'une erreur si le fichier n'existe pas
    die("<p style='color:red; text-align:center;'>Erreur : Le fichier $json_path est introuvable.</p>");
}

// =============================
// Détermination de la page à afficher (par défaut : 'accueil')
// =============================
$page_id = $_GET['page'] ?? 'accueil'; // Récupère l'identifiant de la page depuis l'URL ou 'accueil' par défaut
?>

<main>
    <?php if ($page_id === 'accueil'): ?>
        <!-- Section d'accueil principale avec image et texte d'introduction -->
        <section 
            class="hero-ero"
            style="
                background: #fff;
                border-radius:0;
                min-height: 60vh;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: left;
                position: relative;
                gap: 2rem;
                padding: 2rem 0;
            "
        >
            <div class="hero-content" style="flex:1; max-width:520px; margin-left:5vw; background:rgba(255,255,255,0.85); padding:2rem 2.5rem; border-radius:1rem; box-shadow:0 2px 16px 0 rgba(0,0,0,0.04);">
                <h2 class="hero-title" style="margin-bottom:1rem;">Explorez le monde fascinant des Dictyoglomi</h2>
                <p class="hero-desc" style="margin-bottom:2rem;">
                    Plongez dans le monde invisible des micro-organismes. Notre installation à la pointe de la technologie est un terrain de jeu pour l'exploration, la recherche et l'apprentissage dans le domaine de la microbiologie.
                </p>
                
            </div>
            <div class="hero-image" style="flex:1; display:flex; align-items:center; justify-content:center; min-width:280px;">
                <img src="img/image.png" alt="Bactérie principale" style="max-width:90%; max-height:340px; width:auto; height:auto; border-radius:1rem; box-shadow:0 2px 16px 0 rgba(0,0,0,0.08);" />
            </div>
        </section>

        <?php
        // Préparation des données pour les cartes à afficher sur la page d'accueil
        $cards = [];
        if (isset($donnees['pages'])) {
            foreach ($donnees['pages'] as $id => $contenu) {
                // On n'affiche la carte que si la première section contient une image
                if (!empty($contenu['sections'][0]['image'])) {
                    $cards[] = [
                        'id' => $id,
                        'titre' => $contenu['titre'],
                        'intro' => $contenu['intro'],
                        'soustitre' => $contenu['sections'][0]['soustitre'] ?? '',
                        'contenu' => $contenu['sections'][0]['contenu'] ?? '',
                        'image' => $contenu['sections'][0]['image'] ?? 'default.png'
                    ];
                }
            }
        }
        ?>


        <!-- Boucle d'affichage des cartes pour chaque section principale -->
        <?php foreach ($cards as $i => $card): ?>
            <section id="section-<?php echo htmlspecialchars($card['id']); ?>" style="background: <?php echo ($i % 2 === 0) ? '#e3f0fb' : '#fff'; ?>; padding: 3rem 0;">
                <div style="display: flex; align-items: center; justify-content: space-between; max-width: 1100px; margin: 0 auto; gap: 2rem; flex-wrap: wrap; flex-direction: <?php echo ($i % 2 === 0) ? 'row' : 'row-reverse'; ?>;">
                    <div style="flex:1; min-width:220px;">
                        <h2 style="margin-bottom:1rem;">
                            <?php echo htmlspecialchars($card['titre']); ?>
                        </h2>
                        <p style="font-size:1.1rem;">
                            <?php echo htmlspecialchars($card['intro']); ?>
                        </p>
                    </div>
                    <!-- Carte cliquable menant à la page détaillée -->
                    <a href="index.php?page=<?php echo $card['id']; ?>" class="card-ero card-blue" style="flex:1; min-width:260px; max-width:340px; margin-left:auto; background:#fff; border-radius:1rem; box-shadow:0 2px 16px 0 rgba(0,0,0,0.06); text-align:center; display:block; padding:2rem;">
                        <div class="image-box-ero" style="margin-bottom:1rem; margin-left:auto; margin-right:auto; background:transparent; width:200px; height:200px;">
                            <img src="<?php echo (strpos($card['image'], 'img/') === 0) ? $card['image'] : 'img/' . $card['image']; ?>" alt="" style="width:100%; height:100%; object-fit:cover; border-radius:16px; background:transparent;" />
                        </div>
                        <h3><?php echo htmlspecialchars($card['soustitre']); ?></h3>
                        <p><?php echo htmlspecialchars($card['contenu']); ?></p>
                        <p style="font-size:0.98em; color:#3d246c; margin-top:1em;"><em>Cliquez pour explorer cette section</em> →</p>
                    </a>
                </div>
            </section>
        <?php endforeach; ?>

    <?php else: ?>
        <?php if (isset($donnees['pages'][$page_id])): 
            $page = $donnees['pages'][$page_id]; ?>
            
            <!-- Vue détaillée d'une page spécifique -->
            <div class="details-view">
                <a href="index.php" class="back-link">← Retour à l'accueil</a>

                <h1><?php echo $page['titre']; ?></h1>
                <p class="intro-text"><i><?php echo $page['intro']; ?></i></p>

                <?php 
                // Boucle sur chaque section de la page pour affichage
                foreach ($page['sections'] as $index => $section): 
                    $side = ($index % 2 == 0) ? 'image-right' : 'image-left';
                ?>
                    <div class="section-content">
                        <?php if(!empty($section['image'])): ?>
                            <!-- Affichage de l'image de la section si elle existe -->
                            <img src="img/<?php echo $section['image']; ?>" class="section-image <?php echo $side; ?>" alt="" style="max-width:180px; max-height:180px; width:auto; height:auto; object-fit:contain; margin-bottom:0.5em; background:#fff; border:1px solid #e0d7fa; padding:0.5em; border-radius:10px;" />
                        <?php endif; ?>
                        <div style="flex:1; min-width:180px;">
                            <h2><?php echo $section['soustitre']; ?></h2>
                            <p><?php echo $section['contenu']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (!empty($page['final'])): ?>
                <!-- Texte final de la page si présent -->
                <div class="final-text">
                    <p><?php echo $page['final']; ?></p>
                </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- Message d'erreur si la page demandée n'existe pas -->
            <div class="error-view">
                <h2>Oups ! La page '<?php echo htmlspecialchars($page_id); ?>' n'existe pas.</h2>
                <a href="index.php">Revenir à l'accueil</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>