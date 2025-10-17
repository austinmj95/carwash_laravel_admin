<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\carDetalis;
use App\Models\CardDetails;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Services\TwilioService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use GuzzleHttp\Client;



class userController extends Controller
{

    protected $twilioService;

    public function __construct(TwilioService $twilioService)
    {
        $this->twilioService = $twilioService;
    }


    public function register_login(Request $request)
    {
        $otp = random_int(10000, 99999);
        try {
            $validator = Validator::make(
                $request->all(),
                [
                    'email' => 'required|string|email|regex:/^\b[A-Z0-9.]+@[A-Z0-9.]+\.[A-Z]{2,3}\b$/i',
                    'country_code' => 'required|string|regex:/^\+\d{1,5}$/|min:2|max:7',
                    'mobile_no' => 'required|numeric|digits_between:5,13',

                ],
                [
                    'email.regex' => 'Invalid Email.',
                    'country_code.regex' => 'Please Enter Valid Country Code Include(+)',
                ]
            );
            if ($validator->fails()) {
                throw new Exception($validator->errors()->first());
            }
            $user = User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->first();
            if ($user) {
                if ($user->status == 0) {
                    return response()->json(['status' => false, 'message' => 'Your account is banned. Please contact support'],  401);
                }

                User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->update(['otp' => $otp, 'token' => null]);
                $phoneNumber = $request->country_code . $request->mobile_no;
                $verificationCode = $otp;
                $this->twilioService->sendVerificationCode($phoneNumber, $verificationCode);
                return response()->json(['status' => true, 'message' => 'You are logged In', 'response' => ["email" => strtolower($request->email), "country_code" => $request->country_code, "mobile_no" => $request->mobile_no, "otp" => $otp]]);
            } else {
                $data = [
                    'email' => strtolower($request->email),
                    'country_code' => $request->country_code,
                    'mobile_no' => $request->mobile_no,
                    'otp' => $otp,
                    'status' => '1',
                    'verify_status' => '0',
                ];
                $userData = User::create($data);

                $phoneNumber = $request->country_code . $request->mobile_no;
                $verificationCode = $otp;
                $this->twilioService->sendVerificationCode($phoneNumber, $verificationCode);

                return response()->json(['status' => true, 'message' => 'User created successfully ', 'response' =>

                ["email" => $userData->email, "country_code" => $request->country_code, "mobile_no" => $request->mobile_no, "otp" => $userData->otp]]);
            }
        } catch (Exception $e) {
            if ($e->getMessage() != "[HTTP 401] Unable to create record: Authenticate") {
                return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
            } else {
                $response_arr = [
                    "email" => $request->email,
                    "country_code" => $request->country_code,
                    "mobile_no" => $request->mobile_no,
                    "otp" => $otp
                ];
                return response()->json(['status' => true, 'message' => 'User created successfully', 'response' => $response_arr]);
            }
        }
    }

