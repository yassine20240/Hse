<style>
:root {
    --primary:#4f46e5;
    --success:#16a34a;
    --danger:#e11d48;
    --info:#38bdf8;
    --background:#ffffff;
    --background-light:#f5f5f5;
    --text:#1e293b;
    --border:#ccc;
    --shadow: rgba(0,0,0,0.15);
}

body { font-family:'Segoe UI', sans-serif; background:var(--background-light); margin:0; padding:0; }
.admin-container { display:flex; min-height:100vh; }
.main-content { width:100%; padding:20px; background:var(--background); }
.form-box { background:#f1f1f1; padding:15px; margin-bottom:25px; }
.form-box input, .form-box select { width:250px; height:35px; margin-right:15px; padding:5px; }
.form-box button { padding:8px 15px; border:none;  cursor:pointer; margin-top:5px; }
.btn-delete { background:#dc2626; color:white; padding:5px 10px; border:none; cursor:pointer; }
table { width:100%; border-collapse: collapse; }
table th, table td { border:1px solid var(--border); padding:10px; }
table th { background:var(--primary); color:white; text-align:left; }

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
.toast.info { background:var(--info); }
.toast button { background:none; border:none; color:#fff; font-size:18px; cursor:pointer; }

@keyframes slideIn { from { transform:translateX(120%); opacity:0 } to { transform:translateX(0); opacity:1 } }
@keyframes fadeOut { to { transform:translateX(120%); opacity:0 } }
#formButton {
       background: var(--secondary-light);
         color:white !important ; 
         border-radius:0px !important ; 
}
</style>

@include('admin.adminNavbar')

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<div class="admin-container">
    <div class="main-content">
        <h1>Subcategories</h1>

        <!-- Add / Edit Form -->
        <div class="form-box">
            <form id="subcategoryForm" action="{{ route('admin.subcategories.store') }}" method="POST">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <input type="text" id="name" name="name" placeholder="Subcategory Name" required>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Main Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
     

                <button type="submit" id="formButton" >Add Subcategory</button>
                <button type="button" id="cancelEdit" onclick="cancelEditMode()" style="display:none;background:var(--danger);color:white;">Cancel</button>
            </form>
        </div>

        <!-- Subcategories Table -->
        <table>
            <thead>
                <tr>
                    <th>Main Category</th>
                    <th>Subcategory Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subcategories as $sub)
                    <tr>
                        <td>{{ $sub->category->name }}</td>
                        <td>{{ $sub->name }}</td>
                        <td>
                            <button type="button"
                                    onclick="editSubcategory({{ $sub->id }}, '{{ $sub->name }}', {{ $sub->category_id }})"
                                    style="background:var(--secondary-light);color:white;padding:5px 10px;border:none;cursor:pointer;">
                                Edit
                            </button>

                            <form action="{{ route('admin.subcategories.destroy', $sub->id ) }}" method="POST" style="display:inline;" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function editSubcategory(id, name, category_id) {
    document.getElementById('edit_id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('category_id').value = category_id;

    document.getElementById('subcategoryForm').action = "/admin/subcategories/" + id;

    let methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';
    methodField.id = "putMethod";
    document.getElementById('subcategoryForm').appendChild(methodField);

    document.getElementById('formButton').textContent = "Update Subcategory";
    document.getElementById('formButton').style.background = "var(--success)";
    document.getElementById('cancelEdit').style.display = "inline-block";
}

function cancelEditMode() {
    document.getElementById('subcategoryForm').action = "{{ route('admin.subcategories.store') }}";
    document.getElementById('edit_id').value = "";
    document.getElementById('name').value = "";
    document.getElementById('category_id').value = "";

    let putMethod = document.getElementById('putMethod');
    if (putMethod) putMethod.remove();

    document.getElementById('formButton').textContent = "Add Subcategory";
    document.getElementById('formButton').style.background = "var(--primary)";
    document.getElementById('cancelEdit').style.display = "none";
}

// ================= TOAST SYSTEM =================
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

// Optional: Add toast for validation errors
@if($errors->any())
    @foreach ($errors->all() as $error)
        showToast("{{ $error }}", "error");
    @endforeach
@endif

// Optional: Handle delete confirmation via JS to show toast after redirect
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e){
        if(!confirm('Delete this Subcategory?')){
            e.preventDefault();
        }
    });
});
</script>
