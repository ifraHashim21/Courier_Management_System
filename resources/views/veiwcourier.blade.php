@extends('layouts.adminheader')
@section('admincontent')


<H1 id="courier_heading" class="mb-5">Courier Details</H1>
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Sender&nbsp;Name</th>
        <th scope="col">SENDER&nbsp;NUMBER</th>
        <th scope="col">SENDER&nbsp;EMAIL</th>
        <th scope="col">RECEIVER&nbsp;NAME</th>
        <th scope="col">RECEIVER&nbsp;NUMBER</th>
        <th scope="col">RECEIVER&nbsp;EMAIL</th>
        <th scope="col">COURIER</th>
        <th scope="col">PICK&nbsp;ADDRESS</th>
        <th scope="col">DELIVER&nbsp;ADDRESS </th>
        <th scope="col">AGENT</th>
        <th scope="col">MESSAGE</th>
        <th scope="col">TRACKING&nbsp;ID</th>
        <th scope="col">TOTAL&nbsp;AMOUNT</th>
        <th scope="col">STATUS</th>
        <th scope="col">ACTION </th>
        <th scope="col">ACTION </th>
        
      </tr>
    </thead>
    <tbody>
      @foreach($viewcourier as $f)
      <tr class="">
        
      <th scope="row">{{$f->id}}</th>
      <td>{{$f->sender_name}}</td>
      <td>{{$f->sender_number}}</td>
      <td>{{$f->sender_email}}</td>
      <td>{{$f->receiver_name}}</td>
      <td>{{$f->receiver_number}}</td>
      <td>{{$f->receiver_email}}</td>
      <td>{{$f->courier}}</td>
      <td>{{$f->pick_address}}</td> 
      <td>{{$f->deliver_address}}</td> 
      <td>{{$f->agent}}</td> 
      <td>{{$f->message}}</td> 
      <td>{{$f->Track_id}}</td>
      <td>{{$f->Total_Amount}}</td>  
      <td>{{$f->Status}}</td> 


    
    <td> <a href="editcourier/{{$f->id}}"><i class="fa fa-pencil-square-o" style="font-size:40px;color:green"></i></a> 
        </td>
       
        
        
      <td> <a href="courierdelete/{{$f->id}}"><i class='fas fa-trash-alt' style='font-size:40px;color:red'></i> </a>  </td>
  
      
      </tr>
      @endforeach
    </tbody>
  </table>
</div>



@endsection