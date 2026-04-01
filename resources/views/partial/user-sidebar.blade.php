   <!--start sidebar-->
   <aside class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
      <div class="logo-icon">
        <img src="assets/images/logo-icon.png" class="logo-img" alt="">
      </div>
      <div class="logo-name flex-grow-1">
        <h5 class="mb-0">Thinkwedid</h5>
      </div>
      <div class="sidebar-close">
        <span class="material-icons-outlined">close</span>
      </div>
    </div>
    <div class="sidebar-nav">
        <!--navigation-->
        <ul class="metismenu" id="sidenav">
          <li>
            <a href="{{ route('user.dashboard') }}" class="">
              <div class="parent-icon"><i class="material-icons-outlined">home</i>
              </div>
              <div class="menu-title">Dashboard</div>
            </a>
          </li>
          <li>
            <a href="{{ route('user.userProfile') }}">
              <div class="parent-icon"><i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">User Profile</div>
            </a>
          </li>
          <li>
            <a href="{{ route('user.subscriptions') }}">
              <div class="parent-icon"><i class="material-icons-outlined">help_outline</i>
              </div>
              <div class="menu-title">My Subscriptions</div>
            </a>
          </li>
          <li>
            <a class="" href="{{ route('user.productDiscovery') }}">
              <div class="parent-icon"><i class="material-icons-outlined">sports_football</i>
              </div>
              <div class="menu-title">Product Discovery</div>
            </a>
            <a class="" href="{{ route('user.reviews.index') }}">
                <div class="parent-icon"><i class="material-icons-outlined">rate_review</i></div>
                <div class="menu-title">Product Reviews</div>
            </a>
            
          </li>
          <li class="menu-label">Others</li>
          
          <li>
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=thinkwedid@gmail.com&su=Support%20%26%20Feedback" 
   target="_blank" class="btn btn-primary">
   Contact Support & Feedback
</a>

          </li>
         </ul>
        <!--end navigation-->
    </div>
  </aside>
<!--end sidebar-->