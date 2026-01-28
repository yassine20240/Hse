 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar 3 Sections</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">

        <!-- Logo -->
        <div class="logo">
            <a href="#">
                <img src="{{ asset('image/logo.png') }}" alt="">
            </a>
        </div>
      <!-- Navigation links -->
        <div class="nav-links" id="navLinks">
            <a href="/">{{ __('navbar.home') }}</a>
            <a href="#about">{{ __('navbar.about') }}</a>

            <div class="dropdown">
                <button class="dropbtn">{{ __('navbar.services') }}</button>
                <div class="dropdown-content">
                    <a href="/services/QSE/Formation-QSSE">{{ __('site.services_link_1') }}</a>
                    <a href="/services/Conseil/Conseil-et-support-QSSE">{{ __('site.services_link_2') }}</a>
                    <a href="/services/Travaux/Travaux-dacces-difficile">{{ __('site.services_link_3') }}</a>
                    <a href="/services/VR/Vr">{{ __('site.services_link_4') }}</a>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn">Product</button>
                <div class="dropdown-content">
                    @foreach($categories as $category)
                        <div class="sub-dropdown">
                            <button class="sub-dropbtn">
                                {{ app()->getLocale() === 'fr' ? $category->nameFr : $category->name }}
                            </button>
                            <div class="sub-dropdown-content">
                                @foreach($category->subcategories as $sub)
                                    <a href="{{ route('subcategory.show', $sub->id) }}">
                                        {{ app()->getLocale() === 'fr' ? $sub->nameFr : $sub->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <a href="#contact">{{ __('navbar.contact') }}</a>
        </div>

         
        <div class="div_added">
            <div class="language">
                <p>+212 661-888570 </p>
                <i class="fa-solid fa-globe"></i>
                <form action="{{ route('change.language') }}" method="POST">
                    @csrf
                    <select name="language" onchange="this.form.submit()">
                        <option value="en" {{ app()->getLocale()=='en'?'selected':'' }}>EN</option>
                        <option value="fr" {{ app()->getLocale()=='fr'?'selected':'' }}>FR</option>
                    </select>
                </form>
            </div>

            <div class="menu-toggle" id="menuToggle">☰</div>
        </div>

 

    </div>
</nav>

<script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>
