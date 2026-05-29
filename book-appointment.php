<!doctype html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book Appointment | Velantis Dermatology</title>

  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/icomoon.css">
  <link rel="stylesheet" href="css/icofont.css">
  <link rel="stylesheet" href="css/plugins.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/color.css">
  <link rel="stylesheet" href="css/responsive.css">

  <link rel="icon" type="image/webp" href="velantisdermatology-img/favicon.webp">

  <style>
    /*======================================
    BOOK APPOINTMENT PAGE STYLES
=======================================*/

    .hb-bookappointment {
      padding: 100px 0;
      background: #f8f9fc;
    }

    .hb-book-left {
      position: relative;
      text-align: center;
    }

    .hb-book-left img {
      width: 100%;
      max-width: 480px;
      border-radius: 30px;
      filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.12));
      animation: floatImg 4s ease-in-out infinite;
    }

    @keyframes floatImg {
      0% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-12px);
      }

      100% {
        transform: translateY(0px);
      }
    }

    .hb-book-left:before {
      content: '';
      position: absolute;
      top: 40px;
      left: 20px;
      width: 180px;
      height: 180px;
      background: linear-gradient(135deg, #2d4df5, #59b7ff);
      border-radius: 50%;
      opacity: 0.12;
      z-index: -1;
    }

    .hb-book-left:after {
      content: '';
      position: absolute;
      bottom: 40px;
      right: 20px;
      width: 120px;
      height: 120px;
      background: linear-gradient(135deg, #59b7ff, #2d4df5);
      border-radius: 50%;
      opacity: 0.10;
      z-index: -1;
    }

    .hb-appointment-card {
      background: #ffffff;
      padding: 50px;
      border-radius: 30px;
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
      position: relative;
      overflow: hidden;
    }

    .hb-appointment-card:before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 6px;
      background: linear-gradient(90deg, #2d4df5, #59b7ff);
    }

    .hb-appointment-card .hb-sectiontitle h2 {
      font-size: 32px;
      font-weight: 700;
      color: #1d2746;
      margin-bottom: 15px;
    }

    .hb-appointment-card .hb-sectiontitle span {
      display: block;
      color: #8b92b1;
      font-size: 20px;
      margin-bottom: 10px;
      font-style: italic;
    }

    .hb-appointment-card .hb-description p {
      color: #6d748d;
      font-size: 17px;
      line-height: 30px;
      margin-bottom: 35px;
    }

    .hb-contactusform .form-control {
      height: 50px;
      border-radius: 14px;
      border: 1px solid #e4e8f3;
      background: #f9fbff;
      padding: 0 20px;
      font-size: 15px;
      color: #1d2746;
      box-shadow: none;
      transition: all 0.3s ease;
    }

    .hb-contactusform textarea.form-control {
      height: 160px;
      padding-top: 18px;
      resize: none;
    }

    .hb-contactusform .form-control:focus {
      border-color: #2d4df5;
      background: #ffffff;
      box-shadow: 0 10px 25px rgba(45, 77, 245, 0.10);
    }

    .hb-contactusform .form-group {
      margin-bottom: 22px;
    }

    .hb-contactusform .hb-btn {
      min-width: 240px;
      height: 58px;
      line-height: 58px;
      border-radius: 50px;
      background: linear-gradient(90deg, #2d4df5, #59b7ff);
      border: none;
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(45, 77, 245, 0.25);
    }

    .hb-contactusform .hb-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(45, 77, 245, 0.35);
    }

    @media(max-width:991px) {

      .hb-book-left {
        margin-bottom: 50px;
      }

      .hb-appointment-card {
        padding: 35px;
      }

      .hb-appointment-card .hb-sectiontitle h2 {
        font-size: 36px;
      }

    }

    @media(max-width:767px) {

      .hb-bookappointment {
        padding: 70px 0;
      }

      .hb-appointment-card {
        padding: 25px;
        border-radius: 20px;
      }

      .hb-appointment-card .hb-sectiontitle h2 {
        font-size: 30px;
      }

    }
  </style>
</head>

<body class="hb-home hb-homeone">

  <div id="hb-wrapper" class="hb-wrapper hb-haslayout">

    <?php include 'header.php'; ?>

    <!-- Inner Banner -->
    <div id="hb-innerbanner" class="hb-innerbanner hb-haslayout">
      <div class="container">
        <div class="row">
          <div class="col-xs-12">
            <div class="hb-innerbanner-area">
              <div class="hb-bannarheading">
                <h1>Book Appointment</h1>
              </div>

              <ul class="hb-breadcrumb">
                <li><a href="./">Home</a></li>
                <li>Book Appointment</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Start -->
    <main id="hb-main" class="hb-main hb-haslayout">
      <section class="hb-bookappointment hb-haslayout">
        <div class="container">

          <div class="row d-flex align-items-center">

            <!-- Left Image -->
            <div class="col-xs-12 col-sm-5 col-md-5">

              <div class="hb-book-left">
                <img
                  src="velantisdermatology-img/happy-female-practitioner-showing-blank-digital-tablet-while-standing-against-blue-background.webp"
                  alt="Velantis Doctors" class="img-responsive">
              </div>

            </div>

            <!-- Right Form -->
            <div class="col-xs-12 col-sm-7 col-md-7">

              <div class="hb-appointment-card">

                <div class="hb-sectiontitle text-center mb-30">
                  <span>Request a Callback</span>
                  <h2>Book Your Appointment</h2>
                </div>

                <div class="hb-description text-center">
                  <p>
                    Fill out the form below and our team will contact you
                    within 24 hours to confirm your preferred appointment time.
                  </p>
                </div>

                <div class="hb-formtheme hb-contactusform">

                  <form id="leadForm" method="post">
                    <fieldset>
                      <div class="row">
                        <div class="col-xs-12 col-sm-6">
                          <div class="form-group">
                            <input type="text" id="name" name="fullname" class="form-control" placeholder="Full Name"
                              required>
                          </div>
                        </div>

                        <div class="col-xs-12 col-sm-6">
                          <div class="form-group">
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone Number"
                              required>
                          </div>
                        </div>

                        <div class="col-xs-12">
                          <div class="form-group">
                            <select id="service" name="concern" class="form-control" required>
                              <option value="" disabled selected>Select Concern</option>
                              <option>Skin Concern</option>
                              <option>Hair Concern</option>
                              <option>Nail Concern</option>
                              <option>Aesthetic Treatment</option>
                              <option>Dermatosurgery</option>
                              <option>General Consultation</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-xs-12 col-sm-6">
                          <div class="form-group">
                            <input type="text" name="appointment_date" class="form-control"
                              placeholder="Appointment Date" required onfocus="this.type='date'"
                              onblur="if(!this.value) this.type='text'">
                          </div>
                        </div>

                        <div class="col-xs-12 col-sm-6">
                          <div class="form-group">
                            <select name="appointment_time" class="form-control" required>
                              <option value="" disabled selected>Select Preferred Time</option>
                              <option>11:00 AM - 1:00 PM</option>
                              <option>1:00 PM - 3:00 PM</option>
                              <option>3:00 PM - 5:00 PM</option>
                              <option>5:00 PM - 8:00 PM</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-xs-12 text-center">
                          <button type="button" id="submitBtn" class="hb-btn">Book Appointment</button>
                        </div>
                      </div>
                    </fieldset>
                  </form>


                </div>

              </div>

            </div>

          </div>

        </div>
      </section>

    </main>

    <?php include 'footer.php'; ?>

  </div>

  <script src="js/vendor/jquery-library.js"></script>
  <script src="js/vendor/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/isotope.pkgd.js"></script>
  <script src="js/isotop.js"></script>
  <script src="js/fancybox.js"></script>
  <script src="js/countTo.js"></script>
  <script src="js/appear.js"></script>
  <script src="js/main.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const subBtn = document.getElementById('submitBtn');
      const leadForm = document.getElementById('leadForm');

      if (!subBtn || !leadForm) return;

      subBtn.addEventListener('click', async () => {
        // Validate form
        if (!leadForm.checkValidity()) {
          leadForm.reportValidity();
          return;
        }

        if (subBtn.disabled) return;

        const originalText = subBtn.textContent;
        subBtn.textContent = 'Processing...';
        subBtn.disabled = true;
        subBtn.style.opacity = '0.7';

        try {
          const response = await fetch('save-appointment', {
            method: 'POST',
            body: new FormData(leadForm)
          });

          const result = await response.json();
          console.log('Form submission result:', result);

          if (result.status === 'success') {
            // GTM push
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
              'event': 'form_submission',
              'form_id': 'leadForm',
              'form_name': 'Consultation Booking',
              'user_name': document.getElementById('name').value,
              'user_phone': document.getElementById('phone').value,
              'service': document.getElementById('service').value
            });

            // Redirect after small delay
            setTimeout(() => {
              window.location.href = 'thankyou.php';
            }, 100);
          } else {
            throw new Error(result.message || 'Server error');
          }

        } catch (error) {
          console.error('Error submitting form:', error);
          subBtn.disabled = false;
          subBtn.textContent = originalText;
          subBtn.style.opacity = '1';
          alert('Failed to submit form. ' + error.message);
        }
      });
    });
  </script>
</body>

</html>