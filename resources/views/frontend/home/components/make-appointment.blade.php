<section id="appointment" data-stellar-background-ratio="3">
    <div class="container">
         <div class="row">

              <div class="col-md-6 col-sm-6">
                   <img src="{{ asset('assets/images/bg/pharmacy.jpg') }}" class="img-responsive" alt="Make an Appointment" style="width: 100%; height: auto; border-radius: 8px;">
              </div>

              <div class="col-md-6 col-sm-6">
                   <!-- CONTACT FORM HERE -->
                   <form id="appointment-form" role="form" method="post" action="#">

                        <!-- SECTION TITLE -->
                        <div class="section-title wow fadeInUp" data-wow-delay="0.4s">
                             <h2>Make an appointment</h2>
                        </div>

                        <div class="wow fadeInUp" data-wow-delay="0.8s">
                             <div class="col-md-6 col-sm-6">
                                  <label for="name">Name</label>
                                  <input type="text" class="form-control" id="name" name="name" placeholder="Full Name">
                             </div>

                             <div class="col-md-6 col-sm-6">
                                  <label for="email">Email</label>
                                  <input type="email" class="form-control" id="email" name="email" placeholder="Your Email">
                             </div>

                             <div class="col-md-6 col-sm-6">
                                  <label for="date">Select Date</label>
                                  <input type="date" name="date" value="" class="form-control">
                             </div>

                             <div class="col-md-6 col-sm-6">
                                  <label for="select">Select Department</label>
                                  <select class="form-control">
                                       <option>General Health</option>
                                       <option>Cardiology</option>
                                       <option>Dental</option>
                                       <option>Medical Research</option>
                                  </select>
                             </div>

                             <div class="col-md-12 col-sm-12">
                                  <label for="telephone">Phone Number</label>
                                  <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone">
                                  <label for="Message">Additional Message</label>
                                  <textarea class="form-control" rows="5" id="message" name="message" placeholder="Message"></textarea>
                                  <button type="submit" class="form-control" id="cf-submit" name="submit">Submit Button</button>
                             </div>
                        </div>
                  </form>
              </div>

         </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const appointmentForm = document.getElementById('appointment-form');
    
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const date = document.querySelector('input[name="date"]').value;
            const department = document.querySelector('select.form-control').value;
            const message = document.getElementById('message').value.trim();
            
            if (!name || !email) {
                alert('Please fill in name and email');
                return;
            }
            
            const appointmentMessage = `
Date Requested: ${date || 'Not specified'}
Department: ${department}
Additional Notes: ${message || 'None'}
            `.trim();
            
            // Send to Facebook Messenger via n8n
            fetch('https://n8n.sdgh.info/webhook/website-messages', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    senderName: name,
                    senderEmail: email,
                    senderPhone: phone,
                    message: appointmentMessage,
                    messageType: 'appointment',
                    sourceUrl: window.location.href
                })
            }).then(response => response.json())
              .then(data => {
                  alert('Thank you! Your appointment request has been sent. We will contact you shortly.');
                  appointmentForm.reset();
              })
              .catch(error => {
                  console.error('Error:', error);
                  alert('There was an error sending your request. Please try again.');
              });
        });
    }
});
</script>
