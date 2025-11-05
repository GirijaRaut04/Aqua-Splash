<?php
$header1 = "default-src https://* 'self'; script-src https://* 'self' 'unsafe-inline' 'unsafe-eval'; connect-src 'self'; img-src https://* 'self'; style-src https://* 'self' 'unsafe-inline'; font-src https://* 'self'; frame-src 'self' https://*;";
header("Content-Security-Policy: " . $header1);
session_start(); //start the PHP_session function

require 'vars.php';
require 'db.php';
include_once('config.php');
include_once('security.php');


//whether ip is from share internet
if (!empty($_SERVER['HTTP_CLIENT_IP']))   
  {
    $ip_address = $_SERVER['HTTP_CLIENT_IP'];
  }
//whether ip is from proxy
elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))  
  {
    $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }
//whether ip is from remote address
else
  {
    $ip_address = $_SERVER['REMOTE_ADDR'];
  }


$cart;
$user;
$visitdate;
if(isset($_SESSION['ccart']))
{
    $cart = $_SESSION['ccart'];
    $cartcount = count($cart);
    if($cartcount == 0)
    {
        header("Location: index.php");
    }
    else
    {
        if(isset($_SESSION['cpricecard']))
        {
            $pricecard = $_SESSION['cpricecard'];
            $cardcount = count($pricecard);
            for($i = 0; $i < $cardcount; $i++)
            {
                for($j = 0; $j < $cartcount; $j++)
                {
                    if($pricecard[$i]->CODE == $cart[$j]->code)
                    {
                        $ticketamount = $pricecard[$i]->TICKETAMOUNT;
                        $quantity =  $cart[$j]->quantity;
                        
                        $total_amount = $ticketamount * $quantity;

                        $cart[$j]->totalamount = $total_amount;
                    }
                }
            }
        }
    }
}
else
{
    header("Location: index.php");
}

if(isset($_SESSION['cuser']))
{
    $user = $_SESSION['cuser'];
    // echo '<br><br><br>';
}
else
{
    header("Location: step2.php");
}

if(isset($_SESSION['cdate']))
{
    $visitdate = $_SESSION['cdate'];
    // echo '<br><br><br>';
}
else
{
    header("Location: index.php");
}




//Intialize the required variable
$url = GENURL."ValidateWebTicketBooking";
$ORGANIZATIONCODE = ORGANIZATIONCODE;
$ISSUER = ISSUER;
$VERSION = VERSION;
$BOOKINGNUMBER = '0';
$BOOKINGDATESQL = date('Y-m-d');
$BOOKINGDATE = date('d-m-Y');
$LOCCODE = "MNS";
$NAME = $user->full_name;
$IDENTITYPROOFTYPE = "";
$IDENTITYPROOFNO = "";
$CONTACTNO = $user->mobile_no;
$AGENTCODE = "23362"; 
$EMAILID = $user->email_id;
$VISITDATE = $visitdate;
$datesql = date('Y-m-d', strtotime($VISITDATE));
$date = date('d-m-Y', strtotime($VISITDATE));
$SCHEDULESLABHOUR = 1;
$ONLINEPAID_AMOUNT = 0.00;
$CREDITUSE_AMOUNT = 0; 
$combined_str = $ORGANIZATIONCODE . $EMAILID . $BOOKINGNUMBER;
$checksum_hash = md5($combined_str);

