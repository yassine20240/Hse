<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('site.hero_title') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

@include('navbar')

<!-- Hero Section -->
<section class="hero_section">
    <img src="{{ asset('image/hero_img.jpg') }}" alt="{{ __('site.hero_title') }}" class="hero_img">
    <div class="hero_content">
        <h1>{{ __('site.hero_title') }}</h1>
        <p>{{ __('site.hero_text') }}</p>
        <button class='first_button' > <a href="{{ url('/subcategory/17') }}"> {{ __('site.hero_btn_1') }}</a></button>
        <button class='second_button'> <a  href="{{ url('/services/QSE/Formation-QSSE') }}"> {{ __('site.hero_btn_2') }}</a></button>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div id='about' class="about-title">
        <h2>{{ __('site.about_title') }}</h2>
        <!-- <h1>{{ __('site.about_title') }}</h1> -->
    </div>
    <div class="container">
        <div class="left">
            <h1>{{ __('site.about_founded', ['year' => 2017]) }}</h1>
            <p class="subtitle">{{ __('site.about_subtitle') }}</p>
            <a href="#" class="btn">
                <span class="icon">⬇</span> {{ __('site.about_brochure') }}
            </a>
        </div>
        <div class="right-card">
            <p>{{ __('site.about_text_1') }}</p>
            <p>{{ __('site.about_text_2') }}</p>
            <ul>
                @foreach(__('site.about_points') as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
            <p>{{ __('site.about_text_3') }}</p>
        </div>
    </div>
</section>



<!-- Featured Products -->
     <div class="about-title">
        <h2>{{ __('site.featured_title') }}</h2>
        <!-- <h1>{{ __('site.about_title') }}</h1> -->
    </div>
<section class="featured-section">
    <!-- <div class="big-title1">{{ __('site.featured_title') }}</div> -->
    <!-- <h2 class="featured-title">{{ __('site.featured_title') }}</h2> -->
    <div class="slider-container">
        <div class="slider">
            <!-- Card 1 -->
            <div class="slide">
                <div class="card-information">
                    <img src="{{ asset('image/gas.webp') }}" alt="{{ __('site.featured_card_1_title') }}">
                    <div class="card-info">
                        <h3>{{ __('site.featured_card_1_title') }}</h3>
                        <p>{{ __('site.featured_card_1_text') }}</p>
                        <a href="{{ url('/subcategory/66') }}">{{ __('site.featured_card_btn') }} →</a>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="slide">
                <div class="card-information">
                    <img src="{{ asset('image/workwear.webp') }}" alt="{{ __('site.featured_card_1_title') }}">

                    <div class="card-info">
                        <h3>{{ __('site.featured_card_2_title') }}</h3>
                        <p>{{ __('site.featured_card_2_text') }}</p>
                        <a href="{{ url('/subcategory/17') }}">{{ __('site.featured_card_btn') }} →</a>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="slide">
                <div class="card-information">
                    <img src="{{ asset('image/shows.webp') }}" alt="{{ __('site.featured_card_1_title') }}">

                    <div class="card-info">
                        <h3>{{ __('site.featured_card_3_title') }}</h3>
                        <p>{{ __('site.featured_card_3_text') }}</p>
                        <a href="{{ url('/subcategory/31') }}">{{ __('site.featured_card_btn') }} →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Services Section -->    
 <div class="about-title title-services">
    <br>
    <br>
        <h2>{{ __('site.services_title') }}</h2>
        <!-- <h1>{{ __('site.about_title') }}</h1> -->
    </div>
<div class="section">
    <!-- <h1 class="bg-title">{{ __('site.services_title') }}</h1> -->
    <div class="cards">
        <div class="card">
           <div class="card-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <!-- <i class="fa-solid fa-box" id='icon'></i> -->
            <h3>{{ __('site.services_card_1_title') }}</h3>
            <p>{{ __('site.services_card_1_text') }}</p>
                        <a href="{{ url('/services/QSE/Formation-QSSE') }}">{{ __('site.featured_card_btn') }} →</a>
        </div>
        <div class="card">
           <div class="card-icon"><i class="fas fa-user"></i></div>
            <!-- <i class="fa-solid fa-person" id='icon'></i> -->
            <h3>{{ __('site.services_card_2_title') }}</h3>
            <p>{{ __('site.services_card_2_text') }}</p>
                        <a href="{{ url('/services/Conseil/Conseil-et-support-QSSE') }}">{{ __('site.featured_card_btn') }} →</a>

        </div>
        <div class="card">
            <div class="card-icon"><i class="fas fa-screwdriver-wrench"></i></div>
            <!-- <i class="fa-solid fa-triangle-exclamation"></i> -->
            <h3>{{ __('site.services_card_3_title') }}</h3>
            <p>{{ __('site.services_card_3_text') }}</p>
                        <a href="{{ url('/services/Travaux/Travaux-dacces-difficile') }}">{{ __('site.featured_card_btn') }} →</a>

        </div>
    </div>
</div>
<hr>
<!-- =================== -->
<!-- =================== -->
<!-- =================== -->
<!-- =================== -->
<!-- =================== -->
<!-- =================== -->
 <div id='contact' class="about-title title-services">
    <br>
    <br>
        <h2>Contact us</h2>
        <!-- <h1>{{ __('site.about_title') }}</h1> -->
    </div>
<section class="ct-contact">
  <div class="ct-container">

    <!-- LEFT INFO -->
    <div class="ct-info">

   <div class="ct-info-item">
    <div class="ct-icon"><i class="fas fa-map-marker-alt"></i></div>
    <div>
        <h4>Address</h4>
        <p> 13 Rue El Kasser, 5th Floor, Apt 10, Maarif, Casablanca </p>
    </div>
</div>

<div class="ct-info-item">
    <div class="ct-icon"><i class="fas fa-phone-alt"></i></div>
    <div>
        <h4>Call Us</h4>
        <p>+212.718080402</p>
    </div>
</div>

<div class="ct-info-item">
    <div class="ct-icon"><i class="fas fa-envelope"></i></div>
    <div>
        <h4>Email Us</h4>
        <p> expertshse@gmail.com</p>
    </div>
</div>


      <div class="ct-map">
        <iframe
  src="https://maps.google.com/maps?q=Casablanca%20Morocco&t=&z=13&ie=UTF8&iwloc=&output=embed"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

      </div>
    </div>

    <!-- RIGHT FORM -->
    <div class="ct-form">
    <form onsubmit="sendWhatsAppMessage(); return false;"  id="contactForm" >
  <div class="ct-row">
    <div class="ct-field">
      <label>Your Name</label>
      <input type="text" id="name" required>
    </div>
    <div class="ct-field">
      <label>Your Email</label>
      <input type="email" id="email" required>
    </div>
  </div>

  <div class="ct-field">
    <label>Subject</label>
    <input type="text" id="subject" required>
  </div>

  <div class="ct-field">
    <label>Message</label>
    <textarea rows="6" id="message" required></textarea>
  </div>

  <button class="ct-btn" type="submit">Send Message</button>
</form>

    </div>

  </div>
</section>


<script>
function sendWhatsAppMessage() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var subject = document.getElementById("subject").value;
    var message = document.getElementById("message").value;

    var phoneNumber = "+212.718080402"; // <-- YOUR WhatsApp number (country code, no +)

    var whatsappMessage =
        "📩 *New Contact Message*%0A%0A" +
        "*Name:* " + name + "%0A" +
        "*Email:* " + email + "%0A" +
        "*Subject:* " + subject + "%0A%0A" +
        "*Message:* %0A" + message;

    var whatsappURL = "https://wa.me/" + phoneNumber + "?text=" + whatsappMessage;

    window.open(whatsappURL, "_blank");



    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    document.getElementById("subject").value = "";
    document.getElementById("message").value = "";
}
</script>






<!-- Footer -->
@include('footer')
 

</body>
</html>
