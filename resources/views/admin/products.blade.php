<style>
:root {
    --primary:#4f46e5;
    --success:#16a34a;
    --danger:#e11d48;
    --background:#ffffff;
    --background-light:#f5f5f5;
    --text:#1e293b;
    --border:#ccc;
    --shadow: rgba(0,0,0,0.15);
     --secondary: #0f172a;
    --secondary-light: #1e293b;
}

body { font-family:'Segoe UI',sans-serif; background:var(--background-light); margin:0; padding:0; }
.admin-container { display:flex; min-height:100vh; }
.sidebar { width:20%; background:#2d3748; color:#fff; padding:20px; }
.sidebar h2 { text-align:center; margin-bottom:20px; }
.sidebar ul { list-style:none; padding:0; }
.sidebar ul li { margin-bottom:15px; }
.sidebar ul li a { color:#fff; text-decoration:none; padding:8px 12px; display:block; border-radius:5px; transition:0.3s; }
.sidebar ul li a:hover { background:var(--primary); }
.main-content { width:100%; padding:20px; background:var(--background); }
.form-box { background:#f1f1f1; padding:15px; border-radius:8px; margin-bottom:25px; }
.form-box input, .form-box select, .form-box textarea {
    width: 250px;
    height: 35px;
    margin-right: 15px;
    padding: 5px 10px;
    border: 1px solid   black;
    
    outline: none;
}
.form-box input:focus, .form-box select:focus, .form-box textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2);
}
.form-box button {
     /* padding:8px 15px; border:none; border-radius:5px; cursor:pointer; margin-top:5px;  */
      background: var(--secondary-light);
         color:white !important ; 
         border-radius:0px !important ; 
    padding: 6px 12px;

    }

/* ================= DELETE BUTTON ================= */


/* ================= TOAST ================= */
.toast-container {
    position:fixed;
    top:20px;
    right:20px;
    z-index:9999;
    display:flex;
    flex-direction:column;
    gap:10px;
}
.toast {
    min-width:260px;
    padding:14px 16px;
    color:#fff;
    box-shadow:0 10px 25px var(--shadow);
    display:flex;
    justify-content:space-between;
    align-items:center;
    animation:slideIn .3s ease, fadeOut .3s ease 4s forwards;
}
.toast.success { background:var(--success); }
.toast.error { background:var(--danger); }
.toast button { background:none; border:none; color:#fff; font-size:18px; cursor:pointer; }

@keyframes slideIn { from { transform:translateX(120%); opacity:0 } to { transform:translateX(0); opacity:1 } }
@keyframes fadeOut { to { transform:translateX(120%); opacity:0 } }
 input {
    padding:1rem 0rem !important ; 
 }
</style>

@include('admin.adminNavbar')

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<div class="admin-container">
    <div class="main-content">
        <h1>Products</h1>

        <!-- Add / Edit Product Form -->
        <div class="form-box">
            <form id="productForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" id="code" name="code" placeholder="Product code" required>
                <input type="text" id="name" name="name" placeholder="Product Name" required>
                <input type="text" id="size" name="size" placeholder="Size" required>
                <input  class='three_input'  id="description" name="description" placeholder="Description" required />
                <input  class='three_input' type="text" id="technicalinfo" name="technicalinfo" placeholder="Technical info" required>
                <input   class='three_input'type="text" id="recommendedfor" name="recommendedfor" placeholder="Recommended for" required>
                
                <select id="subcategory_id" name="subcategory_id" required>
                    <option value="">Select Subcategory</option>
                    @foreach($subcategories as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                    @endforeach
                </select>

                <input type="file" style='border:none !important '  name="image" multiple>

                <button type="submit" id="formButton"  >Add Product</button>
            </form>
        </div>

        <!-- TODO: Products table can go here -->
    </div>
</div>

<script>


// ================= TOAST =================
function showToast(message, type='success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;
    document.getElementById('toastContainer').appendChild(toast);
    setTimeout(() => toast.remove(), 4500);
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






