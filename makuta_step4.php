
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php

// Define the Makuta Gateway API base URL and endpoint
$makutaBaseUrl = 'https://dev.makuta.cash'; // Replace with the actual base URL
$version= '/api/v2/';
$loginEndpoint = '/auth/login/token';
$getoperatorEndpoint = 'financial-corporation/receive-request';

// Define the App-Token (uniquely identifies your third-party application)
$appToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJtYWt1dGEiOnsiZGF0YSI6eyJjb250ZW50cyI6WyJNVUxUSVZFUlMtQVFVQVNQTEFTSCJdfX19.t_lUjzMtMTb63szmCTlaqF9Ph7zoR8ZfeOF-hpvzz1ggwyFbQZN8lEnh_SJKNDgP5YTj2yBaAqW1OagHZdmcXP8zFW7WHYxI9zM_k6OgycpYWBMHinSzn1rSTVckUsrGa1wswdeaLuP2H3pJobjFqvBu6YE2PkuE6Ueo-CMhrl6qk74D0Q-2x4wYUGSr39ksbftcrRRsJ-MQ3bTY4EyOMC7LTLN_9CbWOfx2eizah_nkADkmc_y0txWXlTKxAPUL7-JdrROTU-ozIpTmgNmkpTg8TTJUhfbn8uyXBSCO6CPBPAR79kRz7iplBYb4ZeTjG9zV0KSmRO16T0WeXVej4g'; // Replace with your App Token

// User credentials for authentication
$username = '243979218232';
$password = 'R123456n@';

// Create the request body data as a JSON object
$requestBody = json_encode([
    'username' => $username,
    'password' => $password,
]);

// Define request headers
$headers = [
    'Content-Type: application/json',
    'App-Token: ' . $appToken,
];
$ch = curl_init();

// Set the API URL and other cURL options
$url = $makutaBaseUrl . $loginEndpoint;
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Execute the cURL request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'cURL error: ' . curl_error($ch);
    // Handle the error here
}

// Split the response into headers and body
list($headers, $body) = explode("\r\n\r\n", $response, 2);

// Close the cURL session
curl_close($ch);

// Now you can work with $headers (response headers) and $body (response body) as needed
// For example, you can echo or process them further
// echo "Response Headers:\n";
// echo $headers;

// Split the response headers into an array of lines
$headers = explode("\n", $headers);

// Initialize a variable to store the user token
$userToken = null;

// Iterate through the headers to find the 'User-Token' header
foreach ($headers as $header) {
    if (stripos($header, 'User-Token:') !== false) {
        // Extract the token value after the colon and trim any whitespace
        $userToken = trim(substr($header, strpos($header, ':') + 1));
        break;
    }
}

// Output the user token
if ($userToken !== null) {
    //echo "User Token: $userToken";
    
    $headers = [
        'Content-Type: application/json',
        'App-Token: ' . $appToken,
    'Authorization: Bearer ' . $userToken,
    ];
    $ch = curl_init();
    
    // Set the API URL and other cURL options
    $url2 = $makutaBaseUrl . $version.$getoperatorEndpoint;
    curl_setopt($ch, CURLOPT_URL, $url2);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    // curl_setopt($ch, CURLOPT_POST, true);
    // curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        echo 'cURL error: ' . curl_error($ch);
    }

    list($headers, $body) = explode("\r\n\r\n", $response, 2);
    curl_close($ch);


} else {
    echo "User Token not found in the response headers.";
}

//echo "Response Body:\n";
//echo $body;


$data = json_decode($body, true);

// // Generate the HTML button grid
// echo '<div class="button-grid">';
// foreach ($data as $item) {
//     echo '<button class="grid-item" data-toggle="modal" data-target="#myModal1" data-amount="' . $item['amount'] . '" data-currencies="' . implode(',', $item['currencies']) . '">';
//     echo '<img src="' . $item['icon'] . '" alt="' . $item['label'] . '">';
//     echo '<div>' . $item['label'] . '</div>';
//     echo '</button>';
// }
// echo '</div>';

// Generate the HTML button grid and modals
echo '<div class="row">';
foreach ($data as $item) {
    echo '<div class="col-md-3 p-1"></div>';
    echo '<div class="col-md-3 p-1">';
    echo '<button class="grid-item" data-toggle="modal" data-target="#myModal' . $item['id'] . '">';
    echo '<img src="' . $item['icon'] . '" alt="' . $item['label'] . '" style="height:150px;">';
    echo '<div>' . $item['label'] . '</div>';
    echo '</button>';

    // Generate the modal for each item
    echo '<div class="modal fade" id="myModal' . $item['id'] . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">';
    echo '<div class="modal-dialog" role="document">';
    echo '<div class="modal-content">';
    echo '<div class="modal-header">';
    echo '<h5 class="modal-title" id="exampleModalLabel">Enter Details</h5>';
    echo '<button type="button" class="close" data-dismiss="modal" aria-label="Close">';
    echo '<span aria-hidden="true">&times;</span>';
    echo '</button>';
    echo '</div>';
    echo '<div class="modal-body">';
    echo '<input type="text" class="form-control" id="operator' . $item['id'] . '" value="'.$item['apiKey'].'" >';
    echo '<input type="text" class="form-control" id="amountInput' . $item['id'] . '" placeholder="Enter Amount" value="">';
    echo '<select class="form-control" id="currencySelect' . $item['id'] . '">';
    foreach ($item['currencies'] as $currency) {
        echo '<option value="' . $currency['acronym'] . '">' . $currency['acronym'] . '</option>';
    }
    echo '</select>';
    echo '<input type="text" class="form-control" id="phoneInput' . $item['id'] . '" placeholder="Enter Phone Number">';
    echo '</div>';
    echo '<div class="modal-footer">';
    echo '<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>';
    echo '<button type="button" class="btn btn-primary" onclick="call_transaction('.$item['id'].')">Submit</button>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    
}
echo '</div>';

?>
<script>
function call_transaction(i){
    var currency= $('#currencySelect'+i).val();
    var operator=$('#operator'+i).val();
    var accountnumber =$('#phoneInput'+i).val() ;
    var apiEndpoint = 'financial-transactions/0';
    var requestData={
                wallet: 229,
                    walletOperation: "CREDIT",
                    walletAmount: 10.00,
                    clientOperator: operator,
                    clientCurrency: currency,
                    clientAccountNumber: accountnumber,
                    reason: "test payment",
                    isPreview: false,
                    makeC2B: true
                
        };
        console.log(requestData)
        $.ajax({
            url: '<?=$makutaBaseUrl . $version?>' + apiEndpoint,
            method: 'POST', // or 'POST' if needed
            data: JSON.stringify(requestData),
            headers: {
                'Content-Type': 'application/json',
                'App-Token': '<?=$appToken?>',
                'Authorization': 'Bearer <?=$userToken?>',
            },
            success: function (data, textStatus, jqXHR) {
                // Handle the success response here
                console.log(data);
                //window.location ='wait.php';

                // You can process the data or perform other actions as needed
            },
            error: function (jqXHR, textStatus, errorThrown) {
                // Handle the error here
                console.error(errorThrown);
               // window.location ='wait.php';
            }
        });
    }
</script>

