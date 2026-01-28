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
L'espace de respiration
 </h1>
<section>
    <div class="container">
        <div class="grid">
        <img src="{{ asset('image/vr10.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">

            <div>
                <p>
             Favorisez le bien-être de vos employés grâce à des exercices de respiration virtuels.

La formation à la pleine conscience en entreprise connaît une popularité croissante, les organisations cherchant à fidéliser leurs employés et à instaurer une culture de la pleine conscience. La réalité virtuelle (RV) est un outil incroyablement efficace pour offrir des expériences immersives et sécurisées, permettant aux employés d'apprendre des exercices de respiration virtuels. Ils peuvent ainsi pratiquer régulièrement ces exercices en ligne pour réduire leur stress et améliorer leur concentration.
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
Oculus Quest 2, 3, Pro, Pico Neo 3, 4, HTC Focus 3, Vision, Vive Pro, Lenovo VRX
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
                  Il a été démontré que les programmes de pleine conscience, notamment les exercices de respiration en réalité virtuelle, ont de nombreux effets positifs sur les individus et la culture d'entreprise. Voici quelques résultats obtenus grâce à l'utilisation régulière de la réalité virtuelle pour la formation à la pleine conscience en entreprise.

L’ouverture d’esprit – Les pratiques de pleine conscience, comme les exercices de respiration, sont associées à une diminution de la densité de matière grise dans l’amygdale, la région du cerveau qui déclenche la réponse au stress. Cela réduit la tendance à interpréter un environnement incertain comme une menace et donc à réagir de manière défensive. Ainsi, la pleine conscience améliore l’agilité mentale.
Boostez votre productivité ! D’après une étude scientifique publiée dans le Journal of Organizational Behavior, une promenade au parc constitue la micro-pause la plus efficace, bien plus revigorante qu’un café ou une discussion à la machine à café. Une étude parue dans Cognition a également démontré que les micro-pauses stimulent la productivité en préparant l’esprit à passer d’une tâche à l’autre. Pratiquer des exercices de respiration est un moyen simple d’intégrer une micro-pause efficace à sa journée de travail.
Améliorer la mémorisation – Des études ont démontré que plus nous sommes détendus, mieux nous écoutons et retenons les informations. Les exercices de respiration constituent un moyen rapide pour les employés stressés de se détendre et ainsi mieux se concentrer sur leurs tâches.
L'expérience VR

Breathing Space est une collection d'exercices de respiration en ligne, accessibles via un casque de réalité virtuelle. L'expérience VR propose des exercices adaptés à tous les niveaux. Ces modules guident l'utilisateur à travers une série d'exercices de respiration spécifiques pour se détendre, se concentrer et se ressourcer. Des guides virtuels l'accompagnent tout au long des exercices, pratiquent avec lui et lui laissent ensuite le temps de s'exercer davantage. </li>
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