@include('navbar')
<link rel="stylesheet" href="{{ asset('css/mainservice.css') }}">

<main class="formation-page">

  <!-- Page Header -->
  <header class="formation-header">
    <div class='title-formation'  >
         <h1>QSSE Training</h1>
    <h3>
Services de formation et de conseil professionnels conçus pour améliorer la sécurité au travail et la conformité.
    </div>
     
  </header>

  <!-- Training Cards Section -->
  <section class="training-cards">
 
    <div class="card">
        <img src="{{ asset('image/fire.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation Securite Incendie</h3>
       <a href="/services/QSE/Formation-Securite-Incendie">Formation Securite Incendie</a>

    </div>
    <div class="card">
    <img src="{{ asset('image/bottle.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation de Secours</h3>
       <a href="/services/QSE/Formation-de-Secours">Formation de Secours</a>
    </div>
    <div class="card">
    <img src="{{ asset('image/electrick.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation au Risque electrique</h3>
       <a href="/services/QSE/Formation-au-Risque-electrique">Formation au Risque electrique</a>

      <!-- Formation-au-Risque-electrique -->
    </div>
    <div class="card">
    <img src="{{ asset('image/chemique.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
      <h3>Formation au Risque Chimique</h3>
       <a href="/services/QSE/Formation-au-Risque-Chimique">Formation au Risque Chimique</a>
      <!-- Formation-au-Risque-electrique -->
    </div>


 
  </section>


  

</main>

 
@include('footer')