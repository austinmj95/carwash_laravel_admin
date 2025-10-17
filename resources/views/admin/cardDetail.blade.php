@include('header')
@include('sidebar')
<style>
.parent {
  position: relative;
  display: inline-block;
  overflow: hidden;
  max-width: 23px; 

.hover-content {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.show-full-content {
  position: inherit;
  width: 30px;
  top: 0;
  left: 0;
  white-space: normal;
  background-color: #f9f9f9; 
}

</style>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        @include('flash-msg')
                        @yield('content')
                        <div class="card mb-4">
                            <div class="card-header d-flex">
                                <i class="fas fa-table me-1"></i>
                               User Credit Card
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple" style= "width:100%;">
                                    <thead> 
                                        <tr>
                                            <th>Id</th>
                                            <th>Card Holder Name</th>
                                            <th>Card Number</th>
                                            <th>Expiry Date</th>
                                            <th>Cvv</th>
                                            <th>Card Status</th>
                                            <!-- <th>Detail</th> -->
                                        </tr>
                                    </thead>
                                      
                                    <tbody><?php $i = 1?>
                                       @foreach($card as $Cards)
                                            <th>{{$i++}}</th>
                                            <th>{{$Cards->card_holder_name}}</th>
                                            <th>{{$Cards->card_number}}</th>
                                            <th>{{$Cards->expiry_date}}</th>
                                            
                                            <th ><div class="parent" style='cursor: pointer;'>
                                                <div class="hover-content">
                                                    {{$Cards->cvv}}
                                                </div>
                                            </div>
                                            </th>
                                            
                                            <th><span style="color: {{ $Cards->primary == 1 ? 'green' : 'red' }};">{{ $Cards->primary == 1 ? 'Primary' : 'Secondary' }}</span></th>
                                            <!-- <th> <a href="{{ url('car-detail?id='.$Cards->carDetails_id) }}" style="text-decoration: none;">View</a></th> -->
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
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                $(document).ready(function() {
                    $('.parent').click(function() {
                    $(this).find('.hover-content').toggleClass('show-full-content');
                    });
                });
                </script>

                
@include('footer')  
