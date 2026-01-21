<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 30px;
        }
        h1 {
            margin-bottom: 5px;
        }
        .role {
            color: #555;
            margin-bottom: 30px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,.06);
        }
        .card h3 {
            margin-top: 0;
        }
        .card button {
            margin-top: 10px;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            background: #4f46e5;
            color: #fff;
            cursor: pointer;
        }
        .card button.secondary {
            background: #dc2626;
        }
    </style>
</head>
<body>

<h1>Welcome, {{ auth()->user()->name }}</h1>
<p class="role">
    Role:
    <strong>{{ auth()->user()->getRoleNames()->implode(', ') }}</strong>
</p>

<div class="grid">

    {{-- ================= SUPERADMIN ================= --}}
    @canany(['user.create','user.delete','user.view'])
    <div class="card">
        <h3>User Management</h3>

        @can('user.create')
            <button>Add User</button>
        @endcan

        @can('user.delete')
            <button class="secondary">Delete User</button>
        @endcan

        @can('user.view')
            <button>View Users</button>
        @endcan
    </div>
    @endcanany


    {{-- ================= LEAD ================= --}}
    @canany(['team.add','team.view'])
    <div class="card">
        <h3>Team Management</h3>

        @can('team.add')
            <button>Add Team Member</button>
        @endcan

        @can('team.view')
            <button>View Team</button>
        @endcan
    </div>
    @endcanany


    {{-- ================= CODER ================= --}}
    @canany(['code.submit','code.view'])
    <div class="card">
        <h3>Coder Panel</h3>

        @can('code.submit')
            <button>Submit Code</button>
        @endcan

        @can('code.view')
            <button>View Code</button>
        @endcan
    </div>
    @endcanany


    {{-- ================= AUDITOR ================= --}}
    @canany(['audit.review','audit.view'])
    <div class="card">
        <h3>Audit Panel</h3>

        @can('audit.review')
            <button>Review Audit</button>
        @endcan

        @can('audit.view')
            <button>View Audits</button>
        @endcan
    </div>
    @endcanany

</div>

</body>
</html>
