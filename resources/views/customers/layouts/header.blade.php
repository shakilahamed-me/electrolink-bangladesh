<div class="dashboard_top_header">
    <div class="row">
      {{-- <div class="col-lg-4 align-self-center">
        <div class="dashboard_logo">
          <a href="dashboard.php">
            <img src="{{asset('frontend/images/logo.png')}}" alt="logo">
          </a>
        </div>
      </div> --}}
      <div class="col-lg-4 col-md-6 align-self-center">
        <div class="dashboard_title">
          <h3>My Pannel!</h3>
        </div>
      </div>
      <div class="col-lg-8 col-md-6 align-self-center">
        <div class="profile_widget">
          <div class="info_box" style="width: 100%">
            <div class="image_wrapper d-flex align-items-center" style="float: right;">
              <div class="text px-2">
                <h3>{{ auth('customer')->user()->name??'' }} <i class="fa-solid fa-sort-down"></i></h3>
              </div>
              <div class="img">
                <img src="{{ auth('customer')->user()->photo??userPhoto() }}" alt="profile" class="w-100">
              </div>
            </div>
            <div class="hover_dropdown_menu shadow" style="margin-top: 60px;">
              <ul class="list-unstyled">
                <li><a href="{{ route('customer.profile.details') }}"><i class="fa-solid fa-user"></i> Profile</a></li>
                <li><a href="{{ route('customer.profile.details') }}"><i class="fa-regular fa-pen-to-square"></i> Edit Profile</a></li>
                <li><a href="{{ route('customer.profile.change.password') }}"><i class="fa-regular fa-pen-to-square"></i> Change Password</a></li>
                <li><a href="{{ route('customer.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Log out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
