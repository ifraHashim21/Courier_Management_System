@extends('layouts.agentheader')
@section('agentcontent')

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
        <th scope="col">ACTION</th>
        
      </tr>
    </thead>
    <tbody>
      @foreach($cagents as $a)
      <tr class="">
        
      <th scope="row">{{$a->id}}</th>
      <td>{{$a->sender_name}}</td>
      <td>{{$a->sender_number}}</td>
      <td>{{$a->sender_email}}</td>
      <td>{{$a->receiver_name}}</td>
      <td>{{$a->receiver_number}}</td>
      <td>{{$a->receiver_email}}</td>
      <td>{{$a->courier}}</td>
      <td>{{$a->pick_address}}</td> 
      <td>{{$a->deliver_address}}</td> 
      <td>{{$a->agent}}</td> 
      <td>{{$a->message}}</td> 
      <td>{{$a->Track_id}}</td> 
      <td>{{$a->Total_Amount}}</td> 
      <td>{{$a->Status}}</td> 

      <td> <a href="editcourieragent/{{$a->id}}"><i class="fa fa-pencil-square-o" style="font-size:40px;color:green"></i></a> 
      </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>







@endsection