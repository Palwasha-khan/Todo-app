@extends("layout.main")

@section("style")
<style>
        body {
            background-color: #f8f9fa;
        }
        .service-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .service-icon {
            font-size: 40px;
            color: #0d6efd;
        }
    </style>
 @endsection 
 @section("content")

 
<div class="container py-5">
    <h1 class="text-center mb-5">Our Services</h1>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <div class="service-icon mb-3">📝</div>
                <h5 class="card-title">Task Management</h5>
                <p class="card-text">Create, update, and delete your tasks easily.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <div class="service-icon mb-3">⏰</div>
                <h5 class="card-title">Reminders & Deadlines</h5>
                <p class="card-text">Set deadlines and get reminders for your tasks.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <div class="service-icon mb-3">📊</div>
                <h5 class="card-title">Task Analytics</h5>
                <p class="card-text">Track your productivity and completed tasks over time.</p>
            </div>
        </div>
    </div>
</div>

@endsection 
