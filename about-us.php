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
    /* ── Why Choose Us Feature Cards ── */
    .why-choose-features {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      margin-top: 40px;
    }
    .why-feature-card {
      flex: 1;
      min-width: 220px;
      background: #fff;
      border-radius: 15px;
      padding: 40px 25px 35px;
      text-align: center;
      box-shadow: 0 5px 25px rgba(0,0,0,0.08);
      transition: all 0.35s ease;
      border: 1px solid #f0f0f0;
      position: relative;
      overflow: hidden;
    }
    .why-feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(135deg, #60c1f8, #4fa8e0);
      transform: scaleX(0);
      transition: transform 0.35s ease;
    }
    .why-feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(96,193,248,0.2);
      border-color: #60c1f8;
    }
    .why-feature-card:hover::before {
      transform: scaleX(1);
    }
    .why-feature-icon {
      font-size: 48px;
      margin-bottom: 20px;
      display: block;
      line-height: 1;
    }
    .why-feature-card h4 {
      font-size: 18px;
      font-weight: 500;
      margin-bottom: 12px;
      color: #222;
    }
    .why-feature-card p {
      font-size: 15px;
      color: #666;
      line-height: 1.7;
      margin: 0;
    }
    .why-choose-subtitle {
      text-align: center;
      font-size: 17px;
      color: #555;
      max-width: 700px;
      margin: 0 auto 10px;
      line-height: 1.7;
    }

    /* ── Guiding Quote ── */
    .guiding-quote-section {
      padding: 30px 0;
    }
    .guiding-quote {
      background: linear-gradient(135deg, #60c1f8 0%, #4fa8e0 100%);
      padding: 55px 40px;
      text-align: center;
      border-radius: 15px;
      margin: 0 auto;
      max-width: 850px;
      box-shadow: 0 10px 40px rgba(96,193,248,0.25);
      position: relative;
    }
    .guiding-quote::before,
    .guiding-quote::after {
      content: '"';
      font-size: 120px;
      color: rgba(255,255,255,0.15);
      position: absolute;
      font-family: Georgia, serif;
      line-height: 1;
    }
    .guiding-quote::before {
      top: 10px;
      left: 25px;
    }
    .guiding-quote::after {
      content: '"';
      bottom: -20px;
      right: 25px;
    }
    .guiding-quote p {
      font-size: 22px;
      color: #fff;
      font-style: italic;
      font-weight: 600;
      line-height: 1.6;
      margin: 0;
      position: relative;
      z-index: 1;
    }
    .guiding-quote .quote-label {
      display: block;
      font-size: 14px;
      font-weight: 400;
      font-style: normal;
      margin-top: 15px;
      color: rgba(255,255,255,0.8);
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    /* ── Vision & Mission Cards ── */
.vm-card{
    position: relative;
    background: linear-gradient(135deg,#56b4e9,#6dc8f7);
    border-radius: 25px;
    padding: 55px 45px;
    overflow: hidden;
    min-height: 420px;
    transition: 0.4s ease;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.vm-card:hover{
    transform: translateY(-8px);
}

.vm-card:before{
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    top: -60px;
    right: -60px;
}

.vm-card:after{
    content: "";
    position: absolute;
    width: 120px;
    height: 120px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
    bottom: -40px;
    left: -40px;
}

.vm-content{
    position: relative;
    z-index: 2;
}

.vm-icon{
    width: 75px;
    height: 75px;
    margin: 0 auto 25px;
    border-radius: 50%;
    background: rgba(255,255,255,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    color: #fff;
}

.vm-content h3{
    font-size: 28px;
    font-weight: 500;
    color: #fff;
    margin-bottom: 22px;
}

.vm-content p{
    font-size: 17px;
    line-height: 1.9;
    color: #fff;
    margin-bottom: 0;
}

.vm-highlight{
    margin-top: 25px;
    font-weight: 600;
    font-size: 18px;
    color: #fff;
}

@media(max-width:767px){

    .vm-card{
        min-height: auto;
        padding: 40px 25px;
        margin-bottom: 25px;
    }

    .vm-content h3{
        font-size: 28px;
    }

    .vm-content p{
        font-size: 15px;
    }

}

    /* ── C.A.R.E.S. Philosophy ── */
    .cares-container {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: center;
      margin-top: 40px;
    }
    .cares-card {
      flex: 1;
      min-width: 180px;
      max-width: 220px;
      background: #fff;
      border-radius: 15px;
      padding: 35px 20px 30px;
      text-align: center;
      box-shadow: 0 5px 25px rgba(0,0,0,0.08);
      transition: all 0.35s ease;
      border-top: 4px solid #60c1f8;
      position: relative;
    }
    .cares-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 15px 35px rgba(96,193,248,0.18);
    }
    .cares-letter {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #60c1f8 0%, #4fa8e0 100%);
      color: #fff;
      font-size: 28px;
      font-weight: 800;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 18px;
      box-shadow: 0 4px 15px rgba(96,193,248,0.3);
    }
    .cares-card h4 {
      font-size: 18px;
      font-weight: 700;
      color: #222;
      margin-bottom: 10px;
    }
    .cares-card p {
      font-size: 14px;
      color: #666;
      line-height: 1.6;
      margin: 0;
    }

    /* ── Responsive ── */
    @media (max-width: 767px) {
      .why-choose-features {
        gap: 15px;
      }
      .why-feature-card {
        min-width: 100%;
      }
      .cares-card {
        min-width: 140px;
        max-width: 100%;
      }
      .cares-container {
        gap: 15px;
      }
      .guiding-quote {
        padding: 40px 25px;
      }
      .guiding-quote p {
        font-size: 18px;
      }
      .guiding-quote::before,
      .guiding-quote::after {
        font-size: 80px;
      }
      .vm-card {
        min-height: auto;
        padding: 35px 25px;
        margin-bottom: 20px;
      }
    }
	.hb-headcontent {
		text-align: left;
	}
.hb-sectionspace{
	padding: 50px 0;
}
  </style>
</head>

<body class="hb-home hb-homeone">

  <div id="hb-wrapper" class="hb-wrapper hb-haslayout">
    <?php include 'header.php'; ?>

    <div id="hb-innerbanner" class="hb-innerbanner hb-haslayout">
      <div class="container">
        <div class="row">
          <div class="col-xs-12">
            <div class="hb-innerbanner-area">
              <div class="hb-bannarheading">
                <h1>About Us</h1>
              </div>
              <ul class="list-unstyled hb-breadcrumb">
                <li><a href="./">Home</a></li>
                <li>about us</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <main id="hb-main" class="hb-main hb-haslayout">

      <!-- ════════════════════════════════════════════════════════════
           ABOUT VELANTIS & OUR STORY
           ════════════════════════════════════════════════════════════ -->
<section id="about-velantis" class="hb-paradisecenter hb-sectionspace hb-haslayout">
  <div class="container">
    <div class="row d-flex align-items-center">
<div class="hb-sectiontitle">
            <h2>
              <span>Doctor-led.</span>
              About Velantis
            </h2>
          </div>
      <!-- Left Image -->
      <div class="col-xs-12 col-md-6">
        <div class="hb-paradisecenter-area hb-haslayout">
          <figure class="hb-aboutusvideo">
            <img src="velantisdermatology-img/hospital.webp" 
                 alt="Velantis Dermatology"
                 style="width:100%; border-radius:20px; box-shadow:0 10px 35px rgba(0,0,0,0.08);">
          </figure>
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-xs-12 col-md-6">
        <div class="hb-sectionhead">

          

          <div class="hb-headcontent">

            <h3 style="font-size:32px; font-weight:700; line-height:1.4; margin-bottom:20px;">
              Science-driven. Built on integrity.
            </h3>

            <div class="hb-description">

              <p style="line-height:1.9; margin-bottom:18px;">
                Velantis Dermatology is a science-driven skin clinic focused on ethical and personalized dermatology care. Led by experienced professionals, we provide advanced treatments for skin, hair and aesthetic concerns with transparency and precision. Trusted by patients seeking the Best Dermatologist in Chennai, our clinic delivers safe, evidence-based and results-focused care.
              </p>

              <p style="line-height:1.9; margin-bottom:18px;">
                Ethical dermatology care is built on clinical expertise, transparency and trust. 
              </p>

              <p style="margin-bottom:30px; color:#60c1f8; font-weight:600; font-style:italic;">
                Providing Trusted Dermatology care to patients across Chennai.
              </p>

             

            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
<section id="about-velantis" class="hb-paradisecenter">
  <div class="container">
    <div class="row d-flex align-items-center">

      <!-- Left Image -->
    

      <!-- Right Content -->
      <div class="col-xs-12 col-md-6">
        <div class="hb-sectionhead">

          

          <div class="hb-headcontent">

    

            <div class="hb-description">

            

              <h3 id="our-story" style="margin-bottom:18px;">
                Our Story
              </h3>

              <p style="line-height:1.9; margin-bottom:18px;">
                Velantis Dermatology was founded to create a science-driven dermatology space where ethical care and clinical expertise come before trends. 
              </p>

              <p style="line-height:1.9; margin-bottom:18px;">
                Established by Dr. Janani Sree C M and Anu Murugan, Velantis combines advanced dermatology treatments with personalized care. 
              </p>

              <p style="line-height:1.9;">
               Today, it is trusted by patients seeking the Best Dermatologist in Chennai, a reliable Skin Specialist in Chennai, and advanced care from a leading Skin Clinic Chennai.
              </p>

            </div>
          </div>

        </div>
      </div>
  <div class="col-xs-12 col-md-6">
        <div class="hb-paradisecenter-area hb-haslayout">
          <figure class="hb-aboutusvideo">
            <img src="velantisdermatology-img/hospital-img.webp" 
                 alt="Velantis Dermatology"
                 style="width:100%; border-radius:20px; box-shadow:0 10px 35px rgba(0,0,0,0.08);">
          </figure>
        </div>
      </div>
    </div>
  </div>
</section>


      <!-- ════════════════════════════════════════════════════════════
           GUIDING QUESTION QUOTE
           ════════════════════════════════════════════════════════════ -->
      <div class="guiding-quote-section hb-haslayout">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <div class="guiding-quote">
                <p>Is this what's best for the patient?
                  <span class="quote-label">— The question that guides every consultation, treatment &amp; decision at Velantis</span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ════════════════════════════════════════════════════════════
           WHY CHOOSE VELANTIS
           ════════════════════════════════════════════════════════════ -->
      <section id="why-choose-velantis" class="hb-whychooseus hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-sm-offset-0 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead">
                <div class="hb-sectiontitle">
                  <h2><span>Why Choose</span>
                    Why Choose Velantis
                  </h2>
                </div>
              </div>
              <p class="why-choose-subtitle">Expert-Led Dermatology Care Designed Around You</p>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-12">
              <div class="why-choose-features">

                <div class="why-feature-card">
                  <span class="why-feature-icon">👨‍⚕️</span>
                  <h4>Expert Dermatologist</h4>
                  <p>Treatments guided by experienced dermatology professionals focused on clinical precision and patient safety.</p>
                </div>

                <div class="why-feature-card">
                  <span class="why-feature-icon">🔬</span>
                  <h4>Advanced Dermatology Technology</h4>
                  <p>Modern equipment and evidence-based procedures designed for effective skin and hair treatments.</p>
                </div>

                <div class="why-feature-card">
                  <span class="why-feature-icon">🎯</span>
                  <h4>Personalized Treatment Plans</h4>
                  <p>Customized care solutions based on your skin type, condition and long-term skin goals.</p>
                </div>

                <div class="why-feature-card">
                  <span class="why-feature-icon">🤝</span>
                  <h4>Ethical & Transparent Care</h4>
                  <p>Honest consultations, medically appropriate recommendations and patient-first treatment practices.</p>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ════════════════════════════════════════════════════════════
           MEET OUR TEAM
           ════════════════════════════════════════════════════════════ -->
<section id="hb-team" class="hb-team hb-sectionspace hb-bg hb-haslayout">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-8 col-md-offset-2">
        <div class="hb-sectionhead">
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
        <div id="our-doctor" class="col-xs-12 col-sm-6 col-md-6">
          <div class="hb-teambox">
            <figure class="hb-teamimg">
              <img src="velantisdermatology-img/janani.webp" alt="Dr Janani Sree C M - Best Dermatologist in Chennai">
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
        <div id="our-management" class="col-xs-12 col-sm-6 col-md-6">
          <div class="hb-teambox">
            <figure class="hb-teamimg">
              <img src="velantisdermatology-img/anu.webp" alt="Ms Anu Murugan - Co-Founder Velantis Dermatology">
            </figure>

            <div class="hb-teamcontent"
              style="cursor:pointer"
              onclick="showDoctor(
              'Ms Anu Murugan',
              'Co-Founder & Chief Operating Officer',
              'velantisdermatology-img/anu-2.webp',
              `With an MBA in Hospitality Management certified by Alagappa University, she brings a unique combination of operational thinking, branding experience, and strategic clarity to the clinic's foundation and day-to-day systems.<br><br>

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

      <!-- ════════════════════════════════════════════════════════════
           VISION & MISSION
           ════════════════════════════════════════════════════════════ -->
     <section id="vision-mission" class="hb-team hb-sectionspace hb-haslayout">
    <div class="container">

        <div class="row">
            <div class="col-xs-12">
                <div class="hb-sectionhead text-center mb-50">
                    <div class="hb-sectiontitle">
                        <h2>
                            <span>Our Foundation</span>
                            Vision & Mission
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <!-- Vision -->
            <div class="col-xs-12 col-sm-6 col-md-6">
                <div class="vm-card">

                    <div class="vm-content">

                        <div class="vm-icon">
                            👁
                        </div>

                        <h3>Our Vision</h3>

                        <p>
                           To become the most trusted destination for ethical, science-driven and personalized dermatology care while setting higher standards in patient safety, clinical excellence and transparency.
                        </p>

                        <!-- <div class="vm-highlight">
                            Redefining dermatology from reactive skin care to proactive skin health.
                        </div> -->

                    </div>

                </div>
            </div>

            <!-- Mission -->
            <div class="col-xs-12 col-sm-6 col-md-6">
                <div class="vm-card">

                    <div class="vm-content">

                        <div class="vm-icon">
                            ✚
                        </div>

                        <h3>Our Mission</h3>

                        <p>
                            To provide advanced evidence-based dermatological treatments through experienced professionals, modern technology and structured care systems focused on long-term skin health and patient confidence.
                        </p>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
      <!-- ════════════════════════════════════════════════════════════
           C.A.R.E.S. PHILOSOPHY
           ════════════════════════════════════════════════════════════ -->
      <section id="our-values" class="hb-sectionspace hb-haslayout">
        <div class="container">
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-8 col-md-offset-2">
              <div class="hb-sectionhead">
                <div class="hb-sectiontitle">
                  <h2><span>Our Values</span>
                    The C.A.R.E.S. Philosophy
                  </h2>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-12">
              <div class="cares-container">

                <div class="cares-card">
                  <div class="cares-letter">C</div>
                  <h4>Compassion</h4>
                  <p>We treat every patient with empathy and respect.</p>
                </div>

                <div class="cares-card">
                  <div class="cares-letter">A</div>
                  <h4>Accessibility</h4>
                  <p>Care that's inclusive, affordable, and approachable.</p>
                </div>

                <div class="cares-card">
                  <div class="cares-letter">R</div>
                  <h4>Rigor</h4>
                  <p>Evidence-based treatments backed by science.</p>
                </div>

                <div class="cares-card">
                  <div class="cares-letter">E</div>
                  <h4>Excellence</h4>
                  <p>Consistent quality through structured systems.</p>
                </div>

                <div class="cares-card">
                  <div class="cares-letter">S</div>
                  <h4>Support</h4>
                  <p>Empowering patients with knowledge and trust.</p>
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

    </main>
    <?php include 'footer.php'; ?>
    <span id="back-top" class="text-center rounded-circle fa fa-angle-up"></span>

  </div>

  <script src="js/vendor/jquery-library.js"></script>
  <script src="js/vendor/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/isotope.pkgd.js"></script>
  <script src="js/isotop.js"></script>
  <script src="js/html5lightbox.js"></script>
  <script src="js/countTo.js"></script>
  <script src="js/appear.js"></script>
  <script src="js/main.js"></script>
</body>

</html>