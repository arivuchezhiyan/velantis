<div class="col-xs-12 col-sm-12 col-md-4 col-lg-3 pull-left sidebar-sticky-col offset-lg-2">
  <aside id="hb-sidebar" class="hb-sidebar hb-haslayout service">

    <div class="hb-widget hb-recentnews">
      <div class="row">
        <form id="leadForm" method="post">
          <fieldset>
            <div class="row">
              <div class="col-xs-12 col-sm-12">
                <div class="form-group">
                  <input type="text" id="name" name="fullname" class="form-control" placeholder="Full Name" required>
                </div>
              </div>

              <div class="col-xs-12 col-sm-12">
                <div class="form-group">
                  <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone Number" required>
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

              <div class="col-xs-12 col-sm-12">
                <div class="form-group">
                  <input type="text" name="appointment_date" class="form-control" placeholder="Appointment Date" required onfocus="this.type='date'" onblur="if(!this.value) this.type='text'">
                </div>
              </div>

              <div class="col-xs-12 col-sm-12">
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



  </aside>
</div>

<style>
  /* Sidebar container */
  .sidebar-sticky-col {
    position: sticky;
    top: 100px;
    /* Adjust as needed for header height */
  }

  /* Sidebar form widget */
  #hb-sidebar .hb-widget {
    background: #1f49eb;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    padding: 25px 20px;
    margin-bottom: 30px;
  }

  /* Form inputs */
  #hb-sidebar .form-control {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 12px 15px;
    margin-bottom: 8px;
    font-size: 14px;
    transition: border-color 0.3s, box-shadow 0.3s;
  }

  #hb-sidebar .form-control:focus {
    border-color: #4285f4;
    box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.2);
    outline: none;
  }

  /* Select dropdown styling */
  #hb-sidebar select.form-control {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background: #fff url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24'><path fill='%23666' d='M7 10l5 5 5-5H7z'/></svg>") no-repeat right 12px center;
    background-size: 12px 12px;
    padding-right: 40px;
  }

  /* Button */
  /* Updated Button Gradient and Alignment */
  #hb-sidebar .hb-btn {
    width: 100%;
    /* padding: 12px; */
    border: none;
    border-radius: 8px;
    background: #60c1f8;
    color: #fff;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    text-align: center;
    /* Ensure text is perfectly centered */
    display: inline-block;
    transition: background 0.3s, transform 0.2s;
  }

  #hb-sidebar .hb-btn:hover {
    background: linear-gradient(to right, #1b3fcf 0%, #4bb0f3 51%, #8888ff 100%);
    transform: translateY(-2px);
  }

  /* Responsive adjustments */
  @media (max-width: 991px) {
    .sidebar-sticky-col {
      position: static;
      top: auto;
      margin-top: 30px;
    }
  }

  fieldset {
    border: none;

  }
</style>