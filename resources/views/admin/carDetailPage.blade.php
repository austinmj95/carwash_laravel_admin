@include('header')
@include('sidebar')
<!doctype html>
<html lang="en">

<head>
    Required meta tags
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>



<body>

    <style>
        .container {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            padding: 30px 50px;
            margin-bottom: 30px;
            margin-top: 30px;
        }

        .table-col {
            display: grid;
        }

        .form-group {
            padding: 10px;
            display: flex;
            margin: auto;
        }

        label.col-md-4.control-label {
            padding: 10px 0px;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            margin-top: 50px !important;
            margin-bottom: 50px !important;
            border: 4px solid #0F4973;
        }

        tr:nth-child(odd) {
            background-color: #a5d0f034;
        }

        th {
            background-color: #242424;
            color: #fff;
        }

        .image-img {
            display: flex;
            justify-content: right;
        }

        .sb-nav-fixed #layoutSidenav #layoutSidenav_content {
            padding-left: 85px;
            top: 56px;
        }

        th,
        td {
            border: 1px solid none;
            padding: 8px;
        }

        label.col-md-2.control-label {
            font-weight: bold;
        }

        h3 {
            width: 100%;
            text-align: center;
        }


        .ribbon-box {
            position: relative;
        }

        .ribbon {
            position: absolute;
            left: -5px;
            top: -5px;
            z-index: 1;
            overflow: hidden;
            width: 75px;
            height: 75px;
            text-align: right;
        }

        .ribbon span {
            font-size: 10px;
            font-weight: bold;
            color: #FFF;
            text-transform: uppercase;
            text-align: center;
            line-height: 20px;
            transform: rotate(-45deg);
            -webkit-transform: rotate(-45deg);
            width: 100px;
            display: block;
            background: #79A70A;
            background: linear-gradient(#9BC90D 0%, #79A70A 100%);
            box-shadow: 0 3px 10px -5px rgba(0, 0, 0, 1);
            position: absolute;
            top: 19px;
            left: -21px;
        }

        .ribbon span::before {
            content: "";
            position: absolute;
            left: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid #79A70A;
            border-right: 3px solid transparent;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #79A70A;
        }

        .ribbon span::after {
            content: "";
            position: absolute;
            right: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid transparent;
            border-right: 3px solid #79A70A;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #79A70A;
        }














        .ribbon-danger {
            position: absolute;
            left: -5px;
            top: -5px;
            z-index: 1;
            overflow: hidden;
            width: 75px;
            height: 75px;
            text-align: right;
        }

        .ribbon-danger span {
            font-size: 10px;
            font-weight: bold;
            color: #FFF;
            text-transform: uppercase;
            text-align: center;
            line-height: 20px;
            transform: rotate(-45deg);
            -webkit-transform: rotate(-45deg);
            width: 100px;
            display: block;
            background: #79A70A;
            background: linear-gradient(#9BC90D 0%, #79A70A 100%);
            box-shadow: 0 3px 10px -5px rgba(0, 0, 0, 1);
            position: absolute;
            top: 19px;
            left: -21px;
        }

        .ribbon-danger span::before {
            content: "";
            position: absolute;
            left: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid #79A70A;
            border-right: 3px solid transparent;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #79A70A;
        }

        .ribbon-danger span::after {
            content: "";
            position: absolute;
            right: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid transparent;
            border-right: 3px solid #79A70A;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #79A70A;
        }
    </style>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <div class="mt-2">
                    <a href="/"><i class="fa fa-home"></i> Home</a><a href="/orders">/Order</a><a
                        href="#">/{{ $cars->id }}</a>

                </div>
                <div class="card-body ">
                    <div class="container ribbon-box">
                        @if ($cars->activity == 'upcoming')
                            <div class="ribbon"><span>UPCOMING</span></div>
                        @elseif($cars->activity == 'cancel')
                            <div class="ribbon-danger"><span>CANCELED</span></div>
                        @endif

                        @if ($cars->activity == 'upcoming')
                            <div class="col-md-12">
                                <button class="btn btn-danger " style="float: right;"
                                    onclick="onRefund({{ $cars->cardDetail->id }})"> REFUND</button>
                            </div>
                        @endif
                        <h3 style="padding-top: 30px;padding-bottom: 15px;"><u>Customer</u></h3>
                        <form class="well form-horizontal" action=" " method="post" id="contact_form">


                            <fieldset>

                                <div class="box">

                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label"> Email Address :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">
                                                <div class="uerss">
                                                </div>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label"> Phone Number :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">
                                                <div class="uerss">
                                                </div>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->user->country_code }} {{ $cars->user->mobile_no }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Address :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->address }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Address Type :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->address_type }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                        <h3 style="padding-top:20px;padding-bottom: 15px;"><u>Car Details</u></h3>
                        <form class="well form-horizontal" action=" " method="post" id="contact_form">
                            <fieldset>
                                <div class="box">
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Campany :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->make }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Model :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->model }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Vehicle Type :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->vehicle_type }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 style="padding-top:20px;padding-bottom: 15px;"><u>Service Details</u></h3>
                                    <form class="well form-horizontal" action=" " method="post" id="contact_form">
                                        <fieldset>
                                            <div class="box">
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Service Type :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->service_area }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Ots Package :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->ots_package }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Ots Extra :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->ots_extra }}
                                                                <?php
                                                                $extraData = json_decode($cars->ots_extra);
                                                                ?>

                                                                @foreach ($extraData as $extdata)
                                                                    @foreach ($extdata as $item)
                                                                        <p> {{ $item }} </p>
                                                                    @endforeach
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Date :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->date }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Time :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->time }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Total Price :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->total_price }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Promo Code :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->promo_code }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">New Total Price :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->new_total_price }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Activity :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->activity }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Status :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->status }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Appointment Type ID
                                                        :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->appointmentTypeID }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Date Time :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->datetime }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="display: flex;justify-content: left;">
                                                    <label class="col-md-2 control-label">Reason :</label>
                                                    <div class="col-md-4 inputGroupContainer">
                                                        <div class="user-icon d-flex">

                                                            <div class="input-group">
                                                                <span class="input-group-addon"><i
                                                                        class="glyphicon glyphicon-user"></i></span>
                                                                {{ $cars->reason }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                </div>
                            </fieldset>
                        </form>

                        {{-- PAYMENT DETAIL --}}
                        <h3 style="padding-top: 30px;padding-bottom: 15px;"><u>Payment Details</u></h3>
                        <form class="well form-horizontal" action=" " method="post" id="contact_form">
                            <fieldset>
                                <div class="box">
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Card Holder :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">
                                                <div class="uerss">
                                                </div>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->cardDetail->card_holder_name }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Card Number :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->cardDetail->card_number }}

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" style="display: flex;justify-content: left;">
                                        <label class="col-md-2 control-label">Address Type :</label>
                                        <div class="col-md-4 inputGroupContainer">
                                            <div class="user-icon d-flex">

                                                <div class="input-group">
                                                    <span class="input-group-addon"><i
                                                            class="glyphicon glyphicon-user"></i></span>
                                                    {{ $cars->cardDetail->expiry_date }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </fieldset>
                        </form>
                    </div>
                </div>
        </main>
        <script>
            $(window).on('pageshow', function(event) {
                $('#loading').hide();
            });

            // REFUND MONEY
            function onRefund(cardID) {
                console.log(cardID, status);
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

                        $.post("{{ route('orders.refund') }}", {
                            id: cardID,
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
        <script src="https://getuikit.com/assets/uikit/dist/js/uikit.js?nc=8695"></script>
        <script src="https://getuikit.com/assets/uikit/dist/js/uikit-icons.js?nc=8695"></script>

</body>

</html>
@include('footer')
