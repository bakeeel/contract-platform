<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة العقود الإلكترونية</title>
    
    <!-- تحميل مكتبة Tailwind CSS للتنسيق -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- خطوط عربية احترافية -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body {  font-family: 'Cairo', sans-serif; background-color: #f3f4f6; }
    </style>

    @livewireStyles
</head>
<body class="antialiased">
    
    <main>
        @yield('content')
    </main>
</body>
</html>