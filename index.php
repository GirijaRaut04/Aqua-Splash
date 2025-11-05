<?php

session_start(); //start the PHP_session function 

date_default_timezone_set("Africa/Kinshasa");


error_reporting(0);

require 'vars.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if($_POST['action'] == "addtocart")
    {
        if (isset($_SESSION['ccart']))
        {
            //Do stuff
            $object = new stdClass();
            $object->name = $_POST['cname'];
            $object->code = $_POST['code'];
            $object->description = $_POST['description'];
            $object->ticketamount = $_POST['price'];
            $object->quantity = $_POST['quantity'];
            $object->totalamount = $_POST['total_cost'];
            $object->cgstrate = $_POST['cgst_rate'];;
            $object->cgstamount = $_POST['cgst_amount'];
            $object->sgstrate = $_POST['sgst_rate'];
            $object->sgstamout = $_POST['sgst_amount'];
            $object->category = $_POST['category'];
            $object->class = $_POST['class'];
            $object->subclass = $_POST['subclass'];
            $object->ispriorityticket = $_POST['ispriorityTicket'];
			$object->isprioritypass = $_POST['isprioritypass'];
			$object->date = $_POST['date'];
			$object->loccode = "MNS";

			$push = true;
			$cart = $_SESSION['ccart'];
			$cartcount = count($cart);
			for($i = 0; $i < $cartcount; $i++)
			{
				if($_POST['code'] == $cart[$i]->code)
				{
					$cart[$i] = $object;
					$push = false;
				}
			}
			if($push == true)
			{
				array_push($cart, $object);
			}
            $_SESSION['cdate'] = $_POST['date'];
			$_SESSION['ccart'] = $cart;
			$_SESSION['ccartamount'] = $_SESSION['ccartamount'] + $_POST['total_cost'];
			header("Location: ".$_SERVER['PHP_SELF']);
        }
        else
        {
            $cart = array();
            $object = new stdClass();
            $object->name = $_POST['cname'];
            $object->code = $_POST['code'];
            $object->description = $_POST['description'];
            $object->ticketamount = $_POST['price'];
            $object->quantity = $_POST['quantity'];
            $object->totalamount = $_POST['total_cost'];
            $object->cgstrate = $_POST['cgst_rate'];;
            $object->cgstamount = $_POST['cgst_amount'];
            $object->sgstrate = $_POST['sgst_rate'];;
            $object->sgstamout = $_POST['sgst_amount'];
            $object->category = $_POST['category'];
            $object->class = $_POST['class'];
            $object->subclass = $_POST['subclass'];
            $object->ispriorityticket = $_POST['ispriorityTicket'];
			$object->isprioritypass = $_POST['isprioritypass'];
			$object->date = $_POST['date'];
            $object->loccode = "MNS";
			array_push($cart, $object);
			$_SESSION['cdate'] = $_POST['date'];
			$_SESSION['ccart'] = $cart;
			$_SESSION['ccartamount'] = $_POST['total_cost'];
			header("Location: ".$_SERVER['PHP_SELF']);
        }
	}
	else if($_POST['action'] == "removefromcart")
	{
		if(isset($_SESSION['ccart']))
		{
			$cart = $_SESSION['ccart'];
			$newcart = array();
			$removecode = $_POST['code'];
			// Loop to find empty elements and  
			// unset the empty elements 
			$cartcount = count($cart);
			$_SESSION['ccartamount'] = $_SESSION['ccartamount'];
			for($i = 0; $i < $cartcount; $i++)
			{
				if($removecode == $cart[$i]->code)
				{
					$_SESSION['ccartamount'] = round($_SESSION['ccartamount'],2) - round($cart[$i]->totalamount,2);
				}
				else
				{
					array_push($newcart, $cart[$i]);
				}
			}	
			$_SESSION['ccart'] = $newcart;	
			header("Location: ".$_SERVER['PHP_SELF']);													
		}
	}
	else if($_POST['action'] == "changedate")
	{
		if(isset($_SESSION['cdate']))
		{
			$postdate = $_POST['date'];
			if($_SESSION['cdate'] == $postdate)
			{
				$_SESSION['cdate'] = $postdate;
				header("Location: ".$_SERVER['PHP_SELF']);
			}
			else
			{
				unset($_SESSION['ccart']);
				unset($_SESSION['ccartamount']);
				$_SESSION['cdate'] = $postdate;
				header("Location: ".$_SERVER['PHP_SELF']);
			}
		}
		else
		{
			header("Location: delses.php");
		}
	}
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
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

	<!-- <script src="vendor/jquery/jquery.min.js"></script> --> 
	<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	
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
		.hidden1 {
			display: none;
		}

		.hidden2 {
			display: none;
		}
		
		.emptycart {
		    color: red;
            position: relative;
            top: 15px;
            text-align: center;
		}
		
		.buttonload {
            position: static;
            width: auto;
        }
		
		
	</style>

