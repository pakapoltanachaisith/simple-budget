<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>My Budgets - Simple Budget</title>
</head>

<body class="bg-base-200">
  <main class="w-[90%] mx-auto max-w-150 py-12">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold">My Budgets</h1>
        <p class="text-sm text-neutral-500">You have {{ $budgets->count() }}
          {{ Str::plural('budget', $budgets->count()) }}</p>
      </div>
      <a href="" class="btn btn-primary">
        Create
        <x-icons.plus class="size-4" />
      </a>
    </div>

    <div class="divider"></div>

    @if ($budgets->isNotEmpty())
      <ul>
        @foreach ($budgets as $budget)
          <li>{{ $budget->name }}</li>
        @endforeach
      </ul>
    @else
      <div class="text-center py-12 px-6 bg-base-300 rounded-box">
        <p class="text-sm">You haven't create any budget yet.
          <a href="" class="link link-primary">Click here</a> to create a new budget.
        </p>
      </div>
    @endif
  </main>
</body>

</html>
