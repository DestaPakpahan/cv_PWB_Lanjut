<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CV {{ $name }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
  </style>
</head>
<body class="bg-[#F4E2D1] p-6 ">
  <div class="max-w-5xl mx-auto bg-white shadow-xl grid grid-cols-3 rounded-lg overflow-hidden">
    @yield('content')
  </div>
</body>
</html>
