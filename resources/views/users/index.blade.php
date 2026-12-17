
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | B-REST POS</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #172033;
        }

        .container { max-width: 1250px; margin: auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 { margin: 0 0 8px; }
        .muted { color: #64748b; font-size: 14px; }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 11px 16px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            font-size: 13px;
        }

        .btn-primary { background: #15803d; color: white; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-orange { background: #ea580c; color: white; }
        .btn-red { background: #dc2626; color: white; }
        .btn-gray { background: #64748b; color: white; }

        .card {
            background: white;
            border-radius: 12px;
            padding: 23px;
            margin-bottom: 24px;
            box-shadow: 0 3px 14px rgba(0,0,0,.05);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
            font-size: 13px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe2ea;
            border-radius: 7px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #15803d;
        }

        .full { grid-column: 1 / -1; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e9eef5;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .active { background: #dcfce7; color: #166534; }
        .inactive { background: #fee2e2; color: #991b1b; }
        .role { background: #e0e7ff; color: #3730a3; }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .actions .btn { padding: 8px 10px; }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 16px;
        }

        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }

        .inline-form { display: inline; }

        .pagination { margin-top: 20px; }

        @media(max-width: 700px) {
            body { padding: 15px; }
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }
    </style>
</head>

<body>
    @include('partials.home-button')
<div class="container">

    <div class="header">
        <div>
            <h1>User Management</h1>
            <div class="muted">Manage B-REST POS staff accounts and permissions.</div>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-gray">
            ← Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ADD STAFF -->
    <div class="card">
        <h2>Add New Staff Account</h2>
        <p class="muted">Create a login account and assign a role.</p>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="form-grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label>Password</label>
                    <input type="password" name="password" minlength="8" required>
                </div>

                <div>
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" minlength="8" required>
                </div>

                <div class="full">
                    <label>Assign Role</label>
                    <select name="role" required>
                        <option value="cashier">Cashier</option>
                        <option value="supervisor">Supervisor</option>
                        <option value="inventory_manager">Inventory Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="full">
                    <button type="submit" class="btn btn-primary">
                        + Create Staff Account
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- STAFF LIST -->
    <div class="card">
        <h2>Registered Staff</h2>
        <p class="muted">View and manage registered accounts.</p>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Account Actions</th>
                </tr>
                </thead>

                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="badge role">
                                {{ ucwords(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>

                        <td>
                            @if($user->is_active)
                                <span class="badge active">Active</span>
                            @else
                                <span class="badge inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <button type="button" class="btn btn-blue"
                                    onclick="editUser(
                                        {{ $user->id }},
                                        {{ Js::from($user->name) }},
                                        {{ Js::from($user->email) }},
                                        {{ Js::from($user->role) }}
                                    )">
                                    Edit
                                </button>

                                @if(auth()->id() !== $user->id)
                                    <form class="inline-form"
                                        method="POST"
                                        action="{{ route('users.toggleStatus', $user) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="btn {{ $user->is_active ? 'btn-red' : 'btn-primary' }}"
                                            onclick="return confirm('Change this account status?')">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn btn-orange"
                                    onclick="resetPassword({{ $user->id }}, {{ Js::from($user->name) }})">
                                    Reset Password
                                </button>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No staff accounts found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>

</div>

<!-- EDIT USER MODAL -->
<div id="editModal" style="display:none; position:fixed; inset:0; background:#0008; padding:20px; overflow:auto;">
    <div class="card" style="max-width:500px; margin:60px auto;">
        <h2>Edit Staff Account</h2>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <label>Full Name</label>
            <input type="text" name="name" id="editName" required>

            <br><br>

            <label>Email Address</label>
            <input type="email" name="email" id="editEmail" required>

            <br><br>

            <label>Role</label>
            <select name="role" id="editRole" required>
                <option value="cashier">Cashier</option>
                <option value="supervisor">Supervisor</option>
                <option value="inventory_manager">Inventory Manager</option>
                <option value="admin">Admin</option>
            </select>

            <br><br>

            <button class="btn btn-primary">Save Changes</button>
            <button type="button" class="btn btn-gray" onclick="closeModals()">Cancel</button>
        </form>
    </div>
</div>

<!-- RESET PASSWORD MODAL -->
<div id="passwordModal" style="display:none; position:fixed; inset:0; background:#0008; padding:20px; overflow:auto;">
    <div class="card" style="max-width:500px; margin:60px auto;">
        <h2>Reset Staff Password</h2>
        <p id="passwordUser" class="muted"></p>

        <form id="passwordForm" method="POST">
            @csrf
            @method('PUT')

            <label>New Password</label>
            <input type="password" name="password" minlength="8" required>

            <br><br>

            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" minlength="8" required>

            <br><br>

            <button class="btn btn-orange">Reset Password</button>
            <button type="button" class="btn btn-gray" onclick="closeModals()">Cancel</button>
        </form>
    </div>
</div>

<script>
    function editUser(id, name, email, role) {
        document.getElementById('editForm').action = '/users/' + id;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;
        document.getElementById('editModal').style.display = 'block';
    }

    function resetPassword(id, name) {
        document.getElementById('passwordForm').action = '/users/' + id + '/reset-password';
        document.getElementById('passwordUser').textContent = 'Resetting password for ' + name;
        document.getElementById('passwordModal').style.display = 'block';
    }

    function closeModals() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('passwordModal').style.display = 'none';
    }
</script>

</body>
</html>

