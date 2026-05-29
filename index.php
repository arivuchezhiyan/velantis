<?php
require_once 'user-admin/secure/db_connect.php';

// Fetch the latest 3 published blog posts
$latest_posts = [];
$res = $conn->query("SELECT * FROM posts WHERE post_status = 'published' ORDER BY published_at DESC, created_at DESC LIMIT 3");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $latest_posts[] = $row;
    }
}
?>
<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include 'seo.php'; ?>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/icomoon.css">
  <link rel="stylesheet" href="css/icofont.css">
  <link rel="stylesheet" href="css/plugins.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/color.css">
  <link rel="stylesheet" href="css/responsive.css">
  <script src="js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>
  <link rel="icon" type="image/webp" href="velantisdermatology-img/favicon.webp">
  <style>
/* Mobile layout: icon left, text right */
@media (max-width: 767px) {
  .hb-paradisecenterbox {
    display: flex;
    align-items: center;
    text-align: left;
    margin-bottom: 20px; /* spacing between items */
  }

  .hb-paradiseiconbox {
    flex: 0 0 80px; /* fixed width for icon */
    height: 80px;   /* height same as width for circle */
    display: flex;
    justify-content: center;
    align-items: center;
    margin-right: 15px;
  }

  .hb-paradiseiconbox i {
    font-size: 30px; /* adjust icon size */
  }

  .hb-paradisecontent {
    flex: 1;
  }

  .hb-paradisecontent h3 {
    font-size: 18px;
    margin-bottom: 5px;
  }

  .hb-paradisecontent p {
    font-size: 14px;
    margin: 0;
    line-height: 1.4;
  }
}
</style>
</head>

