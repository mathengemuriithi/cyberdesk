{{-- # FILE: resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('content')
<form class="card" method="post" action="{{ route('login') }}" style="max-width:360px;margin:40px auto">
@csrf <h1>CyberDesk login</h1>
<label>Email<input class="in" type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password<input class="in" type="password" name="password" required></label>
<p><label><input type="checkbox" name="remember"> Remember me</label></p>
<button class="btn">Log in</button></form>
@endsection
