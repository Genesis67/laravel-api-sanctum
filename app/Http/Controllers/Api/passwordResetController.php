<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class passwordResetController extends Controller
{
    // send reset link
    public function sendResetLink(Request $request){
       

        $request->validate([
            'email'=> 'required|email',
        ]);
        $status = Password::sendResetLink(
            $request->only('email')
        );
      
        return $status === Password::RESET_LINK_SENT
        ? response()->json(['message' => 'Reset link sent to email.'])
        : response()->json(['message' => 'unable to send link'], 500);
    }

    public function resetPassword(Request $request)
{
    // Validate input
    $request->validate([
        'email' => 'required|email',
        'token' => 'required',
        'password' => 'required|min:6|confirmed' // expects password_confirmation field
    ]);
      
    //attempt to rest password
    $status = Password::reset(
    $request->only('email', 'password', 'password_confirmation', 'token'),

    function($user) use($request){
        //fill the password and save
 $user->forceFill([
            'password' => bcrypt($request->password)
        ])->save();
      
           // Optionally, revoke all existing tokens so user has to login again
     $user->tokens()->delete();
    }
);


    // Return response
    return $status === Password::PASSWORD_RESET
        ? response()->json(['message' => 'Password reset successful'])
        : response()->json(['message' => 'Invalid token or email'], 500);

}

    

}
