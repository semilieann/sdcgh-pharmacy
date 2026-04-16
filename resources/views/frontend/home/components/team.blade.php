<section id="team" data-stellar-background-ratio="1">
    <div class="container">
         <div class="row">

              <div class="col-md-6 col-sm-6">
                   <div class="about-info">
                        <h2 class="wow fadeInUp" data-wow-delay="0.1s">Our Doctors</h2>
                   </div>
              </div>

              <div class="clearfix"></div>

              @forelse($doctors as $doctor)
                   <div class="col-md-4 col-sm-6">
                        <div class="team-thumb wow fadeInUp" data-wow-delay="0.2s">
                             <img src="{{ $doctor->image ? asset('storage/' . $doctor->image) : asset('frontend/assets/images/team_1.jpg') }}" class="img-responsive" alt="{{ $doctor->name }}">

                                  <div class="team-info">
                                       <h3>{{ $doctor->name }}</h3>
                                       <p>{{ $doctor->specialization }}</p>
                                       <div class="team-contact-info">
                                            @if($doctor->phone)
                                                 <p><i class="fa fa-phone"></i> {{ $doctor->phone }}</p>
                                            @endif
                                            @if($doctor->email)
                                                 <p><i class="fa fa-envelope-o"></i> <a href="mailto:{{ $doctor->email }}">{{ $doctor->email }}</a></p>
                                            @endif
                                       </div>
                                       <ul class="social-icon">
                                            <li><a href="#" class="fa fa-linkedin-square"></a></li>
                                            <li><a href="#" class="fa fa-envelope-o"></a></li>
                                       </ul>
                                  </div>

                        </div>
                   </div>
              @empty
                   <div class="col-md-12">
                        <p class="text-center">No doctors available.</p>
                   </div>
              @endforelse
              
         </div>
    </div>
</section>