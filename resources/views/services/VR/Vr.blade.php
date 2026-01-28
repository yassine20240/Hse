@include('navbar')
<link rel="stylesheet" href="{{ asset('css/mainservice.css') }}">

<main class="formation-page">

  <!-- Page Header -->
  <header class="formation-header">
    <div class='title-formation'  >
         <h1>Qu'est-ce que la formation en réalité virtuelle ?</h1>
    <h3>La formation en réalité virtuelle est la simulation numérique de scénarios réalistes à des fins pédagogiques. Les apprenants pénètrent dans un environnement d'apprentissage interactif à 360°, où les images et les sons estompent la frontière entre le virtuel et le réel. Équipés d'un casque et de manettes, ils peuvent regarder, parler et se déplacer librement dans un environnement virtuel 3D, interagissant avec des outils et des machines simulés, ainsi qu'avec d'autres apprenants et formateurs.

Surtout, grâce à la réalité virtuelle, les scénarios de travail pour lesquels l'entraînement était autrefois trop difficile, coûteux ou dangereux (comme les protocoles d'urgence et la préparation aux catastrophes, les déversements de matières dangereuses, l'entraînement réaliste en hauteur, etc.) deviennent beaucoup plus pratiques, rentables et sûrs dans une simulation immersive.

Associée à des récits et à un programme d'apprentissage élaboré par des experts en la matière, cette approche permet aux stagiaires d'apprendre de la meilleure façon possible — par l'expérience personnelle — ce qui améliore considérablement la mémorisation, le rendement au travail, la collaboration en équipe, la sécurité au travail et les coûts.
  </header>

  <!-- Training Cards Section -->
  <section class="training-cards">
 
    <div class="card">
        <img src="{{ asset('image/vr1.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Hazard-Recognition</h3>
       <a href="/services/VR/Hazard-Recognition">Hazard-Recognition</a>
 
    </div>
    <div class="card">
    <img src="{{ asset('image/vr2.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Premiers-intervenants</h3>
       <a href="/services/VR/Premiers-intervenants">Premiers-intervenants</a>
         
    </div>
    <div class="card">
    <img src="{{ asset('image/vr3.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Industrie-manufacturiere</h3>
       <a href="/services/VR/Industrie-manufacturiere">Industrie-manufacturiere</a>

      <!-- Formation-au-Risque-electrique -->
    </div>
    <div class="card">
    <img src="{{ asset('image/vr4.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Construction</h3>
       <a href="/services/VR/Construction"> Construction</a>
      <!-- Formation-au-Risque-electrique -->
    </div>


     
 
 
  </section>


   <section class="training-cards">
 
<div class="card">
    <img src="{{ asset('image/vr5.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3> Energie et services publics</h3>
       <a href="/services/VR/Energie-et-services-publics"> Energie et services publics</a>
      <!-- Formation-au-Risque-electrique -->
    </div>



    <div class="card">
        <img src="{{ asset('image/vr6.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation aux situations durgence</h3>
       <a href="/services/VR/Formation-aux-situations-durgence">Formation aux situations durgence</a>
 
    </div>
    <div class="card">
    <img src="{{ asset('image/vr7.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Prevention du harcelement et de lintimidation</h3>
       <a href="/services/VR/Prevention-du-harcelement-et-de-lintimidation">Prevention du harcelement et de lintimidation</a>
         
    </div>
    <div class="card">
    <img src="{{ asset('image/vr8.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Communication et resolution des conflits</h3>
       <a href="/services/VR/Communication-et-resolution-des-conflits">Communication et resolution des conflits</a>

      <!-- Formation-au-Risque-electrique -->
    </div>
 

   
 
 
  </section>





   <section class="training-cards">
 
    <div class="card">
    <img src="{{ asset('image/vr10.png') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3> Méditation et pleine conscience</h3>
       <a href="/services/VR/Meditation-et-pleine-conscience"> Méditation et pleine conscience</a>
      <!-- Formation-au-Risque-electrique -->
    </div>




    <div class="card">
        <img src="{{ asset('image/vr11.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Restaurant</h3>
       <a href="/services/VR/Restaurant">Restaurant</a>
    </div>


   
   

   
 
 
  </section>








</main>
 @include('footer')