</head>

<body>
	<div class="main2">
		<div class="container container2">
			<img src="images/logo.png">  
			<!-- <div class="steps">
				<ul role="tablist"> 
					<li role="tab" class="first current">
						<a href="index.php">
							<div class="title">
								<span class="number">1</span> 
								<span class="title_text">TICKETS</span>
							</div>
						</a>
					</li> 
					<li role="tab" class="disabled">
						<a class="cursordefault">
							<div class="title"><span class="number">2</span>
								<span class="title_text">YOUR DETAILS</span>
							</div>
						</a>
					</li>
					<li role="tab" class="disabled">
						<a class="cursordefault">
							<div class="title"><span class="number">3</span>
								<span class="title_text">REVIEW ORDER</span>
							</div>
						</a>
					</li>
					<li role="tab" class="disabled">
						<a class="cursordefault">
							<div class="title"><span class="number">4</span>
								<span class="title_text">PAYMENT</span>
							</div>
						</a>
					</li>
					<li role="tab" class="disabled last">
						<a class="cursordefault">
							<div class="title"><span class="number">5</span>
								<span class="title_text">SUMMARY</span>
							</div>
						</a>
					</li>
				</ul>
			</div> -->
			<div class="stepper-wrapper">
				<div class="stepper-item active">
					<div class="step-counter">1</div>
					<div class="step-name">TICKETS</div>
				</div>
				<div class="stepper-item">
					<div class="step-counter">2</div>
					<div class="step-name">YOUR DETAILS</div>
				</div>
				<div class="stepper-item">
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
		
	<div class="main">
		<div class="container">
			<div class="content clearfix">
			<?php

                            $carddate;
                            if(isset($_SESSION['cdate']))
                            {
                                $carddate = $_SESSION['cdate'];
                                $carddate = str_replace('-', '/', $carddate);
                            }
                            else
                            {
                            //  $_SESSION['cdate'] = date('d-m-Y');
                                $_SESSION['cdate'] = date('d-m-y', strtotime(' +1 day'));
								$_SESSION['cdate1'] = date('Y-m-d');
                                // $_SESSION['cdate1'] = date('Y-m-d', strtotime(' +1 day'));
                                $carddate = strtotime('+1 day', strtotime(date('d-m-Y')));;
                                $carddate = str_replace('-', '/', $carddate);
                            }
			?>

				<div class="show_ticket_outer2">
				    
					<p>
						<span style="padding-right:5px;">Select Your Booking Date:</span>
						<input type="text" name="ticket_date" id="datepicker" onchange="" class="smallDateTextbox" autocomplete="off" value="<?php echo $_SESSION['cdate']; ?>" min="<?php echo $_SESSION['cdate']; ?>">
						<button class="showhid2" onclick="changedate()">Continue</button>
						<a class="showhid2" href="delses.php">RESET</a>
						<a class="pabuttonload">
                          <i class="fa fa-spinner fa-spin langload"></i>Loading Languages
                        </a>
						<a class="showhid2" id="google_translate_element"></a>
			<span style="float:right; padding-right:30px; padding-top:10px; margin-right:15px;"><strong><?php if(isset($_SESSION['ccartamount'])) { echo "Total Amount: "; echo $_SESSION['ccartamount'];  ?></strong><a class="showhid2" href="step2.php" >Proceed</a></span><?php } ?>

					</p>

					<p>
						
					</p>

				</div>

				
				<?php if(isset($_REQUEST['error'])=="emptycart")
			    { 
				?> 
				<p class="emptycart">Your cart is empty. please select atleast 1 ticket and proceed.</p> 
				<?php } ?>

				<fieldset role="tabpanel" class="body current padding-top30 padding-bottom30">
					<div class="fieldset-content">

                    <?php
                    
                    $error_msg = "";

					try{	

                        $url = GENURL."GetPriceCardMasterB2C";
                        $ch = curl_init($url);
						$params = json_encode(array("ORGANIZATIONCODE" => ORGANIZATIONCODE, "ISSUER" => ISSUER, "DATE" => $carddate));
						
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $result = curl_exec($ch);
                        // if (curl_errno($ch)) {
                        //     $error_msg = curl_error($ch);
                        // }
                        $result_data = json_decode($result);
                        // echo 'data avilable:';
                        //  print "<pre>";
                        // print_r($result);
                        // print "</pre>";
                        
                        // var_dump($result); die;
						curl_close($ch);
                        
                    
                       
						$_SESSION['cpricecard'] = $result_data->PriceCard;
						
						if(count($result_data->PriceCard) == 0){
                            throw new Exception;
                        }
						
                        $PriceCardArrayCount = count($result_data->PriceCard);
                        
                        
                        
                        echo 'data:'.$PriceCardArrayCount;
                        
                        $PriceCardArray = $result_data->PriceCard;
                            // print_r($PriceCardArray);
                        for($i = 0; $i < $PriceCardArrayCount; $i++)
                        {
							$quantity = 0;
							$totalPrice = 0;
							if(isset($_SESSION['ccart']))
							{
								$cart = $_SESSION['ccart'];
								$cartcount = count($cart);
								for($j = 0; $j < $cartcount; $j++)
								{
									if($PriceCardArray[$i]->CODE == $cart[$j]->code)
									{
										$quantity =  $cart[$j]->quantity;
										$totalPrice = $cart[$j]->totalamount;
									}
									
								}																
							}

							$ticketdesc = "ticket_decripttion".$i;
                            ?>
                            <div class="show_ticket_outer">
							<div class="fullwidth">
								<div id="ticket_img">
									<img
										src="images/logo.png">
								</div>
								<div class="title-des">
									<div id="ticket_title"><?php echo $PriceCardArray[$i]->NAME?></div>
									<div id="ticket_decripttion">
										<p id="ticket_decripttion<?php echo $i ?>"><?php if(isset($PriceCardArray[$i]->DESCRIPTION)) { echo $PriceCardArray[$i]->DESCRIPTION;} else { echo "";}  ?></p>
									</div>
								</div>
								<div class="select_btn">
									<div class="main_price_div"> <?php echo $PriceCardArray[$i]->TICKETAMOUNT ?> USD </div>
									<!-- <a href="step2.html" role="menuitem" class="showhide">BOOK</a>  -->
									<button class="showhide <?php echo  "showButton".$i ?> <?php echo  "show".$i ?>" id="show">SHOW</button>
									<button class="showhide <?php echo  "hideButton".$i ?> <?php echo  "hide".$i ?>" id="hide">HIDE</button>
								</div>
							</div>
							<div class="<?php echo  "hide".$i ?> ticket-data">
								<div class="sp-quantity">

									<div class="passenger_line">
									  
										<div class="passenger_type adult">
											<h1>No. of Tickets<span class="w-line"></span></h1>
										</div>
										<div class="cost_pto"><span class="cost_per_ticket" id="cost_per_ticket<?php echo $i ?>"><?php echo $PriceCardArray[$i]->TICKETAMOUNT ?></span>&nbsp;USD</div>
										<div class="total_amt"><span class="total_cost" id="total_cost<?php echo $i ?>">
										<?php 
										
											if($totalPrice == 0)
											{
												//echo $PriceCardArray[$i]->TICKETAMOUNT;
												echo 0;
											}
											else
											{
												echo $totalPrice;
											}
										
										?>
										
										</span>&nbsp;USD</div>  
										
										<?php

										if($totalPrice == 0)
										{

										?>
										
										<div class="input-group plus-minus-input">
											<div class="input-group-button right-align">
												<button type="button" class="button hollow circle" data-quantity="minus<?php echo $i ?>" data-field="quantity<?php echo $i ?>" >
													- </button>
											</div>
											<input class="input-group-field" type="number" name="quantity<?php echo $i ?>" id="quantity<?php echo $i ?>" value="<?php if($quantity == 0) { echo 0;} else { echo $quantity;} ?>">
											<div class="input-group-button left-align">
												<button type="button" class="button hollow circle" data-quantity="plus<?php echo $i ?>" data-field="quantity<?php echo $i ?>"> +
												</button>
											</div>
										</div>
										<?php

										}

										else

										{
											?>
										<div class="input-group plus-minus-input">
											<div class="input-group-button right-align">
												<button type="button" class="button hollow circle" data-quantity="minus<?php echo $i ?>" data-field="quantity<?php echo $i ?>" disabled>
													- </button>
											</div>
											<input class="input-group-field" type="number" name="quantity<?php echo $i ?>" id="quantity<?php echo $i ?>" value="<?php if($quantity == 0) { echo 1;} else { echo $quantity;} ?>" disabled>
											<div class="input-group-button left-align">
												<button type="button" class="button hollow circle" data-quantity="plus<?php echo $i ?>" data-field="quantity<?php echo $i ?>" disabled> +
												</button>
											</div>
										</div>
											<?php

										}
										?>
										<script>
											jQuery(document).ready(function () {
												// This button will increment the value
												$('[data-quantity="plus<?php echo $i ?>"]').click(function (e) {
													// Stop acting like a button
													e.preventDefault();
													// Get the field name
													fieldName = $(this).attr('data-field');
													// Get its current value
													var currentVal = parseFloat($('input[name=' + fieldName + ']').val());
													// If is not undefined
													if (!isNaN(currentVal)) {
														// Increment
                                                        $('input[name=' + fieldName + ']').val(currentVal + 1);
                                                        let amount = parseFloat($('#cost_per_ticket<?php echo $i ?>').text());
                                                        
                                                        $('#total_cost<?php echo $i ?>').text((amount * (currentVal + 1)).toFixed(2));
                                                        $('#final_total_cost<?php echo $i ?>').text((amount * (currentVal + 1)).toFixed(2));
													} else {
														// Otherwise put a 0 there
														$('input[name=' + fieldName + ']').val(0);
													}
												});
												// This button will decrement the value till 0
												$('[data-quantity="minus<?php echo $i ?>"]').click(function (e) {
													// Stop acting like a button
													e.preventDefault();
													// Get the field name
													fieldName = $(this).attr('data-field');
													// Get its current value
													var currentVal = parseInt($('input[name=' + fieldName + ']').val());
													// If it isn't undefined or its greater than 0
													if (!isNaN(currentVal) && currentVal > 0) {
														// Decrement one
                                                        $('input[name=' + fieldName + ']').val(currentVal - 1);
                                                        let amount = parseFloat($('#cost_per_ticket<?php echo $i ?>').text());
                                                        
                                                        $('#total_cost<?php echo $i ?>').text((amount * (currentVal - 1)).toFixed(2));
                                                        $('#final_total_cost<?php echo $i ?>').text((amount * (currentVal - 1)).toFixed(2));
													} else {
														// Otherwise put a 0 there
														$('input[name=' + fieldName + ']').val(0);
													}
												});

												//On Input value Change
												$('#quantity<?php echo $i ?>').change(function (e) {
													e.preventDefault();

													var currentVal = $(this).val();
													let amount = parseFloat($('#cost_per_ticket<?php echo $i ?>').text());

													if (!isNaN(currentVal) && currentVal > 0) {
														$('#total_cost<?php echo $i ?>').text((amount * (currentVal)).toFixed(2));
                                                        $('#final_total_cost<?php echo $i ?>').text((amount * (currentVal)).toFixed(2));
													}
													else
													{
														$('#total_cost<?php echo $i ?>').text('0');
                                                        $('#final_total_cost<?php echo $i ?>').text('0');
													}
													

												})
											}); 
										</script>

									</div>


								</div>
								<?php
								if($totalPrice != 0)
								{
								?>
								<p class="text-right text-danger">To update Item, please reomve from cart!</p>
								<?php } ?>
								<div class="totalcost" id="totalcost_8204">
									Sub total :
									<div class="tm"><span class="total_cost" id="final_total_cost<?php echo $i ?>">
									<?php 
										
										if($totalPrice == 0)
										{
											//echo $PriceCardArray[$i]->TICKETAMOUNT;
											echo 0;
											echo '</span>&nbsp;USD</div>';
										}
										else
										{
											echo $totalPrice;
											echo '</span>&nbsp;USD (Including taxes)</div>';
										}
									
									?>
									
									
                                </div>
                                <?php 
                                    
                                    $hidecartbutton = false;
                                    if(isset($_SESSION['ccart']))
                                    {
                                        $current_code = $PriceCardArray[$i]->CODE;
                                        $cart = $_SESSION['ccart'];
                                        foreach($cart as $cartitem)
                                        {
                                            if($current_code == $cartitem->code)
                                            {
                                                $hidecartbutton = true;
                                                break;
                                            }
                                            else
                                            {
                                                $showcartbutton = false;
                                                
                                            }
                                        }
                                    }

                                    if($hidecartbutton == true)
                                    {
                                    ?>
                                    
									<button name="add_cart" value="Add to cart" type="button" class="showhid2 add-to-cart-class" onclick="RemoveCart('<?php echo $PriceCardArray[$i]->CODE?>')">Remove to cart</button>
									<!--<a name="proceed" value="step2" type="button" class="showhid2 add-to-cart-class" href="step2.php">Proceed</a>-->

                                    <?php
                                    }
                                    else
                                    {
                                    ?>

                                <button name="add_cart" value="Add to cart" type="button" class="showhid2 add-to-cart-class" onclick="AddCart('quantity<?php echo $i ?>','<?php echo $PriceCardArray[$i]->TICKETAMOUNT ?>','<?php echo $PriceCardArray[$i]->NAME?>','<?php echo $PriceCardArray[$i]->CODE?>','<?php echo $ticketdesc ?>','<?php echo $PriceCardArray[$i]->CGST_RATE ?>','<?php echo $PriceCardArray[$i]->SGST_RATE ?>','<?php echo $PriceCardArray[$i]->CATEGORY ?>','<?php echo $PriceCardArray[$i]->CLASS ?>','<?php echo $PriceCardArray[$i]->SUBCLASS ?>','<?php echo $PriceCardArray[$i]->ISPRIORITYTICKET ?>','<?php echo $PriceCardArray[$i]->ISPRIORITYPASS ?>')">Add to cart</button>
                                <?php
                                    }
                                    ?>
							</div>

                            <script type="text/javascript">
								<?php if($hidecartbutton == true)
								{
								?>
								 $('.<?php echo  "hide".$i ?>').show();
								 $('.<?php echo  "show".$i ?>').hide();
								<?php
								}
								else
								{
								?>
								 $('.<?php echo  "hide".$i ?>').hide();
								<?php
								}
								?>
                               
								$(function () {
									$('.<?php echo  "showButton".$i ?> ').click(function () {
										$('.<?php echo  "hide".$i ?>').show();
										$('.<?php echo  "show".$i ?>').hide();
									});
									$('.<?php echo  "hideButton".$i ?>').click(function () {
										$('.<?php echo  "hide".$i ?>').hide();
										$('.<?php echo  "show".$i ?>').show();
									});
								});  
							</script>

                        </div>
                        <?php
                        }
                        
					} catch(Exception $e) {
					    echo '<h4 style=" text-align: center; padding: 100px; color: red; ">Service Unable, Please contact administrator.</h4>';
					}
                        
                    ?>
                    
                    <?php if(isset($_SESSION['ccartamount'])) {  ?><a href="step2.php" class="showhid2 showhid3"> CONTINUE TO CUSTOMER DETAILS </a><?php } ?>

						

					</div>

				</fieldset>

			</div>
		</div>
	</div>
	
	<!--<footer id="colophon" class="site-footer" role="contentinfo">
	   <div class="container">
		  <aside class="widget-area" role="complementary" aria-label="Footer">
			 <div class="widget-column col-md-12 col-lg-12 col-sm-12 col-xs-12">
				<section id="custom_html-3" class="widget_text widget widget_custom_html">
				   <div class="textwidget custom-html-widget">
					  <div class="col-md-12 col-sm-12 col-xs-12 text-center">
						 <h2 class="newslatter-heading titillium-web">
						 </h2>
						 <p class="newslatter-subheading titillium-web">
						 </p>
					  </div>
					  <div class="col-md-2 col-sm-12 col-xs-12 col-lg-2 "></div>
					  <div class="footer-get-touch-section">
						 <div class="col-md-12 col-sm-12 col-xs-12 col-lg-12">
							<h2 class="getintouch-heading titillium-web">
							   Get In Touch
							</h2>
						 </div>
						 <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 text-center">
							<img src="images/email-footer-150x150.png" alt="Email Icon">
							<h2 class="heading titillium-web">
							   Email
							</h2>
							<p class="descritpion poppins"><a href="mailto:info@waterworldresort.com">info@waterworldresort.com</a>
							   <a href="mailto:reservations@waterworldresort.com">reservations@waterworldresort.com</a>
							</p>
						 </div>
						 <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 text-center">
							<img src="images/call-footer-150x150.png" alt="Call Us Icon">
							<h2 class="heading titillium-web">
							   Call Us
							</h2>
							<p class="descritpion poppins"><a href="tel:+919099080080">+91 90990 80080</a><br>
							   <a href="tel:+919099080090">+91 90990 80090</a>
							</p>
						 </div>
						 <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 text-center">
							<img src="images/location-footer-150x150.png" alt="Address Icon">
							<h2 class="heading titillium-web">
							   Address
							</h2>
							<p class="descritpion poppins"><a href="mailto:info@waterworldresort.com">Ahmedabad-Mehasna Highway,
							   Mehsana 384 435. Gujarat, India.</a>
							</p>
						 </div>
						 <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12 text-center">
							<img src="images/email-footer-150x150.png" alt="Follow Us Icon">
							<h2 class="heading titillium-web">
							   Follow Us
							</h2>
							<p class="descritpion poppins"><a href="#"><i class="fa fa-facebook"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#"><i class="fa fa-twitter"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#"><i class="fa fa-google-plus"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="#"><i class="fa fa-linkedin"></i></a></p>
						 </div>
					  </div>
				   </div>
				</section>
				<section id="text-3" class="widget widget_text">
				   <div class="textwidget"></div>
				</section>
				<section id="custom_html-4" class="widget_text widget widget_custom_html">
				   <div class="textwidget custom-html-widget">
					  <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 copyright-footer text-center poppins">
						 <p>
							© Aqua Splash Water Park & Resort.All Rights Reserved.| Design &amp; Developed By <a href="#"> Zero Gravity Communications </a>
						 </p>
					  </div>
				   </div>
				</section>
			 </div>
		  </aside>
		  <!-- .widget-area -->
	   <!--</div>
	 
	</footer> -->


	<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	<!-- <link rel="stylesheet" href="/resources/demos/style.css"> -->

	<!-- <script src="https://code.jquery.com/jquery-1.12.4.js"></script> -->
	<script>
        $(document).ready(function () {
        var today = new Date();
        // var nextDay = new Date(today);
        // nextDay.setDate(today.getDate() + 1);

        // Initialize datepicker
        $("#datepicker").datepicker({
            dateFormat: 'dd-mm-yy',
            todayHighlight: true
        });

    $("#datepicker").datepicker('setDate', nextDay);
        });
