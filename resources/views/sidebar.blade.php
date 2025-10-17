        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link {{ Request::is('users') || (Request::is('user-detail') && Request::query('id')) ? 'active' : '' }}"
                                href="{{ asset('/users') }}" style="text-decoration:none">
                                <div class="sb-nav-link-icon"></div>
                                Users
                            </a>
                            <a class="nav-link {{ Request::is('orders') || (Request::is('card-detail') && Request::query('id')) || (Request::is('car-detail-page') && Request::query('id')) ? 'active' : '' }}"
                                href="{{ Route('orders.index') }}" style="text-decoration:none">
                                <div class="sb-nav-link-icon"></div>
                                Orders
                            </a>
                            <a class="nav-link {{ Request::is('reset-Password') ? 'active' : '' }}"
                                href="{{ asset('/reset-Password') }}" style="text-decoration:none">
                                <div class="sb-nav-link-icon"></div>
                                Reset Password
                            </a>
                            <a class="nav-link" id="logout" style='cursor: pointer; text-decoration:none;'>
                                <div class="sb-nav-link-icon"></div>
                                Logout
                            </a>
                        </div>
                    </div>

                </nav>
            </div>
            <script>
                $(".nav-link").click(function() {

                    $('#loading').show();
                });
            </script>
            <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

            <script>
                $(function() {
                    $('#logout').click(function() {
                        swal({
                                title: "Are you sure you want to logout",
                                // icon: "success",
                                buttons: true,
                                dangerMode: true,
                            })
                            .then((res) => {
                                if (res) {
                                    window.location.href = "{{ url('signOut') }}";
                                } else {
                                    $('#loading').hide();
                                }
                            });
                    });
                });
                $(window).load(function() {
                    $('#loading').hide();
                });
            </script>
