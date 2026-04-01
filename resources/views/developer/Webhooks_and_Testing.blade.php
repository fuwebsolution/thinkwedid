@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
                <div class="col-12 col-xl-8 m-auto">
                    <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Webhooks & Testing</h5>
                                      
                                          <form id="webhookForm">
                                            <div class="mb-3">
                                              <label for="webhookUrl" class="form-label">Webhook URL</label>
                                              <input type="url" class="form-control" id="webhookUrl" placeholder="https://yourapp.com/webhook-handler">
                                            </div>
                                    
                                            <div class="mb-3">
                                              <label for="eventType" class="form-label">Event Type</label>
                                              <select class="form-select" id="eventType">
                                                <option disabled selected>Select an Event</option>
                                                <option value="user.created">User Created</option>
                                                <option value="subscription.renewed">Subscription Renewed</option>
                                                <option value="plan.upgraded">Plan Upgraded</option>
                                                <option value="billing.failed">Billing Failed</option>
                                              </select>
                                            </div>
                                    
                                            <div class="mb-3">
                                              <label for="payload" class="form-label">Test Payload (JSON)</label>
                                              <textarea class="form-control" id="payload" rows="5">
{
"user_id": "12345",
"email": "user@example.com",
"status": "active"
}</textarea>
                                            </div>
                                    
                                            <button type="submit" class="btn btn-grd-primary px-4">Send Test Webhook</button>
                                            <button type="reset" class="btn btn-secondary">Reset</button>
                                          </form>
                                    </div>
                                </div>
                  </div>
       



 

  <script>
    document.getElementById("webhookForm").addEventListener("submit", function(event) {
      event.preventDefault();
      const url = document.getElementById("webhookUrl").value;
      const eventType = document.getElementById("eventType").value;
      const payload = document.getElementById("payload").value;

      if (url && eventType && payload) {
        document.getElementById("responseMsg").style.display = 'block';
      } else {
        alert("Please complete all fields.");
      }
    });
  </script>
  <!--bootstrap js-->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!--plugins-->
  <script src="assets/js/jquery.min.js"></script>
  <!--plugins-->
  <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
  <script src="assets/plugins/metismenu/metisMenu.min.js"></script>
  <script src="assets/plugins/apexchart/apexcharts.min.js"></script>
  <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
  <script src="assets/plugins/peity/jquery.peity.min.js"></script>
  <script>
    $(".data-attributes span").peity("donut")
  </script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/dashboard1.js"></script>
  <script>
	   new PerfectScrollbar(".user-list")
  </script>

@endsection