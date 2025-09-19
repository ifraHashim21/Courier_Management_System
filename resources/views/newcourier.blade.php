@extends('layouts.adminheader')
@section('admincontent')

    <div class="align-items-center mb-4 w-50" style="margin: 0 auto;">
        <h1 id="courier_heading">New Courier</h1>
        @if(session('Couriermessage'))
    <div class="alert alert-success" role="alert">
        {{session('Couriermessage')}}
    </div>
    @endif
            
      
    <form action="{{URL::TO('insertcourier')}}" method="POST">
        @csrf
        <input type="text" placeholder="Sender Name" name="sender_name" class="form-control mt-3">
        <span style="color: red;"> @error ('sender_name') {{$message}} @enderror </span>
        <input type="text" placeholder="Sender Number" name="sender_number"  class="form-control mt-3">
        <span style="color: red;"> @error ('send_number') {{$message}} @enderror </span>
        <input type="text" placeholder="Sender Email" name="sender_email"  class="form-control mt-3">
        <span style="color: red;"> @error ('sender_email') {{$message}} @enderror </span>
        <input type="text" placeholder="Receiver Name" name="receiver_name" class="form-control mt-3">
        <span style="color: red;"> @error ('receiver_name') {{$message}} @enderror </span>
        <input type="text" placeholder="Receiver number" name="receiver_number"  class="form-control mt-3">
        <span style="color: red;"> @error ('receiver_number') {{$message}} @enderror </span>
        <input type="text" placeholder="Receiver Email" name="receiver_email"  class="form-control mt-3">
        <span style="color: red;"> @error ('receiver_email') {{$message}} @enderror </span>
        <input type="text" placeholder="Whats the Courier" name="courier"  class="form-control mt-3">
        <span style="color: red;"> @error ('courier') {{$message}} @enderror </span>
        <input type="text" placeholder="Address to pick the Courier" name="paddress"  class="form-control mt-3">
        <span style="color: red;"> @error ('paddress') {{$message}} @enderror </span>
        <input type="text" placeholder="Address to Deliver the Courier" name="daddress"  class="form-control mt-3">
        <span style="color: red;"> @error ('daddress') {{$message}} @enderror </span>
        <select name="agent" class="form-control mt-3 bg-white" id="" >
            <option  value="" disabled selected>Select your Agent</option>
            @foreach($viewagent as $vg)

<option  value="{{$vg->Fname}}">{{$vg->Fname}}</option>


            @endforeach

        </select>
        <span style="color: red;"> @error ('agent') {{$message}} @enderror </span>
        <div>
        <textarea class="form-control mt-3" name="message" placeholder="Any Extra Message" rows="7"></textarea>
        <span style="color: red;"> @error ('message') {{$message}} @enderror </span>
        </div>
        <button class="btn btn-primary mt-3"> Add Courier</button>
    </form>
    </div>


   
   

@endsection