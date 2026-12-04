<h1>Staff Dashboard</h1>

<h2>Welcome, {{ auth()->user()->name }}</h2>

<p>Email: {{ auth()->user()->email }}</p>

<p>Role: {{ auth()->user()->role }}</p>

<p>Status: {{ auth()->user()->status }}</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">Logout</button>
</form>