<body class="hb-home hb-homeone">

  <div id="hb-wrapper" class="hb-wrapper hb-haslayout">

    <?php include 'header.php'; ?>

    <?php include 'banner.php'; ?>



    <main id="hb-main" class="hb-main hb-haslayout">

      <section id="hb-paradisecenter" class="hb-paradisecenter hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-sm-offset-0 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead mb-50">
                <div class="hb-sectiontitle">
                  <h2><span>Greetings to </span>
                    Velantis Dermatology
                  </h2>
                </div>
                <div class="hb-headcontent">
                  <h2>Your Skin Deserves Expert Care Every Day!</h2>
                  <div class="hb-description">
                    <p>Velantis Dermatology – Best dermatologist in Chennai offering expert skin & hair care. Visit our trusted skin clinic with top specialists. </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="hb-paradisecenter-area hb-haslayout">

              <!-- Expert Dermatologists -->
              <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="hb-paradisecenterbox">
                  <span class="hb-paradiseiconbox">
                    <i class="ti-user"></i>
                  </span>
                  <div class="hb-paradisecontent">
                    <h3 class="hb-headingtree">Expert Dermatologists</h3>
                    <div class="hb-description">
                      <p>Board-certified specialists with training and expertise</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Proven Results -->
              <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="hb-paradisecenterbox">
                  <span class="hb-paradiseiconbox">
                    <i class="ti-clipboard"></i>
                  </span>
                  <div class="hb-paradisecontent">
                    <h3 class="hb-headingtree">Proven Results</h3>
                    <div class="hb-description">
                      <p>Thousands of successful procedures and satisfied patients</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Personalised Care -->
              <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="hb-paradisecenterbox">
                  <span class="hb-paradiseiconbox">
                    <i class="ti-target"></i>
                  </span>
                  <div class="hb-paradisecontent">
                    <h3 class="hb-headingtree">Personalised Care</h3>
                    <div class="hb-description">
                      <p>Tailored treatments for your unique skin and wellness needs</p>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
      <section id="hb-services" class="hb-services v2 hb-sectionspace hb-bg hb-haslayout">
        <div class="container">
          <div class="row">
            <div class=" col-xs-12 col-sm-12 col-sm-offset-0 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead mb-50">
                <div class="hb-sectiontitle">
                  <h2 class="text-capitalize"><span>Hello to</span>
                    our services
                  </h2>
                </div>
              </div>
            </div>
            <div class="hb-servicesarea hb-haslayout">

              <!-- Medical Dermatology -->
              <div class="col-xs-12 col-sm-6 col-md-3">
                <div class="hb-servicebox">
                  <figure class="hb-serviceimg">
                    <img src="velantisdermatology-img/medical.webp" alt="Medical Dermatology">
                  </figure>
                  <div class="hb-servicecontent">
                    <h3 class="hb-headingtree">Medical Dermatology</h3>
                    <div class="hb-description">
                      <p> Expert care for acne, eczema & psoriasis by top skin specialists in Chennai.</p>
                    </div>
                    <a href="book-appointment" class="hb-btn">View More</a>
                  </div>
                </div>
              </div>

              <!-- Aesthetic Treatments -->
              <div class="col-xs-12 col-sm-6 col-md-3">
                <div class="hb-servicebox">
                  <figure class="hb-serviceimg">
                    <img src="velantisdermatology-img/aesthetic.webp" alt="Aesthetic Treatments">
                  </figure>
                  <div class="hb-servicecontent">
                    <h3 class="hb-headingtree">Aesthetic Treatments</h3>
                    <div class="hb-description">
                      <p> Laser, peel & anti-aging treatments from the best dermatologist in Chennai.</p>
                    </div>
                    <a href="book-appointment" class="hb-btn">View More</a>
                  </div>
                </div>
              </div>

              <!-- Hair & Scalp Care -->
              <div class="col-xs-12 col-sm-6 col-md-3">
                <div class="hb-servicebox">
                  <figure class="hb-serviceimg">
                    <img src="velantisdermatology-img/hair.webp" alt="Hair & Scalp Care">
                  </figure>
                  <div class="hb-servicecontent">
                    <h3 class="hb-headingtree">Hair & Scalp Care</h3>
                    <div class="hb-description">
                      <p>Solutions for hair thinning & alopecia at our skin clinic in Chennai.</p>
                    </div>
                    <a href="book-appointment" class="hb-btn">View More</a>
                  </div>
                </div>
              </div>

              <!-- Preventive Care -->
              <div class="col-xs-12 col-sm-6 col-md-3">
                <div class="hb-servicebox">
                  <figure class="hb-serviceimg">
                    <img src="velantisdermatology-img/preventive.webp" alt="Preventive Care">
                  </figure>
                  <div class="hb-servicecontent">
                    <h3 class="hb-headingtree">Preventive Care</h3>
                    <div class="hb-description">
                      <p>Regular skin & hair checkups by trusted skin specialists in <br>Chennai.</p>
                    </div>
                    <a href="book-appointment" class="hb-btn">View More</a>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section>


      <section id="hb-gallery" class="hb-gallery v2 v4 hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class=" col-xs-12 col-sm-12 col-sm-offset-0 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead mb-50">
                <div class="hb-sectiontitle">
                  <h2><span>Wellness Center</span>
                    Our Treatments
                  </h2>
                </div>
              </div>
            </div>
            <div class=" col-xs-12">
              <div class="hb-gallery-area">
                <div class="hb-portfolio-head hb-haslayout">
                  <ul id="hb-filterbale-nav" class="hb-filterbale-nav option-set">
                    <li><a class="active" data-filter="*" href="javascript:void(0);">ALL TREATMENTS</a></li>
                    <li><a data-filter=".skin" href="javascript:void(0);">Skin</a></li>
                    <li><a data-filter=".hair" href="javascript:void(0);">Hair</a></li>
                    <li><a data-filter=".body" href="javascript:void(0);">Body</a></li>

                  </ul>
                </div>
                <div id="filter-masonry" class="hb-portfolio-content hb-haslayout">
                  <div class="masonry-grid skin">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/1.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Skin Lightening Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid skin">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/2.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Pigmentation Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid skin">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/3.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Anti-Ageing Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid skin">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/4.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Botox Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid skin">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/5.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Acne Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid hair">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/6.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>PRP Hair Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid hair">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/7.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Hair Loss Treatment</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid hair">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/8.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Laser Hair Removal</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid hair">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/9.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Hair Rejuvenation</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid body">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/10.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Stretch Mark Removal</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid body">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/11.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Laser Body Hair Removal</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                  <div class="masonry-grid body">
                    <div class="hb-project">
                      <figure class="hb-galleryimg">
                        <img src="velantisdermatology-img/treatments/12.png" alt="images description">
                        <figcaption class="hb-gallerycontent">
                          <ul class="list-unstyled hb-roundicon">
                            <li><a href="book-appointment" class="hb-g-icon hover1"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>

                          </ul>
                          <h3>Body Rejuvenation</h3>

                        </figcaption>
                      </figure>
                    </div>
                  </div>
                </div>
                <div class="text-center">
                  <a href="book-appointment" class="hb-btn text-uppercase">Book an appointment</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    <!-- Team Section -->
