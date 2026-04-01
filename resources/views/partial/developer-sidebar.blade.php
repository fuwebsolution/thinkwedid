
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
          <div class="parent-icon"><i class="material-icons-outlined">dashboard</i></div>
          <div class="menu-title">Dashboard</div>
        </a>
        <ul>
          <li><a href="{{route('developer.dashboard')}}"><i class="material-icons-outlined">arrow_right</i>Overview</a></li>
        </ul>
      </li>

      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">apps</i></div>
          <div class="menu-title">Product Catalog</div>
        </a>
        <ul>
          <li><a href="{{route('dev.products.create')}}"><i class="material-icons-outlined">arrow_right</i>Add Product</a></li>
          <li><a href="{{route('dev.products')}}"><i class="material-icons-outlined">arrow_right</i>Manage Products</a></li>
       {{--   <li><a href="{{route('media.create')}}"><i class="material-icons-outlined">arrow_right</i>Add Media & Pricing</a></li>--}}
        {{--  <li><a href="{{route('media.index')}}"><i class="material-icons-outlined">arrow_right</i>Manage Media & Pricing</a></li>--}}
          {{--<li><a href="Categories_and_Descriptions.html"><i class="material-icons-outlined">arrow_right</i>Categories & Descriptions</a></li>--}}
        </ul>
      </li>

   <!--{{--   <li>-->
   <!--     <a href="javascript:;" class="has-arrow">-->
   <!--       <div class="parent-icon"><i class="material-icons-outlined">integration_instructions</i></div>-->
   <!--       <div class="menu-title">API & Integration</div>-->
   <!--     </a>-->
   <!--     <ul>-->
   <!--       <li><a href="{{route('api-keys.create')}}"><i class="material-icons-outlined">arrow_right</i>API Keys</a></li>-->
   <!--       <li><a href="0Auth_Setup.html"><i class="material-icons-outlined">arrow_right</i>OAuth Setup</a></li>--->
   <!--       <li><a href="Webhooks_and_Testing.html"><i class="material-icons-outlined">arrow_right</i>Webhooks & Testing</a></li>-->
   <!--       <li><a href="{{route('api-docs.create')}}"><i class="material-icons-outlined">arrow_right</i>Upload API Docs</a></li>-->
   <!--       <li><a href="{{route('api-docs.index')}}"><i class="material-icons-outlined">arrow_right</i>Manage API Docs</a></li>-->
   <!--     </ul>-->
   <!--   </li>--}}-->

      <!-- <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">analytics</i></div>
          <div class="menu-title">Analytics</div>
        </a>
        <ul>app_catalog_add.html
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Installs</a></li>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Subscriptions</a></li>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Churn & Trials</a></li>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>User Demographics</a></li>
        </ul>
      </li> -->

      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">subscriptions</i></div>
          <div class="menu-title">Subscriptions</div>
        </a>
        <ul>
          <li><a href="{{ route('customer.index') }}"><i class="material-icons-outlined">arrow_right</i>Customer List</a></li>
          {{--<li><a href="#"><i class="material-icons-outlined">arrow_right</i>Renewal Status</a></li>--}}
          {{--<li><a href="usage_based_billing.html"><i class="material-icons-outlined">arrow_right</i>Usage-based Billing</a></li>--}}
        </ul>
      </li>

    {{--  <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">local_offer</i></div>
          <div class="menu-title">Promotions</div>
        </a>
        <ul>
          <li><a href="create_coupons.html"><i class="material-icons-outlined">arrow_right</i>Create Coupons</a></li>
          <li><a href="bundle_offer.html"><i class="material-icons-outlined">arrow_right</i>Bundle Offers</a></li>
          <li><a href="view_redemptions.html"><i class="material-icons-outlined">arrow_right</i>View Redemptions</a></li>
        </ul>
      </li>--}}

      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">support_agent</i></div>
          <div class="menu-title">Support</div>
        </a>
        <ul>
          <li><a href="{{route('dashboard.user-inquiries')}}"><i class="material-icons-outlined">arrow_right</i>User Inquiries</a></li>
        {{--  <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Review Management</a></li>--}}
          {{--<li><a href="message_center.html"><i class="material-icons-outlined">arrow_right</i>Message Center</a></li>--}}
        </ul>
      </li>

      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">settings</i></div>
          <div class="menu-title">Settings</div>
        </a>
        <ul>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Account Settings</a></li>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Billing Info</a></li>
          <li><a href="#"><i class="material-icons-outlined">arrow_right</i>Notifications</a></li>
        </ul>
      </li>

    </ul>
    <!--end navigation-->
  </div>
</aside>
<!--end sidebar-->