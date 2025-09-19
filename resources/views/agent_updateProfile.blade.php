@extends('layouts.agentheader')
@section('agentcontent')
 <!-- Favicon -->
 <link href="../Agent_dashboard/img/favicon.ico" rel="icon">
 <!-- Libraries Stylesheet -->
 <link href="../Agent_dashboard/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
 <link href="../Agent_dashboard/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
 <!-- Customized Bootstrap Stylesheet -->
  <link href="../Agent_dashboard/css/bootstrap.min.css" rel="stylesheet">
<!-- Template Stylesheet -->
 <link href="../Agent_dashboard/css/style.css" rel="stylesheet">


 <div class="container">
    <div class="row">
        <div class="align-items-center w-50" style="margin: 0 auto;">
<h1>Agent Profile</h1>

@if (session('successmessage'))
    <div class="alert alert-success" role="alert">
       {{session('successmessage')}}
    </div>
    
@endif
<form method="POST" action="{{URL::TO('agent_update',$agentData->id)}}">
    @csrf

    <div class="form-group">
        <label for="name" class="mt-3">First Name:</label>
        <input type="text" class="form-control mt-3" id="name" name="Fname" value="{{ $agentData->Fname }}">
        <span style="color: red;"> @error ('fname') {{$message}} @enderror </span>
    </div>
    <div class="form-group">
        <label for="name" class="mt-3">Last Name:</label>
        <input type="text" class="form-control mt-3" id="name" name="Lname" value="{{ $agentData->Lname }}">
        <span style="color: red;"> @error ('lname') {{$message}} @enderror </span>
    </div>
    <div class="form-group">
        <label for="name" class="mt-3">Number:</label>
        <input type="text" class="form-control mt-3" id="name" name="Number" value="{{ $agentData->Number }}">
        <span style="color: red;"> @error ('unumber') {{$message}} @enderror </span>
    </div>
    
    <div class="form-group">
        <label for="password" class="mt-3">Password:</label>
        <input type="password" class="form-control" id="password" name="Password">
        <span style="color: red;"> @error ('upass') {{$message}} @enderror </span>
    </div>

  
    <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
</form>


        </div>
    </div>
 </div>









<!-- JavaScript Libraries -->
<script src="../Agent_dashboard/lib/chart/chart.min.js"></script>
<script src="../Agent_dashboard/lib/easing/easing.min.js"></script>
<script src="../Agent_dashboard/lib/waypoints/waypoints.min.js"></script>
<script src="../Agent_dashboard/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="../Agent_dashboard/lib/tempusdominus/js/moment.min.js"></script>
<script src="../Agent_dashboard/lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="../Agent_dashboard/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Template Javascript -->
<script src="../Agent_dashboard/js/main.js"></script>

@endsection