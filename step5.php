<?php
session_start(); //start the PHP_session function

require 'vars.php';
require 'db.php';

error_reporting(0);


$orderid = isset($_GET["orderid"]) ? $_GET["orderid"] : 0000;

$bookingstatus = false;

$sql = "SELECT payment_status, booking_status FROM orderdetails WHERE bookingnumber ='$orderid'";
// var_dump($orderid); die;
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) 	
{
    while($row = mysqli_fetch_assoc($result)) 
    {
		 if($row["payment_status"] == "successful" && $row["booking_status"] == "successful")
		 {
			$bookingstatus = true;
		 }
    }
} 


if(!isset($_SESSION["cart"]))
{
	//header("Location: index.php");
}

if(!isset($_SESSION["user"]))
{
	//header("Location: index.php");
}

if(!isset($_SESSION["date"])){
	//header("Location: index.php");
}


?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Aqua Splash Water Park & Resort</title>
	<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
      <link rel="stylesheet" href="fonts/material-icon/css/material-design-iconic-font.min.css">
      <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	  
	  <link rel="shortcut icon" href="images/logo.png">
	  
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	
	<script type="text/javascript">
        function googleTranslateElementInit() {
          new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'en,fr'}, 'google_translate_element');
          if(jQuery('.skiptranslate').hasClass('goog-te-gadget')) {
              jQuery('.buttonload').remove();
            }
        }
    </script>
    
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    
    <style>
        #google_translate_element {
            float: right;
            position: static;
        }
    </style>
   </head>
   <body class="page-checkout page-checkout-review">
      <div class="main2"> 
         <div class="container container2"> 	
			<div class="dlogo">
                <img src="images/logo.png"> <br>
                <p class="laddr">14th street, Heavy goods vehicles, Municipality of limete Kinshasa, Democratic Republic of Congo</p> 
            </div>
		   
		   <div class="stepper-wrapper">
				<div class="stepper-item completed">
					<div class="step-counter done">1</div>
					<div class="step-name">TICKETS</div>
				</div>
				<div class="stepper-item completed">
					<div class="step-counter done">2</div>
					<div class="step-name">YOUR DETAILS</div>
				</div>
				<div class="stepper-item completed">
					<div class="step-counter done">3</div>
					<div class="step-name">REVIEW ORDER</div>
				</div>
				<div class="stepper-item completed">
					<div class="step-counter done">4</div>
					<div class="step-name">PAYMENT</div>
				</div>
				<div class="stepper-item active">
					<div class="step-counter">5</div>
					<div class="step-name">SUMMARY</div>
				</div>
			</div>
         </div>
         </div>
      </div>
      <div class="main"> 
         <div class="container"> 
			   <div class="content clearfix">
				  
				  <fieldset class="body current padding-top30 padding-bottom30">
					 <div class="fieldset-content">
						
						
						<div class="fullwidth center-align">
							<img src="<?php if($bookingstatus == true) { echo('images/success.png'); }  else { echo('images/failed.png'); }  ?>" width="100">
							<h2 style="padding: 0;"><?php if($bookingstatus == true) { echo "RESERVATION REUSSIE!"; } else { echo "Your Transaction failed!"; }  ?></h2>
							<p style="padding: 0;"><?php if($bookingstatus == true) { /*echo "Cash collect on the counter.";*/ } else { echo "Your transaction has failed, please try again."; }  ?></p>
						</div>
						
						
						<section class="col-sm-12">
						   <a id="main-content"></a>             
							<h3 class="page-header" style="margin: 0; padding-bottom: 20px; display:block; border: none;">Votre commandant: <?php echo "#".$orderid ?> <span id="printbtn" style="float:right;">
							<?php if($bookingstatus == true) { ?>
							<button class="showhid2" onclick="window.print();return false;">IMPRIMER/TELECHARGER</button></span>
							<?php } ?> </h3>
						   <div class="region region-content">
							  <section class="block block-views clearfix">
								 <div class="view view-addon-shopping-cart-form ">
									<div class="view-header">
									   <div class="visit-date">Visit Date: <span class="date-display-single"><?php echo $_SESSION['cdate'] ?></span> </div>
									</div>
									<div class="view-content">
									   <div class="commerce-line-item-views-form">
										  <div id="views-form-addon-shopping-cart-form-block-2">
											 <div>  
												<table class="views-table cols-5 table">
												   <thead>
													  <tr>
														 <th class="views-field views-field-title-1">
														  Titre          
														 </th>
														 <th class="views-field views-field-nothing-1">
														 </th>
														 <th class="views-field views-field-commerce-unit-price">
														 Prix          
														 </th>
														 <th class="views-field views-field-qty-hotel">
														 Qté          
														 </th>
														 <th class="views-field views-field-commerce-total">
														 Montant          
														 </th>
													  </tr>
												   </thead>
												   <tbody>
                                                   <?php 
                                                        $cart = $_SESSION['ccart'];
                                                        $user = $_SESSION['cuser'];
                                                        $cartcount = count($cart);
                                                        $totalfinalamount = 0.00;
                                                        $total_cgst = 0.00;
                                                        $total_sgst = 0.00;
														$subtotal = 0.00;
														$productdata = "";

                                                        for($i = 0; $i < $cartcount; $i++)
                                                        {
                                                            $totalfinalamount = (float)$cart[$i]->totalamount + $totalfinalamount;
                                                            $total_cgst = ($totalfinalamount / 120) * (float)$cart[$i]->cgstrate;
                                                            $total_sgst = ($totalfinalamount / 120) * (float)$cart[$i]->sgstrate;
															
															$productdata .= '
																				<table style="border-collapse:collapse;background: #2b31743d;" cellspacing="0" cellpadding="0" border="0" width="285px" align="left" bgcolor="#2b31743d">
																				<tbody>
																				  <tr>
																					<td style="padding: 15px 15px;" valign="top"> 
																					   <p><b>Review Order :</b></p>
																					   <br> 
																					   <p>'. (string)$cart[$i]->name .'&nbsp; &nbsp;: &nbsp; '. (string)$cart[$i]->description .'</p>
																					   <br> 
																					   <p>Prix &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : &nbsp;' . (string)$cart[$i]->ticketamount .' USD</p>
																					   <br> 
																					   <p>Qté &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: &nbsp;' . (string)$cart[$i]->quantity .'</p>
																					   <br> 
																					   <p>Montant &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : '. (string)$cart[$i]->totalamount .' USD</p>
																					</td>
																				  </tr>
																				</tbody>
																			 	</table>';
															
                                                    ?>
																			<tr class="odd views-row-first views-row-last">
																				<td class="views-field views-field-title-1">
																										<?php echo $cart[$i]->name ?>          
																				</td>
																				<td class="views-field views-field-nothing-1">
																					<div class="data_des"><?php echo $cart[$i]->description ?></div>
																					<span class="Weekend Delight - Experience Bundle"></span>
																					<div class="pickup_point_details"></div>
																				</td>
																				<td class="views-field views-field-commerce-unit-price price center-align">
																										<?php echo $cart[$i]->ticketamount ?>  USD          
																				</td>
																				<td class="views-field views-field-qty-hotel center-align">
																					<span class="qty-nmbr"><?php echo $cart[$i]->quantity ?></span>          
																				</td>
																				<td class="views-field views-field-commerce-total price">
																										<?php echo $cart[$i]->totalamount ?>  USD          
																				</td>
																			</tr>


                                                      <?php
                                                      }
                                                      $tax_total = $total_cgst + $total_sgst;
                                                      $subtotal = $totalfinalamount - $tax_total;
                                                    ?>
												   </tbody>
												</table>
												<div class="commerce-order-handler-area-order-total">
												   <div class="field field-name-commerce-order-total field-type-commerce-price field-label-hidden">
													  <div class="field-items">
														 <div class="field-item even">
															<table class="commerce-price-formatted-components table table-striped">
															   <tbody>
																  <tr class="component-type-base-price odd">
																	 <td class="component-title">Total partiel</td>
																	 <td class="component-total"><?php echo floor($subtotal * 100) / 100; ?>  USD</td>
																  </tr>
																  <tr class="component-type-service-tax-calculation odd">
																	 <td class="component-title">TVA&nbsp;&nbsp;&nbsp; 16%</td> <!-- CGST TO TVA   -->
																	 <td class="component-total"><?php echo number_format((float)$total_cgst, 2, '.', ''); ?>  USD</td>
																  </tr>
																  <tr class="component-type-swachh-bharat-abhiyaan-tax even">
																	 <td class="component-title">Taxe sur le tourisme &nbsp;&nbsp;&nbsp; 4%</td> <!-- SGST TO Tourism Tax -->
																	 <td class="component-total"><?php echo number_format((float)$total_sgst, 2, '.', ''); ?>  USD</td>
																  </tr>
																  <tr class="component-type-commerce-price-formatted-amount even">
																	 <td class="component-title"><b>Total du Panier:</b></td>
																	 <td class="component-total"><b><?php echo number_format((float)$totalfinalamount, 2, '.', ''); ?>  USD</b></td>
																  </tr>
															   </tbody>
															</table>
														 </div>
													  </div>
												   </div>
												</div> 
											 </div>
										  </div>
									   </div>
									</div>
								 </div>
							  </section>
							  <!-- /.block -->
							  <section id="block-system-main" class="block block-system clearfix">
								 <div id="commerce-checkout-form-review">
									<div>
									  
									   <fieldset class="review_details panel panel-default form-wrapper" id="edit-review-details">
										  <legend class="panel-heading">
											 <div class="panel-title fieldset-legend">
												Customer Details        
											 </div>
										  </legend>
										  <div class="panel-body">
											 <table class="checkout-review table table-striped">
												<tbody>
												   <tr class="pane-data even even">
													  <td colspan="2" class="pane-data-full">
														 
														 <div class="field field-name-field-full-name field-type-text field-label-inline clearfix">
															<div class="field-label">Nom Complet:&nbsp;</div>
															<div class="field-items">
															   <div class="field-item even"><?php echo $user->full_name ?></div>
															</div>
														 </div>
													 
														 <div class="field field-name-field-email-address field-type-text field-label-inline clearfix">
															<div class="field-label">Email ID:&nbsp;</div>
															<div class="field-items">
															   <div class="field-item even"><?php echo $user->email_id ?></div>
															</div>
														 </div>
														 
														 <div class="field field-name-commerce-firstdata-billing-phone field-type-text field-label-inline clearfix">
															<div class="field-label">No. de Téléphone:&nbsp;</div>
															<div class="field-items">
															   <div class="field-item even"><?php  echo '(+'.$user->countrycode.') '.$user->mobile_no ?></div>
															</div>
														 </div>
														 
													  </td>
												   </tr>
												</tbody>
											 </table>
										  </div>
										</fieldset>
										<a href="index.php"><button name="add_cart" value="Go Back" type="button" class=" add-to-cart-class">Go Back</button></a>
										<!-- <form method="POST" action="delses.php" >
										<input class="showhid2" type="submit" value="clear session" />								
										</form> -->
									 
									  
									</div>
								 </div>
							  </section>
							  <!-- /.block -->
						   </div>
						</section>	
						
						
					 </div>
					 
				  </fieldset>
				  
			   </div>  
         </div>
      </div> 
	  
	  
	  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	  <!--<link rel="stylesheet" href="/resources/demos/style.css"> -->
	  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	  <script>
	  $(function() {
		$("#datepicker" ).datepicker({ 
			minDate: 0,
			dateFormat: 'dd-mm-yy'
		});
		$("#datepicker").datepicker("setDate", new Date());
	  });
	  </script>
	  
      <!-- <script src="vendor/jquery/jquery.min.js"></script> -->
      <script src="vendor/jquery-validation/dist/jquery.validate.min.js"></script>
      <script src="vendor/jquery-validation/dist/additional-methods.min.js"></script>
      <script src="vendor/jquery-steps/jquery.steps.min.js"></script>
      <script src="vendor/minimalist-picker/dobpicker.js"></script>
      <script src="vendor/jquery.pwstrength/jquery.pwstrength.js"></script>
      <script src="js/main.js"></script>
      <script src="js/rocket-loader.min.js"></script>

	  
   </body>