<section id="hb-team" class="hb-team hb-sectionspace hb-bg hb-haslayout">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-8 col-md-offset-2">
        <div class="hb-sectionhead mb-50">
          <div class="hb-sectiontitle">
            <h2>
              <span>Greetings</span>
              Meet Our Team
            </h2>
          </div>
        </div>
      </div>

      <div class="hb-teamarea hb-haslayout">

        <!-- Doctor 1 -->
        <div class="col-xs-12 col-sm-6 col-md-6">
          <div class="hb-teambox">
            <figure class="hb-teamimg">
              <img src="velantisdermatology-img/janani.webp" alt="Dr Janani">
            </figure>

            <div class="hb-teamcontent"
              style="cursor:pointer"
              onclick="showDoctor(
              'Dr. Janani Sree C M',
              'Founder & Chief Consultant Dermatologist',
              'velantisdermatology-img/janani-2.png',
              `Dr. Janani earned her MD in Dermatology from Sri Ramachandra Medical College, Chennai, an institution renowned for its academic excellence in India. Her extensive training laid the foundation for her deep expertise in dermatological science.<br><br>

              Driven by a commitment to elevating skin health, Dr. Janani established Velantis Dermatology with a clear mission: to provide science-backed, ethical care. At the core of her practice is an unwavering dedication to clinical integrity and fostering long-term skin wellness.<br><br>

              Through Velantis, Dr. Janani Sree C M is dedicated to setting a new standard for how skin is understood, treated, and respected, guiding her patients toward optimal skin health.`
              )">

              <h3 class="hb-headingtree">
                Dr. Janani Sree C M
                <span style="color:#000">
                  Founder & Chief Consultant Dermatologist
                </span>
              </h3>
            </div>
          </div>
        </div>

        <!-- Doctor 2 -->
        <div class="col-xs-12 col-sm-6 col-md-6">
          <div class="hb-teambox">
            <figure class="hb-teamimg">
              <img src="velantisdermatology-img/anu.webp" alt="Ms Anu">
            </figure>

            <div class="hb-teamcontent"
              style="cursor:pointer"
              onclick="showDoctor(
              'Ms Anu Murugan',
              'Co-Founder & Chief Operating Officer',
              'velantisdermatology-img/anu-2.webp',
              `With an MBA in Hospitality Management certified by Alagappa University, she brings a unique combination of operational thinking, branding experience, and strategic clarity to the clinic foundation and day-to-day systems.<br><br>

              Her journey began in the digital space, where she built and managed large-scale content and social media ecosystems, giving her deep insight into how people perceive trust, expertise, and authenticity.<br><br>

              Anu's core strength lies in creating structured systems from scratch — aligning the right people, processes, and outcomes to ensure consistent, high-quality care. She manages branding, operations, execution teams, and patient experience design, ensuring that every detail.`
              )">

              <h3 class="hb-headingtree">
                Ms Anu Murugan
                <span style="color:#000">
                  Co-Founder & Chief Operating Officer
                </span>
              </h3>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Popup Modal -->
