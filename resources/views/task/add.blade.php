@extends("layout.main")

@section("content")
<div class="container card shadow-sm"  id="layout">
    <form action="{{route('addTask.post')}}" class="p-3" method="POST">
     @csrf

    <div class="fs-3 fw-bold mb-3">Add new task</div>

     <div class="mb-3">
       <label >Task Title : </label>
       <input type="text" name="title" class="form-control" value="{{ old('title') }}">
       @error('title')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
     </div>
     

     <div class="mb-3">
        <label >Deadline :</label>
        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}">
        @error('deadline')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
     </div>

     <div class="mb-3">
        <label >Description : </label>
        <textarea name="description" class="form-control" rows="5" value="{{ old('description') }}"></textarea>
         @error('description')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
     </div>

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

     <button class="btn btn-success rounded-pill" type="submit">Submit</button>

    </form>
</div>
@endsection