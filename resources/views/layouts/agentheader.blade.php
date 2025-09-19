<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Courier Management System</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../Agent_dashboard/img/favicon0.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Libraries Stylesheet -->
    <link href="Agent_dashboard/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="Agent_dashboard/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link href="Agent_dashboard/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="Agent_dashboard/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
      
        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="../agentdashboard" class="navbar-brand mx-4 mb-3">
                    <img src="Agent_dashboard/img/logo.svg" width="100%" alt="">
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="../Agent_dashboard/img/user.png" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                       

                        <span>Agent</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="../agentdashboard" class="nav-item nav-link active"><i class="fa fa-dashboard me-2"></i>Dashboard</a>
                    
                    <a href="../agent_newcourier" class="nav-item nav-link"><i class="fas fa-clipboard-list me-2"></i>New Courier</a>
                    <a href="../courierview_agent" class="nav-item nav-link"><i class="fas fa-shipping-fast me-2"></i>All Courier</a>
                    <a href="../billcourier_agent" class="nav-item nav-link"><i class="fas fa-file-invoice me-2"></i>Bill</a>
                   
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <?php
      
        $agent_id = session('agent_id');
        $agent_name = DB::table('agents')->where('id', $agent_id)->select('Fname')->first()->Fname;
        ?>
        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0" style="height: 60px">
                <a href="dashboard" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars test"></i>
                </a>
                
                <div class="navbar-nav align-items-center ms-auto">
                   
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="d-none d-lg-inline-flex">{{ $agent_name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="../editagentprofile/{{$agent_id}}" class="dropdown-item">Profile</a>

                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                            
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                      
                       
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->


            <!-- Content Start  -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light text-center rounded p-4">
                  
                       
                   
                    @yield('agentcontent')
                </div>
            </div>
            <!-- Content End -->


    

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Courier Management System</a>, All Right Reserved. 
                        </div>
                        
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="Agent_dashboard/lib/chart/chart.min.js"></script>
    <script src="Agent_dashboard/lib/easing/easing.min.js"></script>
    <script src="Agent_dashboard/lib/waypoints/waypoints.min.js"></script>
    <script src="Agent_dashboard/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="Agent_dashboard/lib/tempusdominus/js/moment.min.js"></script>
    <script src="Agent_dashboard/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="Agent_dashboard/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="Agent_dashboard/js/main.js"></script>
</body>

</html>