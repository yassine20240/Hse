<style>
:root {
    --primary:#1d4ed8;
    --danger:#dc2626;
    --success:#16a34a;
    --secondary:#0f172a;
    --text:#1e293b;
    --text-light:#64748b;
    --background:#ffffff;
    --background-light:#f8fafc;
    --border:#e2e8f0;
    --shadow: rgba(0,0,0,.15);
}

* {
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body {
    font-family:'Segoe UI',sans-serif;
    background:var(--background-light);
}

.admin-container {
    display:flex;
    min-height:100vh;
}

.content {
    flex:1;
    padding:20px;
    overflow-x:auto;
}

.table-wrapper {
    background:var(--background);
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

/* ================= TABLE ================= */
table {
    width:100%;
    border-collapse:collapse;
    min-width:300px;
}

thead {
    background:var(--primary);
    color:#fff;
}

th, td {
    padding:6px 8px;
    text-align:left;
    border-bottom:1px solid var(--border);
}

td img {
    border-radius:6px;
}

/* ================= DELETE BUTTON ================= */
.delete-btn {
    background:var(--danger);
    color:#fff;
    border:none;
    padding:6px 10px;
    font-size:13px;
    cursor:pointer;
}

.delete-btn:hover {
    opacity:.9;
}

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
    border-radius:10px;
    color:#fff;
    box-shadow:0 10px 25px var(--shadow);
    display:flex;
    justify-content:space-between;
    align-items:center;
    animation:slideIn .3s ease, fadeOut .3s ease 4s forwards;
}

.toast.success { background:var(--success); }
.toast.error { background:var(--danger); }

.toast button {
    background:none;
    border:none;
    color:#fff;
    font-size:18px;
    cursor:pointer;
}

@keyframes slideIn {
    from { transform:translateX(120%); opacity:0 }
    to { transform:translateX(0); opacity:1 }
}

@keyframes fadeOut {
    to { transform:translateX(120%); opacity:0 }
}

/* ================= MOBILE ================= */
@media (max-width:768px) {
    table, thead, tbody, tr, th, td {
        display:block;
        width:100%;
    }

    thead { display:none; }

    tr {
        background:var(--background);
        border-radius:8px;
        box-shadow:0 4px 10px rgba(0,0,0,.05);
        margin-bottom:10px;
    }

    td {
        display:flex;
        gap:6px;
        padding:6px 8px;
        border-bottom:1px solid var(--border);
        font-size:14px;
    }

    td::before {
        content:attr(data-label);
        font-weight:600;
        color:var(--text-light);
    }
}
</style>

@include('admin.adminNavbar')

<!-- 🔔 Toast container -->
<div class="toast-container" id="toastContainer"></div>

<div class="admin-container">
    <div class="content">

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td data-label="Id">{{ $order->id }}</td>
                        <td data-label="Customer">{{ $order->customer_name }}</td>
                        <td data-label="Email">{{ $order->customer_email ?? '-' }}</td>
                        <td data-label="Product">{{ $order->product->name ?? 'Deleted product' }}</td>
                        <td data-label="Image">
                            @if($order->product && $order->product->image)
                                <img src="{{ asset('storage/'.$order->product->image) }}" width="60">
                            @endif
                        </td>
                        <td data-label="Action">
                            <form action="{{ route('admin.orders.destroy',$order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this order?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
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

@if(session('success'))
    showToast("{{ session('success') }}", "success");
@endif

@if(session('error'))
    showToast("{{ session('error') }}", "error");
@endif
</script>
