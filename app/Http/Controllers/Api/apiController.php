<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class apiController extends Controller
{
    //
    public function register(Request $request){

            $request->validate([
                'name'=> 'required|string', 
                'email'=> 'required|email|unique:users,email', 
                'password'=>'required|confirmed',
            ]);
            User::create($request->all());

            return Response()->json([
                'status'=> true,
                'message'=>'record registered succesfully',
            ]);
    }

    public function login(Request $request){

         $request->validate([
        'email' => 'required|string|max:255',
        'password' => 'required|min:6',
    ]);
    //check email
    $user = User::where("email", $request->email)->first();

    if (!empty($user)) {

        //password check
        if(Hash::check($request->password, $user->password)){
        $token = $user->createToken('myToken')->plainTextToken;
        
    return response()->json([
        'status'=>true,
        'message'=>'login successful',
        'token'=>$token,
    ]);

        } else{
            
    return response()->json([
        'status'=>false,
        'message'=>'wrong password',
    ]);
        }

    } else{
            
    return response()->json([
        'status'=>false,
        'message'=>'wrong email',
    ]);
        }


    }
    public function profile(Request $request){
        return response()->json([
            'message'=> 'users profile',
            'user'=> $request->user(),
        ]);

    }
   public function logout(Request $request) {
   $token = $request->user()->currentAccessToken();
$token->delete();
        return response()->json([
          
            'message' => 'logout successful',
        ]);

    }

}