<div id="doctorModal" class="doctor-modal">
  <div class="doctor-modal-content">

    <span class="close-btn" onclick="closeDoctorModal()">&times;</span>

    <div class="doctor-popup-wrapper">

      <div class="doctor-popup-image">
        <img id="doctorImage" src="" alt="">
      </div>

      <div class="doctor-popup-content">
        <h2 id="doctorName"></h2>
        <h4 id="doctorRole"></h4>
        <p id="doctorDescription"></p>
      </div>

    </div>

  </div>
</div>

<style>
.doctor-modal{
  display:none;
  position:fixed;
  z-index:9999;
  left:0;
  top:0;
  width:100%;
  height:100%;
  overflow:auto;
  background:rgba(0,0,0,0.7);
  padding:30px;
}

.doctor-modal-content{
  background:#fff;
  margin:auto;
  max-width:900px;
  border-radius:15px;
  position:relative;
  overflow:hidden;
  animation:popup .3s ease;
}

@keyframes popup{
  from{
    transform:scale(.8);
    opacity:0;
  }
  to{
    transform:scale(1);
    opacity:1;
  }
}

.close-btn{
  position:absolute;
  right:20px;
  top:15px;
  font-size:35px;
  cursor:pointer;
  z-index:99;
}

.doctor-popup-wrapper{
  display:flex;
  flex-wrap:wrap;
}

.doctor-popup-image{
  flex:1;
  min-width:300px;
}

.doctor-popup-image img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.doctor-popup-content{
  flex:1;
  padding:40px;
}

.doctor-popup-content h2{
  margin-bottom:10px;
  font-size:32px;
}

.doctor-popup-content h4{
  margin-bottom:20px;
  color:#777;
  font-size:18px;
}

.doctor-popup-content p{
  line-height:1.8;
  color:#444;
}

@media(max-width:768px){

  .doctor-popup-content{
    padding:25px;
  }

  .doctor-popup-content h2{
    font-size:24px;
  }

}
</style>

<script>
function showDoctor(name, role, image, description){

  document.getElementById("doctorName").innerHTML = name;
  document.getElementById("doctorRole").innerHTML = role;
  document.getElementById("doctorImage").src = image;
  document.getElementById("doctorDescription").innerHTML = description;

  document.getElementById("doctorModal").style.display = "block";
}

function closeDoctorModal(){
  document.getElementById("doctorModal").style.display = "none";
}

window.onclick = function(event){
  let modal = document.getElementById("doctorModal");

  if(event.target == modal){
    modal.style.display = "none";
  }
}
</script>

<section id="hb-team" class="hb-team hb-sectionspace hb-haslayout" style="padding-bottom:0px;">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-8 col-md-offset-2">
        <div class="hb-sectionhead mb-50">
          <div class="hb-sectiontitle">
            <h2>
              <span>Our</span>
             Instagram Reels
            </h2>
          </div>
        </div>
      </div>

      <div class="hb-teamarea hb-haslayout">

        <div class="instagram-video-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
            
            <div class="video-item">
                <iframe src="https://www.instagram.com/reel/DSSXDcVkir0/embed" width="100%" height="550" frameborder="0" scrolling="no" allowtransparency="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
            </div>

            <div class="video-item">
                <iframe src="https://www.instagram.com/reel/DSunrqpElt_/embed" width="100%" height="550" frameborder="0" scrolling="no" allowtransparency="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
            </div>

            <div class="video-item">
                <iframe src="https://www.instagram.com/reel/DYrmXNAB3Uk/embed" width="100%" height="550" frameborder="0" scrolling="no" allowtransparency="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
            </div>

            <div class="video-item">
                <iframe src="https://www.instagram.com/reel/DYWE8WtRPhB/embed" width="100%" height="550" frameborder="0" scrolling="no" allowtransparency="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
            </div>

        </div>

      </div>
    </div>
  </div>
