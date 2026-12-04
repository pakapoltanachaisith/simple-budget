<x-layouts.auth title="Login">
  <div class="text-center mb-8">
    <h1 class="text-3xl font-bold">Sign up</h1>
    <p class="text-neutral-500">We just need a few things to create your account.</p>
  </div>

  <x-register-form />

  <div class="text-center text-sm mt-6 text-neutral-500">
    Already have a Simple Budget account?
    <a href="{{ route('login') }}" class="text-primary">Sign In</a>
  </div>
</x-layouts.auth>
