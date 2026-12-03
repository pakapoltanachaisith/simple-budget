<form action="{{ route('register') }}" method="POST">
  @csrf
  <div>
    <div>
      <input
        type="text"
        id="name"
        name="name"
        placeholder="John Doe"
      >
      @error('name')
        <span>{{ $message }}</span>
      @enderror
    </div>
    <div>
      <input
        type="email"
        name="email"
        id="email"
        placeholder="john@example.com"
        value="{{ old('email') }}"
      >
      @error('email')
        <span>{{ $message }}</span>
      @enderror
    </div>
    <div>
      <input
        type="password"
        name="password"
        id="password"
      >
      @error('password')
        <span>{{ $message }}</span>
      @enderror
    </div>
    <div>
      <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
      >
      @error('password_confirmation')
        <span>{{ $message }}</span>
      @enderror
    </div>
  </div>

  <button type="submit">Login</button>
</form>