</section>


      <section id="hb-blog" class="hb-blog v4 hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class=" col-xs-12 col-sm-12 col-sm-offset-0 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead">
                <div class="hb-sectiontitle">
                  <h2><span>From The Blog</span>
                    Latest News &amp; Events
                  </h2>
                </div>
              </div>
            </div>
            <div class="hb-post-area">
              <?php if (empty($latest_posts)): ?>
                <div class="col-xs-12 text-center" style="padding: 30px 0;">
                  <p class="text-muted">No blog posts found.</p>
                </div>
              <?php else: ?>
                <?php foreach ($latest_posts as $post): 
                  $link = "blog/" . htmlspecialchars($post['post_slug']);
                  $img = !empty($post['image_path']) ? htmlspecialchars($post['image_path']) : 'https://via.placeholder.com/370x215?text=Velantis+Dermatology';
                  $date = date('M d, Y', strtotime($post['published_at'] ?? $post['created_at']));
                ?>
                  <div class="col-xs-12 col-sm-4">
                    <article class="hb-post" style="box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; background: #fff; margin-bottom: 20px; transition: transform 0.3s ease;">
                      <figure class="hb-postimage" style="margin: 0; height: 200px; overflow: hidden;">
                        <a href="<?php echo $link; ?>"><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($post['post_title']); ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover;"></a>
                      </figure>
                      <div class="hb-postcontent" style="padding: 20px;">
                        <div class="hb-posttitle" style="margin-bottom: 10px; height: 50px; overflow: hidden;">
                          <h3 style="font-size: 16px; margin: 0; line-height: 1.4; font-weight: 700; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><a href="<?php echo $link; ?>" style="color: #333; text-decoration: none;"><?php echo htmlspecialchars($post['post_title']); ?></a></h3>
                        </div>
                        <div class="hb-postmeta" style="font-size: 11px; color: #999; border-top: 1px solid #eee; padding-top: 10px;">
                          <span>Dr. Janani Sree C M | <?php echo $date; ?></span>
                        </div>
                      </div>
                    </article>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- <div id="hb-testimonial" class="hb-testimonial hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class=" col-sm-12 col-xs-12 col-xs-offset-0 col-md-8 col-md-offset-2">
              <div id="hb-testimonialslider" class="hb-testimonialslider owl-carousel hb-haslayout">
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>Been trying to get into skin care and aesthetics, and now Dr. Janani Sree is my go-to dermatologist. She suggested microneedling and it worked really well. The clinic is clean, and a great place for aesthetic treatments.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Anu M</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>I'm extremely satisfied with the care I received from Dr. Janani, the dermatologist. She took the time to understand my skin concerns and provided a thorough explanation of my treatment options.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Balaji Lakshmanan</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>Dr. Janani Sree is very caring and took time to listen to all my concerns. I visited Velantis Dermatology for my hair fall problem and she suggested GFC treatment.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Saravana</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>I have few skin tagsi came to met the Dr. She is very professional. Removed the tags in a painless way. Very good staff.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Rameshkumar Thrivikraman Nair</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>I visited Dr. Janani at Velantis Hospital for wart and callus removal. She provided excellent care and patiently listened to all my concerns.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Venkatesh Kittappa</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
                <div class="item">
                  <div class="hb-testimonialcontent">
                    <figure>
                      <img src="velantisdermatology-img/testimonial.webp" alt="image description">
                    </figure>
                    <div class="hb-description">
                      <p>Really had a great experience and wonderful guidance from Doctor Janani for my wife's consultation.</p>
                    </div>
                    <div class="hb-uthername">
                      <h3>Kevin Lonnel</h3>
                      <span class="hb-stars"><span></span></span>

                    </div>
                  </div>
                </div>
              </div>
              <div id="hb-testimonialsthumbslider" class="hb-testimonialsthumbslider hb-thumbs owl-carousel">
                <div class="item hb-thumb">
                  <figure><img src="velantisdermatology-img/testimonial-man.webp" alt="image description"></figure>
                </div>
                <div class="item hb-thumb">
                  <figure><img src="velantisdermatology-img/testimonial-man.webp" alt="image description"></figure>
                </div>
                <div class="item hb-thumb">
                  <figure><img src="velantisdermatology-img/testimonial-man.webp" alt="image description"></figure>
                </div>
                <div class="item hb-thumb">
                  <figure><img src="velantisdermatology-img/testimonial-women.webp" alt="image description"></figure>
                </div>
                <div class="item hb-thumb">
                  <figure><img src="velantisdermatology-img/testimonial-man.webp" alt="image description"></figure>
                </div>
              
              </div>
            </div>
          </div>
        </div>
      </div> -->
