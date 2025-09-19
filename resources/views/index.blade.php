@extends('layouts.themeheader')

@section('themecontent')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- For Courier Alert --}}
@if(session('ordermessage2')&& session('track_id'))
<script>
  Swal.fire({
  title: "{{session('ordermessage2')}}",
  text: "Your Courier Tracking ID: {{session('track_id')}}",
  icon: "success"
});

</script>

@endif

{{-- For Contact Alert --}}
@if(session('contactinsert'))
<script>
  Swal.fire({
  title: "FeedBack Submit",
  text: "{{session('contactinsert')}}",
  icon: "success"
});

</script>

@endif

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero d-flex align-items-center">
    <div class="container">
      <div class="row gy-4 d-flex justify-content-between">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h2 data-aos="fade-up">Your Lightning Fast Delivery Partner</h2>
          <p data-aos="fade-up" data-aos-delay="100">At our company we go beyond shipping packages  we're in the business of connecting people and dreams. With a focus on reliability, every delivery is a promise to bring your aspirations closer. Join us in creating a world where trust knows no boundaries. Your dreams, delivered.</p>
          @if (session('Search'))
          <div class="alert alert-danger text-center" role="alert">
            {{session('Search')}}
          </div>
          
            
          @endif
          <form action="{{URL::TO('search')}}" method="post" class="form-search d-flex align-items-stretch mb-3" data-aos="fade-up" data-aos-delay="200">
            @csrf
            <input type="text" class="form-control" name="usersearch" placeholder="Search Your Tracking ID">
            <button type="submit"  class="btn btn-primary">Search</button>
            </form>

          <div class="row gy-4" data-aos="fade-up" data-aos-delay="400">

            <div class="col-lg-3 col-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
                <p>Clients</p>
              </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
                <p>Projects</p>
              </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="1453" data-purecounter-duration="1" class="purecounter"></span>
                <p>Support</p>
              </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-6">
              <div class="stats-item text-center w-100 h-100">
                <span data-purecounter-start="0" data-purecounter-end="32" data-purecounter-duration="1" class="purecounter"></span>
                <p>Workers</p>
              </div>
            </div><!-- End Stats Item -->

          </div>
        </div>

        <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
          <img src="theme/assets/img/hero-img.svg" class="img-fluid mb-3 mb-lg-0" alt="">
        </div>

      </div>
    </div>
  </section><!-- End Hero Section -->

  <main id="main">

    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services">
      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-cart-flatbed"></i></div>
            <div>
              <h4 class="title">Label creation</h4>
              <p class="description"> Automated creation of shipping labels. This can save businesses time and money by eliminating the need to manually create labels.</p>
              <a href="" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
          <!-- End Service Item -->

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-truck"></i></div>
            <div>
              <h4 class="title">Pickup scheduling</h4>
              <p class="description"> Scheduling of courier pickups. This can help businesses ensure that their shipments are picked up on time and delivered on schedule.</p>
              <a href="" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div>                             
              <h4 class="title">Reporting</h4>
              <p class="description"> Generation of reports on shipping data. This can help businesses track the performance of their shipping operations and identify areas.</p>
              <a href="" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>
    </section><!-- End Featured Services Section -->

    <!-- ======= About Us Section ======= -->
    <section id="about" class="about pt-0">
      <div class="container" data-aos="fade-up">

        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start order-lg-last order-first">
            <img src="theme/assets/img/about.jpg" class="img-fluid" alt="">
            <a href="https://www.youtube.com/watch?v=LXb3EKWsInQ" class="glightbox play-btn"></a>
          </div>
          <div class="col-lg-6 content order-last  order-lg-first">
            <h3>About Us</h3>
            <p>
            At Courier Management, our mission is to provide unparalleled courier services with a commitment to reliability, speed, and customer satisfaction. We strive to bridge distances and connect businesses by ensuring swift and secure deliveries.
            </p>
            <ul>
              <li data-aos="fade-up" data-aos-delay="100">
                <i class="bi bi-diagram-3"></i>
                <div>
                  <h5>Advanced Technology</h5>
                  <p>Utilizing state-of-the-art technology, we have streamlined our operations to provide real-time tracking, instant notifications, and a user-friendly experience.</p>
                </div>
              </li>
              <li data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-fullscreen-exit"></i>
                <div>
                  <h5>Customer-Centric Approach</h5>
                  <p> Your satisfaction is our priority. Our customer support team is available around the clock to address your queries and concerns.</p>
                </div>
              </li>
              <li data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-broadcast"></i>
                <div>
                  <h5>Global Reach</h5>
                  <p> Whether it's local or international shipping, we have a vast network that enables us to reach every corner of the globe</p>
                </div>
              </li>
            </ul>
          </div>
        </div>

      </div>
    </section><!-- End About Us Section -->

    <!-- ======= Services Section ======= -->
    <section id="service" class="services pt-0">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <span>Our Services</span>
          <h2>Our Services</h2>

        </div>

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/storage-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Storage</a></h3>
        <p>Choose  our company for secure storage solutions. Our facilities cater to your short-term or long-term storage needs. With top-notch security, your goods are in safe hands. Trust us for efficient storage tailored to your requirements.</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/logistics-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Logistics</a></h3>
