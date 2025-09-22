<?php

namespace App\Http\Controllers;

use Auth;
use App\User;
use App\Transactions;
use App\SubscriptionPlan;
use App\CustomPlanRequest;

use Illuminate\Http\Request;
use URL;
use Session;
 
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalController extends Controller
{ 
    public function __construct()
    {
        
        $client_id=getPaymentGatewayInfo(1,'paypal_client_id');
        $secret=getPaymentGatewayInfo(1,'paypal_secret');
        $mode=getPaymentGatewayInfo(1,'mode'); 

         $this->config = [
                    'mode'    => $mode,
                    'sandbox' => [
                        'client_id'         => $client_id,
                        'client_secret'     => $secret,
                        'app_id'            => '',
                     ],
                    'live' => [
                        'client_id'         => $client_id,
                        'client_secret'     => $secret,
                        'app_id'            => '',
                    ],

                    'payment_action' => 'Sale',
                    'currency'       => 'USD',
                    'notify_url'     => '',
                    'locale'         => 'en_US',
                    'validate_ssl'   => true,
                ];
    }
 

     /**
     * process transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function paypal_pay(Request $request)
    {

        $currency_code=getcong('currency_code')?getcong('currency_code'):'USD';

        $plan_id=$request->get('plan_id');
        $plan_name=$request->get('plan_name');
        $plan_amount=$request->get('plan_price');
         
        $success_url= URL::to('paypal/success/');
        $fail_url= URL::to('paypal/fail/');   

        $provider = new PayPalClient;
        $provider->setApiCredentials($this->config);
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => $success_url,
                "cancel_url" => $fail_url,
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => $currency_code,
                        "value" => $plan_amount
                    ],
                    "description" => $plan_name,
                ]
            ]
        ]);

         
        if (isset($response['id']) && $response['id'] != null) {

            // redirect to approve href
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
 
            Session::flash('error_flash_message','Something went wrong.');
                return redirect('dashboard');
 

        } else {
             
            Session::flash('error_flash_message',$response['message'] ?? 'Something went wrong.');
            return redirect('dashboard');
 
        }
    }

    /**
     * success transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function paypal_success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials($this->config);
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
 

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            
            $payment_id= $response['purchase_units'][0]['payments']['captures'][0]['id'];

            $user_id=Auth::user()->id;
            $user_email=Auth::user()->email;           
            $user = User::findOrFail($user_id);

            $plan_id = Session::get('plan_id');
            $plan_info = SubscriptionPlan::where('id',$plan_id)->where('status','1')->first();
            $plan_days=$plan_info->plan_days;
            $plan_amount=$plan_info->plan_price;
  
            $user->plan_id = $plan_id;
            $user->start_date = strtotime(date('m/d/Y'));             
            $user->exp_date = strtotime(date('m/d/Y', strtotime("+$plan_days days")));
             
            $user->plan_amount = $plan_amount;

            $user->save();
 

            $payment_trans = new Transactions;

            $payment_trans->user_id = $user_id;
            $payment_trans->email = $user_email;
            $payment_trans->plan_id = $plan_id;
            $payment_trans->gateway = 'Paypal';
            $payment_trans->payment_amount = $plan_amount;
            $payment_trans->payment_id = $payment_id;
            $payment_trans->transaction_type = 'subscription';
            $payment_trans->payment_status = 'completed';
            $payment_trans->payment_date = now();
            $payment_trans->description = 'Payment for plan: ' . ($plan_info->plan_name ?? ('#'.$plan_id));
            $payment_trans->currency = getcong('currency_code') ? getcong('currency_code') : 'USD';
            $payment_trans->original_amount = $plan_amount;
            $payment_trans->reference_id = 'PLAN_' . $plan_id;
            $payment_trans->payment_details = $response;

            $payment_trans->date = strtotime(date('m/d/Y H:i:s'));
            
            $payment_trans->save();

            // If part of custom plan request, mark it paid and activated
            $customPlanRequestId = Session::pull('custom_plan_request_id');
            if (!empty($customPlanRequestId)) {
                $cpr = CustomPlanRequest::find($customPlanRequestId);
                if ($cpr && $cpr->generated_plan_id == $plan_id) {
                    $cpr->status = 'activated';
                    $cpr->payment_id = $payment_id;
                    $cpr->paid_at = now();
                    $cpr->activated_at = now();
                    $cpr->save();

                    // Update transaction reference to CPR for clarity
                    $payment_trans->reference_id = 'CPR_' . $cpr->id;
                    $payment_trans->description = 'Custom Plan Payment (CPR #' . $cpr->id . ') for plan: ' . ($plan_info->plan_name ?? ('#'.$plan_id));
                    $payment_trans->save();
                }
            }

            
            Session::flash('plan_id',Session::get('plan_id'));

            //Subscription Create Email
            $user_full_name=$user->name;

            $data_email = array(
                'name' => $user_full_name
                 );    

             
            try{

                \Mail::send('emails.subscription_created', $data_email, function($message) use ($user,$user_full_name){
                    $message->to($user->email, $user_full_name)
                        ->from(getcong('site_email'), getcong('site_name')) 
                        ->subject('Subscription Created');
                });
        
            }catch (\Throwable $e) {
             
                \Log::info($e->getMessage());                                 
            }


            Session::flash('success',trans('words.payment_success'));
            return redirect('dashboard');
             
        } else {
            
            Session::flash('error_flash_message',trans('words.payment_failed'));
            return redirect('dashboard');
        
        }
    }

    /**
     * cancel transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function paypal_fail()
    {
            Session::flash('error_flash_message',trans('words.payment_failed'));
            return redirect('dashboard');
 
    }

}