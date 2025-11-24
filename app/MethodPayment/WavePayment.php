<?php

namespace App\MethodPayment;

class Wave
{

    // private $base_local = 'http://127.0.0.1:8000';
    // private $base_production = 'https://car225.kks-technologies.com';
    // private $base = $this->base_production;
    public $success_url = "https://kks-technologies.com/payments/success";
    private $error_url = "https://car225.kks-technologies.com/payments/failure";
    private $currency = "XOF";

    public function requestForPayment(string $amount)
    {
        try {
            $checkout_params = [
                "amount" => $amount,
                "currency" => $this->currency,
                "error_url" => $this->error_url,
                "success_url" => $this->success_url,
            ];

            $paymentInfo = $this->setConfig($checkout_params, 'https://api.wave.com/v1/' . config('apikey.wave.method.POST.checkout'));

            return $paymentInfo;
        } catch (\Throwable $th) {
            dd($th->getMessage(), $th->getLine());
            return redirect()->back();
        }
    }

    public function getTransactionStatus(string $id)
    {
        try {
            $status = $this->setConfig(null, 'https://api.wave.com/v1/' . config('apikey.wave.method.GET.transaction_status') . $id);
            return $status;
        } catch (\Throwable $th) {
            dd($th->getMessage(), $th->getLine());
            return redirect()->back();
        }
    }

    private function setConfig(array $config = null, string $base_url)
    {
        if ($config !== null) {
            $curlOptions = [
                CURLOPT_URL => $base_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($config),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer " . config("apikey.wave.api_key"),
                    "Content-Type: application/json"
                ],
            ];
        } else {
            $curlOptions = [
                CURLOPT_URL => $base_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_POST => false,
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer " . config('apikey.wave.api_key'),
                    "Content-Type: application/json",
                ],
            ];
        }

        $curl = curl_init();
        curl_setopt_array($curl, $curlOptions);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);


        if ($err) {
            return response()->json(['messages' => $err]);
        }

        $result = json_decode($response);

        if ($config === null)
            return $result;

        $wave_launch_url = ["_url" => $result->wave_launch_url, "_id" => $result->id];
        return $wave_launch_url;
    }
}
