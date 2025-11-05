<?php



session_start(); //start the PHP_session function
include_once('config.php');
include_once('security.php');
    if(isset($_SESSION['ccart']))
    {
        $cart = $_SESSION['ccart'];
        $cartcount = count($cart);
        if($cartcount == 0)
        {
            var_dump("Hi cart isset count 0");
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
        var_dump("Hi cart isset false");
    }

    if(!isset($_SESSION['cuser']))
    {
        var_dump("Hi user isset false");
        header("Location: step2.php");
    }

    if(!isset($_SESSION['cdate']))
    {
        header("Location: index.php");
        var_dump("Hi date isset false");
        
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
			<img src="images/logo.png">
		  
		   <div class="stepper-wrapper">
				<div class="stepper-item completed">
					<div class="step-counter done">1</div>
					<div class="step-name">TICKETS</div>
				</div>
				<div class="stepper-item completed">
					<div class="step-counter done">2</div>
					<div class="step-name">YOUR DETAILS</div>
				</div>
				<div class="stepper-item active">
					<div class="step-counter">3</div>
					<div class="step-name">REVIEW ORDER</div>
				</div>
				<div class="stepper-item">
					<div class="step-counter">4</div>
					<div class="step-name">PAYMENT</div>
				</div>
				<div class="stepper-item">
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
				  
				  <fieldset class="body current padding-top30 padding-bottom30" >
					 <div class="fieldset-content">
					
    
                        <form action="" id="myForm" method="POST" onsubmit="return validateForm()">
						<section class="col-sm-12">
						   <a id="main-content"></a>  
						   <a class="buttonload">
                              <i class="fa fa-spinner fa-spin langload"></i>Loading Languages
                            </a>
    				       <a class="showhid2" id="google_translate_element"></a>
						   <h3 class="page-header uppercase-text" style="margin: 0; display:block; border: none;">Review Order (<a href="index.php" class="edit_info">Edit</a>) </h3>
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
															Title          
														 </th>
														 <th class="views-field views-field-nothing-1">
														 </th>
														 <th class="views-field views-field-commerce-unit-price">
															Price          
														 </th>
														 <th class="views-field views-field-qty-hotel">
															Qty          
														 </th>
														 <th class="views-field views-field-commerce-total">
															Amount          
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

                                                        for($i = 0; $i < $cartcount; $i++)
                                                        {
                                                            $totalfinalamount = (float)$cart[$i]->totalamount + $totalfinalamount;
                                                            $total_cgst = ($totalfinalamount / 120) * (float)$cart[$i]->cgstrate;
                                                            $total_sgst = ($totalfinalamount / 120) * (float)$cart[$i]->sgstrate;
                                                            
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
																	 <td class="component-title">Subtotal</td>
																	 <td class="component-total"><?php echo floor($subtotal * 100) / 100; ?>  USD</td>
																  </tr>
																  <tr class="component-type-service-tax-calculation odd">
																	 <td class="component-title">TVA &nbsp;&nbsp;&nbsp; 16%</td>   <!-- CGST TO TVA    -->
																	 <td class="component-total"><?php echo number_format((float)$total_cgst, 2, '.', ''); ?>  USD</td>
																  </tr>
																  <tr class="component-type-swachh-bharat-abhiyaan-tax even">
																	 <td class="component-title">Tourism Tax &nbsp;&nbsp;&nbsp; 4%</td> <!-- SGST TO Tourism Tax -->
																	 <td class="component-total"><?php echo number_format((float)$total_sgst, 2, '.', ''); ?>  USD</td>
																  </tr>
																  <tr class="component-type-commerce-price-formatted-amount even">
																	 <td class="component-title"><b>Cart total:</b></td>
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
												Customer Details      (<a href="step2.php" class="edit_info">Edit</a>)  
											 </div>
										  </legend>
										  <div class="panel-body">
											 <table class="checkout-review table table-striped">
												<tbody>
												   <tr class="pane-data even even">
													  <td colspan="2" class="pane-data-full">
														 
														 <div class="field field-name-field-full-name field-type-text field-label-inline clearfix">
															<div class="field-label">Full Name:&nbsp;</div>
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
															<div class="field-label">Phone No:&nbsp;</div>
															<div class="field-items">
															   <div class="field-item even"><?php echo '(+'.$user->countrycode.') '.$user->mobile_no ?></div>
															</div>
														 </div>
														 
													  </td>
												   </tr>
												</tbody>
											 </table>
										  </div>
									   </fieldset> 

									   <fieldset class="review_details panel panel-default form-wrapper" id="edit-review-details">
										<legend class="panel-heading">
											<div class="panel-title fieldset-legend">Billing information</div>
										</legend>
										<div class="panel-body">
											<table class="checkout-review table table-striped">
												<tbody>
													<tr class="pane-data even even">
													<td colspan="2" class="pane-data-full">
													<div class="field  field-type-text field-label-inline clearfix field-row">
														<div class="field-items flitems">
															<div class="field-label flabel">Name</div>
															<input type="text" name="name" id="name" required="">
														</div>
														<div class="field-items fritems">
															<div class="field-label flabel">Surname</div>
															<input type="text" name="surname" id="surname" required="">
														</div>
														<div class="field-items flitems">
															<div class="field-label flabel">Email</div>
															<input type="email" name="email" id="email" value="<?php echo $user->email_id ?>" required="">
														</div>
													</div>

													<div class="field  field-type-text field-label-inline clearfix field-row">
													<div class="field-items fritems">
														<div class="field-label flabel">Country Code</div>
															<select name="countrycode" id="countrycode">
																<option data-countrycode="CG" value="243" <?php if($user->countrycode == "243"){ echo "selected readonly";} ?> >Congo (+243)</option>
																<option data-countrycode="US" value="1" <?php if($user->countrycode == "1"){ echo "selected readonly";}  ?> >USA (+1)</option>
																<option data-countrycode="IN" value="91" <?php if($user->countrycode == "91"){ echo "selected readonly";}  ?>>India (+91)</option>
																<option data-countrycode="GB" value="44" <?php if($user->countrycode == "44"){ echo "selected readonly";}  ?>>UK (+44)</option>
																<optgroup label="Other countries">
																	<option data-countrycode="DZ" value="213" <?php if($user->countrycode == "213"){ echo "selected readonly";}  ?>>Algeria (+213)</option>
																	<option data-countrycode="AD" value="376" <?php if($user->countrycode == "376"){ echo "selected readonly";}  ?>>Andorra (+376)</option>
																	<option data-countrycode="AO" value="244" <?php if($user->countrycode == "244"){ echo "selected readonly";}  ?>>Angola (+244)</option>
																	<option data-countrycode="AI" value="1264" <?php if($user->countrycode == "1264"){ echo "selected readonly";}  ?>>Anguilla (+1264)</option>
																	<option data-countrycode="AG" value="1268" <?php if($user->countrycode == "1268"){ echo "selected readonly";}  ?>>Antigua &amp; Barbuda (+1268)</option>
																	<option data-countrycode="AR" value="54" <?php if($user->countrycode == "54"){ echo "selected readonly";}  ?>>Argentina (+54)</option>
																	<option data-countrycode="AM" value="374" <?php if($user->countrycode == "374"){ echo "selected readonly";}  ?>>Armenia (+374)</option>
																	<option data-countrycode="AW" value="297" <?php if($user->countrycode == "297"){ echo "selected readonly";}  ?>>Aruba (+297)</option>
																	<option data-countrycode="AU" value="61" <?php if($user->countrycode == "61"){ echo "selected readonly";}  ?>>Australia (+61)</option>
																	<option data-countrycode="AT" value="43" <?php if($user->countrycode == "43"){ echo "selected readonly";}  ?>>Austria (+43)</option>
																	<option data-countrycode="AZ" value="994" <?php if($user->countrycode == "994"){ echo "selected readonly";}  ?>>Azerbaijan (+994)</option>
																	<option data-countrycode="BS" value="1242" <?php if($user->countrycode == "1242"){ echo "selected readonly";}  ?>>Bahamas (+1242)</option>
																	<option data-countrycode="BH" value="973" <?php if($user->countrycode == "973"){ echo "selected readonly";}  ?>>Bahrain (+973)</option>
																	<option data-countrycode="BD" value="880" <?php if($user->countrycode == "880"){ echo "selected readonly";}  ?>>Bangladesh (+880)</option>
																	<option data-countrycode="BB" value="1246" <?php if($user->countrycode == "1246"){ echo "selected readonly";}  ?>>Barbados (+1246)</option>
																	<option data-countrycode="BY" value="375" <?php if($user->countrycode == "375"){ echo "selected readonly";}  ?>>Belarus (+375)</option>
																	<option data-countrycode="BE" value="32" <?php if($user->countrycode == "32"){ echo "selected readonly";}  ?>>Belgium (+32)</option>
																	<option data-countrycode="BZ" value="501" <?php if($user->countrycode == "501"){ echo "selected readonly";}  ?>>Belize (+501)</option>
																	<option data-countrycode="BJ" value="229" <?php if($user->countrycode == "229"){ echo "selected readonly";}  ?>>Benin (+229)</option>
																	<option data-countrycode="BM" value="1441" <?php if($user->countrycode == "1441"){ echo "selected readonly";}  ?>>Bermuda (+1441)</option>
																	<option data-countrycode="BT" value="975" <?php if($user->countrycode == "975"){ echo "selected readonly";}  ?>>Bhutan (+975)</option>
																	<option data-countrycode="BO" value="591" <?php if($user->countrycode == "591"){ echo "selected readonly";}  ?>>Bolivia (+591)</option>
																	<option data-countrycode="BA" value="387" <?php if($user->countrycode == "387"){ echo "selected readonly";}  ?>>Bosnia Herzegovina (+387)</option>
																	<option data-countrycode="BW" value="267" <?php if($user->countrycode == "267"){ echo "selected readonly";}  ?>>Botswana (+267)</option>
																	<option data-countrycode="BR" value="55" <?php if($user->countrycode == "55"){ echo "selected readonly";}  ?>>Brazil (+55)</option>
																	<option data-countrycode="BN" value="673" <?php if($user->countrycode == "673"){ echo "selected readonly";}  ?>>Brunei (+673)</option>
																	<option data-countrycode="BG" value="359" <?php if($user->countrycode == "359"){ echo "selected readonly";}  ?>>Bulgaria (+359)</option>
																	<option data-countrycode="BF" value="226" <?php if($user->countrycode == "226"){ echo "selected readonly";}  ?>>Burkina Faso (+226)</option>
																	<option data-countrycode="BI" value="257" <?php if($user->countrycode == "257"){ echo "selected readonly";}  ?>>Burundi (+257)</option>
																	<option data-countrycode="KH" value="855" <?php if($user->countrycode == "855"){ echo "selected readonly";}  ?>>Cambodia (+855)</option>
																	<option data-countrycode="CM" value="237" <?php if($user->countrycode == "237"){ echo "selected readonly";}  ?>>Cameroon (+237)</option>
																	<option data-countrycode="CV" value="238" <?php if($user->countrycode == "238"){ echo "selected readonly";}  ?>>Cape Verde Islands (+238)</option>
																	<option data-countrycode="KY" value="1345" <?php if($user->countrycode == "1345"){ echo "selected readonly";}  ?>>Cayman Islands (+1345)</option>
																	<option data-countrycode="CF" value="236" <?php if($user->countrycode == "236"){ echo "selected readonly";}  ?>>Central African Republic (+236)</option>
																	<option data-countrycode="CL" value="56" <?php if($user->countrycode == "56"){ echo "selected readonly";}  ?>>Chile (+56)</option>
																	<option data-countrycode="CN" value="86" <?php if($user->countrycode == "86"){ echo "selected readonly";}  ?>>China (+86)</option>
																	<option data-countrycode="CO" value="57" <?php if($user->countrycode == "57"){ echo "selected readonly";}  ?>>Colombia (+57)</option>
																	<option data-countrycode="KM" value="269" <?php if($user->countrycode == "269"){ echo "selected readonly";}  ?>>Comoros (+269)</option>
																	<option data-countrycode="CK" value="682" <?php if($user->countrycode == "682"){ echo "selected readonly";}  ?>>Cook Islands (+682)</option>
																	<option data-countrycode="CR" value="506" <?php if($user->countrycode == "506"){ echo "selected readonly";}  ?>>Costa Rica (+506)</option>
																	<option data-countrycode="HR" value="385" <?php if($user->countrycode == "385"){ echo "selected readonly";}  ?>>Croatia (+385)</option>
																	<option data-countrycode="CU" value="53" <?php if($user->countrycode == "53"){ echo "selected readonly";}  ?>>Cuba (+53)</option>
																	<option data-countrycode="CY" value="90392" <?php if($user->countrycode == "90392"){ echo "selected readonly";}  ?>>Cyprus North (+90392)</option>
																	<option data-countrycode="CY" value="357" <?php if($user->countrycode == "357"){ echo "selected readonly";}  ?>>Cyprus South (+357)</option>
																	<option data-countrycode="CZ" value="42" <?php if($user->countrycode == "42"){ echo "selected readonly";}  ?>>Czech Republic (+42)</option>
																	<option data-countrycode="DK" value="45" <?php if($user->countrycode == "45"){ echo "selected readonly";}  ?>>Denmark (+45)</option>
																	<option data-countrycode="DJ" value="253" <?php if($user->countrycode == "253"){ echo "selected readonly";}  ?>>Djibouti (+253)</option>
																	<option data-countrycode="DM" value="1809" <?php if($user->countrycode == "1809"){ echo "selected readonly";}  ?>>Dominica (+1809)</option>
																	<option data-countrycode="EC" value="593" <?php if($user->countrycode == "593"){ echo "selected readonly";}  ?>>Ecuador (+593)</option>
																	<option data-countrycode="EG" value="20" <?php if($user->countrycode == "20"){ echo "selected readonly";}  ?>>Egypt (+20)</option>
																	<option data-countrycode="SV" value="503" <?php if($user->countrycode == "503"){ echo "selected readonly";}  ?>>El Salvador (+503)</option>
																	<option data-countrycode="GQ" value="240" <?php if($user->countrycode == "240"){ echo "selected readonly";}  ?>>Equatorial Guinea (+240)</option>
																	<option data-countrycode="ER" value="291" <?php if($user->countrycode == "291"){ echo "selected readonly";}  ?>>Eritrea (+291)</option>
																	<option data-countrycode="EE" value="372" <?php if($user->countrycode == "372"){ echo "selected readonly";}  ?>>Estonia (+372)</option>
																	<option data-countrycode="ET" value="251" <?php if($user->countrycode == "251"){ echo "selected readonly";}  ?>>Ethiopia (+251)</option>
																	<option data-countrycode="FK" value="500" <?php if($user->countrycode == "500"){ echo "selected readonly";}  ?>>Falkland Islands (+500)</option>
																	<option data-countrycode="FO" value="298" <?php if($user->countrycode == "298"){ echo "selected readonly";}  ?>>Faroe Islands (+298)</option>
																	<option data-countrycode="FJ" value="679" <?php if($user->countrycode == "679"){ echo "selected readonly";}  ?>>Fiji (+679)</option>
																	<option data-countrycode="FI" value="358" <?php if($user->countrycode == "358"){ echo "selected readonly";}  ?>>Finland (+358)</option>
																	<option data-countrycode="FR" value="33" <?php if($user->countrycode == "33"){ echo "selected readonly";}  ?>>France (+33)</option>
																	<option data-countrycode="GF" value="594" <?php if($user->countrycode == "594"){ echo "selected readonly";}  ?>>French Guiana (+594)</option>
																	<option data-countrycode="PF" value="689" <?php if($user->countrycode == "689"){ echo "selected readonly";}  ?>>French Polynesia (+689)</option>
																	<option data-countrycode="GA" value="241" <?php if($user->countrycode == "241"){ echo "selected readonly";}  ?>>Gabon (+241)</option>
																	<option data-countrycode="GM" value="220" <?php if($user->countrycode == "220"){ echo "selected readonly";}  ?>>Gambia (+220)</option>
																	<option data-countrycode="GE" value="7880" <?php if($user->countrycode == "7880"){ echo "selected readonly";}  ?>>Georgia (+7880)</option>
																	<option data-countrycode="DE" value="49" <?php if($user->countrycode == "49"){ echo "selected readonly";}  ?>>Germany (+49)</option>
																	<option data-countrycode="GH" value="233" <?php if($user->countrycode == "233"){ echo "selected readonly";}  ?>>Ghana (+233)</option>
																	<option data-countrycode="GI" value="350" <?php if($user->countrycode == "350"){ echo "selected readonly";}  ?>>Gibraltar (+350)</option>
																	<option data-countrycode="GR" value="30" <?php if($user->countrycode == "30"){ echo "selected readonly";}  ?>>Greece (+30)</option>
																	<option data-countrycode="GL" value="299" <?php if($user->countrycode == "299"){ echo "selected readonly";}  ?>>Greenland (+299)</option>
																	<option data-countrycode="GD" value="1473" <?php if($user->countrycode == "1473"){ echo "selected readonly";}  ?>>Grenada (+1473)</option>
																	<option data-countrycode="GP" value="590" <?php if($user->countrycode == "590"){ echo "selected readonly";}  ?>>Guadeloupe (+590)</option>
																	<option data-countrycode="GU" value="671" <?php if($user->countrycode == "671"){ echo "selected readonly";}  ?>>Guam (+671)</option>
																	<option data-countrycode="GT" value="502" <?php if($user->countrycode == "502"){ echo "selected readonly";}  ?>>Guatemala (+502)</option>
																	<option data-countrycode="GN" value="224" <?php if($user->countrycode == "224"){ echo "selected readonly";}  ?>>Guinea (+224)</option>
																	<option data-countrycode="GW" value="245" <?php if($user->countrycode == "245"){ echo "selected readonly";}  ?>>Guinea - Bissau (+245)</option>
																	<option data-countrycode="GY" value="592" <?php if($user->countrycode == "592"){ echo "selected readonly";}  ?>>Guyana (+592)</option>
																	<option data-countrycode="HT" value="509" <?php if($user->countrycode == "509"){ echo "selected readonly";}  ?>>Haiti (+509)</option>
																	<option data-countrycode="HN" value="504" <?php if($user->countrycode == "504"){ echo "selected readonly";}  ?>>Honduras (+504)</option>
																	<option data-countrycode="HK" value="852" <?php if($user->countrycode == "852"){ echo "selected readonly";}  ?>>Hong Kong (+852)</option>
																	<option data-countrycode="HU" value="36" <?php if($user->countrycode == "36"){ echo "selected readonly";}  ?>>Hungary (+36)</option>
																	<option data-countrycode="IS" value="354" <?php if($user->countrycode == "354"){ echo "selected readonly";}  ?>>Iceland (+354)</option>
																	<option data-countrycode="ID" value="62" <?php if($user->countrycode == "62"){ echo "selected readonly";}  ?>>Indonesia (+62)</option>
																	<option data-countrycode="IR" value="98" <?php if($user->countrycode == "98"){ echo "selected readonly";}  ?>>Iran (+98)</option>
																	<option data-countrycode="IQ" value="964" <?php if($user->countrycode == "964"){ echo "selected readonly";}  ?>>Iraq (+964)</option>
																	<option data-countrycode="IE" value="353" <?php if($user->countrycode == "353"){ echo "selected readonly";}  ?>>Ireland (+353)</option>
																	<option data-countrycode="IL" value="972" <?php if($user->countrycode == "972"){ echo "selected readonly";}  ?>>Israel (+972)</option>
																	<option data-countrycode="IT" value="39" <?php if($user->countrycode == "39"){ echo "selected readonly";}  ?>>Italy (+39)</option>
																	<option data-countrycode="JM" value="1876" <?php if($user->countrycode == "1876"){ echo "selected readonly";}  ?>>Jamaica (+1876)</option>
																	<option data-countrycode="JP" value="81" <?php if($user->countrycode == "81"){ echo "selected readonly";}  ?>>Japan (+81)</option>
																	<option data-countrycode="JO" value="962" <?php if($user->countrycode == "962"){ echo "selected readonly";}  ?>>Jordan (+962)</option>
																	<option data-countrycode="KE" value="254" <?php if($user->countrycode == "254"){ echo "selected readonly";}  ?>>Kenya (+254)</option>
																	<option data-countrycode="KI" value="686" <?php if($user->countrycode == "686"){ echo "selected readonly";}  ?>>Kiribati (+686)</option>
																	<option data-countrycode="KP" value="850" <?php if($user->countrycode == "850"){ echo "selected readonly";}  ?>>Korea North (+850)</option>
																	<option data-countrycode="KR" value="82" <?php if($user->countrycode == "82"){ echo "selected readonly";}  ?>>Korea South (+82)</option>
																	<option data-countrycode="KW" value="965" <?php if($user->countrycode == "965"){ echo "selected readonly";}  ?>>Kuwait (+965)</option>
																	<option data-countrycode="KG" value="996" <?php if($user->countrycode == "996"){ echo "selected readonly";}  ?>>Kyrgyzstan (+996)</option>
																	<option data-countrycode="LA" value="856" <?php if($user->countrycode == "856"){ echo "selected readonly";}  ?>>Laos (+856)</option>
																	<option data-countrycode="LV" value="371" <?php if($user->countrycode == "371"){ echo "selected readonly";}  ?>>Latvia (+371)</option>
																	<option data-countrycode="LB" value="961" <?php if($user->countrycode == "961"){ echo "selected readonly";}  ?>>Lebanon (+961)</option>
																	<option data-countrycode="LS" value="266" <?php if($user->countrycode == "266"){ echo "selected readonly";}  ?>>Lesotho (+266)</option>
																	<option data-countrycode="LR" value="231" <?php if($user->countrycode == "231"){ echo "selected readonly";}  ?>>Liberia (+231)</option>
																	<option data-countrycode="LY" value="218" <?php if($user->countrycode == "218"){ echo "selected readonly";}  ?>>Libya (+218)</option>
																	<option data-countrycode="LI" value="417" <?php if($user->countrycode == "417"){ echo "selected readonly";}  ?>>Liechtenstein (+417)</option>
																	<option data-countrycode="LT" value="370" <?php if($user->countrycode == "370"){ echo "selected readonly";}  ?>>Lithuania (+370)</option>
																	<option data-countrycode="LU" value="352" <?php if($user->countrycode == "352"){ echo "selected readonly";}  ?>>Luxembourg (+352)</option>
																	<option data-countrycode="MO" value="853" <?php if($user->countrycode == "853"){ echo "selected readonly";}  ?>>Macao (+853)</option>
																	<option data-countrycode="MK" value="389"  <?php if($user->countrycode == "389"){ echo "selected readonly";}  ?>>Macedonia (+389)</option>
																	<option data-countrycode="MG" value="261" <?php if($user->countrycode == "261"){ echo "selected readonly";}  ?>>Madagascar (+261)</option>
																	<option data-countrycode="MW" value="265" <?php if($user->countrycode == "265"){ echo "selected readonly";}  ?>>Malawi (+265)</option>
																	<option data-countrycode="MY" value="60" <?php if($user->countrycode == "60"){ echo "selected readonly";}  ?>>Malaysia (+60)</option>
																	<option data-countrycode="MV" value="960" <?php if($user->countrycode == "960"){ echo "selected readonly";}  ?>>Maldives (+960)</option>
																	<option data-countrycode="ML" value="223" <?php if($user->countrycode == "223"){ echo "selected readonly";}  ?>>Mali (+223)</option>
																	<option data-countrycode="MT" value="356" <?php if($user->countrycode == "356"){ echo "selected readonly";}  ?>>Malta (+356)</option>
																	<option data-countrycode="MH" value="692" <?php if($user->countrycode == "692"){ echo "selected readonly";}  ?>>Marshall Islands (+692)</option>
																	<option data-countrycode="MQ" value="596" <?php if($user->countrycode == "596"){ echo "selected readonly";}  ?>>Martinique (+596)</option>
																	<option data-countrycode="MR" value="222" <?php if($user->countrycode == "222"){ echo "selected readonly";}  ?>>Mauritania (+222)</option>
																	<option data-countrycode="YT" value="269" <?php if($user->countrycode == "269"){ echo "selected readonly";}  ?>>Mayotte (+269)</option>
																	<option data-countrycode="MX" value="52" <?php if($user->countrycode == "52"){ echo "selected readonly";}  ?>>Mexico (+52)</option>
																	<option data-countrycode="FM" value="691" <?php if($user->countrycode == "691"){ echo "selected readonly";}  ?>>Micronesia (+691)</option>
																	<option data-countrycode="MD" value="373" <?php if($user->countrycode == "373"){ echo "selected readonly";}  ?>>Moldova (+373)</option>
																	<option data-countrycode="MC" value="377" <?php if($user->countrycode == "377"){ echo "selected readonly";}  ?>>Monaco (+377)</option>
																	<option data-countrycode="MN" value="976" <?php if($user->countrycode == "976"){ echo "selected readonly";}  ?>>Mongolia (+976)</option>
																	<option data-countrycode="MS" value="1664" <?php if($user->countrycode == "1664"){ echo "selected readonly";}  ?>>Montserrat (+1664)</option>
																	<option data-countrycode="MA" value="212" <?php if($user->countrycode == "212"){ echo "selected readonly";}  ?>>Morocco (+212)</option>
																	<option data-countrycode="MZ" value="258" <?php if($user->countrycode == "258"){ echo "selected readonly";}  ?>>Mozambique (+258)</option>
																	<option data-countrycode="MN" value="95" <?php if($user->countrycode == "95"){ echo "selected readonly";}  ?>>Myanmar (+95)</option>
																	<option data-countrycode="NA" value="264" <?php if($user->countrycode == "264"){ echo "selected readonly";}  ?>>Namibia (+264)</option>
																	<option data-countrycode="NR" value="674" <?php if($user->countrycode == "674"){ echo "selected readonly";}  ?>>Nauru (+674)</option>
																	<option data-countrycode="NP" value="977" <?php if($user->countrycode == "977"){ echo "selected readonly";}  ?>>Nepal (+977)</option>
																	<option data-countrycode="NL" value="31" <?php if($user->countrycode == "31"){ echo "selected readonly";}  ?>>Netherlands (+31)</option>
																	<option data-countrycode="NC" value="687" <?php if($user->countrycode == "687"){ echo "selected readonly";}  ?>>New Caledonia (+687)</option>
																	<option data-countrycode="NZ" value="64" <?php if($user->countrycode == "64"){ echo "selected readonly";}  ?>>New Zealand (+64)</option>
																	<option data-countrycode="NI" value="505" <?php if($user->countrycode == "505"){ echo "selected readonly";}  ?>>Nicaragua (+505)</option>
																	<option data-countrycode="NE" value="227" <?php if($user->countrycode == "227"){ echo "selected readonly";}  ?>>Niger (+227)</option>
																	<option data-countrycode="NG" value="234" <?php if($user->countrycode == "234"){ echo "selected readonly";}  ?>>Nigeria (+234)</option>
																	<option data-countrycode="NU" value="683" <?php if($user->countrycode == "683"){ echo "selected readonly";}  ?>>Niue (+683)</option>
																	<option data-countrycode="NF" value="672" <?php if($user->countrycode == "672"){ echo "selected readonly";}  ?>>Norfolk Islands (+672)</option>
																	<option data-countrycode="NP" value="670" <?php if($user->countrycode == "670"){ echo "selected readonly";}  ?>>Northern Marianas (+670)</option>
																	<option data-countrycode="NO" value="47" <?php if($user->countrycode == "47"){ echo "selected readonly";}  ?>>Norway (+47)</option>
																	<option data-countrycode="OM" value="968" <?php if($user->countrycode == "968"){ echo "selected readonly";}  ?>>Oman (+968)</option>
																	<option data-countrycode="PW" value="680" <?php if($user->countrycode == "680"){ echo "selected readonly";}  ?>>Palau (+680)</option>
																	<option data-countrycode="PA" value="507" <?php if($user->countrycode == "507"){ echo "selected readonly";}  ?>>Panama (+507)</option>
																	<option data-countrycode="PG" value="675" <?php if($user->countrycode == "675"){ echo "selected readonly";}  ?>>Papua New Guinea (+675)</option>
																	<option data-countrycode="PY" value="595" <?php if($user->countrycode == "595"){ echo "selected readonly";}  ?>>Paraguay (+595)</option>
																	<option data-countrycode="PE" value="51" <?php if($user->countrycode == "51"){ echo "selected readonly";}  ?>>Peru (+51)</option>
																	<option data-countrycode="PH" value="63" <?php if($user->countrycode == "63"){ echo "selected readonly";}  ?>>Philippines (+63)</option>
																	<option data-countrycode="PL" value="48" <?php if($user->countrycode == "48"){ echo "selected readonly";}  ?>>Poland (+48)</option>
																	<option data-countrycode="PT" value="351" <?php if($user->countrycode == "351"){ echo "selected readonly";}  ?>>Portugal (+351)</option>
																	<option data-countrycode="PR" value="1787" <?php if($user->countrycode == "1787"){ echo "selected readonly";}  ?>>Puerto Rico (+1787)</option>
																	<option data-countrycode="QA" value="974" <?php if($user->countrycode == "974"){ echo "selected readonly";}  ?>>Qatar (+974)</option>
																	<option data-countrycode="RE" value="262" <?php if($user->countrycode == "262"){ echo "selected readonly";}  ?>>Reunion (+262)</option>
																	<option data-countrycode="RO" value="40" <?php if($user->countrycode == "40"){ echo "selected readonly";}  ?>>Romania (+40)</option>
																	<option data-countrycode="RU" value="7" <?php if($user->countrycode == "7"){ echo "selected readonly";}  ?>>Russia (+7)</option>
																	<option data-countrycode="RW" value="250" <?php if($user->countrycode == "250"){ echo "selected readonly";}  ?>>Rwanda (+250)</option>
																	<option data-countrycode="SM" value="378" <?php if($user->countrycode == "378"){ echo "selected readonly";}  ?>>San Marino (+378)</option>
																	<option data-countrycode="ST" value="239" <?php if($user->countrycode == "239"){ echo "selected readonly";}  ?>>Sao Tome &amp; Principe (+239)</option>
																	<option data-countrycode="SA" value="966" <?php if($user->countrycode == "966"){ echo "selected readonly";}  ?>>Saudi Arabia (+966)</option>
																	<option data-countrycode="SN" value="221" <?php if($user->countrycode == "221"){ echo "selected readonly";}  ?>>Senegal (+221)</option>
																	<option data-countrycode="CS" value="381" <?php if($user->countrycode == "381"){ echo "selected readonly";}  ?>>Serbia (+381)</option>
																	<option data-countrycode="SC" value="248" <?php if($user->countrycode == "248"){ echo "selected readonly";}  ?>>Seychelles (+248)</option>
																	<option data-countrycode="SL" value="232" <?php if($user->countrycode == "232"){ echo "selected readonly";}  ?>>Sierra Leone (+232)</option>
																	<option data-countrycode="SG" value="65" <?php if($user->countrycode == "65"){ echo "selected readonly";}  ?>>Singapore (+65)</option>
																	<option data-countrycode="SK" value="421" <?php if($user->countrycode == "421"){ echo "selected readonly";}  ?>>Slovak Republic (+421)</option>
																	<option data-countrycode="SI" value="386" <?php if($user->countrycode == "386"){ echo "selected readonly";}  ?>>Slovenia (+386)</option>
																	<option data-countrycode="SB" value="677" <?php if($user->countrycode == "677"){ echo "selected readonly";}  ?>>Solomon Islands (+677)</option>
																	<option data-countrycode="SO" value="252" <?php if($user->countrycode == "252"){ echo "selected readonly";}  ?>>Somalia (+252)</option>
																	<option data-countrycode="ZA" value="27" <?php if($user->countrycode == "27"){ echo "selected readonly";}  ?>>South Africa (+27)</option>
																	<option data-countrycode="ES" value="34" <?php if($user->countrycode == "34"){ echo "selected readonly";}  ?>>Spain (+34)</option>
																	<option data-countrycode="LK" value="94" <?php if($user->countrycode == "94"){ echo "selected readonly";}  ?>>Sri Lanka (+94)</option>
																	<option data-countrycode="SH" value="290" <?php if($user->countrycode == "290"){ echo "selected readonly";}  ?>>St. Helena (+290)</option>
																	<option data-countrycode="KN" value="1869" <?php if($user->countrycode == "1869"){ echo "selected readonly";}  ?>>St. Kitts (+1869)</option>
																	<option data-countrycode="SC" value="1758" <?php if($user->countrycode == "1758"){ echo "selected readonly";}  ?>>St. Lucia (+1758)</option>
																	<option data-countrycode="SD" value="249" <?php if($user->countrycode == "249"){ echo "selected readonly";}  ?>>Sudan (+249)</option>
																	<option data-countrycode="SR" value="597" <?php if($user->countrycode == "597"){ echo "selected readonly";}  ?>>Suriname (+597)</option>
																	<option data-countrycode="SZ" value="268" <?php if($user->countrycode == "268"){ echo "selected readonly";}  ?>>Swaziland (+268)</option>
																	<option data-countrycode="SE" value="46" <?php if($user->countrycode == "46"){ echo "selected readonly";}  ?>>Sweden (+46)</option>
																	<option data-countrycode="CH" value="41" <?php if($user->countrycode == "41"){ echo "selected readonly";}  ?>>Switzerland (+41)</option>
																	<option data-countrycode="SI" value="963" <?php if($user->countrycode == "963"){ echo "selected readonly";}  ?>>Syria (+963)</option>
																	<option data-countrycode="TW" value="886" <?php if($user->countrycode == "886"){ echo "selected readonly";}  ?>>Taiwan (+886)</option>
																	<option data-countrycode="TH" value="66" <?php if($user->countrycode == "66"){ echo "selected readonly";}  ?>>Thailand (+66)</option>
																	<option data-countrycode="TG" value="228" <?php if($user->countrycode == "228"){ echo "selected readonly";}  ?>>Togo (+228)</option>
																	<option data-countrycode="TO" value="676" <?php if($user->countrycode == "676"){ echo "selected readonly";}  ?>>Tonga (+676)</option>
																	<option data-countrycode="TT" value="1868" <?php if($user->countrycode == "1868"){ echo "selected readonly";}  ?>>Trinidad &amp; Tobago (+1868)</option>
																	<option data-countrycode="TN" value="216" <?php if($user->countrycode == "216"){ echo "selected readonly";}  ?>>Tunisia (+216)</option>
																	<option data-countrycode="TR" value="90" <?php if($user->countrycode == "90"){ echo "selected readonly";}  ?>>Turkey (+90)</option>									<option data-countrycode="TM" value="993" <?php if($user->countrycode == "993"){ echo "selected readonly";}  ?>>Turkmenistan (+993)</option>
																	<option data-countrycode="TC" value="1649" <?php if($user->countrycode == "1649"){ echo "selected readonly";}  ?>>Turks &amp; Caicos Islands (+1649)</option>
																	<option data-countrycode="TV" value="688" <?php if($user->countrycode == "688"){ echo "selected readonly";}  ?>>Tuvalu (+688)</option>
																	<option data-countrycode="UG" value="256" <?php if($user->countrycode == "256"){ echo "selected readonly";}  ?>>Uganda (+256)</option>
																	<option data-countrycode="UA" value="380" <?php if($user->countrycode == "380"){ echo "selected readonly";}  ?>>Ukraine (+380)</option>
																	<option data-countrycode="AE" value="971" <?php if($user->countrycode == "971"){ echo "selected readonly";}  ?>>United Arab Emirates (+971)</option>
																	<option data-countrycode="UY" value="598" <?php if($user->countrycode == "598"){ echo "selected readonly";}  ?>>Uruguay (+598)</option>
																	<option data-countrycode="VU" value="678" <?php if($user->countrycode == "678"){ echo "selected readonly";}  ?>>Vanuatu (+678)</option>
																	<option data-countrycode="VA" value="379" <?php if($user->countrycode == "379"){ echo "selected readonly";}  ?>>Vatican City (+379)</option>
																	<option data-countrycode="VE" value="58" <?php if($user->countrycode == "58"){ echo "selected readonly";}  ?>>Venezuela (+58)</option>
																	<option data-countrycode="VN" value="84" <?php if($user->countrycode == "84"){ echo "selected readonly";}  ?>>Vietnam (+84)</option>
																	<option data-countrycode="WF" value="681" <?php if($user->countrycode == "681"){ echo "selected readonly";}  ?>>Wallis &amp; Futuna (+681)</option>
																	<option data-countrycode="YE" value="969" <?php if($user->countrycode == "969"){ echo "selected readonly";}  ?>>Yemen (North)(+969)</option>
																	<option data-countrycode="YE" value="967" <?php if($user->countrycode == "967"){ echo "selected readonly";}  ?>>Yemen (South)(+967)</option>
																	<option data-countrycode="ZM" value="260" <?php if($user->countrycode == "260"){ echo "selected readonly";}  ?>>Zambia (+260)</option>
																	<option data-countrycode="ZW" value="263" <?php if($user->countrycode == "263"){ echo "selected readonly";}  ?>>Zimbabwe (+263)</option>
																</optgroup>
															</select>
														</div>
														<div class="field-items fritems">
															<div class="field-label flabel">Phone</div>
															<input type="number" name="phone" id="phone" value="<?php echo $user->mobile_no ?>" required="">
														</div>
													</div>

													<div class="field field-type-text field-label-inline clearfix field-row">
														<div class="field-items flitems">
															<div class="field-label flabel">Address Line 1</div>
															<input type="text" name="addr1" id="addr1" required="">
														</div>
														<div class="field-items fritems">
															<div class="field-label flabel">Address Line 2</div>
															<input type="text" name="addr2" id="addr2" required="">
														</div>
													</div>

													<div class="field field-type-text field-label-inline clearfix field-row">
														<div class="field-items flitems">
															<div class="field-label flabel">City</div>
															<input type="text" name="city" id="city" required="">
														</div>
														<div class="field-items fritems">
															<div class="field-label flabel">State</div>
															<input type="text" name="state" id="state" required="">
														</div>
													</div>

													<div class="field field-type-text field-label-inline clearfix field-row">
														<div class="field-items flitems">
															<div class="field-label flabel">Country</div>
															<select name="country" id="country">
																<option value="CG" <?php if($user->countrycode == "243"){ echo "selected";} ?> >Congo</option>
																<option value="US"  <?php if($user->countrycode == "1"){ echo "selected";}  ?> >USA</option>
																<option value="IN"  <?php if($user->countrycode == "91"){ echo "selected";}  ?>>India</option>
																<option value="GB"  <?php if($user->countrycode == "44"){ echo "selected";}  ?>>UK</option>
																<optgroup label="Other countries">
																	<option value="DZ" <?php if($user->countrycode == "213"){ echo "selected";}  ?>>Algeria</option>
																	<option value="AD" <?php if($user->countrycode == "376"){ echo "selected";}  ?>>Andorra</option>
																	<option value="AO" <?php if($user->countrycode == "244"){ echo "selected";}  ?>>Angola</option>
																	<option value="AI"  <?php if($user->countrycode == "1264"){ echo "selected";}  ?>>Anguilla</option>
																	<option value="AG"  <?php if($user->countrycode == "1268"){ echo "selected";}  ?>>Antigua &amp; Barbuda</option>
																	<option value="AR" <?php if($user->countrycode == "54"){ echo "selected";}  ?>>Argentina</option>
																	<option value="AM" <?php if($user->countrycode == "374"){ echo "selected";}  ?>>Armenia</option>
																	<option value="AW"  <?php if($user->countrycode == "297"){ echo "selected";}  ?>>Aruba</option>
																	<option value="AU" <?php if($user->countrycode == "61"){ echo "selected";}  ?>>Australia</option>
																	<option value="AT" <?php if($user->countrycode == "43"){ echo "selected";}  ?>>Austria</option>
																	<option value="AZ" <?php if($user->countrycode == "994"){ echo "selected";}  ?>>Azerbaijan</option>
																	<option value="BS" <?php if($user->countrycode == "1242"){ echo "selected";}  ?>>Bahamas</option>
																	<option value="BH" <?php if($user->countrycode == "973"){ echo "selected";}  ?>>Bahrain</option>
																	<option value="BD" <?php if($user->countrycode == "880"){ echo "selected";}  ?>>Bangladesh</option>
																	<option value="BB" <?php if($user->countrycode == "1246"){ echo "selected";}  ?>>Barbados</option>
																	<option value="BY" <?php if($user->countrycode == "375"){ echo "selected";}  ?>>Belarus</option>
																	<option value="BE" <?php if($user->countrycode == "32"){ echo "selected";}  ?>>Belgium</option>
																	<option value="BZ" <?php if($user->countrycode == "501"){ echo "selected";}  ?>>Belize</option>
																	<option value="BJ" <?php if($user->countrycode == "229"){ echo "selected";}  ?>>Benin</option>
																	<option value="BM" <?php if($user->countrycode == "1441"){ echo "selected";}  ?>>Bermuda</option>
																	<option value="BT" <?php if($user->countrycode == "975"){ echo "selected";}  ?>>Bhutan</option>
																	<option value="BO" <?php if($user->countrycode == "591"){ echo "selected";}  ?>>Bolivia</option>
																	<option value="BA" <?php if($user->countrycode == "387"){ echo "selected";}  ?>>Bosnia Herzegovina</option>
																	<option value="BW" <?php if($user->countrycode == "267"){ echo "selected";}  ?>>Botswana</option>
																	<option value="BR" <?php if($user->countrycode == "55"){ echo "selected";}  ?>>Brazil</option>
																	<option value="BN" <?php if($user->countrycode == "673"){ echo "selected";}  ?>>Brunei</option>
																	<option value="BG" <?php if($user->countrycode == "359"){ echo "selected";}  ?>>Bulgaria</option>
																	<option value="BF" <?php if($user->countrycode == "226"){ echo "selected";}  ?>>Burkina Faso</option>
																	<option value="BI" <?php if($user->countrycode == "257"){ echo "selected";}  ?>>Burundi</option>
																	<option value="KH" <?php if($user->countrycode == "855"){ echo "selected";}  ?>>Cambodia</option>
																	<option value="CM" <?php if($user->countrycode == "237"){ echo "selected";}  ?>>Cameroon</option>
																	<option value="CV" <?php if($user->countrycode == "238"){ echo "selected";}  ?>>Cape Verde Islands</option>
																	<option value="KY" <?php if($user->countrycode == "1345"){ echo "selected";}  ?>>Cayman Islands</option>
																	<option value="CF" <?php if($user->countrycode == "236"){ echo "selected";}  ?>>Central African Republic</option>
																	<option value="CL" <?php if($user->countrycode == "56"){ echo "selected";}  ?>>Chile</option>
																	<option value="CN" <?php if($user->countrycode == "86"){ echo "selected";}  ?>>China</option>
																	<option value="CO" <?php if($user->countrycode == "57"){ echo "selected";}  ?>>Colombia</option>
																	<option value="KM" <?php if($user->countrycode == "269"){ echo "selected";}  ?>>Comoros</option>
																	<option value="CK" <?php if($user->countrycode == "682"){ echo "selected";}  ?>>Cook Islands</option>
																	<option value="CR" <?php if($user->countrycode == "506"){ echo "selected";}  ?>>Costa Rica</option>
																	<option value="HR" <?php if($user->countrycode == "385"){ echo "selected";}  ?>>Croatia</option>
																	<option value="CU" <?php if($user->countrycode == "53"){ echo "selected";}  ?>>Cuba</option>
																	<option value="CY" <?php if($user->countrycode == "90392"){ echo "selected";}  ?>>Cyprus North</option>
																	<option value="CY" <?php if($user->countrycode == "357"){ echo "selected";}  ?>>Cyprus South</option>
																	<option value="CZ" <?php if($user->countrycode == "42"){ echo "selected";}  ?>>Czech Republic</option>
																	<option value="DK" <?php if($user->countrycode == "45"){ echo "selected";}  ?>>Denmark</option>
																	<option value="DJ" <?php if($user->countrycode == "253"){ echo "selected";}  ?>>Djibouti</option>
																	<option value="DM" <?php if($user->countrycode == "1809"){ echo "selected";}  ?>>Dominica</option>
																	<option value="EC" <?php if($user->countrycode == "593"){ echo "selected";}  ?>>Ecuador</option>
																	<option value="EG" <?php if($user->countrycode == "20"){ echo "selected";}  ?>>Egypt</option>
																	<option value="SV" <?php if($user->countrycode == "503"){ echo "selected";}  ?>>El Salvador</option>
																	<option value="GQ" <?php if($user->countrycode == "240"){ echo "selected";}  ?>>Equatorial Guinea</option>
																	<option value="ER" <?php if($user->countrycode == "291"){ echo "selected";}  ?>>Eritrea</option>
																	<option value="EE" <?php if($user->countrycode == "372"){ echo "selected";}  ?>>Estonia</option>
																	<option value="ET" <?php if($user->countrycode == "251"){ echo "selected";}  ?>>Ethiopia</option>
																	<option value="FK" <?php if($user->countrycode == "500"){ echo "selected";}  ?>>Falkland Islands</option>
																	<option value="FO" <?php if($user->countrycode == "298"){ echo "selected";}  ?>>Faroe Island</option>
																	<option value="FJ" <?php if($user->countrycode == "679"){ echo "selected";}  ?>>Fiji</option>
																	<option value="FI" <?php if($user->countrycode == "358"){ echo "selected";}  ?>>Finland</option>
																	<option value="FR" <?php if($user->countrycode == "33"){ echo "selected";}  ?>>France</option>
																	<option value="GF" <?php if($user->countrycode == "594"){ echo "selected";}  ?>>French Guiana</option>
																	<option value="PF" <?php if($user->countrycode == "689"){ echo "selected";}  ?>>French Polynesia</option>
																	<option value="GA" <?php if($user->countrycode == "241"){ echo "selected";}  ?>>Gabon</option>
																	<option value="GM" <?php if($user->countrycode == "220"){ echo "selected";}  ?>>Gambia</option>
																	<option value="GE" <?php if($user->countrycode == "7880"){ echo "selected";}  ?>>Georgia</option>
																	<option value="DE" <?php if($user->countrycode == "49"){ echo "selected";}  ?>>Germany</option>
																	<option value="GH" <?php if($user->countrycode == "233"){ echo "selected";}  ?>>Ghana</option>
																	<option value="GI" <?php if($user->countrycode == "350"){ echo "selected";}  ?>>Gibraltar</option>
																	<option value="GR" <?php if($user->countrycode == "30"){ echo "selected";}  ?>>Greece</option>
																	<option value="GL" <?php if($user->countrycode == "299"){ echo "selected";}  ?>>Greenland</option>
																	<option value="GD" <?php if($user->countrycode == "1473"){ echo "selected";}  ?>>Grenada</option>
																	<option value="GP" <?php if($user->countrycode == "590"){ echo "selected";}  ?>>Guadeloupe</option>
																	<option value="GU" <?php if($user->countrycode == "671"){ echo "selected";}  ?>>Guam</option>
																	<option value="GT" <?php if($user->countrycode == "502"){ echo "selected";}  ?>>Guatemala</option>
																	<option value="GN" <?php if($user->countrycode == "224"){ echo "selected";}  ?>>Guinea</option>
																	<option value="GW" <?php if($user->countrycode == "245"){ echo "selected";}  ?>>Guinea - Bissau</option>
																	<option value="GY" <?php if($user->countrycode == "592"){ echo "selected";}  ?>>Guyana</option>
																	<option value="HT" <?php if($user->countrycode == "509"){ echo "selected";}  ?>>Haiti</option>
																	<option value="HN" <?php if($user->countrycode == "504"){ echo "selected";}  ?>>Honduras</option>
																	<option value="HK" <?php if($user->countrycode == "852"){ echo "selected";}  ?>>Hong Kong</option>
																	<option value="HU" <?php if($user->countrycode == "36"){ echo "selected";}  ?>>Hungary</option>
																	<option value="IS" <?php if($user->countrycode == "354"){ echo "selected";}  ?>>Iceland</option>
																	<option value="ID" <?php if($user->countrycode == "62"){ echo "selected";}  ?>>Indonesia</option>
																	<option value="IR" <?php if($user->countrycode == "98"){ echo "selected";}  ?>>Iran</option>
																	<option value="IQ" <?php if($user->countrycode == "964"){ echo "selected";}  ?>>Iraq</option>
																	<option value="IE" <?php if($user->countrycode == "353"){ echo "selected";}  ?>>Ireland</option>
																	<option value="IL" <?php if($user->countrycode == "972"){ echo "selected";}  ?>>Israel</option>
																	<option value="IT" <?php if($user->countrycode == "39"){ echo "selected";}  ?>>Italy</option>
																	<option value="JM" <?php if($user->countrycode == "1876"){ echo "selected";}  ?>>Jamaica</option>
																	<option value="JP" <?php if($user->countrycode == "81"){ echo "selected";}  ?>>Japan</option>
																	<option value="JO" <?php if($user->countrycode == "962"){ echo "selected";}  ?>>Jordan</option>
																	<option value="KE" <?php if($user->countrycode == "254"){ echo "selected";}  ?>>Kenya</option>
																	<option value="KI" <?php if($user->countrycode == "686"){ echo "selected";}  ?>>Kiribati</option>
																	<option value="KP" <?php if($user->countrycode == "850"){ echo "selected";}  ?>>Korea North</option>
																	<option value="KR" <?php if($user->countrycode == "82"){ echo "selected";}  ?>>Korea South</option>
																	<option value="KW" <?php if($user->countrycode == "965"){ echo "selected";}  ?>>Kuwait</option>
																	<option value="KG" <?php if($user->countrycode == "996"){ echo "selected";}  ?>>Kyrgyzstan</option>
																	<option value="LA" <?php if($user->countrycode == "856"){ echo "selected";}  ?>>Laos</option>
																	<option value="LV" <?php if($user->countrycode == "371"){ echo "selected";}  ?>>Latvia</option>
																	<option value="LB" <?php if($user->countrycode == "961"){ echo "selected";}  ?>>Lebanon</option>
																	<option value="LS" <?php if($user->countrycode == "266"){ echo "selected";}  ?>>Lesotho</option>
																	<option value="LR" <?php if($user->countrycode == "231"){ echo "selected";}  ?>>Liberia</option>
																	<option value="LY" <?php if($user->countrycode == "218"){ echo "selected";}  ?>>Libya</option>
																	<option value="LI" <?php if($user->countrycode == "417"){ echo "selected";}  ?>>Liechtenstein</option>
																	<option value="LT" <?php if($user->countrycode == "370"){ echo "selected";}  ?>>Lithuania</option>
																	<option value="LU" <?php if($user->countrycode == "352"){ echo "selected";}  ?>>Luxembourg</option>
																	<option value="MO" <?php if($user->countrycode == "853"){ echo "selected";}  ?>>Macao</option>
																	<option value="MK" <?php if($user->countrycode == "389"){ echo "selected";}  ?>>Macedonia</option>
																	<option value="MG" <?php if($user->countrycode == "261"){ echo "selected";}  ?>>Madagascar</option>
																	<option value="MW" <?php if($user->countrycode == "265"){ echo "selected";}  ?>>Malawi</option>
																	<option value="MY" <?php if($user->countrycode == "60"){ echo "selected";}  ?>>Malaysia</option>
																	<option value="MV" <?php if($user->countrycode == "960"){ echo "selected";}  ?>>Maldives</option>
																	<option value="ML" <?php if($user->countrycode == "223"){ echo "selected";}  ?>>Mali</option>
																	<option value="MT" <?php if($user->countrycode == "356"){ echo "selected";}  ?>>Malta</option>
																	<option value="MH" <?php if($user->countrycode == "692"){ echo "selected";}  ?>>Marshall Islands</option>
																	<option value="MQ" <?php if($user->countrycode == "596"){ echo "selected";}  ?>>Martinique</option>
																	<option value="MR" <?php if($user->countrycode == "222"){ echo "selected";}  ?>>Mauritania</option>
																	<option value="YT" <?php if($user->countrycode == "269"){ echo "selected";}  ?>>Mayotte</option>
																	<option value="MX" <?php if($user->countrycode == "52"){ echo "selected";}  ?>>Mexico</option>
																	<option value="FM" <?php if($user->countrycode == "691"){ echo "selected";}  ?>>Micronesia</option>
																	<option value="MD" <?php if($user->countrycode == "373"){ echo "selected";}  ?>>Moldova</option>
																	<option value="MC" <?php if($user->countrycode == "377"){ echo "selected";}  ?>>Monaco</option>
																	<option value="MN" <?php if($user->countrycode == "976"){ echo "selected";}  ?>>Mongolia</option>
																	<option value="MS" <?php if($user->countrycode == "1664"){ echo "selected";}  ?>>Montserrat</option>
																	<option value="MA" <?php if($user->countrycode == "212"){ echo "selected";}  ?>>Morocco</option>
																	<option value="MZ" <?php if($user->countrycode == "258"){ echo "selected";}  ?>>Mozambique</option>
																	<option value="MN" <?php if($user->countrycode == "95"){ echo "selected";}  ?>>Myanmar</option>
																	<option value="NA" <?php if($user->countrycode == "264"){ echo "selected";}  ?>>Namibia</option>
																	<option value="NR" <?php if($user->countrycode == "674"){ echo "selected";}  ?>>Nauru</option>
																	<option value="NP" <?php if($user->countrycode == "977"){ echo "selected";}  ?>>Nepal</option>
																	<option value="NL" <?php if($user->countrycode == "31"){ echo "selected";}  ?>>Netherlands</option>
																	<option value="NC" <?php if($user->countrycode == "687"){ echo "selected";}  ?>>New Caledonia</option>
																	<option value="NZ" <?php if($user->countrycode == "64"){ echo "selected";}  ?>>New Zealand</option>
																	<option value="NI" <?php if($user->countrycode == "505"){ echo "selected";}  ?>>Nicaragua</option>
																	<option value="NE" <?php if($user->countrycode == "227"){ echo "selected";}  ?>>Niger</option>
																	<option value="NG" <?php if($user->countrycode == "234"){ echo "selected";}  ?>>Nigeria</option>
																	<option value="NU" <?php if($user->countrycode == "683"){ echo "selected";}  ?>>Niue</option>
																	<option value="NF" <?php if($user->countrycode == "672"){ echo "selected";}  ?>>Norfolk Islands</option>
																	<option value="NP" <?php if($user->countrycode == "670"){ echo "selected";}  ?>>Northern Marianas</option>
																	<option value="NO" <?php if($user->countrycode == "47"){ echo "selected";}  ?>>Norway</option>
																	<option value="OM" <?php if($user->countrycode == "968"){ echo "selected";}  ?>>Oman</option>
																	<option value="PW" <?php if($user->countrycode == "680"){ echo "selected";}  ?>>Palau</option>
																	<option value="PA" <?php if($user->countrycode == "507"){ echo "selected";}  ?>>Panama</option>
																	<option value="PG" <?php if($user->countrycode == "675"){ echo "selected";}  ?>>Papua New Guinea</option>
																	<option value="PY" <?php if($user->countrycode == "595"){ echo "selected";}  ?>>Paraguay</option>
																	<option value="PE" <?php if($user->countrycode == "51"){ echo "selected";}  ?>>Peru</option>
																	<option value="PH" <?php if($user->countrycode == "63"){ echo "selected";}  ?>>Philippines</option>
																	<option value="PL" <?php if($user->countrycode == "48"){ echo "selected";}  ?>>Poland</option>
																	<option value="PT" <?php if($user->countrycode == "351"){ echo "selected";}  ?>>Portugal</option>
																	<option value="PR" <?php if($user->countrycode == "1787"){ echo "selected";}  ?>>Puerto Rico</option>
																	<option value="QA" <?php if($user->countrycode == "974"){ echo "selected";}  ?>>Qatar</option>
																	<option value="RE" <?php if($user->countrycode == "262"){ echo "selected";}  ?>>Reunion</option>
																	<option value="RO" <?php if($user->countrycode == "40"){ echo "selected";}  ?>>Romania</option>
																	<option value="RU" <?php if($user->countrycode == "7"){ echo "selected";}  ?>>Russia</option>
																	<option value="RW" <?php if($user->countrycode == "250"){ echo "selected";}  ?>>Rwanda</option>
																	<option value="SM" <?php if($user->countrycode == "378"){ echo "selected";}  ?>>San Marino</option>
																	<option value="ST" <?php if($user->countrycode == "239"){ echo "selected";}  ?>>Sao Tome &amp; Principe</option>
																	<option value="SA" <?php if($user->countrycode == "966"){ echo "selected";}  ?>>Saudi Arabia</option>
																	<option value="SN" <?php if($user->countrycode == "221"){ echo "selected";}  ?>>Senegal</option>
																	<option value="CS" <?php if($user->countrycode == "381"){ echo "selected";}  ?>>Serbia</option>
																	<option value="SC" <?php if($user->countrycode == "248"){ echo "selected";}  ?>>Seychelles</option>
																	<option value="SL" <?php if($user->countrycode == "232"){ echo "selected";}  ?>>Sierra Leone</option>
																	<option value="SG" <?php if($user->countrycode == "65"){ echo "selected";}  ?>>Singapore </option>
																	<option value="SK" <?php if($user->countrycode == "421"){ echo "selected";}  ?>>Slovak Republic </option>
																	<option value="SI" <?php if($user->countrycode == "386"){ echo "selected";}  ?>>Slovenia/option>
																	<option value="SB" <?php if($user->countrycode == "677"){ echo "selected";}  ?>>Solomon Islands</option>
																	<option value="SO" <?php if($user->countrycode == "252"){ echo "selected";}  ?>>Somalia</option>
																	<option value="ZA" <?php if($user->countrycode == "27"){ echo "selected";}  ?>>South Africa</option>
																	<option value="ES" <?php if($user->countrycode == "34"){ echo "selected";}  ?>>Spain</option>
																	<option value="LK" <?php if($user->countrycode == "94"){ echo "selected";}  ?>>Sri Lanka</option>
																	<option value="SH" <?php if($user->countrycode == "290"){ echo "selected";}  ?>>St. Helena</option>
																	<option value="KN" <?php if($user->countrycode == "1869"){ echo "selected";}  ?>>St. Kitts</option>
																	<option value="SC" <?php if($user->countrycode == "1758"){ echo "selected";}  ?>>St. Lucia</option>
																	<option value="SD" <?php if($user->countrycode == "249"){ echo "selected";}  ?>>Sudan</option>
																	<option value="SR" <?php if($user->countrycode == "597"){ echo "selected";}  ?>>Suriname</option>
																	<option value="SZ" <?php if($user->countrycode == "268"){ echo "selected";}  ?>>Swaziland</option>
																	<option value="SE" <?php if($user->countrycode == "46"){ echo "selected";}  ?>>Sweden</option>
																	<option value="CH" <?php if($user->countrycode == "41"){ echo "selected";}  ?>>Switzerland</option>
																	<option value="SI" <?php if($user->countrycode == "963"){ echo "selected";}  ?>>Syria</option>
																	<option value="TW" <?php if($user->countrycode == "886"){ echo "selected";}  ?>>Taiwan</option>
																	<option value="TH" <?php if($user->countrycode == "66"){ echo "selected";}  ?>>Thailand</option>
																	<option value="TG" <?php if($user->countrycode == "228"){ echo "selected";}  ?>>Togo</option>
																	<option value="TO" <?php if($user->countrycode == "676"){ echo "selected";}  ?>>Tonga</option>
																	<option value="TT" <?php if($user->countrycode == "1868"){ echo "selected";}  ?>>Trinidad &amp; Tobago</option>
																	<option value="TN" <?php if($user->countrycode == "216"){ echo "selected";}  ?>>Tunisia</option>
																	<option value="TR" <?php if($user->countrycode == "90"){ echo "selected";}  ?>>Turkey</option>									<option value="TM" value="993" <?php if($user->countrycode == "993"){ echo "selected";}  ?>>Turkmenistan (+993)</option>
																	<option value="TC" <?php if($user->countrycode == "1649"){ echo "selected";}  ?>>Turks &amp; Caicos Islands</option>
																	<option value="TV" <?php if($user->countrycode == "688"){ echo "selected";}  ?>>Tuvalu</option>
																	<option value="UG" <?php if($user->countrycode == "256"){ echo "selected";}  ?>>Uganda</option>
																	<option value="UA" <?php if($user->countrycode == "380"){ echo "selected";}  ?>>Ukraine</option>
																	<option value="AE" <?php if($user->countrycode == "971"){ echo "selected";}  ?>>United Arab Emirates</option>
																	<option value="UY" <?php if($user->countrycode == "598"){ echo "selected";}  ?>>Uruguay</option>
																	<option value="VU" <?php if($user->countrycode == "678"){ echo "selected";}  ?>>Vanuatu</option>
																	<option value="VA" <?php if($user->countrycode == "379"){ echo "selected";}  ?>>Vatican City</option>
																	<option value="VE" <?php if($user->countrycode == "58"){ echo "selected";}  ?>>Venezuela</option>
																	<option value="VN" <?php if($user->countrycode == "84"){ echo "selected";}  ?>>Vietnam</option>
																	<option value="WF" <?php if($user->countrycode == "681"){ echo "selected";}  ?>>Wallis &amp; Futun</option>
																	<option value="YE" <?php if($user->countrycode == "969"){ echo "selected";}  ?>>Yemen (North)</option>
																	<option value="YE" <?php if($user->countrycode == "967"){ echo "selected";}  ?>>Yemen (South)</option>
																	<option value="ZM" <?php if($user->countrycode == "260"){ echo "selected";}  ?>>Zambia </option>
																	<option value="ZW" <?php if($user->countrycode == "263"){ echo "selected";}  ?>>Zimbabwe</option>
																</optgroup>
															</select>
														</div>
														<!--<div class="field-items fritems">
															<div class="field-label flabel">Postal code</div>
															<input type="text" name="postalcode" id="postalcode" required="">
														</div> -->
													</div>
													  	
													</td>
													</tr>
												</tbody>
											</table>
										</div>
										</fieldset>
									   
									   <span style="margin: 10px 0 5px; font-weight: 600; display: block; font-size: 12px;">Chargeback, Cancellation & Refund Policy</span><span class="cancel-text" style="margin: 0; display: block; font-size: 12px; max-height: 75px; overflow-y: auto; border: 1px solid #aaa; padding: 5px;">
									   <p><strong>This document is an electronic record published in accordance under for access or usage of <a href="www.aquasplashwaterpark.com">www.aquasplashwaterpark.com</a> website. User agrees to adhere to the terms and conditions ("Terms of Use") relating to the use of <a href="www.aquasplashwaterpark.com">www.aquasplashwaterpark.com</a>("Website"). <strong></strong>
									   </strong></p>
									   <p><strong>This Website (<a href="www.aquasplashwaterpark.com">www.aquasplashwaterpark.com</a>) is owned and registered by AQUASPLASH WATER PARK AND RESORT having its registered office at ADDRESS: 14th street, Heavy goods vehicles, Municipality of limete, Kinshasa, Democratic Republic of Congo.</strong></p>
									   </span>
									  
									  
									   <div class="form-type-checkbox form-item-terms form-item checkbox">
										  
									        <input class="required" type="checkbox" id="edit-terms" name="terms" value="1" required>  <label for="edit-terms">I agree and accept the above mentioned Chargeback, Cancellation &amp; Refund Policy and general <a id="myBtn" class="ctools-use-modal termsandconditions ctools-use-modal-processed">Terms and Conditions</a> </label>
									   </div>

									   <div class="form-type-checkbox form-item-terms form-item" style="display:flex; margin-bottom: 10px;">
											<input type="radio" id="raw-bank" class="payment-type" onclick="myFunction(this.value)" name="payment-type" value="Raw Bank">
											<label for="raw-bank" style="width: 90px;">Raw Bank</label>
											<img src="images/1024px-Rawbank_logo.png" height="80" width="80" style="margin-top: -30px; border-radius: 50%; object-fit: contain;" alt="">
										</div>
										<!--<div class="form-type-checkbox form-item-terms form-item" style="display:flex;">-->
										<!--	<input type="radio" id="mastercard" class="payment-type" onclick="myFunction(this.value)" name="payment-type" value="Mastercard">-->
										<!--	<label for="mastercard" style="width: 90px;">Eco Bank</label>-->
										<!--	<img src="images/ecobank.jpeg" height="45" width="45" style="margin-top: -12px; border-radius: 50%; object-fit: contain;" alt="">-->
									 <!--  </div>-->
									 

									  
									</div>
								 </div>
							  </section>
							  <!-- /.block -->
						   </div>
						</section>	
                        
						
						<button type="submit" class="showhid2 showhid3"> CONTINUE TO PAYMENT </button>
                                                      
                        </form>
					 </div>
					 
				  </fieldset>
				  
			   </div>  
         </div>
      </div> 
	  
	  
	  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	  <link rel="stylesheet" href="/resources/demos/style.css">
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
	  
        <script>
        function validateForm() {
            var tac =  document.getElementById('edit-terms').checked;
            if (!tac)
            {
                alert("please accept terms and conditions");
                return false;
            }
			var formAction = $('#myForm').attr('action');
			if (formAction === ''){
				alert("please select payment type");
                return false;
			}


            return true;
        }

		function myFunction(value) { 
			if (value === "Raw Bank") {
				$("#myForm").attr('action', "step4.php");
			} else {
				$("#myForm").attr('action', "step4_backup.php");
			}
		}
      </script>

	  
   </body>
</html>