<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;

class taskManager extends Controller
{
    function taskList(){
        $tasks = Tasks::where("user_id", auth()->user()->id)->where("status", NULL)->paginate(3);
        return view("welcome", compact('tasks'));
    }
    
    function addTask(){
        return view('task.add');
    }

    function addTaskPost(Request $request){

        $request->validate([
            'title'=> 'required',
            'description'=> 'required',
             
            'deadline'=> 'required'

    ]);

        $task = new Tasks();
        $task->title = $request->title; 
        $task->description = $request->description;
        $task->status = $request->status;
        $task->deadline = $request->deadline;
        $task->user_id = auth()->user()->id; 
        
        if($task->save()){
            return redirect(route("home"))->with("success","Task added successful");   
    
        } 
        return redirect(route("addtask"))->with("error","Task not added successful");   
    
    }

    function updateTaskStatus($id)
    {
        if(Tasks::where("user_id", auth()->user()->id)->where('id',$id)->update(['status'=>"completed"]))
        {
            return redirect(route('home'))->with("success","Task updated successful"); 
        }
         return redirect(route('home'))->with("error","error while updating status"); 
    }

    function deleteTask($id)
    {
        if(Tasks::where("user_id", auth()->user()->id)->where('id',$id)->delete())
        {
            return redirect(route('home'))->with("success","Task deleted"); 
        }
         return redirect(route('home'))->with("error","error while deleting"); 
    }
}
