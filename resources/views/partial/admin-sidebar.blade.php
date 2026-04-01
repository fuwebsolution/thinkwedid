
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
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">home</i>
              </div>
              <div class="menu-title">Dashboard</div>
            </a>
            <ul>
              <li><a href="{{ route('userProfile') }}"><i class="material-icons-outlined">arrow_right</i>Profile</a>
              </li>
              <li><a href="{{ route('home') }}"><i class="material-icons-outlined">arrow_right</i>Website</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">Users</div>
            </a>
            <ul>
              <li><a href="{{ route('addUser') }}"><i class="material-icons-outlined">arrow_right</i>Add User</a>
              </li>
              <li><a href="{{ route('manageUser') }}"><i class="material-icons-outlined">arrow_right</i>Manage User</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">person</i>
              </div>
              <div class="menu-title">Developers</div>
            </a>
            <ul>
              <li><a href="{{ route('addDeveloper') }}"><i class="material-icons-outlined">arrow_right</i>Add Developer</a>
              </li>
              <li><a href="{{ route('manageDeveloper') }}"><i class="material-icons-outlined">arrow_right</i>Manage Developer</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">code</i>
              </div>
              <div class="menu-title">Products</div>
            </a>
            <ul>
              <li><a href="{{ route('addProduct') }}"><i class="material-icons-outlined">arrow_right</i>Add Product</a>
              </li>
              <li><a href="{{ route('manageProduct') }}"><i class="material-icons-outlined">arrow_right</i>Manage Product</a>
              </li>
              <li><a href="{{ route('admin.dev-products') }}"><i class="material-icons-outlined">arrow_right</i>Products Request</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">library_add</i>
              </div>
              <div class="menu-title">Categories</div>
            </a>
            <ul>
              <li><a href="{{ route('addCategory') }}"><i class="material-icons-outlined">arrow_right</i>Add Category</a>
              </li>
              <li><a href="{{ route('manageCategory') }}"><i class="material-icons-outlined">arrow_right</i>Manage Category</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">subscriptions</i>
              </div>
              <div class="menu-title">Subscriptions</div>
            </a>
            <ul>
              <li><a href="{{ route('addSubscription') }}"><i class="material-icons-outlined">arrow_right</i>Add Subscription</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Manage Subscription</a>
              </li>
            </ul>
          </li>
         {{-- <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">star</i>
              </div>
              <div class="menu-title">Features</div>
            </a>
            <ul>
              <li><a href="{{ route('addFeature') }}"><i class="material-icons-outlined">arrow_right</i>Add Feature</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Manage Feature</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">attach_money</i>
              </div>
              <div class="menu-title">Pricing</div>
            </a>
            <ul>
              <li><a href="{{ route('addPricing') }}"><i class="material-icons-outlined">arrow_right</i>Add Pricing</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Manage Pricing</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">rate_review</i>
              </div>
              <div class="menu-title">Testimonials</div>
            </a>
            <ul>
              <li><a href="{{ route('addTestimonial') }}"><i class="material-icons-outlined">arrow_right</i>Add Testimonial</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Manage Testimonial</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">question_answer</i>
              </div>
              <div class="menu-title">FAQs</div>
            </a>
            <ul>
              <li><a href="{{ route('addFaq') }}"><i class="material-icons-outlined">arrow_right</i>Add FAQs</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Manage FAQs</a>
              </li>
            </ul>
          </li>
          <li>
            <a href="javascript:;" class="has-arrow">
              <div class="parent-icon"><i class="material-icons-outlined">settings</i>
              </div>
              <div class="menu-title">Settings</div>
            </a>
            <ul>
              <li><a href="widgets-data.html"><i class="material-icons-outlined">arrow_right</i>General Setting</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Payment Methods</a>
              </li>
              <li><a href="widgets-static.html"><i class="material-icons-outlined">arrow_right</i>Contact Details</a>
              </li>
            </ul>
          </li>
         </ul>--}}
        <!--end navigation-->
    </div>
  </aside>
<!--end sidebar-->