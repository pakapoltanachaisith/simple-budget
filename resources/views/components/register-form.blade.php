<form action="{{ route('register') }}" method="POST">
  @csrf
  <div class="space-y-6">
    <div class="fieldset">
      <label for="name" class="label">Name</label>
      <input
        type="text"
        id="name"
        name="name"
        class="input w-full"
        placeholder="John Doe"
        value="{{ old('name') }}"
        required
        autofocus
      >
      @error('name')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
    <div class="fieldset">
      <label for="email" class="label">Email Address</label>
      <input
        type="email"
        name="email"
        id="email"
        class="input w-full"
        placeholder="john@example.com"
        value="{{ old('email') }}"
        required
      >
      @error('email')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
    <div class="fieldset">
      <label for="password">Password</label>
      <x-password-input
        id="password"
        name="password"
        required
      />
      @error('password')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
    <div class="fieldset">
      <label for="password_confirmation">Confirm Password</label>
      <x-password-input
        id="password_confirmation"
        name="password_confirmation"
        required
      />
      @error('password_confirmation')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <div class="mt-7">
    <button type="submit" class="btn btn-primary btn-block">
      Create Account
      <x-icons.chevron-right class="size-4" />
    </button>
  </div>
</form>
