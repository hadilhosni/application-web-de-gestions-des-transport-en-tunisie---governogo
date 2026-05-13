<!DOCTYPE html>
<html style="font-size: 16px;" lang="fr">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="keywords" content="​Ticket Pricing, offre 1, offre 2, ​ offre 3">
    <meta name="description" content="">
    <title>Page 2</title>
    <link rel="stylesheet" href="nicepage.css" media="screen">
    <link rel="stylesheet" href="Page-2.css" media="screen">
    <script class="u-script" type="text/javascript" src="jquery.js" defer=""></script>
    <script class="u-script" type="text/javascript" src="nicepage.js" defer=""></script>
    <meta name="generator" content="Nicepage 6.8.9, nicepage.com">
    <link id="u-theme-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i|Open+Sans:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i">
    <link id="u-page-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i">
    <script type="application/ld+json">{
		"@context": "http://schema.org",
		"@type": "Organization",
		"name": "",
		"logo": "images/logo.png"
}</script>
    <meta name="theme-color" content="#478ac9">
    <meta property="og:title" content="Page 2">
    <meta property="og:type" content="website">
    <meta data-intl-tel-input-cdn-path="intlTelInput/">
</head>
<body data-path-to-root="./" data-include-products="true" class="u-body u-xl-mode" data-lang="fr">
  <header class="u-clearfix u-custom-color-2 u-header u-header" id="sec-ec80"><div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
        <a href="#" class="u-image u-logo u-image-1" data-image-width="500" data-image-height="500">
          <img src="images/logo.png" class="u-logo-image u-logo-image-1">
        </a>
        <nav class="u-menu u-menu-one-level u-offcanvas u-menu-1">
          <div class="menu-collapse" style="font-size: 1rem; letter-spacing: 0px;">
            <a class="u-button-style u-custom-left-right-menu-spacing u-custom-padding-bottom u-custom-text-hover-color u-custom-top-bottom-menu-spacing u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="#">
              <svg class="u-svg-link" viewBox="0 0 24 24"><use xlink:href="#menu-hamburger"></use></svg>
              <svg class="u-svg-content" version="1.1" id="menu-hamburger" viewBox="0 0 16 16" x="0px" y="0px" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg"><g><rect y="1" width="16" height="2"></rect><rect y="7" width="16" height="2"></rect><rect y="13" width="16" height="2"></rect>
</g></svg>
            </a>
          </div>
          <div class="u-custom-menu u-nav-container">
            <ul class="u-nav u-unstyled u-nav-1"><li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-custom-color-4" href="Accueil.php" style="padding: 10px 20px;">Accueil</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-custom-color-4" href="Accueil.php#carousel_b262" style="padding: 10px 20px;">About us</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-custom-color-4" href="login.php" style="padding: 10px 20px;">profile</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-custom-color-4" href="Accueil.php#carousel_5493" style="padding: 10px 20px;">Contct us</a>
</li></ul>
          </div>
          <div class="u-custom-menu u-nav-container-collapse">
            <div class="u-black u-container-style u-inner-container-layout u-opacity u-opacity-95 u-sidenav">
              <div class="u-inner-container-layout u-sidenav-overflow">
                <div class="u-menu-close"></div>
                <ul class="u-align-center u-nav u-popupmenu-items u-unstyled u-nav-2"><li class="u-nav-item"><a class="u-button-style u-nav-link" href="Accueil.php">Accueil</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link" href="Accueil.php#carousel_b262">About us</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link" href="login.php">profile</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link" href="Accueil.php#carousel_5493">Contct us</a>
