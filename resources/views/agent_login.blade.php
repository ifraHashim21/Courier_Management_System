@extends('layouts.themeheader')

@section('themecontent')



 <section class="vh-100">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <h3 class="mb-5 fs-1 fw-bold">Agent Login</h3>
            <form action="{{URL::TO('agentdashboard')}}" method="POST">
              @csrf
            <div class="form-outline mb-4">
              <input type="email"  placeholder="email" name="email" class="form-control form-control-lg" />
              
            </div>

            <div class="form-outline mb-4">
              <input type="password" placeholder="Password" name="pass" class="form-control form-control-lg" />
           
            </div>

          

            <button class="btn btn-primary btn-lg btn-block" type="submit">Login</button>
          </form>
            @if(session('loginmessage'))
            <div class="d-flex justify-content-center">
            <div class="alert alert-danger w-50 mt-3" role="alert">
            {{session('loginmessage')}}
            </div>
            </div>
            @endif
           
          </div>
        </div>
      </div>
    </div>
  </div>
</section>





    @endsection


    


    