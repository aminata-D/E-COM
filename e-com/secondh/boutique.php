<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../second1/b.css">
</head>
<body>
        <div class="headercontainer">
            <header class="head">
                <div class="logo">
                    <h2 class="logo_h"><img src="/abf88c2c-b148-4889-a57e-26326384a20d.png" alt="logo" width="50px"> 
                    <span>E-com</span> </h2>
                </div>
                <?php
                session_start();
                require '../../client/auth_client.php';
                if(isset($_SESSION['user_nom'])){
                    echo "Bienvenue " . htmlspecialchars($_SESSION['user_nom']); 
                }
                ?>
                <nav>
                    <ul class="navigation">
                        <li><a href="../index.html">Acceuil</a></li>
                        <li><a href="../../client/voir_panier.php">Panier</a></li>
                        <li><a href="../../client/logout_client.php">deconnexion</a></li>
                    </ul>
                </nav>
            </header>
        </div>

        <article class="main">
        <section class="hero_boutique">
            <div class="txt_hero"></div>
            <div class="img_hero"></div>
        </section>

        <section class="hot">
            <h1>Les plus chauds du moments</h1>
            
            <div class="h_grid grid_wrapper" >
                <div><img src="../barcelona.jpg" alt=""> <h3>Ensemble oversize </h3> <span>15.000fcfa</span></div>
                <div><img src="../sweat.jpg" alt=""> <h3>sweat à capuche noir</h3> <span>10.00fcfa</span></div>
                <div><img src="../chemise.jpg" alt=""> <h3>Chemise blanche dior</h3> <span>25.000fcfa</span></div>
                <div class="ensemble"><img src="../maillots.jpg" alt=""> <h3>Ensemble cargo & sweat</h3> <span>12.000fcfa</span></div>
                <div><img src="../chicago.jpg" alt=""> <h3>sweat à capuche noir</h3> <span>10.00fcfa</span></div>
                <div><img src="../fleure.jpg" alt=""> <h3>sweat à capuche noir</h3> <span>10.00fcfa</span></div>
            </div>
        </section>

        <section class="offre">
            <div class="red">
                <div class="one">
                    <h2>UNE Lorem ipsum dolor sit amet.</h2>
                    lieux-pour-la-celebration-du-mariage--t15 Lorem ipsum dolor sit <br>
                    amet consectetur adipisicing elit. Veniam, suscipit? loem10 Lorem ipsum dolor sit 
                    amet, consectetur adipisicing elit. Ratione, modi!
                </div> 
                <span>
                    <h2 class="logo_h"><img src="/abf88c2c-b148-4889-a57e-26326384a20d.png" alt="logo" width="50px"> 
                    <span>E-com</span> </h2>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Error, accusamus? Laudantium quos, autem enim voluptatem a reprehenderit voluptas
                     consequatur quasi esse doloremque! Unde dolorum nulla est ipsa deserunt quidem commodi?
                     Lorem ipsum dolor sit amet consectetur adipisicing elit.
                </span>
            </div>
            <div class="bleu"></div>
        </section>


        <section class="home_produit">
            <h1>Nouvelles arrivages</h1>
            <div class="grid">
                <div><img src="../pink.jpg" alt=""></div>
                <div><img src="../bleu.jpg" alt=""></div>
                <div><img src="../brasil.jpg" alt=""></div>
                <div><img src="../brazil.jpg" alt=""></div>
                <div><img src="../téléchargement.jpeg" alt=""></div>
                <div><img src="../fleure.jpg" alt=""></div>
                <div><img src="../chicago.jpg" alt=""></div>
                <div><img src="../style.jpeg" alt=""></div>
                <div><img src="../maillots.jpg" alt=""></div>
                <div><img src="../frais.jpg" alt=""></div>
                <div><img src="../court.jpg" alt=""></div>
                <div><img src="../street.jpg" alt=""></div>
                <div><img src="../complet.jpg" alt=""></div>
                <div><img src="../rouge.jpg" alt=""></div>
                <div><img src="../fleure.jpg" alt=""></div>
            </div>
        </section>
        <section class="produits">
            <div class="ensembles">

            </div>
            <div class="streetwear">

            </div>
            <div class="chemises">

            </div>
        </section>
        </article>


        <footer class="foot">
        <div class="links">
            <div class="marque">
                <h2 class="marque_txt"><img src="/abf88c2c-b148-4889-a57e-26326384a20d.png" alt="logo" width="50px"> 
                    <span>E-com</span> 
                </h2>
                <p class="speach">La Marque Qui ne fait pas que vous habillé , <br> Mais Qui vous rend une meilleur version 
                    de vous même. <br> 
                    Chez E-com nous sommes convaincu que la mode est pour tout le monde!<br> C'estt pouquoi nous proposons 
                    une large gamme de vetements
                     <br>adaptés à tout les styles et toutes les occasions.
                </p>
                <div>
                    
                </div>
            </div>
            <div class="lien_utile">
                <h2>liens utiles</h2>
                <ul class="l_ul">
                    <li><a href="">lien utile</a></li>
                    <li><a href="">deux lien</a></li>
                    <li><a href="">lien numero 3</a></li>
                    <li><a href="">lien numero 4a  </li>
                    <li><a href="">lien</a></li>
                </ul>
            </div>
            <div class="contacts">
                <h2>Contactez-nous</h2>
                <ul class="ul_contact">
                    <li><a href="mailto:contact@exemple.com">Envoyez nous un mail</a></li>
                    <li><a href="">Contact-nous via cellulaire</a></li>
                </ul>
            </div>
        </div>
        <div class="copy">
            <h2 class="copy_right">
                @-2025 Us_design all right reserved
            </h2>
        </div>
    </footer>
</body>
</html>