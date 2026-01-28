<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    


<footer class="site-footer">

    <div class="footer-container">

        <!-- About -->
        <div class="footer-about">
            <img src="{{ asset('image/logo.png') }}" alt="Logo" class="footer-logo">
            <p>{{ __('site.footer_about_text') }}</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h4>{{ __('site.footer_links_title') }}</h4>
            <ul>
                <li><a href="/">{{ __('site.footer_link_home') }}</a></li>
                <li><a href="/subcategory/1">{{ __('site.footer_link_products') }}</a></li>
                <li><a href="/about">{{ __('site.footer_link_about') }}</a></li>
                <li><a href="/contact">{{ __('site.footer_link_contact') }}</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-contact">
            <h4>{{ __('site.footer_contact_title') }}</h4>
            <p>📍 {{ __('site.footer_contact_address') }}</p>
            <p>📧 <a href="mailto:{{ __('site.footer_contact_email') }}">
                {{ __('site.footer_contact_email') }}</a>
            </p>
            <p>📞 <a href="tel:++212 661-888570">
                {{ __('site.footer_contact_phone') }}</a>
            </p>
        </div>

        <!-- Social -->
        <div class="footer-social">
            <h4>{{ __('site.footer_social_title') }}</h4>
            <div class="social-icons">
                 <a href="https://www.linkedin.com/company/hse-experts-sarl/"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

    </div>

    <!-- Trusted By -->
    <div class="footer-trusted">
        <h4>{{ __('site.footer_partners_title') }}</h4>
        <div class="trusted-logos">
            <img src="{{ asset('image/partner1.png') }}" alt="Partner 1">
            <img src="{{ asset('image/partner2.png') }}" alt="Partner 2">
            <img src="{{ asset('image/partner3.png') }}" alt="Partner 3">
            <img src="{{ asset('image/partner5.png') }}" alt="Partner 4">
        </div>
    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
        &copy; 2025 {{ __('site.footer_copyright') }}
    </div>

</footer>
</body>
</html>