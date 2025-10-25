@extends("layout.auth")


@section("style")


@endsection
@section("content")

<form action="{{route('login.post')}}" method="post">
@csrf
<div class="container card shadow-sm" id="layout">

   <h1 style="margin: 10px;">Sign In </h1>

   @if(session()->has("success"))
 <div class="alert alert-success">
  {{session()->get("success")}}
 </div>
@endif

@if(session("error"))
 <div class="alert alert-danger">
  {{session("error")}}
 </div>
@endif

 <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" class="form-control" id="exampleFormControlInput1" name="email" value="{{ old('email') }}" >
  @error('email')
    <span class="text-danger">{{ $message}}</span>
  @enderror
</div>


 <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Password</label>
  <input type="password" class="form-control" id="exampleFormControlInput1" name="password" value="{{ old('password') }}" >
    @error('password')
    <span class="text-danger">{{ $message}}</span>
  @enderror
</div>

<div class="form-check text-start my-3">
  <input type="checkbox" class="form-check-input" value="remember-me">
  <label for="flexCheckDefault" class="form-check-label">remember me</label>
</div>



<button class="btn btn-primary w-100 my-3 py-2" type="submit">Sign In</button>
 <div class="switch">
<p>don't have account? 
<a href="{{route('register')}}"> Create Account</a>
</p>
</div>
</div>
</form>

@endsection