</script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	<script src="vendor/jquery-validation/dist/jquery.validate.min.js"></script>
	<script src="vendor/jquery-validation/dist/additional-methods.min.js"></script>
	<script src="vendor/jquery-steps/jquery.steps.min.js"></script>
	<script src="vendor/minimalist-picker/dobpicker.js"></script>
	<script src="vendor/jquery.pwstrength/jquery.pwstrength.js"></script>
	<script src="js/main.js"></script>
	<script src="js/rocket-loader.min.js"></script>
	<script src="js/general.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.18.0/axios.min.js"></script>
	<script>
        function AddCart( quantityid, price, name, code, description, cgst_rate, sgst_rate, category, classs, subclass, ispriorityTicket, isprioritypass ) {
            
			
			var quantity = parseFloat($('#'+quantityid).val());
			if(quantity == "0"){
				console.log('value is 0');
				window.location = "index.php?error=emptycart";
				// alert('cart value cant be 0');
			} else {
			var price = parseFloat(price);
			console.log(price);
			var desc = $('#'+description).text();
			var date = $('#datepicker').val();
            var total_cost = quantity * price;
			var Gstrate = 100+Number(cgst_rate)+Number(sgst_rate);
			var basic_amount = parseFloat((total_cost/Number(Gstrate))*100);
            var cgst_amount = basic_amount * (parseFloat(cgst_rate)/100);
            var sgst_amount = basic_amount * (parseFloat(sgst_rate)/100);
            var form = $('<form  action="index.php" id="myForm" method="POST">' + 
                '<input type="hidden" name="cname" value="' + name + '">' + 
                '<input type="hidden" name="code" value="' + code + '">' +
				'<input type="hidden" name="price" value="' + price + '">' +
				'<input type="hidden" name="quantity" value="' + quantity + '">' +
				'<input type="hidden" name="total_cost" value="' + total_cost + '">' +
                '<input type="hidden" name="description" value="' + desc + '">' +
                '<input type="hidden" name="cgst_rate" value="' + cgst_rate + '">' +
                '<input type="hidden" name="sgst_rate" value="' + sgst_rate + '">' +
                '<input type="hidden" name="cgst_amount" value="' + cgst_amount + '">' +
                '<input type="hidden" name="sgst_amount" value="' + sgst_amount + '">' +
                '<input type="hidden" name="category" value="' + category + '">' +
                '<input type="hidden" name="class" value="' + classs + '">' +
                '<input type="hidden" name="subclass" value="' + subclass + '">' +
                '<input type="hidden" name="ispriorityTicket" value="' + ispriorityTicket + '">' +
                '<input type="hidden" name="isprioritypass" value="' + isprioritypass + '">' +
				'<input type="hidden" name="date" value="' + date + '">' +
                '<input type="hidden" name="action" value="addtocart">' +
                '<input type="submit" style="visibility:hidden;">' +
                '</form>');
                $(document.body).append(form);
                console.log($(form).attr('action'))
                $('input[type="submit"]', form).click();
			}
		  
        }

		function RemoveCart(code) {
			var form = $('<form action="index.php" method="POST">' +
			'<input type="hidden" name="code" value="' + code + '">' +
			'<input type="hidden" name="action" value="removefromcart">' +
			'<input type="submit" style="visibility:hidden;">' +
            '</form>');
			$(document.body).append(form);
			$('input[type="submit"]', form).click();
		}

		function changedate(value) {
			var r = confirm("Cart will become empty if you change the date. Would like to continue?");
			var date =  $('#datepicker').val();
			if (r == true) {
				var form = $('<form action="index.php" method="POST">' +
				'<input type="hidden" name="date" value="' + date + '">' +
				'<input type="hidden" name="action" value="changedate">' +
				'<input type="submit" style="visibility:hidden;">' +
				'</form>');
				$(document.body).append(form);
				$('input[type="submit"]', form).click();
			} else {

			}
		}
		
		$( ".ticket-data").show();
        $( ".select_btn #hide").show();
        $( ".select_btn #show").hide();
        
        if(jQuery('.skiptranslate').hasClass('goog-te-gadget')) {
          jQuery('.buttonload').remove();
        }
	</script>

</body>

</html>
