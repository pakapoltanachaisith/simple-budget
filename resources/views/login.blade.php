<x-layouts.auth title="Login">
  <div class="text-center mb-8">
    <h1 class="text-3xl font-bold">Sign in</h1>
    <p class="text-neutral-500">Please sign in to use Simple Budget.</p>
  </div>

  <x-login-form />

  <div class="text-center text-sm mt-6 text-neutral-500">
    Don't have a Simple Budget account?
    <a href="{{ route('register') }}" class="text-primary">Sign Up</a>
  </div>
</x-layouts.auth>
