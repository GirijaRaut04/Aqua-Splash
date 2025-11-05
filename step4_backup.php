<?php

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

for($i=0; $i < $cartcount; $i++)
{
    $object = new stdClass();
    $object->PRICECARDCODE = $cart[$i]->code;
    $object->NOOFTICKETS = $cart[$i]->quantity;
    $object->RATE = $cart[$i]->ticketamount;
    $object->AMOUNT = $cart[$i]->totalamount;
    $object->TICKETDESCRIPTION = $cart[$i]->description;
    $ONLINEPAID_AMOUNT = $ONLINEPAID_AMOUNT + $cart[$i]->totalamount;

    array_push($bookingtickets, $object);
}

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
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $param);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$result_data1 = json_decode($result);
curl_close($ch);
//var_dump($result_data1);die;
// echo $result_data1->TXNSTATUSCODE;

if($result_data1->TXNSTATUSCODE == 1)
{
    header("Location: step5.php?orderid=0");
}

//Get the last booking number
$sql = 'SELECT * FROM orderdetails ORDER BY orderdetails_id DESC LIMIT 1';

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) 
{
    while($row = mysqli_fetch_assoc($result)) 
    {
        $last_booking_number = $row["bookingnumber"];
        
        //var_dump($last_booking_number);die;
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
            echo "Error: " . $sql2 . "<br>" . $conn->error;
            echo '<br><br>';
            echo $sql2;
            echo '<br><br>';
            echo "ticket insert error";
            $insertflag = false;
            break;
        }
    }
    // echo "insert order details success ". $insertflag;
    if($insertflag)
    {
        
        //$callbackurl = "http://localhost/ParkBooking/paycall.php";
        $ecobankParams = array();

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



        $ecobankParams["profile_id"] = PROFILE_ID;
        $ecobankParams["access_key"] = ACCESS_KEY;
        $ecobankParams["transaction_uuid"] =  $transaction_uuid;
        $ecobankParams["signed_date_time"] =  $signed_date_time;
        $ecobankParams["signed_field_names"] = "profile_id,access_key,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,auth_trans_ref_no,amount,currency,merchant_descriptor,override_custom_cancel_page,override_custom_receipt_page";
        $ecobankParams["unsigned_field_names"] = "signature,bill_to_forename,bill_to_surname,bill_to_email,bill_to_phone,bill_to_address_line1,bill_to_address_line2,bill_to_address_city,bill_to_address_state,bill_to_address_country,bill_to_address_postal_code,customer_ip_address,merchant_defined_data1,merchant_defined_data2,merchant_defined_data3,merchant_defined_data4";

        $ecobankParams["transaction_type"] =  $transaction_type;
        $ecobankParams["reference_number"] =  (string)$reference_number;
        $ecobankParams["auth_trans_ref_no"] =  (string)$auth_trans_ref_no;
        $ecobankParams["amount"] =  (string)$amount;
        $ecobankParams["currency"] =  $currency;
        $ecobankParams["locale"] =  $locale;
        $ecobankParams["merchant_descriptor"] =  $merchant_descriptor;
        $ecobankParams["bill_to_forename"] =  $bill_to_forename;
        $ecobankParams["bill_to_surname"] =  $bill_to_surname;
        $ecobankParams["bill_to_email"] =  $bill_to_email;
        $ecobankParams["bill_to_phone"] =  $bill_to_phone;
        $ecobankParams["bill_to_address_line1"] =  $bill_to_address_line1;
        $ecobankParams["bill_to_address_line2"] =  $bill_to_address_line2;
        $ecobankParams["bill_to_address_city"] =  $bill_to_address_city;
        $ecobankParams["bill_to_address_state"] =  $bill_to_address_state;
        $ecobankParams["bill_to_address_country"] =  $bill_to_address_country;
        $ecobankParams["bill_to_address_postal_code"] =  $bill_to_address_postal_code;


        
        // $ecobankParams["override_custom_cancel_page"] = $response_page;
        // $ecobankParams["override_custom_receipt_page"] = $response_page;
        $ecobankParams["customer_ip_address"] = $ip_address;
        $ecobankParams["line_item_count"] = "2";
        $ecobankParams["merchant_defined_data1"] = "MDD#1";
        $ecobankParams["merchant_defined_data2"] = "MDD#2";
        $ecobankParams["merchant_defined_data3"] = "MDD#3";
        $ecobankParams["merchant_defined_data4"] = "MDD#4";
        

        $_SESSION['ecobank'] = $ecobankParams;

        $_SESSION['order_id'] = $BOOKINGNUMBER;

        if (isset($_SESSION['cpricecard']) && is_array($_SESSION['cpricecard'])) {
            foreach ($_SESSION['cpricecard'] as $key => $object) {
                if (isset($object->DESCRIPTION)) {
                    $descriptionWithoutQuotes = str_replace("'", "", $object->DESCRIPTION);
                    $_SESSION['cpricecard'][$key]->DESCRIPTION = $descriptionWithoutQuotes;
                }
            }
        }

        if (isset($_SESSION['ccart']) && is_array($_SESSION['ccart'])) {
            foreach ($_SESSION['ccart'] as $key => $object) {
                if (isset($object->description)) {
                    $descriptionWithoutQuotes2 = str_replace("'", "", $object->description);
                    $_SESSION['ccart'][$key]->description = $descriptionWithoutQuotes2;
                }
            }
        }

        $session_data = json_encode($_SESSION);

        $inresp = "INSERT INTO session_info(session_data) VALUES ('$session_data')";

        $result = mysqli_query($conn, $inresp);

        $inserid = mysqli_insert_id($conn);

        $response_page = 'https://aquasplashwaterpark.com/bookings/paycall.php?id='.$inserid;
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $ecobankParams["override_custom_cancel_page"] = $response_page;
        $ecobankParams["override_custom_receipt_page"] = $response_page;
        

        $endpoint_url = PAYMENT_URL;
        
        $sql3 = "INSERT INTO ecobank_txn(transaction_uuid, decision, signed_date_time, transaction_type, reference_number, auth_trans_ref_no, amount, currency, locale, merchant_descriptor, bill_to_forename, bill_to_surname, bill_to_email, bill_to_phone, bill_to_address_line1, bill_to_address_line2, bill_to_address_city, bill_to_address_state, bill_to_address_country, bill_to_address_postal_code, customer_ip_address) VALUES('$transaction_uuid', 'PENDING', '$signed_date_time', '$transaction_type', '$reference_number', '$auth_trans_ref_no', '$amount', '$currency', '$locale', '$merchant_descriptor', '$bill_to_forename',  '$bill_to_surname', '$bill_to_email', '$bill_to_phone', '$bill_to_address_line1', '$bill_to_address_line2', '$bill_to_address_city', '$bill_to_address_state', '$bill_to_address_country', '$bill_to_address_postal_code', '$ip_address')";

        if(mysqli_query($conn, $sql3)) {
           
            ?>
            <html>

            <head>
                <title>Checkout Page</title>
               
            </head>

            <body>
                <center>
                    <h1>Please do not refresh this page.</h1>
                </center>
                <form method="post" action="<?php echo $endpoint_url ?>" name="f1">
                    
                    <?php
                    
                    $ecobank = $ecobankParams;
                    foreach ($ecobank as $key => $value) {
                        $params[$key] = $value;
                    }

                    ?>

                    <?php
                    foreach($ecobank as $key => $value) {
                        echo "<input type=\"hidden\" name=\"" . $key . "\" value=\"" . $value . "\"/>\n";
                    }
                    ?>
                    
                    <input type="hidden" name="signature" value="<?php echo sign($params) ?>" />
                </form>
                <script type="text/javascript">
                    document.f1.submit();
                </script>
            </body>

            </html>
<?php



// echo '<pre>';
// var_dump($_SESSION);
// echo '<pre>';die;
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

