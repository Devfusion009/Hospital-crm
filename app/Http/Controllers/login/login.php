<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class login extends Controller
{




    #########################
    #### FUNCTION-NO::01 ####
    #########################
    # Logins user;

    function login_users(Request $request){
        $user_id=$request->input('user_id');
        $password=$request->input('password');

        $result=DB::table('logins')->where('Emp_ID',$user_id)->first();

        if(isset($result->AI_ID) && Hash::check($password, $result->Log_Password)){

            if($result->status==1){

                $token_array = explode('-', $user_id);
                $token = current($token_array);

                if($token=='R' || $token=='r'){

                    $request->session()->forget('DOC_SESSION_ID');

                    $request->session()->forget('ACC_SESSION_ID');

                    $request->session()->forget('OTO_SESSION_ID');

                    $request->session()->forget('NRS_SESSION_ID');

                    $request->session()->forget('ADMIN_SESSION_ID');

                    $request->session()->put('REC_SESSION_ID',$result->Emp_ID);

                    return redirect('/reception/home/');
                }

                if($token=='D' || $token=='d'){

                    $request->session()->forget('REC_SESSION_ID');

                    $request->session()->forget('ACC_SESSION_ID');

                    $request->session()->forget('OTO_SESSION_ID');

                    $request->session()->forget('NRS_SESSION_ID');

                    $request->session()->forget('ADMIN_SESSION_ID');

                    $request->session()->put('DOC_SESSION_ID',$result->Emp_ID);

                    return redirect('/doctor/home/');
                }

                if($token=='AC' || $token=='ac'){

                    $request->session()->forget('REC_SESSION_ID');

                    $request->session()->forget('DOC_SESSION_ID');

                    $request->session()->forget('OTO_SESSION_ID');

                    $request->session()->forget('NRS_SESSION_ID');

                    $request->session()->forget('ADMIN_SESSION_ID');

                    $request->session()->put('ACC_SESSION_ID',$result->Emp_ID);

                    return redirect('/accounts/home/');
                }

                if($token=='OT' || $token=='ot'){

                    $request->session()->forget('REC_SESSION_ID');

                    $request->session()->forget('DOC_SESSION_ID');

                    $request->session()->forget('ACC_SESSION_ID');

                    $request->session()->forget('NRS_SESSION_ID');

                    $request->session()->forget('ADMIN_SESSION_ID');

                    $request->session()->put('OTO_SESSION_ID',$result->Emp_ID);

                    return redirect('/ot/home/');
                }

                if($token=='N' || $token=='n'){

                    $request->session()->forget('REC_SESSION_ID');

                    $request->session()->forget('DOC_SESSION_ID');

                    $request->session()->forget('ACC_SESSION_ID');

                    $request->session()->forget('OTO_SESSION_ID');

                    $request->session()->forget('ADMIN_SESSION_ID');

                    $request->session()->put('NRS_SESSION_ID',$result->Emp_ID);

                    return redirect('/nurse/home/');
                }

                if($token=='AD' || $token=='ad'){

                    $request->session()->forget('REC_SESSION_ID');

                    $request->session()->forget('DOC_SESSION_ID');

                    $request->session()->forget('ACC_SESSION_ID');

                    $request->session()->forget('OTO_SESSION_ID');

                    $request->session()->forget('NRS_SESSION_ID');

                    $request->session()->put('ADMIN_SESSION_ID',$result->Emp_ID);

                    return redirect('/admin/home/');
                }


            }else{
                $request->session()->flash('msg','Account Deactivated.');
                return redirect('/');
            }

        }else{
            $request->session()->flash('msg','Please Enter Valid Login Info.');
            return redirect('/');
        }

    }

    # End of function login_users.                              <-------#
                                                                        #
    # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #
    # Note: Hello, future me,
    # 
    # 
    # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #









    #########################
    #### FUNCTION-NO::02 ####
    #########################
    # Edits password;
    # Update will happen on --: TABLE :------ logins.

    function change_pass(Request $request){

        $user_id=$request->input('user_id');
        $old_pass=$request->input('old_pass');
        $new_pass=$request->input('new_pass');
        $confirm_pass=$request->input('confirm_pass');

        $result=DB::table('logins')->where('Emp_ID',$user_id)->first();

        if(Hash::check($old_pass, $result->Log_Password)){

            if($new_pass == $confirm_pass){

                # Getting data from form.
                $data=array(

                    'Log_Password'=>Hash::make($new_pass)

                );

                DB::table('logins')->where('Emp_ID',$user_id)->update($data);

                # Session flash message.
                $msg = 'Password successfully changed.';
                $request->session()->flash('msg', $msg);
                $request->session()->flash('msgHook', 'entry');

                $token_array = explode('-',$user_id);
                $token = current($token_array);
                
                if($token=='R' || $token=='r'){ return redirect('/reception/home/'); }
                if($token=='D' || $token=='d'){ return redirect('/doctor/home/'); }
                if($token=='AC' || $token=='ac'){ return redirect('/accounts/home/');}
                if($token=='OT' || $token=='ot'){return redirect('/ot/home/');}
                if($token=='N' || $token=='n'){ return redirect('/nurse/home/'); }
                if($token=='AD' || $token=='ad'){ return redirect('/admin/home/'); }

            }else{

                # Session flash message.
                $msg = 'Please confirm new password.';
                $request->session()->flash('msg', $msg);
                $request->session()->flash('msgHook', 'edit');

                $token_array = explode('-',$user_id);
                $token = current($token_array);

                if($token=='R' || $token=='r'){ return redirect('/reception/home/'); }
                if($token=='D' || $token=='d'){ return redirect('/doctor/home/'); }
                if($token=='AC' || $token=='ac'){ return redirect('/accounts/home/');}
                if($token=='OT' || $token=='ot'){return redirect('/ot/home/');}
                if($token=='N' || $token=='n'){ return redirect('/nurse/home/'); }
                if($token=='AD' || $token=='ad'){ return redirect('/admin/home/'); }

            }

        }else{

            # Session flash message.
            $msg = 'Wrong password.';
            $request->session()->flash('msg', $msg);
            $request->session()->flash('msgHook', 'delete');

            $token_array = explode('-',$user_id);
            $token = current($token_array);

            if($token=='R' || $token=='r'){ return redirect('/reception/home/'); }
            if($token=='D' || $token=='d'){ return redirect('/doctor/home/'); }
            if($token=='AC' || $token=='ac'){ return redirect('/accounts/home/');}
            if($token=='OT' || $token=='ot'){return redirect('/ot/home/');}
            if($token=='N' || $token=='n'){ return redirect('/nurse/home/'); }
            if($token=='AD' || $token=='ad'){ return redirect('/admin/home/'); }

        }

    }

    # End of function change_pass.                              <-------#
                                                                        #
    # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #
    # Note: Hello, future me.
    # 
    # 
    # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # # #















    
}
