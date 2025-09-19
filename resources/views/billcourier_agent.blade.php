@extends('layouts.agentheader')
@section('agentcontent')

<H1 id="courier_heading" class="mb-5">Bill Details</H1>

<form action="{{URL::To('export-data_agent')}}" method="GET">
  @csrf
  
<div class="d-flex flex-row mb-3 justify-content-end">
<div class="input-group w-25 rounded-5">
  <span class="input-group-text w-50 rounded-5 text-center">Select Date</span>
  <input type="date" aria-label="Start Date" class="form-control rounded-2 w-25" name="start_date">
  
  <input type="date" aria-label="End Date" class="form-control rounded-2 w-25" name="end_date">
  
  
</div> &nbsp;
<button type="submit" class="btn btn-info">Download Report</button>
</div>
</form>

<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        
        <th scope="col">Sender&nbsp;Name</th>
        <th scope="col">Sender&nbsp;Number</th>
        <th scope="col">Receiver&nbsp;Name</th>
        <th scope="col">Receiver&nbsp;Number</th>
        <th scope="col">Pick&nbsp;Address</th>
        <th scope="col">Deliver&nbsp;Address </th>
    
        
      </tr>
    </thead>
    <tbody>
      @foreach($viewbill as $b)
      <tr class="">
     

      <th scope="row">{{$b->sender_name}}</th>
      <td>{{$b->sender_number}}</td>
      <td>{{$b->receiver_name}}</td>
      <td>{{$b->receiver_number}}</td>
      <td>{{$b->pick_address}}</td>
      <td>{{$b->deliver_address}}</td>
<td> </td>
        
  
      
      </tr>
      @endforeach
    </tbody>
  </table>
</div>





@endsection