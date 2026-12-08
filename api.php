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
        'amount_vat' =>  10,
        'amount_dicount' =>  10,
        'currency' =>  'BHD',
        'vat_rate' =>  0,
        'vat_fixed' =>  0,
        'discount_rate' =>  0,
        'discount_fixed' =>  0,
        'note' =>  'TEST PAYEMNT',
        'description' =>  'TEST PAYMENT Item',
        'tin' =>  '111000111222',
        'language' =>  'en',
        'referance' =>  'ORDER_1234',
        'link_title' =>  'order details',
        'link_url' =>  'https://www.google.com',
        'gateway' =>  [
            'id' =>  10117701907931638
        ],
        'source' =>  'E-Invoice System',
        'field1' =>  'TEST Data 1',
        'field2' =>  'TEST Data 2',
        'field3' =>  'TEST Data 3',
        'field4' =>  'TEST Data 4',
        'field5' =>  'TEST Data 5',
        'client' =>  [
            'entity_name' =>  'Gate-E',
            'code' =>  'test.client',
            'name' =>  $customer['name'],
            'email' =>  $customer['email'],
            'mobile_code' =>  '973',
            'mobile' =>  $customer['mobile'],
            'identity_number' =>  $customer['customer_id'],
            'country' =>  'BH',
            'city' =>  'Manama',
            'address' =>  'Manama'
        ],
        'notification' =>  [
            'email_send' =>  3,
            'whatsapp_send' =>  3,
            'sms_send' =>  3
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
