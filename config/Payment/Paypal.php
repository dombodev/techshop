<?php 
namespace Config\Payment;
use Config\Payment\Interfaces\PaymentProviderInterface;
// use Config\Interfaces\PaymentProviderInterface;
class Paypal implements PaymentProviderInterface
{
    private string $clientID;
    private string $clientSecret;
    private string $accessToken;
    private string $request_id;
    public function __construct()
    {
        $this->clientID = 'YOUR_CLIENT_ID_HERE';
        $this->clientSecret = 'YOUR_CLIENT_SECRET_HERE';
        $this->request_id = uniqid('');

        $this->accessToken = $this->generateAccessToken($this->clientID, $this->clientSecret);
    }

    /**
     * Generate access token via Paypal's REST API call
     */
    private function generateAccessToken(string $clientID, string $clientSecret)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api-m.sandbox.paypal.com/v1/oauth2/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
        ]);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $clientID . ':' . $clientSecret);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

        $response = curl_exec($ch);
        $responseArr = json_decode($response, true);
        $accessToken = $responseArr['access_token'];
        
        curl_close($ch);
        return $responseArr['access_token'];
    }

    /**
     * Get client/seller credentials for Paypal's FE-SDK API calls
     */
    public function getProviderCredentials()
    {
        return [
            'access_token' => $this->accessToken,
            'client_id' => $this->clientID,
            'client_secret' => $this->clientSecret,
            'request_id' => $this->request_id
        ];
    }

    public function getPaymentProvider()
    {
        return $this;
    }


}