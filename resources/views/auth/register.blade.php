@extends("layout.auth")


@section("style")


@endsection
@section("content")

<form action="{{route('register.post')}}" method="post">
@csrf



<div class="container card shadow-sm" id="layout">

<h1 >Create an Account</h1>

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
   
  <div class="mb-3 ">
  <label >Full Name</label>
  <input type="text" class="form-control"  name="name" value="{{ old('name') }}">
  @error('name')
    <span class="text-danger">{{ $message}}</span>
  @enderror
</div>

 <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" class="form-control" id="exampleFormControlInput1" name="email" value="{{ old('email') }}" >
  @error('email')
    <span class="text-danger">{{ $message}}</span>
  @enderror
</div>

 <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Password</label>
  <input type="password" class="form-control" id="exampleFormControlInput1" name="password" value="{{ old('password') }}"  >
  @error('password')
    <span class="text-danger">{{ $message}}</span>
  @enderror
</div>




<button class="btn btn-primary w-100 my-3 py-2" type="submit">Register</button>
<div class="switch">
 <p>Already have an account 
  <a href="{{route('login')}}">Login</a>
 </p>
 </div>
</div>
</form>

@endsection