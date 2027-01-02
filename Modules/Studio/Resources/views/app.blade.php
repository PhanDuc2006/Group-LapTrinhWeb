
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studio')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: #f4f3f8;
            color: #202124;
        }

        nav {
            display: flex;
            gap: 18px;
            background: white;
            padding: 0 18px;
            border-bottom: 1px solid #ddd;
            overflow: auto;
            white-space: nowrap;
        }

        nav a, nav span {
            padding: 15px 0;
            color: #666;
            text-decoration: none;
        }

        nav a.active {
            color: #5143d9;
            border-bottom: 3px solid #5143d9;
        }

        main {
            padding: 20px;
        }

        h1 {
            font-size: 23px;
            margin: 0 0 16px;
        }

        h2, h3 {
            font-size: 16px;
            margin: 0 0 14px;
        }

        .panel {
            background: white;
            border: 1px solid #e5e5eb;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
            max-width: 620px;
        }

        .form-group, label.group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        label {
            color: #666;
            font-size: 13px;
        }

        input:not([type=checkbox]), select {
            width: 100%;
            min-height: 34px;
            border: 1px solid #dedee5;
            border-radius: 4px;
            padding: 7px;
            background: white;
        }

        button {
            cursor: pointer;
            border: 0;
            border-radius: 4px;
            padding: 9px 16px;
            background: #e7e7ed;
            color: #333;
        }

        .btn-primary {
            background: #5143d9;
            color: white;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 11px 7px;
            border-bottom: 1px solid #ededf0;
        }

        .alert {
            padding: 12px;
            background: white;
            border: 1px solid #ddd;
            margin-bottom: 12px;
        }

        .error {
            color: #b91c1c;
        }

        .success {
            color: #166534;
        }

        .table-wrap {
            overflow: auto;
        }

        @media(max-width: 560px) {
            .grid {
                grid-template-columns: 1fr;
            }

            main {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a class="{{ request()->routeIs('modules.studio.fields.*') ? 'active' : '' }}"
       href="{{ route('modules.studio.fields.index') }}">
        1. Trường
    </a>

    <a class="{{ request()->routeIs('modules.studio.layout.*') ? 'active' : '' }}"
       href="{{ route('modules.studio.layout.index') }}">
        2. Bố cục
    </a>

    <span>3. Quy tắc</span>
    <span>4. Công bố</span>
    <span>5. Phiên bản</span>
    <span>AI: tạo trường</span>
    <span>AI: gợi ý giá trị</span>
</nav>

<main>
    <h1>@yield('page-title', 'Studio')</h1>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
