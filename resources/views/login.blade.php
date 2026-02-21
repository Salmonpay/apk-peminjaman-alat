@if(session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif
<form action="{{ route('login') }}" method="post">
    @csrf 
    <input type="text" name="username" placeholder="Username"> <br>
    <input type="password" name="password" placeholder="Password"> <br>
    <button type="submit">Login</button>
</form>