<div id="hb-innerbanner" class="hb-innerbanner hb-haslayout" style="background: linear-gradient(90deg, #1e3cfd 0%, #6fb1fc 100%); padding: 20px 0;">
    <div class="container">
        <div class="row align-items-center">
            <!-- Text Left -->
            <div class="col-12 col-md-8 mb-3 mb-md-0">
                <div class="hb-innerbanner-area" style="padding: 10px 30px; border-radius: 15px;">
                    <div class="hb-bannarheading">
                        <h3 style="color: #fff; font-size: 2rem; line-height: 1.4; text-align: left; text-md-left; margin: 0;">
                            Book today with Chennai’s trusted skin experts.
                        </h3>
                    </div>
                </div>
            </div>
            <!-- Button Right -->
            <div class="col-12 col-md-4 text-center text-md-right">
                <a href="book-appointment.php" class="hb-btn" style="background: #1f49eb;">Book an appointment</a>
            </div>
        </div>
    </div>
</div>

<style>
/* Responsive adjustments */
@media (max-width: 767px) {
    .hb-bannarheading h3 {
        font-size: 1.5rem;
        text-align: center;
    }
    .hb-innerbanner-area {
        padding: 15px 20px;
    }
    .hb-btn {
        width: 100%;
        text-align: center;
        padding: 1px 0;
    }
}
.hb-btn:hover {
    transform: translateY(-3px);
}
</style>

<!-- Optional: Make text slightly smaller on small screens -->
<style>
    @media (max-width: 767px) {
        .hb-bannarheading h3 {
            font-size: 1.3rem;
        }
    }
</style>
   <!-- <section id="hb-appointment" class="hb-appointment v4 hb-sectionspace hb-haslayout">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <div class="hb-sectionhead">
          <div class="hb-sectiontitle">
            <h2><span>Make an</span> Appointment</h2>
          </div>
        </div>
        <div class="hb-appointmentcontent">
          <h3>Experience the Velantis Difference</h3>
          <div class="hb-description">
            <p>Ready to receive world-class dermatological care? Book your consultation today and discover what makes us Chennai's premier choice for skin health.</p>
          </div>
          <div class="hb-btnarea">
            <a href="book-appointment" class="hb-btn">Book an appointment</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>    </main> -->

    <?php include 'footer.php'; ?>

    <span id="back-top" class="text-center rounded-circle fa fa-angle-up"></span>

  </div>

  <script src="js/vendor/jquery-library.js"></script>
  <script src="js/vendor/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/isotope.pkgd.js"></script>
  <script src="js/isotop.js"></script>
  <script src="js/countTo.js"></script>
  <script src="js/appear.js"></script>
  <script src="js/main.js"></script>
</body>

</html>