//Get the tickets array
$bookingtickets = array();
$cartcount = count($cart);
// print//_r($cart); echo ' cart printed <br>';
for($i=0; $i < $cartcount; $i++)
{
    $object = new stdClass();
    $object->PRICECARDCODE = $cart[$i]->code;
    $object->NOOFTICKETS = $cart[$i]->quantity;
    $object->RATE = $cart[$i]->ticketamount;
    $object->AMOUNT = $cart[$i]->totalamount;
    $object->TICKETDESCRIPTION = $cart[$i]->description;
    $ONLINEPAID_AMOUNT = $ONLINEPAID_AMOUNT + $cart[$i]->totalamount;
   // print_r($object);echo '<br>';
    array_push($bookingtickets, $object);
}
// print_r($bookingtickets);
$ch = curl_init($url);
$params = array( 
    "ORGANIZATIONCODE" => $ORGANIZATIONCODE,
    "ISSUER"  => $ISSUER,
    "VERSION" => $VERSION,
    "BOOKINGNUMBER" => $BOOKINGNUMBER,
    "BOOKINGDATE" => $BOOKINGDATE,
    "LOCCODE" => $LOCCODE,
    "NAME" => $NAME,
    "IDENTITYPROOFTYPE" => $IDENTITYPROOFTYPE,
    "IDENTITYPROOFNO" => $IDENTITYPROOFNO,
    "CONTACTNO" => $CONTACTNO,
    "AGENTCODE" => $AGENTCODE,
    "EMAILID" => $EMAILID,
    "VISITDATE" => $date,
    "DISCOUNT_RATE" => 0,
    "ONLINEPAID_AMOUNT" => $ONLINEPAID_AMOUNT,
    "CREDITUSE_AMOUNT" => $CREDITUSE_AMOUNT,
    "SCHEDULESLABHOUR" => $SCHEDULESLABHOUR,
    "PAYMENT_TRANSACTIONID" => '0',
    "CHECKSUM" => $checksum_hash,
    "TicketBookingDetails" => $bookingtickets
);

$param = json_encode($params);
echo $param;
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$result_data1 = json_decode($result);
print_r($result_data1);
// die;
curl_close($ch);

$sql = 'SELECT * FROM orderdetails ORDER BY orderdetails_id DESC LIMIT 1';

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) 
{
    while($row = mysqli_fetch_assoc($result)) 
    {
        $last_booking_number = $row["bookingnumber"];
        
        $last_booking_number2 = $last_booking_number + 1;
        $BOOKINGNUMBER = $last_booking_number2;
    }
} 
else 
{
    $BOOKINGNUMBER = '2000000';
}



//Add the Cart data to database
//first add the orderdetails
$sql1 = "INSERT INTO orderdetails(organizationcode, issuer, version, bookingnumber, bookingdate, loccode, custname, idprooftype, idproofno, contactno, agentcode, email, visitdate, online_amount, credituse_amount, discount_rate, scheduleslabhour, checksum, payment_status, booking_status, is_agent) VALUES ('$ORGANIZATIONCODE', '$ISSUER', '$VERSION', '$BOOKINGNUMBER', '$BOOKINGDATESQL', '$LOCCODE', '$NAME', '$IDENTITYPROOFTYPE', '$IDENTITYPROOFNO', '$CONTACTNO', '$AGENTCODE', '$EMAILID', '$datesql', '$ONLINEPAID_AMOUNT', '0', '0', '$SCHEDULESLABHOUR', '$checksum_hash', 'pending', 'pending', 'no')";


