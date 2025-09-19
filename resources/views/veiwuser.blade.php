@extends('layouts.adminheader')
@section('admincontent')

<h1 id="courier_heading" class="mb-5">Users Details</h1>
<div class="table-responsive">
<div class="table-responsive">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">ID</th>
        <th scope="col">NAME</th>
        <th scope="col">EMAIL</th>
        <th scope="col">PASSWORD</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $f)
      <tr class="">
        
      <th scope="row">{{$f->id}}</th>
      <td>{{$f->name}}</td>
      <td>{{$f->email}}</td>
      <td>{{$f->password}}</td>

     
      
      </tr>
      @endforeach
    </tbody>
  </table>
</div>








@endsection