<p>Courier Management offers efficient logistics solutions. From transportation to warehousing, our services ensure a smooth supply chain. With advanced technology and a dedicated team, we optimize operations for reliable and seamless logistics.</p>            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/cargo-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Cargo</a></h3>
          <p>At our company we excel in swift and secure global cargo transportation. Choose us for reliable logistics, ensuring your shipments reach their destination efficiently.</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/trucking-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Trucking</a></h3>
              <p>Our expert trucking services ensure the timely and secure transportation of your goods. Whether it's local or long-distance hauling, we have a fleet of modern trucks and a skilled team to handle your cargo efficiently. Trust us for reliable and on-time deliveries.</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/packaging-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Packaging</a></h3>
<p>Trust our company for top-notch packing services. Our expert team ensures the safety of your cargo, employing efficient packing techniques for both delicate and bulk shipments. Count on us for reliable packaging that exceeds industry standards, providing a secure journey for your goods</p>            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="card">
              <div class="card-img">
                <img src="theme/assets/img/warehousing-service.jpg" alt="" class="img-fluid">
              </div>
              <h3><a href="" class="stretched-link">Warehousing</a></h3>
          <p>Discover efficient warehousing at Courier Management. Our modern facilities streamline storage and distribution. From inventory management to order fulfillment, we ensure secure and organized warehousing for your goods.</p>
            </div>
          </div><!-- End Card Item -->

        </div>

      </div>
    </section><!-- End Services Section -->

    <!-- ======= Call To Action Section ======= -->
    <section id="call-to-action" class="call-to-action">
      <div class="container" data-aos="zoom-out">

        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h3>Call To Action</h3>
<p>Provide your team with a centralized courier management platform, providing secure access to shipment information, tracking updates, and customer communication tools, enhancing collaboration and efficiency.</p>            <a class="cta-btn" href="#">Call To Action</a>
          </div>
        </div>

      </div>
    </section><!-- End Call To Action Section -->

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
      <div class="container">

        <div class="row gy-4 align-items-center features-item" data-aos="fade-up">

          <div class="col-md-5">
            <img src="theme/assets/img/features-1.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-md-7">
            <h3>Streamline Your Courier Operations with Precision</h3>
            <p class="fst-italic">
            Our robust courier management system streamlines your courier operations, ensuring efficiency and accuracy. Manage bookings, track shipments, receive payment confirmations, and maintain data integrity.


            </p>
            <ul>
              <li><i class="bi bi-check"></i> Unleash the Power of Efficient Courier Management</li>
              <li><i class="bi bi-check"></i> Your Courier Management Solution for Enhanced Efficiency</li>
              <li><i class="bi bi-check"></i> Experience Seamless Integration for Unified Courier Management</li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item" data-aos="fade-up">
          <div class="col-md-5 order-1 order-md-2">
            <img src="theme/assets/img/features-2.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-md-7 order-2 order-md-1">
            <h3>Streamlined Courier Management for Seamless Delivery</h3>
            <p class="fst-italic">
            Optimize your courier routes with our advanced route optimization engine. Minimize delivery time, reduce fuel consumption, and enhance customer satisfaction, ensuring timely and cost-effective deliveries.
            </p>
            <p>
            Efficiently manage your courier operations with our cutting-edge courier management system. Our secure and user-friendly platform streamlines the entire courier process, from booking and tracking to payment and customer updates.
            </p>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item" data-aos="fade-up">
          <div class="col-md-5">
            <img src="theme/assets/img/features-3.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-md-7">
