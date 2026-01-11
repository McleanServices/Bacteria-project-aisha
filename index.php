<?php

require 'inc/constantes.inc.php';
require 'inc/debutHtml.inc.php';
require 'inc/debutBody.inc.php';

// include d'un fichier qui existe
include 'inc/corps.inc.php';

//include d'un fichier qui n'existe pas
// suivant la configuration du serveur, l'ouverture sera 
// soit en warning (on passe) soit en erreur (on sort avec un code erreur)
//include 'fichierIntrouvable.inc.php';

require 'inc/finBody.inc.php';
require 'inc/finHtml.inc.php';
?>