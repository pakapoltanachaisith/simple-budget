<form action="{{ route('login') }}" method="POST">
  @csrf
  <div class="space-y-6">
    <div class="fieldset">
      <label for="email" class="label">Email Address</label>
      <input
        type="email"
        name="email"
        id="email"
        class="input w-full"
        placeholder="john@example.com"
        autofocus
        value="{{ old('email') }}"
        required
      >
      @error('email')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
    <div class="fieldset">
      <label for="password" class="label">Password</label>
      <x-password-input
        name="password"
        id="password"
        required
      />
      @error('password')
        <span class="label text-error">{{ $message }}</span>
      @enderror
    </div>
  </div>

  <div class="mt-7">
    <button type="submit" class="btn btn-primary btn-block">
      Continue
      <x-icons.chevron-right class="size-4" />
    </button>
  </div>
</form>
