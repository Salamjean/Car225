<?php

namespace App\Http\Controllers;

use App\Models\MethodPayment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function loginCinetPay()
    {
        $CinetPay = MethodPayment::find(1);
        if (!$CinetPay)
        {
            return false;
        }
        $data = ['apikey' => $CinetPay->api_key, 'password' => $CinetPay->password];

        $response =  Http::asForm()->post('https://client.cinetpay.com/v1/auth/login', $data);
        
        return $response;
    }

    public function amountCinetPay($token)
    {
        $response =  Http::withToken($token)->get('https://client.cinetpay.com/v1/transfer/check/balance');

        return $response;
    }

    public function storeContactCinetPay($token, $mobile, $name, $username, $email)
    {

        $data = "[{ \"prefix\": \"225\", \"phone\": \"$mobile\", \"name\": \"$name\", \"surname\": \"$username\", \"email\": \"$email\" }]";

        $response =  Http::withToken($token)->asForm()->post('https://client.cinetpay.com/v1/transfer/contact', ['data' => $data]);

        return $response;

    }

    public function transferPaymentCinetPay($token, $mobile, $amount, $notify_url, $client_transaction_id, $payment_method = null)
    {

        $data1 = "[{\"amount\":\"$amount\",\"phone\":\"$mobile\",\"prefix\":\"225\",\"notify_url\":\"$notify_url\",\"client_transaction_id\":\"$client_transaction_id\",\"payment_method\":\"$payment_method\"}]";
        $data2 = "[{\"amount\":\"$amount\",\"phone\":\"$mobile\",\"prefix\":\"225\",\"notify_url\":\"$notify_url\",\"client_transaction_id\":\"$client_transaction_id\"}]";

        $payment_method != null ? $data = $data1 : $data = $data2;

        $response =  Http::withToken($token)->asForm()->post('https://client.cinetpay.com/v1/transfer/money/send/contact', ['data' => $data]);

        return $response;
    }

}
