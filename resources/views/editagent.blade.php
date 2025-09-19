@extends('layouts.adminheader')
@section('admincontent')
 <!-- Favicon -->
 <link href="../Admin_dashboard/img/favicon.ico" rel="icon">
 <!-- Libraries Stylesheet -->
 <link href="../Admin_dashboard/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
 <link href="../Admin_dashboard/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
 <!-- Customized Bootstrap Stylesheet -->
  <link href="../Admin_dashboard/css/bootstrap.min.css" rel="stylesheet">
<!-- Template Stylesheet -->
 <link href="../Admin_dashboard/css/style.css" rel="stylesheet">






<div class="container">
  <div class="row">
    <div class="align-items-center w-50" style="margin: 0 auto;">
<form action="{{URL::TO('updatedata',$agentdata->id)}}" method="post"> 
@csrf
<h2> UPDATE AGENT </h2>

  <div class="mb-3">
    <label for="fname" class="form-label">First Name</label>
<input type="text" id="fname" name="fname" value="{{$agentdata->Fname}}" class="form-control"> 
<span style="color: red;"> @error ('fname') {{$message}} @enderror </span>
  </div>
  <div class="mb-3">  
    <label for="lname" class="form-label">Last Name</label> 
<input type="text" id="lname"  name="lname"  value="{{$agentdata->Lname}}" class="form-control"> 
<span style="color: red;"> @error ('lname') {{$message}} @enderror </span>
  </div>
<div class="mb-3">
  <label for="number" class="form-label">Number</label>
<input type="text" id="number"  name="unumber"   value="{{$agentdata->Number}}" class="form-control"> 
<span style="color: red;"> @error ('unumber') {{$message}} @enderror </span>
</div>
<div class="mb-3">
  <label for="pass" class="form-label">Password</label>
<input type="text" id="pass"  name="upass"   value="{{$agentdata->Password}}" class="form-control"> 
<span style="color: red;"> @error ('upass') {{$message}} @enderror </span>
</div>
<button class="btn btn-success mt-3">  UPDATE   </button>


</form>
</div>
  </div>
</div>













 <!-- JavaScript Libraries -->
 <script src="../Admin_dashboard/lib/chart/chart.min.js"></script>
 <script src="../Admin_dashboard/lib/easing/easing.min.js"></script>
 <script src="../Admin_dashboard/lib/waypoints/waypoints.min.js"></script>
 <script src="../Admin_dashboard/lib/owlcarousel/owl.carousel.min.js"></script>
 <script src="../Admin_dashboard/lib/tempusdominus/js/moment.min.js"></script>
 <script src="../Admin_dashboard/lib/tempusdominus/js/moment-timezone.min.js"></script>
 <script src="../Admin_dashboard/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
 <!-- Template Javascript -->
 <script src="../Admin_dashboard/js/main.js"></script>

@endsection