<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Annuaire de contacts')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, Segoe UI, Roboto, Arial, sans-serif; background: #f5f5f5; color: #222; margin: 0; padding: 0; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px 40px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        h1 { color: #FF2D20; margin-top: 0; }
        a.button, button { display: inline-block; background: #FF2D20; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        a.button.secondary { background: #6c757d; }
        a.button.danger, button.danger { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee; }
        th { background: #fafafa; }
        form.inline { display: inline; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px 14px; border-radius: 5px; margin-bottom: 20px; }
        .errors { background: #f8d7da; color: #721c24; padding: 10px 14px; border-radius: 5px; margin-bottom: 20px; }
        label { display: block; margin-top: 14px; margin-bottom: 4px; font-weight: bold; font-size: 14px; }
        input[type=text], input[type=email] { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        .actions { margin-top: 20px; }
        .top-actions { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
