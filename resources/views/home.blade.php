<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>Document</title>
</head>

<body>
  <h1>Home Page</h1>
  <h2>Hello, {{ Auth::user()->name }}</h2>
  <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button>Logout</button>
  </form>
</body>

</html>