<h3>Experience Unparalleled Courier Management for Transparent and Trusted Operations</h3>       
<p>Gain complete transparency into your courier operations with our audit trails and tamper-proof records. Maintain secure and accessible data, ensuring customer trust and compliance with regulatory requirements.</p>            <ul>
              <li><i class="bi bi-check"></i> Courier Management Made Effortless</li>
              <li><i class="bi bi-check"></i>  Experience Seamless Integration for Unified Courier Management</li>
              <li><i class="bi bi-check"></i> Experience Unparalleled Courier Management for Transparent and Trusted Operations</li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item" data-aos="fade-up">
          <div class="col-md-5 order-1 order-md-2">
            <img src="theme/assets/img/features-4.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-md-7 order-2 order-md-1">
          <h3> Our courier management system helps you track your shipments and ensure timely delivery.</h3> 
                     <p class="fst-italic">
                     In today's world, global trade is a critical supply chain. To get goods and services from one country to another, a good courier management system is essential.
            </p>
            <p>
            You can track your shipments in real-time, giving you complete information about their status.Our system offers secure transactions, ensuring the safety of your data. Our system offers seamless communication, allowing you to easily connect with your customers.
            </p>
          </div>
        </div>
        <!-- Features Item -->

      </div>
    </section>
    <!-- End Features Section -->

    {{-- Place a Order --}}

    <section id="Placeorder">
  <div class="container" data-aos="fade-up">
    <div class="section-header">
      <span>Place A Order</span>
      <h2>Place A Order</h2>

    </div>
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5 col-xl-4"><img src="theme/assets/img/team/courierboy.png" height="700px" width="100%" alt="..." />
       <b> <h5 class="text-danger">Place A Order</h5>
        <h2>Best place to Ship your Courier Safe And <br> Secure</h2>
        <p class="text-muted">Avialable for you 24/7</p></b>
      </div>
      <div class="col-md-6 col-lg-5 col-xl-4">

        
        <form class="row" method="POST" action="{{URL::TO('/orderplaced')}}">
          @csrf
          <div class="mb-3">
            <input type="text" placeholder="Sender Name" name="sender_name" class="form-control mt-3">
            <span style="color: red;"> @error ('sender_name') {{$message}} @enderror </span>
          </div>
          <div class="mb-3">
            <input type="text" placeholder="Sender Number" name="sender_number"  class="form-control mt-3">
            <span style="color: red;"> @error ('sender_number') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">
            <input type="text" placeholder="Sender Email" name="sender_email"  class="form-control mt-3">
            <span style="color: red;"> @error ('sender_email') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">
            <input type="text" placeholder="Receiver Name" name="receiver_name" class="form-control mt-3">
            <span style="color: red;"> @error ('receiver_name') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">

            <input type="text" placeholder="Receiver number" name="receiver_number"  class="form-control mt-3">
            <span style="color: red;"> @error ('receiver_number') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">

            <input type="text" placeholder="Receiver Email" name="receiver_email"  class="form-control mt-3">
            <span style="color: red;"> @error ('receiver_email') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">

            <input type="text" placeholder="Whats the Courier" name="courier"  class="form-control mt-3">
            <span style="color: red;"> @error ('courier') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">

            <input type="text" placeholder="Address to pick the Courier" name="paddress"  class="form-control mt-3">
            <span style="color: red;"> @error ('paddress') {{$message}} @enderror </span>

          </div>
          <div class="mb-3">

            <input type="text" placeholder="Address to Deliver the Courier" name="daddress"  class="form-control mt-3">
            <span style="color: red;"> @error ('daddress') {{$message}} @enderror </span>

          </div>

          <div class="mb-3">

            <Select name="agent" class="form-control form-quriar-control">
              <option value="" selected>Select your Agent</option>
              @foreach($agentfororder as $r)

              <option value="{{$r->Fname}}">{{$r->Fname}}</option>

              @endforeach


            </Select>
            <span style="color: red;"> @error ('agent') {{$message}} @enderror </span>

          </div>

          <div class="mb-5">
            <textarea class="form-control form-quriar-control is-invalid border-400" name="message" placeholder="Any Extra Message" style="height: 150px"></textarea>
            <span style="color: red;"> @error ('message') {{$message}} @enderror </span>

          </div>

          @if (Route::has('login'))
                    @auth

                    <div class="d-grid">
                      
            <button class="btn btn-primary" >Place Order<i class="fas fa-paper-plane ms-2"></i></button>
          </div>
                    
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                    Login First
                    </a>
                      
                    @endif
              
            @endif



           
        </form>
      </div>
    </div>
  </div>
</section>

    {{-- End Place a Order --}}

   <!-- ======= Contact Section ======= -->
