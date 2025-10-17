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
                               User Cars List
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple" style= "width:100%;">
                                    <thead> 
                                        <tr>
                                            <th>Id</th>
                                            <th>Car Holder Name</th>
                                            <th>Address</th>
                                            <th>Address_type</th>
                                            <th>Make</th>
                                            <th>Model</th>
                                            <th>Service_area</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Total_price</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                      
                                    <tbody><?php $i = 1?>
                                       @foreach($cars as $Cars)
                                            <th>{{$i++}}</th>
                                            <th>{{$Cars->email}}</th>
                                            <th>{{$Cars->address}}</th>
                                            <th>{{$Cars->address_type}}</th>
                                            <th>{{$Cars->make}}</th>
                                            <th>{{$Cars->model}}</th>
                                            <th>{{$Cars->service_area}}</th>
                                            <th>{{$Cars->date}}</th>
                                            <th>{{$Cars->time}}</th>
                                            <th>{{$Cars->new_total_price}}</th>
                                            <th> <a href="{{ url('car-detail-page?id='.$Cars->id) }}" style="text-decoration: none;">View</a></th>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
