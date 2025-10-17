@include('header')
@include('sidebar')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        @include('flash-msg')
                        @yield('content')
                        <div class="card mb-4">
                            <div class="card-header d-flex">
                                <i class="fas fa-table me-1"></i>
                               Reset Password
                            </div>
                            
                            <div class="card-body" style="display:flex;justify-content: center;">

                            <div style="margin-top: 25px;margin-right: 80px;margin-left: 30px;">
                               <img src="{{ asset('logo.png')}}" height='250' width='250'>
                            </div>
                            <div> 
                               <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left"
                                  method="post" id="formId" enctype="multipart/form-data"
                                  action="{{ asset('/updatePassword') }}" >
                                 @csrf
                                  <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="password" style="color:black;">Password
                                      <span class="required">*</span> 
                                    </label>
                                    <div class="col-md-6 col-sm-6 ">
                                      <input type="password" id="password" name="password" class="form-control " required>
                                    </div>
                                  </div>
                                  <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="newPassword" style="color:black;">New
                                      Password
                                      <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 ">
                                      <input type="password" id="newPassword" name="newPassword" class="form-control"
                                        onkeyup="comparePass()" required>
                                        <p class="help_text_style mt-0"
                                        style="font-size:small; opacity:75%; margin:auto; padding-left:5%;">
                                        Password must be at least <span style="color:red;">8</span> characters long with at least a <span style="color:red;">Symbol</span>, <span style="color:red;">Upper and lower case</span> letters and a <span style="color:red;">Number</span>
                                      </p>
                                       </div>
                                  </div>
                                  <div class="item form-group">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align"
                                      for="confirmPassword" style="color:black;">Confirm Password
                                      <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 ">
                                      <input type="password" id="confirmPassword" name="confirmPassword"
                                        class="form-control" onkeyup="comparePass()" required>
                                    </div>
                                  </div>
                                  <div class="ln_solid"></div>
                                  <div class="item form-group">
                                    <div class="col-md-6 col-sm-6 offset-md-3" style="display: flex; justify-content: center; align-items: center; " >
                                      <button type="submit" id="submitBtn" class="btn btn-primary" style="color: white; margin-top:25px;"
                                       disabled >Submit</button>
                                    </div>
                                  </div>
                                </form>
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
                 <script>
                                  let emailRegex = /^(?=.{8,}$)(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*\W).*$/m
                                  let comparePass = () => {
                                    let newPass = $("#newPassword").val().trim();
                                    let confirmPass = $("#confirmPassword").val().trim();
                                    if (newPass.length > 7 && newPass == confirmPass) {
                                      let passReg = emailRegex.test(newPass);
                                      if (passReg) {
                                        $('#submitBtn').prop('disabled', false);
                                        emailRegex.lastIndex = 0;
                                      }
                                    } else {
                                      $('#submitBtn').prop('disabled', true);
                                    }
                                  };
                </script>
                
@include('footer')  
