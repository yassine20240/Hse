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
    Reconnaissance des dangers
 </h1>
<section>
    <div class="container">
        <div class="grid">
        <img src="{{ asset('image/vr1.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">

            <div>
                <p>
                Préparer les employés d'entrepôt à reconnaître en toute sécurité les risques pour la santé et la sécurité.
                Instaurer une culture de la sécurité exige que chaque employé soit capable d'identifier les situations dangereuses, qu'il s'agisse de produits chimiques ou d'équipements défectueux, susceptibles d'entraîner des risques pour la sécurité ou des sanctions de l'OSHA. La formation PIXO VR « Reconnaissance des dangers » encourage les employés à utiliser et appliquer leurs connaissances des normes générales de l'OSHA pour repérer les risques pour la santé et la sécurité et y remédier le cas échéant. Cette formation leur permet de maîtriser les risques professionnels et de se conformer aux exigences de sécurité. </p>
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
                    Ce que vous apprendrez
Cette formation à la reconnaissance des dangers permettra de tester les connaissances suivantes en matière de dangers :

Protection – Porter correctement l’équipement de protection individuelle (EPI) approprié à l’environnement de travail
Identification – Reconnaissance des dangers, y compris l’identification et la classification appropriées des dangers potentiels
Correction – Recommandation de mesures correctives pour les dangers identifiés
Les travailleurs pourront consulter leur score de formation en matière de sécurité et se référer à la documentation de l'OSHA concernant les dangers qu'ils ont mal classés ou qu'ils n'ont pas su contrôler ou corriger de manière appropriée.

L'expérience VR

Dans ce scénario de formation en réalité virtuelle, les participants auront accès à deux environnements d'entrepôt dangereux différents : un entrepôt de stockage traditionnel et un entrepôt de produits chimiques. Une fois l'environnement choisi, l'utilisateur est conduit dans une salle de préparation équipée d'EPI (équipements de protection individuelle). Le stagiaire doit inspecter et mettre correctement les EPI. Il peut ensuite entrer dans l'entrepôt et commencer l'identification des dangers. Les utilisateurs sont confrontés à des dangers uniques, générés aléatoirement parmi des millions de configurations possibles. Chaque élément sélectionné doit être identifié conformément à la formation. Les fiches de données de sécurité (FDS) sont mises à la disposition des employés. Une fois l'évaluation terminée, l'employé quitte l'entrepôt. Il peut ensuite y retourner ; les éléments y sont colorés en rouge, jaune ou vert pour indiquer les dangers correctement identifiés. Il peut également consulter les informations pour corriger ses erreurs. Selon les exigences de l'employeur en matière d'évaluation des risques, il est possible de refaire la simulation en réalité virtuelle autant de fois que nécessaire.
                  </li>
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