 @extends("layout.main")
 

  @section("style")
  <style>

   .task-card {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.task-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.btn-success {
    background-color: #28a745;
    color: white;
    border-radius: 8px;
    padding: 8px 15px;
}

.btn-danger{
    background-color: #dc3545;
    color: white;
    border-radius: 8px;
    padding: 8px 15px;
}

  </style>
   @endsection
@section("content")   
 
 <main class="flex-shrink-0 mt-5 mb-5">
 <div class="container" id="layout">
    <h1 class="mb-5">Welcome {{auth()->user()->name}} 😊 ! </h1>

    @if(session()->has("success"))
      <div class="alert alert-success">{{session()->get("success")}}</div>
    @endif

    @if(session("error"))
      <div class="alert alert-danger">{{session("error")}}</div>
    @endif

    <div class="my-3 p-3 bg-body rounded shadow-sm">
        <h6 class="border-bottom pb-2 mb-0">List of Tasks</h6>

      @foreach($tasks as $task)
<div class="task-card d-flex flex-column mb-3 p-3">
    
   
    <div class="d-flex justify-content-between align-items-center mb-2">
        
        <div class="d-flex flex-column">
            <div class="d-flex align-items-center mb-1">
                <svg class="me-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l14 0" />
                    <path d="M13 18l6 -6" />
                    <path d="M13 6l6 6" />
                </svg>
                <strong>{{$task->title}}</strong>
            </div>
            <small class="text-secondary">Deadline: {{$task->deadline}}</small>
        </div>

       
        <div class="d-flex gap-2">
            <a href="{{route('task.update',$task->id)}}" class="btn btn-success">✅ Completed</a>
            <a href="{{route('task.delete',$task->id)}}" class="btn btn-danger">🗑 Deleted</a>
        </div>
    </div>

     
    <div>
        <span class="d-block">{{$task->description}}</span>
    </div>
</div>
@endforeach

    </div>

    <div class="mt-3">
        {{$tasks->links()}}
    </div>

 </div>
</main>
 @endsection

