


@extends('layouts.agentheader')
@section('agentcontent')

<div class="container">
    <div class="row ">
        <div class="align-items-center mb-4 w-25" style="margin: 0 auto;">
     
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card cards card-2 couries" style="width: 18rem;">
                <div class="card-body">
                  <h1 class="card-title"><i class="fas fa-shipping-fast fa-1x text-primary"></i>&nbsp; TOTAL COURIERS</h1>
                  <h1 class="card-text mt-3 couriescount">{{$totalcourier1}}</h1>
                  <a href="courierview_agent" class="btn btn-primary mt-3">Details</a>
                </div>
              </div>
        </div>
       
 
    </div>
</div>

</div>


@endsection