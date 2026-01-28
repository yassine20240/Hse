<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).




@media (min-width: 769px) {
    .logo {
        margin-right: 2rem !important; /* بدلاً من 4rem */
    }

    .language {
        margin-left: 2rem !important; /* بدلاً من 3rem */
    }
}

.logo img {
    max-height: 60px;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 24px;
}

.nav-links a,
.dropbtn {
    color: var(--white);
    text-decoration: none;
    background: none;
    border: none;
    font-size: 16px;
    cursor: pointer;
}

/* Dropdown */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    min-width: 220px;
    display: none;
    box-shadow: 0 10px 30px rgba(0,0,0,.15);
    z-index: 9999;
}

.dropdown-content a {
    display: block;
    padding: 12px 10px;
}

.sub-dropdown {
    position: relative;
    width: 100%;
}

.sub-dropbtn {
    width: 100%;
    padding: 12px 16px;
    background: none;
    border: none;
    text-align: left;
    cursor: pointer;
}

.sub-dropdown-content {
    display: none;
    position: absolute;
    top: 0;
    left: 100%;
    min-width: 180px;
    background: var(--background);
    z-index: 9999;
}

.sub-dropdown-content a {
    color: black;
    padding-left: 16px;
}

.dropdown .dropdown-content a {
    color: black !important;
}

/* Language */
.language {
    display: flex;
    align-items: center;
    gap: 8px;
    color: white;
    font-size: 16px;
}

/* Menu toggle (Mobile) */
.menu-toggle {
    display: none;
    font-size: 28px;
    color: white;
    cursor: pointer;
}

/* Desktop hover */
@media (min-width: 769px) {
    .dropdown:hover > .dropdown-content,
    .dropdown.active > .dropdown-content {
        display: block;
    }

    .sub-dropdown:hover > .sub-dropdown-content,
    .sub-dropdown.active > .sub-dropdown-content {
        display: block;
    }
}

/* Mobile */
@media (max-width: 768px) {
    .logo img {
        max-height: 40px;
    }

    .menu-toggle {
        display: block;
        margin-bottom: .2rem !important;
    }

    .language {
        font-size: 16px;
        margin-left: 0;
    }

    .nav-links {
        position: absolute;
        top: 90px;
        left: 0;
        width: 100%;
        background: var(--secondary);
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
        display: none;
    }

    .nav-links.show {
        display: flex;
    }

    .dropdown-content,
    .sub-dropdown-content {
        position: static;
        width: 100%;
        display: none;
        background: var(--secondary-light);
        box-shadow: none;
        flex-direction: column;
    }

    .dropdown.active > .dropdown-content,
    .sub-dropdown.active > .sub-dropdown-content {
        display: flex;
    }

    .dropdown-content a,
    .sub-dropbtn,
    .sub-dropdown-content a {
        color: white;
        padding-left: 16px;
    }
    
    .div_added{
        display: flex;
        align-items: center; 
        gap:10px ;  
    }
}






/* ===== FIX NAVBAR DESKTOP ONLY ===== */
@media (min-width: 769px) {

  .nav-container {
    width: 100%;
    padding-left: 2rem;   /* padding من اليسار */
    padding-right: 2rem;  /* padding من اليمين */
    display: flex;
    align-items: center;
  }

  .logo {
    margin-right: auto !important; /* يمشي لأقصى اليسار */
  }

  .nav-links {
    margin: 0 auto; /* يبقاو فالوسط */
  }

  .div_added {
    margin-left: auto; /* زر اللغة لأقصى اليمين */
    display: flex;
    align-items: center;
    gap: 10px;
  }

}
/* ===== END FIX ===== */