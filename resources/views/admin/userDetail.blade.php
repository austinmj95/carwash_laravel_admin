@include('header')
@include('sidebar')
<style>

.form-group {
    padding: 10px;
        display: flex;
        margin:auto;

}
.card-body {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    margin: 30px;
}


.uerss {
    border: 1px solid #ced4db;
    padding: 5px 17px;
    border-radius: 5px 0px 0px 5px;
}

label.col-md-4.control-label {
    padding: 10px 0px;
    text-align: center;
}



input#description:focus {
    border: 1px solid red;
}
</style>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="card left mb-4">
                            <div class="card-header d-flex">
                                <i class="fas fa-table me-1"></i>
                               User Detail
                            </div>
                            <div class="card-body">
                                  <!-- Text input-->
                                  <div class="container">

                                      <form class="well form-horizontal" action=" " method="post"  id="contact_form">
                                  <fieldset>

                                  <!-- Text input email-->
                                  <div class="form-group">
                                    <label class="col-md-2 control-label">Email Address</label>  
                                    <div class="col-md-4 inputGroupContainer">
                                    <div class="user-icon d-flex">
                                    <div class="uerss">
                                          <i class="fa fa-at" aria-hidden="true"></i>
                                    </div>
                                      <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span> 
                                      <input  name="first_name" placeholder="{{ $user->email }}" class="form-control"  disabled>
                                      </div>
                                    </div>
                                    </div>
                                  </div>
                                  <!-- Text input country_code-->
                                  <div class="form-group">
                                    <label class="col-md-2 control-label">Country Code</label>  
                                    <div class="col-md-4 inputGroupContainer">
                                    <div class="user-icon d-flex">
                                    <div class="uerss">
                                          <i class="fa fa-globe" aria-hidden="true"></i>

                                    </div>
                                      <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span> 
                                      <input  name="first_name" placeholder="{{ $user->country_code }}" class="form-control"  disabled>
                                      </div>
                                    </div>
                                    </div>
                                  </div>
                                  <!-- Text input phone-->
                                  <div class="form-group">
                                    <label class="col-md-2 control-label">Mobile Number</label>  
                                    <div class="col-md-4 inputGroupContainer">
                                    <div class="user-icon d-flex">
                                    <div class="uerss">
                                          <i class="fa fa-phone" aria-hidden="true"></i>
                                    </div>
                                      <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span> 
                                      <input  name="first_name" placeholder="{{ $user->mobile_no }}" class="form-control"  disabled>
                                      </div>
                                    </div>
                                    </div>
                                  </div>
                                  <!-- Text birthday name-->
                                  <div class="form-group">
                                    <label class="col-md-2 control-label">Verification</label>  
                                    <div class="col-md-4 inputGroupContainer">
                                    <div class="user-icon d-flex">
                                    <div class="uerss">
                                          <i class="fa fa-check" aria-hidden="true"></i>
                                    </div>
                                      <div class="input-group">
                                      <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span> 
                                      <input  name="first_name" placeholder="{{ $user->verify_status == 1 ? 'Verified' : 'Pending' }}" class="form-control"  disabled>
                                      </div>
                                    </div>
                                    </div>
                                  </div>
                                  
                            </div>          
                          </div>
                        </div>
                    </div>
                </main>
                <script>
                $(window).on('pageshow', function (event) {
                        // Hide the loader when the page is shown
                        $('#loading').hide();
                    });
                </script>
                
@include('footer')  
