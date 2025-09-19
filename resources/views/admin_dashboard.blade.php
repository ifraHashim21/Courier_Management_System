@extends('layouts.adminheader')
@section('admincontent')
<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="card cards card-2 couries" style="width: 18rem;">
                <div class="card-body">
                  <h1 class="card-title"><i class="fas fa-user-tie fa-2x text-primary"></i>&nbsp; &nbsp; TOTAL AGENTS</h1>
                  <h1 class="card-text mt-3 couriescount">{{$totalagent}}</h1>
                  <a href="Agents" class="btn btn-primary mt-3">Details</a>
                </div>
              </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="card cards card-2 couries" style="width: 18rem;">
                <div class="card-body">
                  <h1 class="card-title"><i class="fas fa-shipping-fast fa-2x text-primary"></i>&nbsp; &nbsp; TOTAL COURIERS</h1>
                  <h1 class="card-text mt-3 couriescount">{{$totalcourier}}</h1>
                  <a href="veiwcourier" class="btn btn-primary mt-3">Details</a>
                </div>
              </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="card cards card-2 couries" style="width: 18rem;">
                <div class="card-body">
                  <h1 class="card-title"><i class="fas fa-inbox fa-2x text-primary"></i>&nbsp; &nbsp; TOTAL CONTACTS</h1>
                  <h1 class="card-text mt-3 couriescount">{{$totalcontact}}</h1>
                  <a href="veiwcontact" class="btn btn-primary mt-3">Details</a>
                </div>
              </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="card cards card-2 couries" style="width: 18rem;">
                <div class="card-body">
                  <h1 class="card-title"><i class="far fa-address-card fa-2x text-primary"></i>&nbsp; &nbsp; TOTAL USERS</h1>
                  <h1 class="card-text mt-3 couriescount">{{$totalusers}}</h1>
                  <a href="veiwuser" class="btn btn-primary mt-3">Details</a>
                </div>
              </div>
            
        </div>
    </div>
</div>

@endsection