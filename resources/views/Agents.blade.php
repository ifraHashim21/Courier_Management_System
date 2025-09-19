@extends('layouts.adminheader')
@section('admincontent')
<!-- Button trigger modal -->
<div class="d-flex justify-content-start">
<button type="button" class="btn btn-primary mb-5" data-bs-toggle="modal" data-bs-target="#Modal_agent">
    Creat Agent
  </button>
</div>
  <!-- Modal -->
  <div class="modal fade" id="Modal_agent">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header text-center">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Create Agent</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
        </div>
        <div class="modal-body text-center">
            
            <form action="{{URL::TO('insertagent')}}" method="POST">
                @csrf
                <input type="text" placeholder="First Name" class="form-control  mt-3" name="fname">
                <span style="color: red;"> @error ('fname') {{$message}} @enderror </span>
                <input type="text" placeholder="Last Name" class="form-control  mt-3" name="lname">
                <span style="color: red;"> @error ('lname') {{$message}} @enderror </span>
                <input type="email" placeholder="Email" class="form-control  mt-3" name="uemail">
                <span style="color: red;"> @error ('uemail') {{$message}} @enderror </span>
                <input type="number" placeholder="Phone Number" class="form-control  mt-3" name="unumber">
                <span style="color: red;"> @error ('unumber') {{$message}} @enderror </span>
                <div>
                <input type="password" placeholder="Password" class="form-control  mt-3" name="upass">
                <span style="color: red;"> @error ('upass') {{$message}} @enderror </span>
              </div>
                <button href="" class="btn btn-primary mt-3">Submit</button>
            </form>
            
            
        </div>
        <div class="modal-footer">
          {{-- <button type="button" class="btn btn-primary">Add Agent</button> --}}
        </div>
      </div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">FIRST NAME</th>
          <th scope="col">LAST NAME</th>
          <th scope="col">EMAIL</th>
          <th scope="col">NUMBER</th>
          <th scope="col">PASSWORD</th>
          <th scope="col">ACTION</th>
          <th scope="col">ACTION</th>
        </tr>
      </thead>
      <tbody>
        @foreach($agentdata as $f)

        <tr class="">
          
        <th scope="row">{{$f->id}}</th>
        <td>{{$f->Fname}}</td>
        <td>{{$f->Lname}}</td>
        <td>{{$f->Email}}</td>
        <td>{{$f->Number}}</td> 
        <td>{{$f->Password}}</td> 
        <th>  <a href="editagent/{{$f->id}}" class="btn btn-success">UPDATE</a> </th>
        <th>  <a href="deleteagent/{{$f->id}}" class="btn btn-danger">DELETE</a> </th>

        
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  

@endsection