

<h1>Login</h1>

<form action="{{ route('login.post') }}" method="POST">
    @csrf
     
    <input type="email" name="email" placeholder="email" required>
    <input type="password" name="password" placeholder="password" required>
     
    <button type="submit">Submit</button>
</form>