<section id="contact" class="contact">
  <div class="container" data-aos="fade-up">

    <div>
    <div class="section-header">
          <span>Contact us</span>
          <h2>Contact us</h2>

        </div>
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14479.610514492117!2d67.024241!3d24.867175!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e6b1566c46f%3A0x65318f4eb62c7aa8!2sAptech%20Computer%20Education%20Garden%20Center!5e0!3m2!1sen!2s!4v1701215317484!5m2!1sen!2s" style="border:0; width: 100%; height: 340px;" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
     
    </div><!-- End Google Maps -->

    <div class="row gy-4 mt-4">

      <div class="col-lg-4">

        <div class="info-item d-flex">
          <i class="bi bi-geo-alt flex-shrink-0"></i>
          <div>
            <h4>Location:</h4>
            <p>APWA Complex,
              1st Floor, Agha Khan 3 Rd
              Garden East Saddar Town <br>
              Karachi, Sindh Pakistan</p>
          </div>
        </div><!-- End Info Item -->

        <div class="info-item d-flex">
          <i class="bi bi-envelope flex-shrink-0"></i>
          <div>
            <h4>Email:</h4>
            <p>Couriermanagementsystem@outlook.com</p>
          </div>
        </div><!-- End Info Item -->

        <div class="info-item d-flex">
          <i class="bi bi-phone flex-shrink-0"></i>
          <div>
            <h4>Call:</h4>
            <p>+92 5589 55488 55</p>
          </div>
        </div><!-- End Info Item -->

      </div>

      <div class="col-lg-8">
        
        <form action="{{URL::TO('/insertcontact')}}" method="post">
          @csrf
          <div class="row">
            <div class="col-md-6 form-group">
              <input type="text" name="contactname" class="form-control" id="name" placeholder="Your Name">
              <span style="color: red;"> @error ('contactname') {{$message}} @enderror </span>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <input type="email" class="form-control" name="contactemail" id="email" placeholder="Your Email">
              <span style="color: red;"> @error ('contactemail') {{$message}} @enderror </span>
            </div>
          </div>
          <div class="form-group mt-3">
            <input type="text" class="form-control" name="contactsubject" id="subject" placeholder="Subject">
            <span style="color: red;"> @error ('contactsubject') {{$message}} @enderror </span>
          </div>
          <div class="form-group mt-3">
            <textarea class="form-control" name="contactmessage" rows="5" placeholder="Message"></textarea>
            <span style="color: red;"> @error ('contactmessage') {{$message}} @enderror </span>
          </div>
     
          <div class="text-center">
            <button class="mt-3 contact1">Send Message</button>
          </div>
      
        </form>
        {{-- @if(session('contactinsert'))

<div class="d-flex justify-content-center">
        <div class="alert alert-primary mt-3 w-50 text-center" role="alert">
        {{session('contactinsert')}}
        
        </div>
      </div>
        @endif --}}
      </div><!-- End Contact Form -->

    </div>

  </div>
</section><!-- End Contact Section -->
    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
      <div class="container">

        <div class="slides-1 swiper" data-aos="fade-up">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="theme/assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Saul Goodman</h3>
                <h4>Ceo &amp; Founder</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  "courier management system is a great investment for any business. It's easy to use, affordable, and reliable. I would highly recommend it to anyone looking to improve their courier management operations."                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="theme/assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  "courier management system has made my life so much easier. I used to spend hours tracking shipments manually, but now I can do it all from one central location. I'm also able to keep my customers updated on the status of their orders, which has helped improve customer satisfaction."                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="theme/assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  "courier management system is scalable and reliable. It meets all of our needs and has helped us streamline our operations. I would recommend it to any large enterprise."                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="theme/assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  "courier management system is easy to use and has all the features I need to manage my shipments effectively. I would highly recommend it to anyone looking for a reliable and efficient solution."
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="theme/assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  "courier management system has saved me a lot of time and money. I used to have to track my shipments manually, but now I can do it all from one central location. I would recommend it to any small business owner."                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    <section id="faq" class="faq">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <span>Frequently Asked Questions</span>
          <h2>Frequently Asked Questions</h2>

        </div>

        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-10">

            <div class="accordion accordion-flush" id="faqlist">
<!-- # Faq item-->
            <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-3">
                    <i class="bi bi-question-circle question-icon"></i>
                    What is a courier management system?                  </button>
                </h3>
                <div id="faq-content-3" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body">
                  A courier management system is a software application that helps businesses track, manage, and optimize their courier shipments. It can automate many of the tasks involved in shipping, such as creating labels, scheduling pickups, and tracking shipments in transit. This can save businesses time and money, and it can also improve customer satisfaction by providing real-time shipment tracking information.                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-1">
                    <i class="bi bi-question-circle question-icon"></i>
                    What are the benefits of using a courier management system?                  </button>
                </h3>
                <div id="faq-content-1" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body">
                  Courier management systems can automate many of the tasks involved in shipping, which can free up employees to focus on more strategic activities.                  </div>
                </div>
              </div>
              <!-- # Faq item-->

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-2">
                    <i class="bi bi-question-circle question-icon"></i>
                    How can I choose the right courier management system for my business?                  </button>
                </h3>
                <div id="faq-content-2" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body">
                  The features you need Make sure the system has the features that you need to manage your shipping operations effectively                  </div>
                </div>
              </div>
              <!-- # Faq item-->

            

            </div>

          </div>
        </div>

      </div>
    </section><!-- End Frequently Asked Questions Section -->

  </main><!-- End #main -->

@endsection