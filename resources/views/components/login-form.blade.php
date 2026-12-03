<form action="{{ route('login') }}" method="POST">
  @csrf
  <div>
    <div>
      <input
        type="email"
        name="email"
        id="email"
        placeholder="john@example.com"
        autofocus
        value="{{ old('email') }}"
        required
      >
      @error('email')
        <span>{{ $message }}</span>
      @enderror
    </div>
    <input
      type="password"
      name="password"
      id="password"
      required
    >
    @error('password')
      <span>{{ $message }}</span>
    @enderror
  </div>

  <button type="submit">Login</button>
</form>
