@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
<style>
    .api-key-box {
    font-family: monospace;
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 5px;
    word-break: break-all;
}
</style>
                <div class="col-12 col-xl-8 m-auto" style="max-width:60%; padding-top:7rem;">
    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-4">API Key Management</h5>

            {{-- Existing API Keys --}}
            @foreach ($apiKeys as $apiKey)
                <div class="mb-3 border rounded p-3">
                    <label class="form-label">Key Name: {{ $apiKey->key_name }}</label>
                    <div class="api-key-box bg-light p-2 rounded">
                        {{ $apiKey->api_key }} ({{ ucfirst($apiKey->permissions) }})
                    </div>
                    <form action="{{ route('api-keys.destroy', $apiKey->id) }}" method="POST" onsubmit="return confirm('Delete this API key?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm mt-2">Delete</button>
                    </form>
                </div>
            @endforeach

            {{-- Optional Regenerate Button --}}
            <button class="btn btn-warning mb-3" onclick="regenerateKey()">Regenerate Key</button>

            {{-- Create New API Key Form --}}
            <form action="{{ route('api-keys.store') }}" method="POST">
                @csrf
                <h5 class="mt-4 mb-3">Create New API Key</h5>

                <div class="mb-3">
                    <label for="keyName" class="form-label">Key Name</label>
                    <input type="text" name="key_name" class="form-control" id="keyName" placeholder="Internal Tool, CRM Integration, etc.">
                </div>

                <div class="mb-3">
                    <label for="keyPermissions" class="form-label">Permissions</label>
                    <select name="permissions" class="form-select" id="keyPermissions">
                        <option selected disabled>Select Permission Level</option>
                        <option value="read">Read Only</option>
                        <option value="write">Read/Write</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary px-4">Generate New Key</button>
            </form>
        </div>
    </div>
</div>

               

       



 
  <!--start switcher-->
    <!-- generate key script code -->
  <script>
    function regenerateKey() {
      const newKey = 'NEW-' + Math.random().toString(36).substring(2, 15).toUpperCase();
      document.getElementById("currentApiKey").innerText = newKey;
    //   alert("API Key regenerated: " + newKey);
    }

    document.getElementById("createKeyForm").addEventListener("submit", function(event) {
      event.preventDefault();
      const keyName = document.getElementById("keyName").value;
      const permissions = document.getElementById("keyPermissions").value;
      if (keyName && permissions) {
        alert("New API key generated for: " + keyName + " (" + permissions + ")");
      } else {
        alert("Please fill in all fields.");
      }
    });
  </script>
  <!-- End -->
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

</body>

</html>