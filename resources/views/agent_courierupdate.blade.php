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
<form action="{{URL::TO('updatecourieragent',$agentcourierdata->id)}}" method="post"> 
@csrf
<h2> UPDATE COURIER </h2>

    <div class="mb-3">
        <label for="status1" class="form-label">Status</label>
        <select name="status" id="status1" class="form-control">
            <option value="{{$agentcourierdata->Status}}" selected disabled>{{$agentcourierdata->Status}}</option>
           
            <option value="Rejected">Rejected</option>
            <option value="Dispatched">Dispatched</option>
            
            <option value="Shipped">Shipped</option>
            <option value="Returned">Returned</option>
        </select>
        

        <span style="color: red;"> @error ('status') {{$message}} @enderror </span>
      </div>
   
    
    <div class="mb-3">
        <label for="total_amount" class="form-label">Total Amount</label>
        <input type="text" name="total_amount"  value="{{$agentcourierdata->Total_Amount}}" class="form-control" id="total_amount">
        <span style="color: red;"> @error ('total_amount') {{$message}} @enderror </span>
      </div>

<button class="btn btn-success mt-3">  UPDATE   </button>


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