if (mysqli_query($conn, $sql1)) {
    
    $last_id = mysqli_insert_id($conn);
    //After successful Insert, add the ticket details to the DB
    $ticketdetailscount = count($bookingtickets);
    // echo '<br>count--'.$ticketdetailscount.'last id :'.$last_id;
    $insertflag = false;
    for($j = 0;$j < $ticketdetailscount; $j++)
    {
        $code = $bookingtickets[$j]->PRICECARDCODE;
        $quantity =  $bookingtickets[$j]->NOOFTICKETS;
        $ticketamount = $bookingtickets[$j]->RATE;
        $totalamount = $bookingtickets[$j]->AMOUNT;
        $description = $bookingtickets[$j]->TICKETDESCRIPTION;
        $description = $conn->real_escape_string($description);
        $sql2 = "INSERT INTO order_ticket_details(orderdeatils_id,pricecardcode,nooftickets,rate,amount,discount_amount,description) VALUES('$last_id', '$code', '$quantity', '$ticketamount', '$total_amount', '0', '$description')";
        if(mysqli_query($conn, $sql2)) {
            $insertflag = true;
        }
        else
        {
            // echo "Error: " . $sql2 . "<br>" . $conn->error;
            // echo '<br><br>';
            // echo $sql2;
            // echo '<br><br>';
            // echo "ticket insert error";
            $insertflag = false;
            break;
        }
    }
    // echo "insert order details success ". $insertflag;
    if($insertflag)
    {
        
        //$callbackurl = "http://localhost/ParkBooking/paycall.php";
        $rawbankParams = array();

        $transaction_uuid = uniqid();
        $signed_date_time = gmdate("Y-m-d\TH:i:s\Z");
        $transaction_type = "sale";
        $reference_number = $BOOKINGNUMBER;
        $auth_trans_ref_no = $BOOKINGNUMBER;
        $amount = round($ONLINEPAID_AMOUNT, 2);
        $currency = "USD";
        $locale = "en-us";
        $merchant_descriptor = "Aqua Splash";
        $bill_to_forename = $_POST['name'];
        $bill_to_surname = $_POST['surname'];
        $bill_to_email = $_POST['email'];
        $bill_to_phone = $_POST['phone'];
        $bill_to_address_line1 = $_POST['addr1'];
        $bill_to_address_line2 = $_POST['addr2'];
        $bill_to_address_city = $_POST['city'];
        $bill_to_address_state = $_POST['state'];
        $bill_to_address_country = $_POST['country'];
        //$bill_to_address_postal_code = $_POST['postalcode'];
        $bill_to_address_postal_code = "123456";



        $rawbankParams["profile_id"] = PROFILE_ID;
        $rawbankParams["access_key"] = ACCESS_KEY;
        $rawbankParams["transaction_uuid"] =  $transaction_uuid;
        $rawbankParams["signed_date_time"] =  $signed_date_time;
        $rawbankParams["signed_field_names"] = "profile_id,access_key,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,auth_trans_ref_no,amount,currency,merchant_descriptor,override_custom_cancel_page,override_custom_receipt_page";
        $rawbankParams["unsigned_field_names"] = "signature,bill_to_forename,bill_to_surname,bill_to_email,bill_to_phone,bill_to_address_line1,bill_to_address_line2,bill_to_address_city,bill_to_address_state,bill_to_address_country,bill_to_address_postal_code,customer_ip_address,merchant_defined_data1,merchant_defined_data2,merchant_defined_data3,merchant_defined_data4";

        $rawbankParams["transaction_type"] =  $transaction_type;
        $rawbankParams["reference_number"] =  (string)$reference_number;
        $rawbankParams["auth_trans_ref_no"] =  (string)$auth_trans_ref_no;
        $rawbankParams["amount"] =  (string)$amount;
        $rawbankParams["currency"] =  $currency;
        $rawbankParams["locale"] =  $locale;
        $rawbankParams["merchant_descriptor"] =  $merchant_descriptor;
        $rawbankParams["bill_to_forename"] =  $bill_to_forename;
        $rawbankParams["bill_to_surname"] =  $bill_to_surname;
        $rawbankParams["bill_to_email"] =  $bill_to_email;
        $rawbankParams["bill_to_phone"] =  $bill_to_phone;
        $rawbankParams["bill_to_address_line1"] =  $bill_to_address_line1;
        $rawbankParams["bill_to_address_line2"] =  $bill_to_address_line2;
        $rawbankParams["bill_to_address_city"] =  $bill_to_address_city;
        $rawbankParams["bill_to_address_state"] =  $bill_to_address_state;
        $rawbankParams["bill_to_address_country"] =  $bill_to_address_country;
        $rawbankParams["bill_to_address_postal_code"] =  $bill_to_address_postal_code;


        
        // $rawbankParams["override_custom_cancel_page"] = $response_page;
        // $rawbankParams["override_custom_receipt_page"] = $response_page;
        $rawbankParams["customer_ip_address"] = $ip_address;
        $rawbankParams["line_item_count"] = "2";
        $rawbankParams["merchant_defined_data1"] = "MDD#1";
        $rawbankParams["merchant_defined_data2"] = "MDD#2";
        $rawbankParams["merchant_defined_data3"] = "MDD#3";
        $rawbankParams["merchant_defined_data4"] = "MDD#4";
        

        $_SESSION['rawbank'] = $rawbankParams;

        $_SESSION['order_id'] = $BOOKINGNUMBER;

        $_SESSION['rawbank_order_id'] = $transaction_uuid;

        if (isset($_SESSION['cpricecard']) && is_array($_SESSION['cpricecard'])) {
            foreach ($_SESSION['cpricecard'] as $key => $object) {
                 if (isset($object->NAME)) {
                    $nameWithoutQuotes = str_replace("'", "", $object->NAME);
                    $_SESSION['cpricecard'][$key]->NAME = $nameWithoutQuotes;
                }
                if (isset($object->DESCRIPTION)) {
                    $descriptionWithoutQuotes = str_replace("'", "", $object->DESCRIPTION);
                    $_SESSION['cpricecard'][$key]->DESCRIPTION = $descriptionWithoutQuotes;
                }
            }
        }
        // print_r($_SESSION['cpricecard']);

        if (isset($_SESSION['ccart']) && is_array($_SESSION['ccart'])) {
            foreach ($_SESSION['ccart'] as $key => $object) {
                if (isset($object->description)) {
                    $descriptionWithoutQuotes2 = str_replace("'", "", $object->description);
                    $_SESSION['ccart'][$key]->description = $descriptionWithoutQuotes2;
                }
            }
        }



        $session_data = json_encode($_SESSION);
        
        //echo $transaction_uuid;
        // echo "<br><br><br>"; 64d1fae2f0ea6
        // // session_start(); // Make sure to start the session
        // print_r($_SESSION['cpricecard']);

        // echo "<br><br><br>";

        $inresp = "INSERT INTO session_info(session_data) VALUES ('$session_data')";
        // echo $inresp;
        // die;
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $result = mysqli_query($conn, $inresp);
        $inserid = mysqli_insert_id($conn);

        $result = mysqli_query($conn, $inresp);
        if (!$result) {
            echo "Query execution failed: " . mysqli_error($conn);
        } else {
            $inserid = mysqli_insert_id($conn);
            // echo "Session inserted. Insert ID: " . $inserid;
        }


        $response_page = 'https://aquasplashwaterpark.com/bookings/rawbank_paycall.php?id='.$inserid;
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $rawbankParams["override_custom_cancel_page"] = $response_page;
        $rawbankParams["override_custom_receipt_page"] = $response_page;
        

        // $endpoint_url = PAYMENT_URL;

        $url1 = 'https://switch.gateway.mastercard.com/api/rest/version/59/merchant/AQUASPLA/session';

        // $nonce = base64_encode(random_bytes(16));

        $Mamount = (string)$amount; //100.00
        $merchant = 'AQUASPLA'; //AQUALOIS
        $currency = 'USD'; //USD
        $timestamp = time(); // Get current timestamp
        $random = rand(100000, 999999); // Generate random number between 100000 and 999999
        // $transaction_uuid = $timestamp . $random; // Concatenate timestamp and random number

        $data = array(
            'apiOperation' => 'CREATE_CHECKOUT_SESSION',
            'interaction' => array(
                'operation' => 'PURCHASE',//'AUTHORIZE', PURCHASE
                'merchant' => array(
                    'name' => $merchant
                ),
                'returnUrl' => $rawbankParams["override_custom_cancel_page"],
                'cancelUrl' => $rawbankParams["override_custom_receipt_page"]
            ),
            'order' => array(
                'id' => $transaction_uuid,
                'amount' => $Mamount,
                'currency' => $currency
            ),
        );

        $jsonPayload = json_encode($data);
        $headers = array(
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode('merchant.AQUASPLA:765b1d7ea2365f3c94103f964bc61549') //merchant.AQUALOIS:c076fe275d221acdb6593f3aee47a550
        );

        $options = array(
            CURLOPT_URL => $url1,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false
        );
        $curl = curl_init();
        curl_setopt_array($curl, $options);
        $sessionId = null;
        // echo 'test01 <br/>';
        $response = curl_exec($curl);

        if ($response === false) {
            echo 'CURL error: ' . curl_error($curl);
        } else {
            // $sessionId = explode("=", explode("&", $response)[2])[1];
            $responseData = json_decode($response, true);
            // echo 'test02 <br/>';
            //  print_r($responseData);
            $_SESSION['successIndicator'] = $responseData['successIndicator'];
            // echo $responseData['successIndicator'];
            $sessionId = $responseData['session']['id'];
            // echo $sessionId;
            // echo "</br>";
        }
        curl_close($curl);
        
        $sql3 = "INSERT INTO rawbank_txn(transaction_uuid, decision, signed_date_time, transaction_type, reference_number, auth_trans_ref_no, amount, currency, locale, merchant_descriptor, bill_to_forename, bill_to_surname, bill_to_email, bill_to_phone, bill_to_address_line1, bill_to_address_line2, bill_to_address_city, bill_to_address_state, bill_to_address_country, bill_to_address_postal_code, customer_ip_address) VALUES('$transaction_uuid', 'PENDING', '$signed_date_time', '$transaction_type', '$reference_number', '$auth_trans_ref_no', '$amount', '$currency', '$locale', '$merchant_descriptor', '$bill_to_forename',  '$bill_to_surname', '$bill_to_email', '$bill_to_phone', '$bill_to_address_line1', '$bill_to_address_line2', '$bill_to_address_city', '$bill_to_address_state', '$bill_to_address_country', '$bill_to_address_postal_code', '$ip_address')";
       
        if(mysqli_query($conn, $sql3)) { 
        //    echo "$transaction_uuid".$transaction_uuid;
            ?>

            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Mastercard-Payment</title>
            </head>
            <body>
                
            </body>
            </html>
            
            <script src="https://ap-gateway.mastercard.com/checkout/version/59/checkout.js" data-error="errorCallback" data-cancel="cancelCallback" ></script>
            <script type="text/javascript" charset="utf-8" async="" >
                function errorCallback(error) {
                    console.log("Error: " + JSON.stringify(error)); // Log the error in the console
                    alert("Error: " + JSON.stringify(error));
                    
                    // Check if resultIndicator and successIndicator are present
                        if (error.resultIndicator === 'SUCCESS' && error.successIndicator === 'YES') {
                            // Payment was successful
                            // Redirect or perform necessary actions
                            window.location.href = "success_url_here";
                        } else {
                            // Payment was not successful
                            // Redirect or show an error message
                            window.location.href = "error_url_here";
                        }
                    }
                    function completeCallback(resultIndicator, sessionVersion) {
                    window.location.href = 'https://aquasplashwaterpark.com/bookings/cancelPayment.php?id=' + resultIndicator;
                    }
            
                function cancelCallback() {
                    alert('cancelled');
                }
            
                Checkout.configure({
                  order: {
                    amount: '<?php echo $Mamount ?>',
                    currency: '<?php echo $currency; ?>',
                    description: 'Booking Amount',
                    id: '<?=$transaction_uuid?>'
                  },
                  session: {
                    id: '<?=$sessionId?>',
                  },
                  interaction: {
                    merchant: {
                      name: "Aquaspalsh"  
                    },
                    operation: "PURCHASE",
                  },
                });
               Checkout.showPaymentPage();
            
               
            </script> 
            </body>

            </html>
<?php



// echo '<pre>';
// var_dump($_SESSION);
            }
         else
         {
            echo "Error: " . $sql . "<br>" . $conn->error;
         }
    }
 } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
    //header("Location: step5.php");
 }

?>