</li></ul>
              </div>
            </div>
            <div class="u-black u-menu-overlay u-opacity u-opacity-70"></div>
          </div>
        </nav>
      </div></header>
      <?php
        try {
            $pdo = new PDO(
                'mysql:host=127.0.0.1;dbname=governogo',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        // Code PHP pour traiter les données envoyées par le formulaire et afficher les résultats
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Récupérer les données du formulaire
                $source = $_POST['source'];
                $destination = $_POST['dist'];
                $time= $_POST['time'];
                $date= $_POST['date'];
                $sql = "
                SELECT * FROM offre 
                WHERE numbus IN (SELECT numbus FROM bus 
                WHERE source = '$source' 
                AND distination = '$destination') 
                AND heure >='$time' 
                ORDER BY heure ASC 
                LIMIT 3";

                $result = $pdo->query($sql);

                $rows = $result->fetchAll();
                
            }
            
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
        ?>
    <section class="u-clearfix u-container-align-center u-section-1" id="carousel_4d38">
      <div class="u-clearfix u-sheet u-valign-middle-lg u-valign-middle-md u-valign-middle-sm u-valign-middle-xl u-sheet-1">
        <h2 class="u-align-center u-custom-font u-font-raleway u-text u-text-default u-text-1"> Ticket Pricing</h2>
        <div class="u-list u-list-1">
         
        <div class="u-repeater u-repeater-1">
           
            <?php 
            // Vérifier s'il y a des résultats
            if (count($rows) > 0)  {
              // Afficher les résultats
              foreach ($rows as $row) {
                  // Affichez les détails de chaque proposition de ticket
                  echo "<div class='u-container-align-center u-container-style u-grey-5 u-list-item u-repeater-item u-list-item-1'>
                  <div class='u-container-layout u-similar-container u-valign-top u-container-layout-1'>
                    <div class='u-container-style u-custom-color-2 u-custom-item u-expanded-width u-group u-group-1'>
                      <div class='u-container-layout u-container-layout-2'></div>
                    </div>
                    <h2 class='u-align-center u-custom-font u-font-raleway u-text u-text-default u-text-2'>offre</h2>";


                  $sqla = "SELECT nomgouv FROM station WHERE codepostale = '$source' ";
                  $nom_station_query = $pdo->query($sqla);
                  $nom_station = $nom_station_query->fetchColumn();

                  echo "<p class='u-align-center u-text u-text-default u-text-3'> Source: " . $nom_station ;

                  $sqla = "SELECT nomgouv FROM station WHERE codepostale = '$destination' ";
                  $nom_station_query = $pdo->query($sqla);
                  $nom_station = $nom_station_query->fetchColumn();

                  echo "<br>&nbsp;Destination: " . $nom_station;

                  echo "<br>Date: " . $row["date"] ;
                  echo "<br>Heure:" . $row["heure"] ;
                  echo '<br>Code offre: ' . $row["codeoffre"] . '</p>
                  <input type="submit" value="buy ticket" class="u-align-center u-btn u-button-style u-hover-palette-1-dark-1 u-palette-1-base u-btn-1 validerButton" id="validerButton">
                </div></div>';
                

              }
          } else {
              echo "Aucune proposition de ticket disponible pour les informations fournies.";
          }
  
          // Fermer la connexion à la base de données
            ?>
          <script>
            // Sélectionnez tous les boutons avec la classe "validerButton"
            var buttons = document.querySelectorAll(".validerButton");

            // Ajoutez un écouteur d'événements à chaque bouton
            buttons.forEach(function(button) {
             button.addEventListener("click", function() {
               var confirmation = confirm("Voulez-vous procéder au paiement ?");
               if (confirmation) {
                 window.location.href = "login.php";
                }
             });
            });
          </script>
          </div>
        </div>
      </div>
    </section>
    <section class="u-clearfix u-section-2" id="sec-0599">
      <div class="u-clearfix u-sheet u-sheet-1"></div>
    </section>
    
    
    
    <footer class="u-align-center u-clearfix u-footer u-grey-80 u-footer" id="sec-8f23"><div class="u-clearfix u-sheet u-sheet-1">
        <p class="u-small-text u-text u-text-variant u-text-1">LBH@gmail.com</p>
        <p class="u-text u-text-2">+216 26 082 131</p>
        <p class="u-text u-text-3"> © 2024 par GovernoGo.&nbsp;</p>
      </div></footer>
    <section class="u-backlink u-clearfix u-grey-80">
      <p class="u-text">
        <span>This site was created with the </span>
        <a class="u-link" href="https://nicepage.com/" target="_blank" rel="nofollow">
          <span>Nicepage</span>
        </a>
      </p>
    </section>
  
</body></html>