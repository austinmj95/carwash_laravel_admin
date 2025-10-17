@include('header')
@include('sidebar')
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            @include('flash-msg')
            @yield('content')
            <div class="card mb-4">
                <div class="card-header d-flex">
                    <i class="fas fa-table me-1"></i>
                    Order List {{ count($orders) }}
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>email</th>
                                <th>Phone</th>
                                <th>address</th>
                                <th>Make</th>
                                <th>Price($)</th>
                                <th>Booking Time</th>
                                <th>Status</th>
                                <th>Detail</th>
                                <th>Delete</th>
                            </tr>
                        </thead>

                        <tbody><?php $i = 1; ?>
                            @foreach ($orders as $order)
                                <tr>
                                    <th>{{ $i++ }} </th>
                                    <th>
                                        <a href="{{ url('user-detail?id=' . $order->user->id) }}"
                                            style="text-decoration: none;">
                                            {{ $order->user->email }}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ url('user-detail?id=' . $order->user->id) }}"
                                            style="text-decoration: none;">
                                            {{ $order->user->country_code }} {{ $order->user->mobile_no }}
                                        </a>
                                    </th>
                                    <th>{{ $order->address }} {{ $order->address_type }}</th>
                                    <th>{{ $order->make }}</th>
                                    <th>
                                        <label style="text-decoration: line-through">
                                            {{ $order->total_price }}

                                        </label>
                                        {{ $order->new_total_price }}
                                    </th>
                                    <th>{{ $order->date }} {{ $order->time }}</th>

                                    <th>

                                        <?php
                                        $badge = 'badge-primary';
                                        switch ($order->status) {
                                            case 1:
                                                $badge = 'badge-primary';
                                                break;
                                            case 2:
                                                $badge = 'badge-warning';
                                                break;
                                            case 3:
                                                $badge = 'badge-danger';
                                                break;
                                        
                                            default:
                                                # code...
                                                break;
                                        }
                                        ?>

                                        <span class="badge {{ $badge }}">
                                            {{ $order->activity }}
                                        </span>


                                    </th>
                                    <th>
                                        <a class="btn btn-primary btn-sm"
                                            href="{{ url('car-detail-page?id=' . $order->id) }}">
                                            View
                                        </a>
                                    </th>
                                    <th>

                                        <button class="btn btn-danger btn-sm"
                                            onclick="deleteOrder({{ $order->id }})">Delete</button>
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
        function deleteOrder(id) {
            console.log(id);
            Swal.fire({
                title: 'Are you sure to delete this order?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {


                    // REQUEST DELETE ORDER
                    $.ajax({
                        url: "{{ route('orders.delete') }}",
                        method: "POST",
                        data: {
                            id: id,
                        },
                        success: function(response) {
                            console.log("Request succeeded:", response);
                        },
                        error: function(xhr, status, error) {
                            console.log("Request failed:", error);
                        }
                    });
                    Swal.fire(
                        'Deleted!',
                        'Your file has been deleted.',
                        'success'
                    )
                }
            })
        }
        $(window).on('pageshow', function(event) {
            // Hide the loader when the page is shown
            $('#loading').hide();
        });
    </script>

    @include('footer')
