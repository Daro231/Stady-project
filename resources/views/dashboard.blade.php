<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* Reset basic */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            background: #f3f4f6;
            color: #111827;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #111827;
            color: #e5e7eb;
            padding: 20px;
        }

        .sidebar h1 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
        }

        .nav-item {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 6px;
            text-decoration: none;
            display: block;
            color: #e5e7eb;
            font-size: 0.95rem;
        }

        .nav-item.active,
        .nav-item:hover {
            background: #1f2937;
        }

        /* Main content */
        .main {
            flex: 1;
            padding: 20px 24px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .top-bar h2 {
            font-size: 1.4rem;
        }

        .user-badge {
            background: #111827;
            color: #e5e7eb;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.9rem;
        }

        /* Cards */
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            margin-bottom: 20px;
        }

        .card-header {
            margin-bottom: 12px;
        }

        .card-header h3 {
            font-size: 1.1rem;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.9rem;
            color: #6b7280;
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid .full {
                grid-column: span 2;
            }
        }

        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 4px;
            color: #374151;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            background: #f9fafb;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 1px #2563eb33;
            background: #ffffff;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error-text {
            font-size: 0.8rem;
            color: #b91c1c;
            margin-top: 2px;
        }

        .success-alert {
            background: #ecfdf5;
            border: 1px solid #22c55e55;
            color: #166534;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .btn-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
        }

        .btn-primary {
            border: none;
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 0.9rem;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.05s ease;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-primary:active {
            transform: scale(0.97);
        }

        /* Simple stats row (optional) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 12px 14px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .stat-label {
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 1.1rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <h1>My Admin</h1>

        <a href="{{ route('dashboard') }}" class="nav-item active">Dashboard</a>
        <a href="#" class="nav-item">Users</a>
        <a href="#" class="nav-item">Reports</a>
        <a href="#" class="nav-item">Settings</a>
    </aside>

    <!-- Main content -->
    <main class="main">
        <div class="top-bar">
            <h2>Dashboard</h2>
            <div class="user-badge">
                Admin • {{ now()->format('d M Y') }}
            </div>
        </div>

        <!-- Small stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Users</div>
                <div class="stat-value">1,245</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Active Items</div>
                <div class="stat-value">87</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pending Tasks</div>
                <div class="stat-value">12</div>
            </div>
        </div>

        <!-- Form card -->
        <section class="card">
            <div class="card-header">
                <h3>Create New Item</h3>
                <p>Fill in the form below to add a new item to your dashboard.</p>
            </div>

            @if(session('success'))
                <div class="success-alert">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('dashboard.save') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <!-- Title -->
                    <div>
                        <label for="title">Title <span style="color:#b91c1c">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Enter item title">
                        @error('title')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status">Status <span style="color:#b91c1c">*</span></label>
                        <select id="status" name="status">
                            <option value="">-- Select status --</option>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="full">
                        <label for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Short description...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn-primary">
                        Save Item
                    </button>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
