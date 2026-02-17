<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
  <nav class="bg-gray-800 p-4 text-white flex items-center justify-between w-full">
    <h1 class="text-xl font-bold">Activity 4</h1>
    <ul class="flex space-x-4">
      <li><a href="">Home</a></li>
      <li><a href="">About</a></li>
      <li><a href="">Students</a></li>
      <li><a href="">Contact</a></li>
    </ul>
  </nav>

  <div class="p-2 grid gap-2 w-full">
    @yield('content')
  </div>
</body>
</html>