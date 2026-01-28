@include('navbar')
<link rel="stylesheet" href="{{ asset('css/mainservice.css') }}">

<main class="formation-page">

  <!-- Page Header -->
  <header class="formation-header">
    <div class='title-formation'  >
         <h1>QSSE Consulting & Support</h1>
    <h3>Services de formation et de conseil professionnels conçus pour améliorer la sécurité au travail et la conformité.  </div>
  
 </h3>
    
  </header>

  <!-- Training Cards Section -->
  <section class="training-cards">
 
    <div class="card">
        <img src="{{ asset('image/urgance.webp') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation Securite IncendiePlanification de la reponse aux urgences</h3>
       <a href="/services/Conseil/Planification-de-la-reponse-aux-urgences">Formation Securite IncendiePlanification de la reponse aux urgences</a>
    </div>

    <div class="card">
        <img src="{{ asset('image/risck.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Evaluation et gestion des risques</h3>
       <a href="/services/Conseil/Evaluation-et-gestion-des-risques">Evaluation et gestion des risques</a>
    </div>
    <div class="card">
        <img src="{{ asset('image/env.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Services daudit d conformite</h3>
       <a href="/services/Conseil/Services-daudit-de-conformite"> Services daudit d conformite</a>
    </div>
    
    <div class="card">
        <img src="{{ asset('image/dev.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Developpement de la culture de securite</h3>
       <a href="/services/Conseil/Developpement-de-la-culture-de-securite"> Developpement de la culture de securite</a>
    </div>
    
    
 
  </section>

 
   
  

</main>

 @include('footer')
