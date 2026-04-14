<section class="navbar navbar-default navbar-static-top" role="navigation" id="navbar-main">
    <div class="container">

         <div class="navbar-header">
              <button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                   <span class="icon icon-bar"></span>
                   <span class="icon icon-bar"></span>
                   <span class="icon icon-bar"></span>
              </button>

              <!-- LOGO AND HOSPITAL NAME -->
              <a href="{{ route('frontend.home') }}" class="navbar-brand" style="display: flex; align-items: center; gap: 12px; white-space: nowrap;">
                   @php
                        $logoPath = readConfig('site_logo');
                        $logoUrl = assetImage($logoPath);
                   @endphp
                   <img src="{{ $logoUrl }}?v={{ time() }}" alt="Hospital Logo" style="height: 50px; width: auto; max-width: 70px; display: block !important; transition: all 0.3s ease;">
                   <span style="font-weight: 700; color: #0066b2; font-size: 14px;">Sto.Niño De Casipit Hospital</span>
              </a>
         </div>

         <!-- MENU LINKS -->
         <div class="collapse navbar-collapse">
              <ul class="nav navbar-nav navbar-right">
                   <li><a href="{{ route('frontend.home') }}">Home</a></li>
                   <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                   <li><a href="{{ route('frontend.services') }}">Services</a></li>
                   <li><a href="{{ route('frontend.doctors') }}">Doctors</a></li>
                   <li><a href="{{ route('frontend.shop') }}">Shop</a></li>
                   <li><a href="{{ route('frontend.news') }}">News</a></li>
                   <li><a href="{{ route('frontend.appointment') }}">Contact</a></li>
                   <li><a href="{{ route('login') }}">Login</a></li>
                   <li class="appointment-btn"><a href="#appointment">Make an appointment</a></li>
                          </ul>
         </div>

    </div>
</section>