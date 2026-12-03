<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>Login</title>
</head>

<body>
  <div class="size-full flex items-center justify-center bg-base-200">
    <main class="bg-base-100 w-[90%] max-w-150 p-8 rounded-box shadow">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold">Sign in</h1>
        <p class="text-neutral-500">Please sign in to use Simple Budget.</p>
      </div>

      <x-login-form />

      <div class="text-center text-sm mt-6 text-neutral-500">
        Don't have a Simple Budget account?
        <a href="{{ route('register') }}" class="text-primary">Sign Up</a>
      </div>
    </main>
  </div>
</body>

</html>