</html>

<?php
require 'cmailtest.php';

$Vdata = file_get_contents('mailtmp.html');

//var_dump($_SESSION);die;

$user = $_SESSION['cuser'];
$to = $user->email_id;
$currentdate = date('d-m-Y');

//var_dump($productdata);die;
echo  $bookingstatus;
if($bookingstatus == true)
{

	$Vdata = file_get_contents('mailtmp.html');

	$Vdata = str_replace('{{visitdate}}', $_SESSION['cdate'], $Vdata);
	$Vdata = str_replace('{{currentdate}}', $currentdate, $Vdata);
	$Vdata = str_replace('{{orderid}}', $orderid, $Vdata);
	$Vdata = str_replace('{{productsdata}}', $productdata, $Vdata);
	$Vdata = str_replace('{{Subtotal}}', floor($subtotal * 100) / 100, $Vdata);
	$Vdata = str_replace('{{CGST}}', floor($total_cgst * 100) / 100, $Vdata);
	$Vdata = str_replace('{{SGST}}', floor($total_sgst * 100) / 100, $Vdata);
	$Vdata = str_replace('{{finalamount}}', floor($totalfinalamount * 100) / 100, $Vdata);
	$Vdata = str_replace('{{fullname}}', $user->full_name, $Vdata);
	$Vdata = str_replace('{{emailid}}', $user->email_id, $Vdata);
	$Vdata = str_replace('{{phoneno}}', '(+'.$user->countrycode.') '.$user->mobile_no, $Vdata);

	SendAEmail($Vdata, $to, adminmail); 

	$bookingmsg="Thanks for your Booking. Your booking ref no is ".$orderid." dated ".$_SESSION['cdate'];
							
	//$request2 = "http://173.45.76.227/send.aspx?username=shanku&pass=Shanku@123&route=trans1&senderid=SHANKU&numbers=".urlencode($user->mobile_no)."&message=".urlencode($bookingmsg);
				
	//$smassend2=file($request2);

}



// Unset all of the session variables.
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// Note: This will destroy the session, and not just the session data!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

	unset($_SESSION['ccart']);
	unset($_SESSION['cuser']);
	unset($_SESSION['cdate']);
	unset($_SESSION['ccartamount']);

// Finally, destroy the session.
session_destroy();

?>