    public function otpVerify(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'mobile_no' => 'required|numeric',
                'otp' => 'required|numeric|digits:5',
            ]);
            if ($validator->fails()) {
                throw new Exception($validator->errors()->first());
            }
            $check_otp = User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->first();
            if (!$check_otp) {
                throw new Exception("User not found");
            }
            if ($request->otp != $check_otp['otp']) {
                throw new Exception("Invalid otp");
            }
            $update = User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->update(['token' => Str::random(200), 'verify_status' => '1']);
            $data = User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->first();
            return response()->json(['status' => true, 'message' => 'User  successfully verify', 'response' => $data->token]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }

    public function resendOpt(Request $request)
    {
        $otp = random_int(10000, 99999);
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string|email',
                'mobile_no' => 'required',
                'country_code' => 'required',
            ]);
            if ($validator->fails()) {
                throw new Exception($validator->errors()->first());
            }
            $user = User::where('email', strtolower($request->email))->where('mobile_no', $request->mobile_no)->first();
            if (!$user) {
                throw new Exception("User not found");
            }
            $update = User::where('id', $user->id)->update(['otp' => $otp]);
            $data = User::where('id', $user->id)->first();
            $phoneNumber = $request->country_code . $request->mobile_no;
            $verificationCode = $otp;
            $this->twilioService->sendVerificationCode($phoneNumber, $verificationCode);
            return response()->json(['status' => true, 'message' => 'otp resend successfully', 'response' => ["email" => strtolower($request->email), "country_code" => $request->country_code, "mobile_no" => $request->mobile_no, "otp" => $otp]]);
        } catch (Exception $e) {
            if ($e->getMessage() != "[HTTP 401] Unable to create record: Authenticate") {
                return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
            } else {
                $response_arr = [
                    "email" => $request->email,
                    "country_code" => $request->country_code,
                    "mobile_no" => $request->mobile_no,
                    "otp" => $otp
                ];
                return response()->json(['status' => true, 'message' => 'otp resend successfully', 'response' => $response_arr]);
            }
        }
    }

    public function getData(Request $request)
    {
        try {
            $headers = apache_request_headers();
            $token = $headers['Authorization'];
            $data = User::select('id', 'email', 'country_code', 'mobile_no',)->where('token', $token)->first();
            if (!$data) {
                throw new Exception("User Not Found");
            }

            return response()->json(['status' => true, 'message' => 'User Data Successfully Fetch', 'response' => $data]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }

    private function getToken($headers)
    {
        if (array_key_exists('Authorization', $headers)) {
            return $headers['Authorization'];
        } else {
            return $headers['authorization'];
        }
    }

    public function getAllDetails(Request $request)
    {
        try {

            $headers = apache_request_headers();

            $token = $this->getToken($headers);


            $data = User::select('id', 'email', 'country_code', 'mobile_no',)->where('token', $token)->first();


            if (!$data) {
                throw new Exception("User is not found");
            };

            if ($request->data == "upcoming") {
                $alldata = DB::table('users')
                    ->join('car_detalis', 'users.id', 'car_detalis.user_id')
                    ->join('card_detalis', 'car_detalis.id', 'card_detalis.carDetails_id')
                    ->select('users.id', 'users.email', 'users.country_code', 'users.mobile_no', 'car_detalis.clientBookingId', 'car_detalis.appointmentTypeID', 'car_detalis.datetime', 'car_detalis.ots_package', 'car_detalis.ots_extra', 'car_detalis.date', 'car_detalis.id', 'car_detalis.vehicle_type', 'car_detalis.time', 'car_detalis.total_price', 'car_detalis.address', 'car_detalis.address_type', 'car_detalis.make', 'car_detalis.model', 'car_detalis.service_area', 'car_detalis.activity', 'car_detalis.new_total_price', 'car_detalis.created_at', 'card_detalis.card_number', 'card_detalis.card_holder_name', 'card_detalis.expiry_date', 'card_detalis.token', 'card_detalis.user_id', 'card_detalis.carDetails_id')
                    ->where('car_detalis.user_id', $data->id)
                    ->where('car_detalis.activity', 'upcoming')
                    ->where('car_detalis.status', '1')
                    ->whereDate('car_detalis.date', '>=', Carbon::today()->toDateString())
                    ->orderByRaw("DATE_FORMAT(car_detalis.date, '%Y-%m-%d')")
                    ->get();

                $arr = [];

                foreach ($alldata as $carDetalis) {

                    if ($carDetalis->ots_extra) {
                        $Packagesots = json_decode($carDetalis->ots_extra);
                    } else {
                        $Packagesots = $carDetalis->ots_extra;
                    };
                    $data = ['id' => $carDetalis->id, 'email' => $carDetalis->email, 'country_code' => $carDetalis->country_code, 'mobile_no' => $carDetalis->mobile_no, 'order_id' => $carDetalis->id, 'clientBookingId' => $carDetalis->clientBookingId, 'appointmentTypeID' => $carDetalis->appointmentTypeID, 'datetime' => $carDetalis->datetime, 'address' => $carDetalis->address, 'address_type' => $carDetalis->address_type, 'make' => $carDetalis->make, 'model' => $carDetalis->model, 'vehicle_type' => $carDetalis->vehicle_type, 'service_area' => $carDetalis->service_area, 'activity' => $carDetalis->activity, 'ots_package' => $carDetalis->ots_package, 'ots_extra' => $Packagesots, 'date' => $carDetalis->date, 'time' => $carDetalis->time, 'total_price' => $carDetalis->total_price, 'new_total_price' => $carDetalis->new_total_price, 'created_at' => $carDetalis->created_at, 'user_id' => $carDetalis->user_id, 'carDetails_id' => $carDetalis->carDetails_id, 'card_number' => $carDetalis->card_number, 'card_holder_name' => $carDetalis->card_holder_name, 'expiry_date' => $carDetalis->expiry_date,];
                    array_push($arr, $data);
                };


                if (count($arr) == 0) {
                    throw new Exception("Upcoming Data is not available");
                };

                return response()->json(['status' => true, 'message' => 'Upcoming details Successfully Fetch', 'response' => $arr]);
            }

            if ($request->data == "past") {
                $alldata = DB::table('users')
                    ->join('car_detalis', 'users.id', 'car_detalis.user_id')
                    ->join('card_detalis', 'car_detalis.id', 'card_detalis.carDetails_id')
                    ->select('users.id', 'users.email', 'users.country_code', 'users.mobile_no', 'car_detalis.clientBookingId', 'car_detalis.appointmentTypeID', 'car_detalis.datetime', 'car_detalis.ots_package', 'car_detalis.ots_extra', 'car_detalis.date', 'car_detalis.id', 'car_detalis.vehicle_type', 'car_detalis.time', 'car_detalis.total_price', 'car_detalis.address', 'car_detalis.address_type', 'car_detalis.make', 'car_detalis.model', 'car_detalis.service_area', 'car_detalis.activity', 'car_detalis.new_total_price', 'car_detalis.created_at', 'card_detalis.card_number', 'card_detalis.card_holder_name', 'card_detalis.expiry_date', 'card_detalis.token', 'card_detalis.user_id', 'card_detalis.carDetails_id')
                    ->where('car_detalis.user_id', $data->id)
                    ->where('car_detalis.activity', 'upcoming')
                    ->where('car_detalis.status', '1')
                    ->whereDate('car_detalis.date', '<', Carbon::today()->toDateString())
                    ->orderByRaw("DATE_FORMAT(car_detalis.date, '%Y-%m-%d')")
                    ->get();

                $arr = [];

                foreach ($alldata as $carDetalis) {

                    if ($carDetalis->ots_extra) {
                        $Packagesots = json_decode($carDetalis->ots_extra);
                    } else {
                        $Packagesots = $carDetalis->ots_extra;
                    };
                    $data = [
                        'id' => $carDetalis->id, 'email' => $carDetalis->email,
                        'country_code' => $carDetalis->country_code, 'mobile_no' => $carDetalis->mobile_no,
                        'order_id' => $carDetalis->id, 'clientBookingId' => $carDetalis->clientBookingId,
                        'appointmentTypeID' => $carDetalis->appointmentTypeID, 'datetime' => $carDetalis->datetime,
                        'address' => $carDetalis->address, 'address_type' => $carDetalis->address_type,
                        'make' => $carDetalis->make, 'model' => $carDetalis->model,
                        'vehicle_type' => $carDetalis->vehicle_type, 'service_area' => $carDetalis->service_area,
                        'activity' => $carDetalis->activity, 'ots_package' => $carDetalis->ots_package,
                        'ots_extra' => $Packagesots, 'date' => $carDetalis->date,
                        'time' => $carDetalis->time,
                        'total_price' => $carDetalis->total_price, 'new_total_price' => $carDetalis->new_total_price,
                        'created_at' => $carDetalis->created_at, 'user_id' => $carDetalis->user_id,
                        'carDetails_id' => $carDetalis->carDetails_id, 'card_number' => $carDetalis->card_number,
                        'card_holder_name' => $carDetalis->card_holder_name, 'expiry_date' => $carDetalis->expiry_date,
                    ];
                    array_push($arr, $data);
                };
                if (!$arr) {
                    throw new Exception("Past Data is not available");
                };
                return response()->json(['status' => true, 'message' => 'Past details Successfully Fetch', 'response' => $arr]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }

    public function fetchAvailability(Request $request)
    {
        try {
            $currentDate = Carbon::now();
            $nextTwoDates = [];
            for ($i = 0; count($nextTwoDates) < 7; $i++) {
                $nextDate = $currentDate->copy()->addDays($i);
                $nextTwoDates[] = $nextDate->format('Y-m-d');
            }
            $arr = [];
            foreach ($nextTwoDates as $nextDate) {
                $client = new Client();
                $response = $client->get('https://acuityscheduling.com/api/v1/availability/times', [
                    'headers' => [
                        'Authorization' => 'Basic ' . env('SCHEDULE_ACCESS_TOKEN'),
                        'Accept' => 'application/json',
                    ],
                    'query' => [
                        'appointmentTypeID' => $request->appointmentTypeID,
                        'calendarID' => $request->calendarID,
                        'date' => $nextDate,
                        'timezone' => $request->timezone,
                    ],
                ]);

                $availability = json_decode($response->getBody(), true);
                $arr[$nextDate] = $availability;
            }
            return response()->json($arr);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addBooking(Request $request)
    {
        try {
            $headers = apache_request_headers();
            $token = $headers['Authorization'];
            $validator = Validator::make($request->all(), [
                'address' => 'required|string',
                'address_type' => 'required|string',
                'make' => 'required|string',
                'model' => 'required|string',
                'service_area' => 'required|string',
                'ots_package' => 'required|string',
                //'ots_extra' => 'required|string',
                'date' => 'required|string|after_or_equal:today',
                'time' => 'required|string',
                'total_price' => 'required|string',
                // 'promo_code' => 'required|string',
                'new_total_price' => 'required|string',
                'card_number' => 'required|numeric|digits:16',
                'card_holder_name' => 'required|string',
                'expiry_date' => 'required',
            ], ['expiry_date.date_format' => 'Expiry date Format Sholuld Be (MM/DD)']);
            if ($validator->fails()) {
                throw new Exception($validator->errors()->first());
            }

            $check = User::where('token', $token)->first();
            if (!$check) {
                throw new Exception("User Not Found");
            }

            ///////////////////////////////////////////////////////////////
            // Data Add In Client API

            $client = new \GuzzleHttp\Client();
            $response = $client->post('https://acuityscheduling.com/api/v1/appointments', [
                'headers' => [
                    'Authorization' => 'Basic ' . env('SCHEDULE_ACCESS_TOKEN'),
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'email' => $check->email,
                    'datetime' => $request->datetime,
                    'appointmentTypeID' => $request->appointmentTypeID,
                    'firstName' => 'User',
                    'lastName' => 'App',
                    'phone' => $check->mobile_no,
                    'timezone' => $request->timezone,
                    'fields' => [
                        [
                            'id' => 9633830,
                            'value' => $request->service_area
                        ],
                        [
                            "id" => 9633831,
                            "value" => $request->address,
                        ],
                        [
                            "id" => 9719880,
                            "value" => $request->make . ' ' . $request->model,
                        ],
                        [
                            "id" => 11533005,
                            "value" => "Search Engine (Google | Yahoo | Bing)",
                        ]
                    ]
                ]
            ]);
            $appointment = json_decode($response->getBody(), true);
            // return response()->json($appointment);
            //////////////////////////////////////////////////////////////

            if ($response->getStatusCode() == 200) {
                $data = [
                    'user_id' => $check->id,
                    'address' => $request->address,
                    'address_type' => $request->address_type,
                    'make' => $request->make,
                    'model' => $request->model,
                    'vehicle_type' => $request->vehicle_type,
                    'service_area' => $request->service_area,
                    'ots_package' => $request->ots_package,
                    'ots_extra' => $request->ots_extra,
                    'date' => $request->date,
                    'time' => $request->time,
                    'total_price' => $request->total_price,
                    'promo_code' => 'New2023',
                    'new_total_price' => $request->new_total_price,
                    'activity' => 'upcoming',
                    'status' => '1',
                    'clientBookingId' => $appointment['id'],
                    'appointmentTypeID' => $appointment['appointmentTypeID'],
                    'datetime' => $appointment['datetime'],
                ];
                $userData = carDetalis::create($data);

                $var = $request->card_number;
                $cardNumber = 'XXXX XXXX XXXX ' . substr($var, -4);

                $datas = [
                    'user_id' => $check->id,
                    'carDetails_id' => $userData->id,
                    'card_number' => $cardNumber,
                    'card_holder_name' => $request->card_holder_name,
                    'expiry_date' => $request->expiry_date,
                    'token' => Str::random(10)
                ];
                CardDetails::create($datas);

                // $otsVal = [];

                // foreach (json_decode($request->ots_extra) as $ots) {
                //     array_push($otsVal, $ots->name);
                // }

                // $emailData = [
                //     'email' => $check->email,
                //     'country_code' => $check->country_code,
                //     'mobile_no' => $check->mobile_no,
                //     'id' => $appointment['id'],
                //     'address' => $request->address,
                //     'address_type' => $request->address_type,
                //     'make' => $request->make,
                //     'model' => $request->model,
                //     'vehicle_type' => $request->vehicle_type,
                //     'service_area' => $request->service_area,
                //     'ots_package' => $request->ots_package,
                //     'ots_extra' => implode(',', $otsVal),
                //     'date' => $request->date,
                //     'time' => $request->time,
                //     'total_price' => $request->total_price,
                // ];
                // Mail::to('info@onthespotwashers.com')->send(new \App\Mail\NewBookingNotification($emailData));

                return response()->json(['status' => true, 'message' => 'Booking Successfully Add']);
            } else {
                return response()->json(['status' => false, 'message' => 'oops something went wrong please try again']);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }

    public function bookingCancel(Request $request)
    {
        try {
            $headers = apache_request_headers();
            $token = $headers['Authorization'];
            $data = User::where('token', $token)->first();
            if (!$data) {
                throw new Exception("User Not Found");
            }
            $datas = carDetalis::where('user_id', $data->id)->where('clientBookingId', $request->clientBookingId)->first();
            if (!$datas) {
                throw new Exception("Booking Not Found");
            }

            if (!$request->reason) {
                throw new Exception("Reason is required");
            }

            $client = new Client();
            $response = $client->PUT('https://acuityscheduling.com/api/v1/appointments/' . $request->clientBookingId . '/cancel', [
                'headers' => [
                    'Authorization' => 'Basic ' . env('SCHEDULE_ACCESS_TOKEN'),
                    'Accept' => 'application/json',
                ],
                'query' => [
                    'cancelNote' => $request->reason
                ],
            ]);
            $availability = json_decode($response->getBody(), true);
            if ($response->getStatusCode() == 200) {
                carDetalis::where('clientBookingId', $request->clientBookingId)->update(['activity' => 'cancel', 'status' => '0', 'reason' =>  $request->reason]);
                // $emailData = [
                //     'email' => $data->email,
                //     'country_code' => $data->country_code,
                //     'mobile_no' => $data->mobile_no,
                //     'id' => $request->clientBookingId,
                // ];

                // Mail::to('info@onthespotwashers.com')->send(new \App\Mail\BookingCancel($emailData));
                return response()->json(['status' => true, 'message' => 'Booking Successfully Cancelled.']);
            } else {
                return response()->json(['status' => false, 'message' => 'oops something went wrong please try again!']);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }

    public function bookingReschedule(Request $request)
    {
        try {
            $headers = apache_request_headers();
            $token = $headers['Authorization'];
            $data = User::where('token', $token)->first();
            if (!$data) {
                throw new Exception("User Not Found");
            }
            $datas = carDetalis::where('user_id', $data->id)->where('clientBookingId', $request->clientBookingId)->first();
            if (!$datas) {
                throw new Exception("Booking Not Found");
            }

            if (!$request->datetime) {
                throw new Exception("Datetime is required");
            }

            ////////////////////////
            $client = new Client();
            $response = $client->PUT('https://acuityscheduling.com/api/v1/appointments/' . $request->clientBookingId . '/reschedule', [
                'headers' => [
                    'Authorization' => 'Basic ' . env('SCHEDULE_ACCESS_TOKEN'),
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'datetime' => $request->datetime,
                    'timezone' => $request->timezone,
                ],
            ]);
            $availability = json_decode($response->getBody(), true);
            ///////////////////////
            if ($response->getStatusCode() == 200) {
                carDetalis::where('clientBookingId', $request->clientBookingId)->update(['datetime' => $request->datetime, 'date' => $request->date, 'time' => $request->time]);
                // $otsVal = [];

                // foreach (json_decode($datas->ots_extra) as $ots) {
                //     array_push($otsVal, $ots->name);
                // }
                // $emailData = [
                //     'email' => $data->email,
                //     'country_code' => $data->country_code,
                //     'mobile_no' => $data->mobile_no,
                //     'id' => $request->clientBookingId,
                //     'address' => $datas->address,
                //     'address_type' => $datas->address_type,
                //     'make' => $datas->make,
                //     'model' => $datas->model,
                //     'vehicle_type' => $datas->vehicle_type,
                //     'service_area' => $datas->service_area,
                //     'ots_package' => $datas->ots_package,
                //     'ots_extra' => implode(',', $otsVal),
                //     'date' => $request->date,
                //     'time' => $request->time,
                //     'total_price' => $datas->total_price,
                // ];
                //Mail::to('info@onthespotwashers.com')->send(new \App\Mail\BookingReschedule($emailData));
                return response()->json(['status' => true, 'message' => 'Booking successfully rescheduled.']);
            } else {
                return response()->json(['status' => false, 'message' => 'oops something went wrong please try again!']);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'response' => '',], 400);
        }
    }
    public function saveCard(Request $request)
    {
        try {
            $updatedData = DB::table('card_detalis')->where('user_id', $request->user_id)->where('card_number', $request->card_number)->first();
            if ($updatedData) {
                return response()->json(['status' => false, 'message' => 'This card already exit.'], 500);
            }

            $updatedData = DB::table('card_detalis')->where('user_id', $request->user_id)->where('primary', '1')->get()->toArray();
            $isPrimary = '0';
            if (!$updatedData) {
                $isPrimary = '1';
            }

            $data = [
                'user_id' => $request->user_id,
                'carDetails_id' => $request->carDetails_id,
                'card_number' => $request->card_number,
                'card_holder_name' => $request->card_holder_name,
                'expiry_date' => $request->expiry_date,
                'cvv' => $request->cvv,
                'primary' => $isPrimary,
                'token' => Str::random(10)
            ];

            $creditCard = DB::table('card_detalis')->insertGetId($data);
            $data = DB::table('card_detalis')->where('id', $creditCard)->first();

            return response()->json(['status' => true, 'message' => 'Credit Card save successfully', 'response' => $data], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function deleteCard(Request $request)
    {
        try {
            $data = DB::table('card_detalis')->where('id', $request->id)->delete();

            return response()->json(['status' => true, 'message' => 'Credit Card delete successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getCard(Request $request)
    {
        try {
            $data = DB::table('card_detalis')->where('id', $request->id)->first();

            return response()->json(['status' => true, 'message' => 'Credit Card fetch successfully', 'response' => $data], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function setPrimaryCard(Request $request)
    {
        try {
            $card = DB::table('card_detalis')
                ->where('user_id', $request->user_id)
                ->where('card_number', $request->card_number)->first();

            if (!$card) {
                return response()->json(['status' => false, 'message' => 'This card is not exit.'], 500);
            }

            $data = DB::table('card_detalis')->where('user_id', $request->user_id)->get();

            foreach ($data as $item) {
                $isPrimary = ($item->card_number === $request->card_number) ? '1' : '0';
                DB::table('card_detalis')
                    ->where('user_id', $request->user_id)
                    ->where('card_number', $item->card_number)
                    ->update(['primary' => $isPrimary]);
            }

            // To check the updated data
            $updatedData = DB::table('card_detalis')->where('user_id', $request->user_id)->get()->toArray();

            return response()->json(['status' => true, 'message' => 'Credit Card fetch successfully', 'response' => $updatedData], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
