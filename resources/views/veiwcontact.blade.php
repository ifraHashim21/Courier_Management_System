@extends('layouts.adminheader')
@section('admincontent')
<h1 id="courier_heading" class="mb-5">Contact Details</h1>
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">NAME</th>
        <th scope="col">EMAIL</th>
        <th scope="col">SUBJECT</th>
        <th scope="col">MESSAGE</th>
        <th scope="col">ACTION</th>
      </tr>
    </thead>
    <tbody>
      @foreach($contactdata as $f)
      <tr class="">
        
      <th scope="row">{{$f->id}}</th>
      <td>{{$f->name}}</td>
      <td>{{$f->email}}</td>
      <td>{{$f->subject}}</td>
      <td>{{$f->message}}</td> 
      <th>  <a href="contactdelete/{{$f->id}}" class="btn btn-danger">DELETE</a> </th>
      
      </tr>
      @endforeach
    </tbody>
  </table>
</div>



@endsection


