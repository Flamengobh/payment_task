<?php
function callApi(array $body):  array
{
    $config = require __DIR__ . '/config.php';
    $url = $config['api_link'];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($body),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['status' => 0, 'message' => 'Connection error: ' . $error];
    }

    curl_close($ch);

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return ['status' => 0, 'message' => 'Invalid response from API'];
    }

    return $data;
}

function createPayment(string $code, float $amount, array $customer)
{
    $config = require __DIR__ . '/config.php';

    $body = [ 
    'api' => [
        'version' =>  '01',
        'user' => $config['api_user'],
        'key'  => $config['api_key'],
        'resource' =>  'payment',
        'action' =>  'create',
        'response' =>  [
            'type' =>  'json'
    ]
    ],
    'payment' =>  [
        'type' =>  'pay',
        'code' =>  $code,
        'amount' =>  $amount,
        'currency' =>  'BHD',
        'language' =>  'en',
        'gateway' =>  [
            'id' =>  $config['gateway_id']
        ],    
        'client' =>  [
            'name' =>  $customer['name'],
            'email' =>  $customer['email'],
            'mobile' =>  $customer['mobile'],
            'identity_number' =>  $customer['customer_id'],
        ],
       
        'settings' =>  [
            'callback_url' => $config['base_url'] . '/callback.php',
            'redirect_url' => $config['base_url'] . '/callback.php',
            'create_code' =>  1,
            'calculate_payment' =>  0
        ]

        ],
    ];

    return callApi($body);
}

function getPayment(string $gatewayPaymentId): array
{
    $config = require __DIR__ . '/config.php';

    $body = [
        'api' => [
         'version' =>  '01',
        'user' => $config['api_user'],
        'key'  => $config['api_key'],
        'resource' =>  'payment',
        'action'   => 'get',
        ],
        'payment' => [
            'id' => $gatewayPaymentId,
        ],
    ];

    return callApi($body);
}
