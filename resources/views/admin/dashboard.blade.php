<!-- resources/views/admin/dashboard.blade.php -->

<style>
:root {
    --primary: #1d4ed8;
    --primary-light: #3b82f6;
    --secondary: #0f172a;
    --secondary-light: #1e293b;

    --text: #1e293b;
    --text-light: #64748b;
    --text-white: #ffffff;

    --background: #ffffff;
    --background-light: #f8fafc;

    --border: #e2e8f0;
    --shadow: rgba(0, 0, 0, 0.15);

    --success: #16a34a;
    --error: #dc2626;
}

/* Base */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--background-light);
    margin: 0;
}

/* Layout */
.admin-container {
    display: flex;
    min-height: 100vh;
}

.main-content {
    width: 100%;
    padding: 20px;
    background: var(--background);
}

/* Buttons */
.btn {
    background: var(--primary);
    color: var(--text-white);
    border: none;
    padding: 6px 12px;
    font-size: 13px;
    cursor: pointer;
}

.btn:hover {
    background: var(--primary-light);
}

.btn-edit {
    background: var(--secondary-light);
}

.btn-edit:hover {
    background: var(--secondary);
}

.btn-delete {
    background: var(--error);
}

.btn-delete:hover {
    opacity: 0.9;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid var(--border);
    padding: 10px;
}

th {
    background: var(--primary);
    color: white;
}

tr:nth-child(even) {
    background: var(--background-light);
}

/* Form */
.form-container {
    display: flex;
    gap: 10px;
}

.form-container input {
    height: 34px;
    width: 200px;
    padding: 0 10px;
    border: 1px solid var(--border);

}

/* 🔔 TOAST SYSTEM */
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
    min-width: 280px;
    padding: 14px 16px;
    color: white;
    box-shadow: 0 8px 20px var(--shadow);
    animation: slideIn 0.3s ease, fadeOut 0.3s ease 4s forwards;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.toast.success {
    background: var(--success);
}

.toast.error {
    background: var(--error);
}

.toast button {
    background: transparent;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes fadeOut {
    to { opacity: 0; transform: translateX(120%); }
}
</style>

@include('admin.adminNavbar')

<!-- 🔔 Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<div class="admin-container">
    <div class="main-content">
        <h1>Categories</h1>

        <form id="categoryForm" action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <div class="form-container">
                <input type="text" id="categoryName" name="name" placeholder="Enter category name" required>
                <button class="btn btn-edit" id="submitBtn">Add Category</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>
                        <button class="btn btn-edit"
                            onclick="editCategory({{ $category->id }}, '{{ $category->name }}')">
                            Edit
                        </button>
<!-- 
                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete"
                                onclick="return confirm('Delete this category?')">
                                Delete
                            </button>
                        </form> -->
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function editCategory(id, name) {
    document.getElementById('categoryName').value = name;
    document.getElementById('categoryForm').action = `/admin/categories/${id}`;
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('submitBtn').textContent = 'Update Category';
}

/* 🔔 Toast JS */
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;
    document.getElementById('toastContainer').appendChild(toast);
    setTimeout(() => toast.remove(), 4500);
}

@foreach ($errors->all() as $error)
    showToast("{{ $error }}", "error");
@endforeach

@if(session('success'))
    showToast("{{ session('success') }}", "success");
@endif
</script>
