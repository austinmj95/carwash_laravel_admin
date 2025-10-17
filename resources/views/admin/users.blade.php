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
                    Users
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Email</th>
                                <th>Country Code</th>
                                <th>Mobile Number</th>
                                <th>Credit Card</th>
                                <th>Detail</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody><?php $i = 1; ?>
                            @foreach ($user as $users)
                                <tr>
                                    <th>{{ $i++ }}</th>
                                    <th>{{ $users->email }}</th>
                                    <th>{{ $users->country_code }}</th>
                                    <th>{{ $users->mobile_no }}</th>
                                    <th> <a href="{{ url('card-detail?id=' . $users->id) }}"
                                            style="text-decoration: none;">View</a></th>
                                    <th> <a href="{{ url('user-detail?id=' . $users->id) }}"
                                            style="text-decoration: none;">View</a></th>
                                    <th>
                                        @if ($users->status == 1)
                                            <button class="btn btn-danger btn-sm"
                                                onclick="onBan({{ $users->id }}, {{ $users->status }})">BAN</button>
                                        @else
                                            <button class="btn btn-success btn-sm"
                                                onclick="onBan({{ $users->id }}, {{ $users->status }})">ACTIVE</button>
                                        @endif
                                    </th>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <script>
        $(window).on('pageshow', function(event) {
            // Hide the loader when the page is shown
            $('#loading').hide();
        });

        // BAN USER
        function onBan(id, status) {
            console.log(id, status);
            Swal.fire({
                title: status == 1 ? 'Are you sure to ban this user?' : 'Are you sure to restore this user?',
                text: "You can revert it later!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: status == 1 ? 'Yes, Ban it!' : 'Yes, active it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // REQUEST DELETE ORDER

                    $.post('/users/ban', {
                        id: id,
                        status: status == 0 ? 1 : 0
                    }, function(response) {
                        console.log('Response:', response);
                        // var res = JSON.parse(response);
                        var res = response;
                        if (res.result) {
                            Swal.fire(
                                status == 1 ? 'BANNED!' : "ACTIVED!",
                                status == 1 ? 'This user has been banned.' :
                                'This user has been restored as active.',
                                'success'
                            ).then((conf) => {
                                console.log()
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'ERROR',
                                res.message,
                                'error'
                            );
                        }
                    }, 'json');

                }
            })
        }
    </script>

    @include('footer')
