<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dictyoglomi</title>
    <link rel="stylesheet" href="../css/mesStyles.css" />
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #fff;
        }
        header {
            margin: 0;
            padding: 0;
        }
        /* Optionally, ensure the first section has no margin-top */
        main > section:first-child {
            margin-top: 0 !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container flex-header" style="margin:0; justify-content:space-between; align-items:center;">
            <div class="header-title">
                <h1 class="baby-blue-centered">Dictyoglomi</h1>
            </div>
            <nav class="header-nav-desktop">
                <?php
                // Dynamically generate nav links for each card section (desktop only)
                $json_path = __DIR__ . '/../data/data.json';
                if (file_exists($json_path)) {
                    $json_data = file_get_contents($json_path);
                    $donnees = json_decode($json_data, true);
                    if (isset($donnees['pages'])) {
                        foreach ($donnees['pages'] as $id => $contenu) {
                            if (!empty($contenu['sections'][0]['image'])) {
                                echo '<a href="#section-' . htmlspecialchars($id) . '" class="header-nav-link">' . htmlspecialchars($contenu['titre']) . '</a>';
                            }
                        }
                    }
                }
                ?>
            </nav>
        </div>
    </header>