<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>{{ isset($title) ? "$title - Simple Budget" : 'Simple Budget' }}</title>
</head>

<body>
  <div class="size-full flex items-center justify-center bg-base-200">
    <main class="bg-base-100 w-[90%] max-w-150 p-8 rounded-box shadow">
      {{ $slot }}
    </main>
  </div>
</body>

</html>
