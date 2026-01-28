<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <style>
        /* TOAST STYLES */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast {
            min-width: 250px;
            padding: 14px 16px;
            border-radius: 10px;
            color: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideIn 0.3s ease, fadeOut 0.3s ease 4s forwards;
        }
        .toast.success { background: #fff;
        color:black ; }
        .toast.error { background: #dc2626; }
        .toast button {
            background:none;
            border:none;
            /* color:#fff; */
            font-size:18px;
            cursor:pointer;
            color:black;
        }

        @keyframes slideIn { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { to { transform: translateX(120%); opacity: 0; } }
    </style>
</head>
<body>

@include('navbar')

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<div class="product-page container">

    <!-- Image Wrapper -->
    <div class="product-image-wrapper">
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name_localized }}">
    </div>

    <!-- Product Info -->
    <div class="product-info">
        <h1>{{ $product->name_localized }}</h1>
        <h2>{{ $product->code }}</h2>

        <!-- Rating -->
        <div class="product-rating">
            <span class="star filled">&#9733;</span>
            <span class="star filled">&#9733;</span>
            <span class="star filled">&#9733;</span>
            <span class="star filled">&#9733;</span>
            <span class="star">&#9733;</span>
            <span class="rating-count">(4/5)</span>
        </div>

        <!-- Accordion -->
        <div class="accordion">
            <div class="accordion-item active">
                <button class="accordion-header">
                    DESCRIPTION AND FEATURES <span class="icon">+</span>
                </button>
                <div class="accordion-content">
                    <p>{{ $product->description_localized }}</p>
                </div>
            </div>
            <div class="accordion-item">
                <button class="accordion-header">
                    TECHNICAL INFO <span class="icon">+</span>
                </button>
                <div class="accordion-content">
                    <p>{{ $product->technicalinfo_localized }}</p>
                </div>
            </div>
            <div class="accordion-item">
                <button class="accordion-header">
                    RECOMMENDED FOR <span class="icon">+</span>
                </button>
                <div class="accordion-content">
                    <p>{{ $product->recommendedfor_localized }}</p>
                </div>
            </div>
        </div>

        <!-- Buy Now Button -->
        <div class="product-actions">
            <button class="btn-add-cart">Buy now</button>
        </div>
    </div>
</div>

<!-- Buy Now Side Form -->
<div class="buy-form-overlay" id="buyFormOverlay"></div>

<div class="buy-form" id="buyForm">
    <button class="close-btn" id="closeBuyForm">&times;</button>
    <h2>Buy Now</h2>
    <form id="buyFormForm" method="POST" action="{{ route('orders.store') }}">
        @csrf

        <input type="text" name="customer_name" placeholder="Full Name" required>
        <input type="text" name="customer_email" placeholder="Email or phone">
        <textarea name="customer_address" placeholder="Address" required></textarea>

        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <button type="submit">Submit Order</button>
    </form>
</div>

<script>
    // Accordion
    document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', () => {
            const item = header.parentElement;
            document.querySelectorAll('.accordion-item').forEach(i => {
                if (i !== item) i.classList.remove('active');
            });
            item.classList.toggle('active');
        });
    });

    // Buy Now side form
    const buyBtn = document.querySelector('.btn-add-cart');
    const buyForm = document.getElementById('buyForm');
    const overlay = document.getElementById('buyFormOverlay');
    const closeBtn = document.getElementById('closeBuyForm');

    buyBtn.addEventListener('click', () => {
        buyForm.classList.add('active');
        overlay.classList.add('active');
    });
    closeBtn.addEventListener('click', closeForm);
    overlay.addEventListener('click', closeForm);

    function closeForm() {
        buyForm.classList.remove('active');
        overlay.classList.remove('active');
    }

    // ================= TOAST FUNCTION =================
    function showToast(message, type='success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `<span>${message}</span><button onclick="this.parentElement.remove()">×</button>`;
        document.getElementById('toastContainer').appendChild(toast);
        setTimeout(() => toast.remove(), 1500);
    }

    // Laravel session flashes
    @if(session('success'))
        showToast("{{ session('success') }}", "success");
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", "error");
    @endif

    // Validation errors
    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast("{{ $error }}", "error");
        @endforeach
    @endif
</script>
</body>
</html>
