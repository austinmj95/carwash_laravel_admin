<?php

namespace App\Http\Controllers;

use App\Models\carDetalis;
use App\Models\User as ModelsUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class User extends Controller
{
    //----------------------------------carwash login api ------------------------------//

    public function signIn(Request $request)
    {
        try {
            error_reporting(0);
            if ($request->email == null) {

                return redirect()->back()->with('info', 'Please Enter Email field.');
            }
            if ($request->password == null) {
                return redirect()->back()->with('info', 'Please Enter Password.');
            }

            $user = DB::table('users')->where('email', $request->email)->where('role', 'admin')->first();

            if (!$user) {
                return redirect()->back()->with('info', 'Invalid Username or Email.');
            } else {
                $login = DB::table('users')->where('email', $request->email)->value('password');
                if (Hash::check($request->password, $login)) {
                    session(['inff' => 'Admin']);
                    return redirect('/users')->with('info', 'Welcome');
                } else {
                    return redirect()->back()->with('error', 'Invalid Password.');
                }
            }
        } catch (Exception $e) {
            return redirect()->back()->with('Empty Credentials Fields.');
        }
    }
    //---------------------------------- logout api ------------------------------//

    public function signOut(Request $request)
    {
        error_reporting(0);
        Session::flush();

        return redirect('/');
    }

    //---------------------------------- users ------------------------------//

    public function users(Request $request)
    {
        try {
            error_reporting(0);
            $user = DB::table('users')
                ->where('role', 'user')
                ->get();

            $cardDetails = [];
            foreach ($user as $item) {
                $card = DB::table('card_detalis')->where('user_id', $item->id)->get();
                $cardDetails[$item->id] = $card;
            }
            // dd($cardDetails);
            return view('admin.users', compact('user'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }
    // card detail 
    public function userDetail(Request $request)
    {
        try {
            error_reporting(0);
            $id = $request->query->get('id');

            $user = DB::table('users')->Where('id', $id)->first();

            return view('admin.userDetail', compact('user'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }
    // car detail 
    public function carDetail(Request $request)
    {
        try {
            error_reporting(0);
            $id = $request->query->get('id');

            // $cars = DB::table('car_detalis')->Where('id', $id)->get()->toArray();
            $cars = DB::table('car_detalis')
                ->join('users', 'car_detalis.user_id', '=', 'users.id')
                ->select('car_detalis.*', 'users.email')
                ->where('car_detalis.id', $id)
                ->get()
                ->toArray();

            return view('admin.carDetail', compact('cars'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }
    // car carDetailPage 
    public function carDetailPage(Request $request)
    {
        try {
            error_reporting(0);
            $id = $request->query->get('id');

            $cars = carDetalis::find($id);

            // DB::table('car_detalis')
            //     ->join('users', 'car_detalis.user_id', '=', 'users.id')
            //     ->select('car_detalis.*', 'users.email')
            //     ->where('car_detalis.id', $id)
            //     ->first();


            return view('admin.carDetailPage', compact('cars'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }
    // user detail 
    public function cardDetail(Request $request)
    {
        try {
            error_reporting(0);
            $id = $request->query->get('id');

            $card = DB::table('card_detalis')->Where('user_id', $id)->get()->toArray();

            return view('admin.cardDetail', compact('card'));
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }
    //----------------------------------Admin resetPassword view ------------------------------//
    public function resetPassword(Request $request)
    {
        try {
            error_reporting(0);

            return view('admin.resetPassword');
        } catch (Exception $e) {
            echo "An exception occurred: " . $e->getMessage();
        }
    }

    //----------------------------------Admin updatePassword ------------------------------//

    public function updatePassword(Request $request)
    {
        try {
            error_reporting(0);
            $admindata = DB::table('users')->where('role', 'admin')->first();
            $passmatch = Hash::check($request->password, $admindata->password);
            if ($request->password == "") {
                return redirect()->back()->with('error', 'Please enter the password.');
            }
            if (!$passmatch) {
                return redirect()->back()->with('error', 'Old password do not match with our record.');
            } elseif ($request->newPassword == "") {
                return redirect()->back()->with('error', 'Please enter the new password.');
            } elseif ($request->newPassword != $request->confirmPassword) {
                return redirect()->back()->with('error', 'New password and confirm passsword should be same.');
            } else {
                $data = [
                    'password' => (Hash::make($request->newPassword)),
                ];
                $updatepassword = DB::table('users')->where('id', $admindata->id)->update($data);
                if ($updatepassword) {
                    return redirect()->back()->with('success', 'Password update successfully.');
                } else {
                    return redirect()->back()->with('error', 'Please try again.');
                }
            }
        } catch (Exception $e) {
            echo "An exception occurred: " . $e->getMessage();
        }
    }


    //---------------------- USER BAN BY ADMIN -----------------------------//
    public function ban(Request $request)
    {
        try {
            error_reporting(0);
            $user = ModelsUser::find($request->id);
            $user->status = $request->status;
            if ($user->save()) {
                return json_encode(array(
                    'result' => true,
                ));
            } else {
                return json_encode(array(
                    'result' => false,
                    'message' => 'Something went wrong while store data into database'
                ));
            }
        } catch (Exception $e) {
            return json_encode(array(
                'result' => false,
                'message' => "An exception occurred: " . $e->getMessage()
            ));
        }
    }
}
