@include('navbar')

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Training Content</title>
<link rel="stylesheet" href="{{ asset('css/vr.css') }}">

 
</head>

<body>

<!-- ================= PAGE CONTENT ================= -->
 <h1 class='title'>
 Formation à la réponse aux situations de tireur actif pour les civils - Université
 </h1>
<section>
    <div class="container">
        <div class="grid">
        <img src="{{ asset('image/vr5.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">

            <div>
                <p>
              Réagir face à un tireur actif dans un contexte universitaire

Ce module est conforme à la réglementation fédérale américaine sur la manière de gérer une situation de tireur actif dans une école en utilisant la méthode « Courir-Se cacher-Combattre ».

Remarque : Cette formation est réservée aux civils.
<br>
<a class="btn" href="#">Get Started</a>
            </div>
        </div>
    </div>
</section>



<!-- ================= DETAILS ================= -->
<section class="details-section">
    <div class="details-grid">

        <div class="detail-box">
            <h4>Promoteur:</h4>
            <ul>
                <li>PIXO VR</li>
            </ul>

            <h4>Categories</h4>
            <ul>
                <li>
                    Construction , Énergie et Services publics , Industrie manufacturière , PIXO VR , Main-d'œuvre qualifiée , Sécurité au travail
                </li>
            </ul>
        </div>

        <div class="detail-box">
            <h4>Utilisateurs </h4>
            <ul>
                <li>Utilisateurs </li>
            </ul>

            <ul>
             <li>
                Disponibilité des casques audio :
             </li>
             <li>
                Oculus Quest 1, 2, Pro, 3/3s Pico Neo 3, 4
             </li>
               
            </ul>
        </div>

    </div>
</section>


<section>
    <div class="container">
        <div class="grid">
            <div>
                <ul>
                  <li>
                   Ce que vous apprendrez
Apprenez à identifier, grâce à des exercices interactifs :

bruits d'armes à feu
Mesures d'évacuation rapide
Techniques d'évacuation appropriées
Mesures de couverture vs dissimulation
Distractions et désarmements des tireurs
L'expérience VR

Comment réagir face à une fusillade ? Ce module vous apprendra à reconnaître les bruits d’armes à feu les plus courants, à vous cacher ou à fuir, et à utiliser les objets environnants pour vous défendre en dernier recours. Cette formation se déroule dans un environnement universitaire.  </li>
                </ul>
            </div>

          <div class="video">
    <iframe 
        src="https://www.youtube.com/embed/46a8A7Q38rk"
        title="YouTube video"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
    </iframe>
</div>

        </div>
    </div>
</section>


</body>
</html>
@include('footer')