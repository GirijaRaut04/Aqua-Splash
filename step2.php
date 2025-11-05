<?php

session_start(); //start the PHP_session function

print_r($_SESSION);

if(isset($_SESSION['ccart']))
{
	$cart = $_SESSION['ccart'];
	$cartcount = count($cart);
	if($cartcount == 0)
	{
		//var_dump("Hi cart isset count 0");
		header("Location: index.php?error=emptycart");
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
    header("Location: index.php?error=emptycart");
	var_dump("Hi cart isset false");
	
}

if($_SERVER['REQUEST_METHOD'] == 'POST')

{
    if(isset($_SESSION['cuser']))
    {
		
        $user = $_SESSION['cuser'];
		
        $user->full_name = $_POST['full_name'];
        $user->email_id = $_POST['email_id'];
        $user->mobile_no = $_POST['mobile_no'];
		$user->countrycode = $_POST['countrycode'];
		$countrycode = $_POST['countrycode'];
        $_SESSION['cuser'] = $user;
        header("Location: step3.php");
    }
    else
    {
        $user = new stdClass();
        $user->full_name = $_POST['full_name'];
        $user->email_id = $_POST['email_id'];
        $user->mobile_no = $_POST['mobile_no'];
		$user->countrycode = $_POST['countrycode'];
        $_SESSION['cuser'] = $user;
        header("Location: step3.php");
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
   <body>
      <div class="main2"> 
         <div class="container container2"> 	
			<img src="images/logo.png">
		   
		   <div class="stepper-wrapper">
				<div class="stepper-item completed">
					<div class="step-counter done">1</div>
					<div class="step-name">TICKETS</div>
				</div>
				<div class="stepper-item active">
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
				  <form action="step2.php" method="POST" onsubmit="return validateForm()">
				      <a class="buttonload">
                          <i class="fa fa-spinner fa-spin langload"></i>Loading Languages
                        </a>
				      <a class="showhid2" id="google_translate_element"></a>
					<fieldset class="body current padding-top30 padding-bottom30 allequalpadding"> 

                        <?php
                            if(isset($_SESSION['cuser']))
                            {
                                $userdetails =  $_SESSION['cuser'];
                        ?>

						<div class="fieldset-content boxshadowdiv">
						<div class="form-group">
							<label for="full_name" class="form-label">Full name</label>
							<input type="text" name="full_name" id="full_name" placeholder="Enter Full Name" value="<?php echo $userdetails->full_name ?>" required="">
							<label for="email_id" class="form-label">Email ID</label>
							<input type="email" name="email_id" id="email_id" placeholder="Enter Email ID" value="<?php echo $userdetails->email_id ?>" required="">
						</div>
						<div class="form-group">
							<label for="mobile_no" class="form-label">country code</label>
							<select name="countrycode" id="countrycode">
								<option data-countrycode="CG" value="243" <?php if($userdetails->countrycode == "243"){ echo "selected";} ?> >Congo (+243)</option>
								<option data-countrycode="US" value="1" <?php if($userdetails->countrycode == "1"){ echo "selected";}  ?> >USA (+1)</option>
								<option data-countrycode="IN" value="91" <?php if($userdetails->countrycode == "91"){ echo "selected";}  ?>>India (+91)</option>
								<option data-countrycode="GB" value="44" <?php if($userdetails->countrycode == "44"){ echo "selected";}  ?>>UK (+44)</option>
								<optgroup label="Other countries">
									<option data-countrycode="DZ" value="213" <?php if($userdetails->countrycode == "213"){ echo "selected";}  ?>>Algeria (+213)</option>
									<option data-countrycode="AD" value="376" <?php if($userdetails->countrycode == "376"){ echo "selected";}  ?>>Andorra (+376)</option>
									<option data-countrycode="AO" value="244" <?php if($userdetails->countrycode == "244"){ echo "selected";}  ?>>Angola (+244)</option>
									<option data-countrycode="AI" value="1264" <?php if($userdetails->countrycode == "1264"){ echo "selected";}  ?>>Anguilla (+1264)</option>
									<option data-countrycode="AG" value="1268" <?php if($userdetails->countrycode == "1268"){ echo "selected";}  ?>>Antigua &amp; Barbuda (+1268)</option>
									<option data-countrycode="AR" value="54" <?php if($userdetails->countrycode == "54"){ echo "selected";}  ?>>Argentina (+54)</option>
									<option data-countrycode="AM" value="374" <?php if($userdetails->countrycode == "374"){ echo "selected";}  ?>>Armenia (+374)</option>
									<option data-countrycode="AW" value="297" <?php if($userdetails->countrycode == "297"){ echo "selected";}  ?>>Aruba (+297)</option>
									<option data-countrycode="AU" value="61" <?php if($userdetails->countrycode == "61"){ echo "selected";}  ?>>Australia (+61)</option>
									<option data-countrycode="AT" value="43" <?php if($userdetails->countrycode == "43"){ echo "selected";}  ?>>Austria (+43)</option>
									<option data-countrycode="AZ" value="994" <?php if($userdetails->countrycode == "994"){ echo "selected";}  ?>>Azerbaijan (+994)</option>
									<option data-countrycode="BS" value="1242" <?php if($userdetails->countrycode == "1242"){ echo "selected";}  ?>>Bahamas (+1242)</option>
									<option data-countrycode="BH" value="973" <?php if($userdetails->countrycode == "973"){ echo "selected";}  ?>>Bahrain (+973)</option>
									<option data-countrycode="BD" value="880" <?php if($userdetails->countrycode == "880"){ echo "selected";}  ?>>Bangladesh (+880)</option>
									<option data-countrycode="BB" value="1246" <?php if($userdetails->countrycode == "1246"){ echo "selected";}  ?>>Barbados (+1246)</option>
									<option data-countrycode="BY" value="375" <?php if($userdetails->countrycode == "375"){ echo "selected";}  ?>>Belarus (+375)</option>
									<option data-countrycode="BE" value="32" <?php if($userdetails->countrycode == "32"){ echo "selected";}  ?>>Belgium (+32)</option>
									<option data-countrycode="BZ" value="501" <?php if($userdetails->countrycode == "501"){ echo "selected";}  ?>>Belize (+501)</option>
									<option data-countrycode="BJ" value="229" <?php if($userdetails->countrycode == "229"){ echo "selected";}  ?>>Benin (+229)</option>
									<option data-countrycode="BM" value="1441" <?php if($userdetails->countrycode == "1441"){ echo "selected";}  ?>>Bermuda (+1441)</option>
									<option data-countrycode="BT" value="975" <?php if($userdetails->countrycode == "975"){ echo "selected";}  ?>>Bhutan (+975)</option>
									<option data-countrycode="BO" value="591" <?php if($userdetails->countrycode == "591"){ echo "selected";}  ?>>Bolivia (+591)</option>
									<option data-countrycode="BA" value="387" <?php if($userdetails->countrycode == "387"){ echo "selected";}  ?>>Bosnia Herzegovina (+387)</option>
									<option data-countrycode="BW" value="267" <?php if($userdetails->countrycode == "267"){ echo "selected";}  ?>>Botswana (+267)</option>
									<option data-countrycode="BR" value="55" <?php if($userdetails->countrycode == "55"){ echo "selected";}  ?>>Brazil (+55)</option>
									<option data-countrycode="BN" value="673" <?php if($userdetails->countrycode == "673"){ echo "selected";}  ?>>Brunei (+673)</option>
									<option data-countrycode="BG" value="359" <?php if($userdetails->countrycode == "359"){ echo "selected";}  ?>>Bulgaria (+359)</option>
									<option data-countrycode="BF" value="226" <?php if($userdetails->countrycode == "226"){ echo "selected";}  ?>>Burkina Faso (+226)</option>
									<option data-countrycode="BI" value="257" <?php if($userdetails->countrycode == "257"){ echo "selected";}  ?>>Burundi (+257)</option>
									<option data-countrycode="KH" value="855" <?php if($userdetails->countrycode == "855"){ echo "selected";}  ?>>Cambodia (+855)</option>
									<option data-countrycode="CM" value="237" <?php if($userdetails->countrycode == "237"){ echo "selected";}  ?>>Cameroon (+237)</option>
									<option data-countrycode="CV" value="238" <?php if($userdetails->countrycode == "238"){ echo "selected";}  ?>>Cape Verde Islands (+238)</option>
									<option data-countrycode="KY" value="1345" <?php if($userdetails->countrycode == "1345"){ echo "selected";}  ?>>Cayman Islands (+1345)</option>
									<option data-countrycode="CF" value="236" <?php if($userdetails->countrycode == "236"){ echo "selected";}  ?>>Central African Republic (+236)</option>
									<option data-countrycode="CL" value="56" <?php if($userdetails->countrycode == "56"){ echo "selected";}  ?>>Chile (+56)</option>
									<option data-countrycode="CN" value="86" <?php if($userdetails->countrycode == "86"){ echo "selected";}  ?>>China (+86)</option>
									<option data-countrycode="CO" value="57" <?php if($userdetails->countrycode == "57"){ echo "selected";}  ?>>Colombia (+57)</option>
									<option data-countrycode="KM" value="269" <?php if($userdetails->countrycode == "269"){ echo "selected";}  ?>>Comoros (+269)</option>
									<option data-countrycode="CK" value="682" <?php if($userdetails->countrycode == "682"){ echo "selected";}  ?>>Cook Islands (+682)</option>
									<option data-countrycode="CR" value="506" <?php if($userdetails->countrycode == "506"){ echo "selected";}  ?>>Costa Rica (+506)</option>
									<option data-countrycode="HR" value="385" <?php if($userdetails->countrycode == "385"){ echo "selected";}  ?>>Croatia (+385)</option>
									<option data-countrycode="CU" value="53" <?php if($userdetails->countrycode == "53"){ echo "selected";}  ?>>Cuba (+53)</option>
									<option data-countrycode="CY" value="90392" <?php if($userdetails->countrycode == "90392"){ echo "selected";}  ?>>Cyprus North (+90392)</option>
									<option data-countrycode="CY" value="357" <?php if($userdetails->countrycode == "357"){ echo "selected";}  ?>>Cyprus South (+357)</option>
									<option data-countrycode="CZ" value="42" <?php if($userdetails->countrycode == "42"){ echo "selected";}  ?>>Czech Republic (+42)</option>
									<option data-countrycode="DK" value="45" <?php if($userdetails->countrycode == "45"){ echo "selected";}  ?>>Denmark (+45)</option>
									<option data-countrycode="DJ" value="253" <?php if($userdetails->countrycode == "253"){ echo "selected";}  ?>>Djibouti (+253)</option>
									<option data-countrycode="DM" value="1809" <?php if($userdetails->countrycode == "1809"){ echo "selected";}  ?>>Dominica (+1809)</option>
									<option data-countrycode="EC" value="593" <?php if($userdetails->countrycode == "593"){ echo "selected";}  ?>>Ecuador (+593)</option>
									<option data-countrycode="EG" value="20" <?php if($userdetails->countrycode == "20"){ echo "selected";}  ?>>Egypt (+20)</option>
									<option data-countrycode="SV" value="503" <?php if($userdetails->countrycode == "503"){ echo "selected";}  ?>>El Salvador (+503)</option>
									<option data-countrycode="GQ" value="240" <?php if($userdetails->countrycode == "240"){ echo "selected";}  ?>>Equatorial Guinea (+240)</option>
									<option data-countrycode="ER" value="291" <?php if($userdetails->countrycode == "291"){ echo "selected";}  ?>>Eritrea (+291)</option>
									<option data-countrycode="EE" value="372" <?php if($userdetails->countrycode == "372"){ echo "selected";}  ?>>Estonia (+372)</option>
									<option data-countrycode="ET" value="251" <?php if($userdetails->countrycode == "251"){ echo "selected";}  ?>>Ethiopia (+251)</option>
									<option data-countrycode="FK" value="500" <?php if($userdetails->countrycode == "500"){ echo "selected";}  ?>>Falkland Islands (+500)</option>
									<option data-countrycode="FO" value="298" <?php if($userdetails->countrycode == "298"){ echo "selected";}  ?>>Faroe Islands (+298)</option>
									<option data-countrycode="FJ" value="679" <?php if($userdetails->countrycode == "679"){ echo "selected";}  ?>>Fiji (+679)</option>
									<option data-countrycode="FI" value="358" <?php if($userdetails->countrycode == "358"){ echo "selected";}  ?>>Finland (+358)</option>
									<option data-countrycode="FR" value="33" <?php if($userdetails->countrycode == "33"){ echo "selected";}  ?>>France (+33)</option>
									<option data-countrycode="GF" value="594" <?php if($userdetails->countrycode == "594"){ echo "selected";}  ?>>French Guiana (+594)</option>
									<option data-countrycode="PF" value="689" <?php if($userdetails->countrycode == "689"){ echo "selected";}  ?>>French Polynesia (+689)</option>
									<option data-countrycode="GA" value="241" <?php if($userdetails->countrycode == "241"){ echo "selected";}  ?>>Gabon (+241)</option>
									<option data-countrycode="GM" value="220" <?php if($userdetails->countrycode == "220"){ echo "selected";}  ?>>Gambia (+220)</option>
									<option data-countrycode="GE" value="7880" <?php if($userdetails->countrycode == "7880"){ echo "selected";}  ?>>Georgia (+7880)</option>
									<option data-countrycode="DE" value="49" <?php if($userdetails->countrycode == "49"){ echo "selected";}  ?>>Germany (+49)</option>
									<option data-countrycode="GH" value="233" <?php if($userdetails->countrycode == "233"){ echo "selected";}  ?>>Ghana (+233)</option>
									<option data-countrycode="GI" value="350" <?php if($userdetails->countrycode == "350"){ echo "selected";}  ?>>Gibraltar (+350)</option>
									<option data-countrycode="GR" value="30" <?php if($userdetails->countrycode == "30"){ echo "selected";}  ?>>Greece (+30)</option>
									<option data-countrycode="GL" value="299" <?php if($userdetails->countrycode == "299"){ echo "selected";}  ?>>Greenland (+299)</option>
									<option data-countrycode="GD" value="1473" <?php if($userdetails->countrycode == "1473"){ echo "selected";}  ?>>Grenada (+1473)</option>
									<option data-countrycode="GP" value="590" <?php if($userdetails->countrycode == "590"){ echo "selected";}  ?>>Guadeloupe (+590)</option>
									<option data-countrycode="GU" value="671" <?php if($userdetails->countrycode == "671"){ echo "selected";}  ?>>Guam (+671)</option>
									<option data-countrycode="GT" value="502" <?php if($userdetails->countrycode == "502"){ echo "selected";}  ?>>Guatemala (+502)</option>
									<option data-countrycode="GN" value="224" <?php if($userdetails->countrycode == "224"){ echo "selected";}  ?>>Guinea (+224)</option>
									<option data-countrycode="GW" value="245" <?php if($userdetails->countrycode == "245"){ echo "selected";}  ?>>Guinea - Bissau (+245)</option>
									<option data-countrycode="GY" value="592" <?php if($userdetails->countrycode == "592"){ echo "selected";}  ?>>Guyana (+592)</option>
									<option data-countrycode="HT" value="509" <?php if($userdetails->countrycode == "509"){ echo "selected";}  ?>>Haiti (+509)</option>
									<option data-countrycode="HN" value="504" <?php if($userdetails->countrycode == "504"){ echo "selected";}  ?>>Honduras (+504)</option>
									<option data-countrycode="HK" value="852" <?php if($userdetails->countrycode == "852"){ echo "selected";}  ?>>Hong Kong (+852)</option>
									<option data-countrycode="HU" value="36" <?php if($userdetails->countrycode == "36"){ echo "selected";}  ?>>Hungary (+36)</option>
									<option data-countrycode="IS" value="354" <?php if($userdetails->countrycode == "354"){ echo "selected";}  ?>>Iceland (+354)</option>
									<option data-countrycode="ID" value="62" <?php if($userdetails->countrycode == "62"){ echo "selected";}  ?>>Indonesia (+62)</option>
									<option data-countrycode="IR" value="98" <?php if($userdetails->countrycode == "98"){ echo "selected";}  ?>>Iran (+98)</option>
									<option data-countrycode="IQ" value="964" <?php if($userdetails->countrycode == "964"){ echo "selected";}  ?>>Iraq (+964)</option>
									<option data-countrycode="IE" value="353" <?php if($userdetails->countrycode == "353"){ echo "selected";}  ?>>Ireland (+353)</option>
									<option data-countrycode="IL" value="972" <?php if($userdetails->countrycode == "972"){ echo "selected";}  ?>>Israel (+972)</option>
									<option data-countrycode="IT" value="39" <?php if($userdetails->countrycode == "39"){ echo "selected";}  ?>>Italy (+39)</option>
									<option data-countrycode="JM" value="1876" <?php if($userdetails->countrycode == "1876"){ echo "selected";}  ?>>Jamaica (+1876)</option>
									<option data-countrycode="JP" value="81" <?php if($userdetails->countrycode == "81"){ echo "selected";}  ?>>Japan (+81)</option>
									<option data-countrycode="JO" value="962" <?php if($userdetails->countrycode == "962"){ echo "selected";}  ?>>Jordan (+962)</option>
									<option data-countrycode="KE" value="254" <?php if($userdetails->countrycode == "254"){ echo "selected";}  ?>>Kenya (+254)</option>
									<option data-countrycode="KI" value="686" <?php if($userdetails->countrycode == "686"){ echo "selected";}  ?>>Kiribati (+686)</option>
									<option data-countrycode="KP" value="850" <?php if($userdetails->countrycode == "850"){ echo "selected";}  ?>>Korea North (+850)</option>
									<option data-countrycode="KR" value="82" <?php if($userdetails->countrycode == "82"){ echo "selected";}  ?>>Korea South (+82)</option>
									<option data-countrycode="KW" value="965" <?php if($userdetails->countrycode == "965"){ echo "selected";}  ?>>Kuwait (+965)</option>
									<option data-countrycode="KG" value="996" <?php if($userdetails->countrycode == "996"){ echo "selected";}  ?>>Kyrgyzstan (+996)</option>
									<option data-countrycode="LA" value="856" <?php if($userdetails->countrycode == "856"){ echo "selected";}  ?>>Laos (+856)</option>
									<option data-countrycode="LV" value="371" <?php if($userdetails->countrycode == "371"){ echo "selected";}  ?>>Latvia (+371)</option>
									<option data-countrycode="LB" value="961" <?php if($userdetails->countrycode == "961"){ echo "selected";}  ?>>Lebanon (+961)</option>
									<option data-countrycode="LS" value="266" <?php if($userdetails->countrycode == "266"){ echo "selected";}  ?>>Lesotho (+266)</option>
									<option data-countrycode="LR" value="231" <?php if($userdetails->countrycode == "231"){ echo "selected";}  ?>>Liberia (+231)</option>
									<option data-countrycode="LY" value="218" <?php if($userdetails->countrycode == "218"){ echo "selected";}  ?>>Libya (+218)</option>
									<option data-countrycode="LI" value="417" <?php if($userdetails->countrycode == "417"){ echo "selected";}  ?>>Liechtenstein (+417)</option>
									<option data-countrycode="LT" value="370" <?php if($userdetails->countrycode == "370"){ echo "selected";}  ?>>Lithuania (+370)</option>
									<option data-countrycode="LU" value="352" <?php if($userdetails->countrycode == "352"){ echo "selected";}  ?>>Luxembourg (+352)</option>
									<option data-countrycode="MO" value="853" <?php if($userdetails->countrycode == "853"){ echo "selected";}  ?>>Macao (+853)</option>
									<option data-countrycode="MK" value="389"  <?php if($userdetails->countrycode == "389"){ echo "selected";}  ?>>Macedonia (+389)</option>
									<option data-countrycode="MG" value="261" <?php if($userdetails->countrycode == "261"){ echo "selected";}  ?>>Madagascar (+261)</option>
									<option data-countrycode="MW" value="265" <?php if($userdetails->countrycode == "265"){ echo "selected";}  ?>>Malawi (+265)</option>
									<option data-countrycode="MY" value="60" <?php if($userdetails->countrycode == "60"){ echo "selected";}  ?>>Malaysia (+60)</option>
									<option data-countrycode="MV" value="960" <?php if($userdetails->countrycode == "960"){ echo "selected";}  ?>>Maldives (+960)</option>
									<option data-countrycode="ML" value="223" <?php if($userdetails->countrycode == "223"){ echo "selected";}  ?>>Mali (+223)</option>
									<option data-countrycode="MT" value="356" <?php if($userdetails->countrycode == "356"){ echo "selected";}  ?>>Malta (+356)</option>
									<option data-countrycode="MH" value="692" <?php if($userdetails->countrycode == "692"){ echo "selected";}  ?>>Marshall Islands (+692)</option>
									<option data-countrycode="MQ" value="596" <?php if($userdetails->countrycode == "596"){ echo "selected";}  ?>>Martinique (+596)</option>
									<option data-countrycode="MR" value="222" <?php if($userdetails->countrycode == "222"){ echo "selected";}  ?>>Mauritania (+222)</option>
									<option data-countrycode="YT" value="269" <?php if($userdetails->countrycode == "269"){ echo "selected";}  ?>>Mayotte (+269)</option>
									<option data-countrycode="MX" value="52" <?php if($userdetails->countrycode == "52"){ echo "selected";}  ?>>Mexico (+52)</option>
									<option data-countrycode="FM" value="691" <?php if($userdetails->countrycode == "691"){ echo "selected";}  ?>>Micronesia (+691)</option>
									<option data-countrycode="MD" value="373" <?php if($userdetails->countrycode == "373"){ echo "selected";}  ?>>Moldova (+373)</option>
									<option data-countrycode="MC" value="377" <?php if($userdetails->countrycode == "377"){ echo "selected";}  ?>>Monaco (+377)</option>
									<option data-countrycode="MN" value="976" <?php if($userdetails->countrycode == "976"){ echo "selected";}  ?>>Mongolia (+976)</option>
									<option data-countrycode="MS" value="1664" <?php if($userdetails->countrycode == "1664"){ echo "selected";}  ?>>Montserrat (+1664)</option>
									<option data-countrycode="MA" value="212" <?php if($userdetails->countrycode == "212"){ echo "selected";}  ?>>Morocco (+212)</option>
									<option data-countrycode="MZ" value="258" <?php if($userdetails->countrycode == "258"){ echo "selected";}  ?>>Mozambique (+258)</option>
									<option data-countrycode="MN" value="95" <?php if($userdetails->countrycode == "95"){ echo "selected";}  ?>>Myanmar (+95)</option>
									<option data-countrycode="NA" value="264" <?php if($userdetails->countrycode == "264"){ echo "selected";}  ?>>Namibia (+264)</option>
									<option data-countrycode="NR" value="674" <?php if($userdetails->countrycode == "674"){ echo "selected";}  ?>>Nauru (+674)</option>
									<option data-countrycode="NP" value="977" <?php if($userdetails->countrycode == "977"){ echo "selected";}  ?>>Nepal (+977)</option>
									<option data-countrycode="NL" value="31" <?php if($userdetails->countrycode == "31"){ echo "selected";}  ?>>Netherlands (+31)</option>
									<option data-countrycode="NC" value="687" <?php if($userdetails->countrycode == "687"){ echo "selected";}  ?>>New Caledonia (+687)</option>
									<option data-countrycode="NZ" value="64" <?php if($userdetails->countrycode == "64"){ echo "selected";}  ?>>New Zealand (+64)</option>
									<option data-countrycode="NI" value="505" <?php if($userdetails->countrycode == "505"){ echo "selected";}  ?>>Nicaragua (+505)</option>
									<option data-countrycode="NE" value="227" <?php if($userdetails->countrycode == "227"){ echo "selected";}  ?>>Niger (+227)</option>
									<option data-countrycode="NG" value="234" <?php if($userdetails->countrycode == "234"){ echo "selected";}  ?>>Nigeria (+234)</option>
									<option data-countrycode="NU" value="683" <?php if($userdetails->countrycode == "683"){ echo "selected";}  ?>>Niue (+683)</option>
									<option data-countrycode="NF" value="672" <?php if($userdetails->countrycode == "672"){ echo "selected";}  ?>>Norfolk Islands (+672)</option>
									<option data-countrycode="NP" value="670" <?php if($userdetails->countrycode == "670"){ echo "selected";}  ?>>Northern Marianas (+670)</option>
									<option data-countrycode="NO" value="47" <?php if($userdetails->countrycode == "47"){ echo "selected";}  ?>>Norway (+47)</option>
									<option data-countrycode="OM" value="968" <?php if($userdetails->countrycode == "968"){ echo "selected";}  ?>>Oman (+968)</option>
									<option data-countrycode="PW" value="680" <?php if($userdetails->countrycode == "680"){ echo "selected";}  ?>>Palau (+680)</option>
									<option data-countrycode="PA" value="507" <?php if($userdetails->countrycode == "507"){ echo "selected";}  ?>>Panama (+507)</option>
									<option data-countrycode="PG" value="675" <?php if($userdetails->countrycode == "675"){ echo "selected";}  ?>>Papua New Guinea (+675)</option>
									<option data-countrycode="PY" value="595" <?php if($userdetails->countrycode == "595"){ echo "selected";}  ?>>Paraguay (+595)</option>
									<option data-countrycode="PE" value="51" <?php if($userdetails->countrycode == "51"){ echo "selected";}  ?>>Peru (+51)</option>
									<option data-countrycode="PH" value="63" <?php if($userdetails->countrycode == "63"){ echo "selected";}  ?>>Philippines (+63)</option>
									<option data-countrycode="PL" value="48" <?php if($userdetails->countrycode == "48"){ echo "selected";}  ?>>Poland (+48)</option>
									<option data-countrycode="PT" value="351" <?php if($userdetails->countrycode == "351"){ echo "selected";}  ?>>Portugal (+351)</option>
									<option data-countrycode="PR" value="1787" <?php if($userdetails->countrycode == "1787"){ echo "selected";}  ?>>Puerto Rico (+1787)</option>
									<option data-countrycode="QA" value="974" <?php if($userdetails->countrycode == "974"){ echo "selected";}  ?>>Qatar (+974)</option>
									<option data-countrycode="RE" value="262" <?php if($userdetails->countrycode == "262"){ echo "selected";}  ?>>Reunion (+262)</option>
									<option data-countrycode="RO" value="40" <?php if($userdetails->countrycode == "40"){ echo "selected";}  ?>>Romania (+40)</option>
									<option data-countrycode="RU" value="7" <?php if($userdetails->countrycode == "7"){ echo "selected";}  ?>>Russia (+7)</option>
									<option data-countrycode="RW" value="250" <?php if($userdetails->countrycode == "250"){ echo "selected";}  ?>>Rwanda (+250)</option>
									<option data-countrycode="SM" value="378" <?php if($userdetails->countrycode == "378"){ echo "selected";}  ?>>San Marino (+378)</option>
									<option data-countrycode="ST" value="239" <?php if($userdetails->countrycode == "239"){ echo "selected";}  ?>>Sao Tome &amp; Principe (+239)</option>
									<option data-countrycode="SA" value="966" <?php if($userdetails->countrycode == "966"){ echo "selected";}  ?>>Saudi Arabia (+966)</option>
									<option data-countrycode="SN" value="221" <?php if($userdetails->countrycode == "221"){ echo "selected";}  ?>>Senegal (+221)</option>
									<option data-countrycode="CS" value="381" <?php if($userdetails->countrycode == "381"){ echo "selected";}  ?>>Serbia (+381)</option>
									<option data-countrycode="SC" value="248" <?php if($userdetails->countrycode == "248"){ echo "selected";}  ?>>Seychelles (+248)</option>
									<option data-countrycode="SL" value="232" <?php if($userdetails->countrycode == "232"){ echo "selected";}  ?>>Sierra Leone (+232)</option>
									<option data-countrycode="SG" value="65" <?php if($userdetails->countrycode == "65"){ echo "selected";}  ?>>Singapore (+65)</option>
									<option data-countrycode="SK" value="421" <?php if($userdetails->countrycode == "421"){ echo "selected";}  ?>>Slovak Republic (+421)</option>
									<option data-countrycode="SI" value="386" <?php if($userdetails->countrycode == "386"){ echo "selected";}  ?>>Slovenia (+386)</option>
									<option data-countrycode="SB" value="677" <?php if($userdetails->countrycode == "677"){ echo "selected";}  ?>>Solomon Islands (+677)</option>
									<option data-countrycode="SO" value="252" <?php if($userdetails->countrycode == "252"){ echo "selected";}  ?>>Somalia (+252)</option>
									<option data-countrycode="ZA" value="27" <?php if($userdetails->countrycode == "27"){ echo "selected";}  ?>>South Africa (+27)</option>
									<option data-countrycode="ES" value="34" <?php if($userdetails->countrycode == "34"){ echo "selected";}  ?>>Spain (+34)</option>
									<option data-countrycode="LK" value="94" <?php if($userdetails->countrycode == "94"){ echo "selected";}  ?>>Sri Lanka (+94)</option>
									<option data-countrycode="SH" value="290" <?php if($userdetails->countrycode == "290"){ echo "selected";}  ?>>St. Helena (+290)</option>
									<option data-countrycode="KN" value="1869" <?php if($userdetails->countrycode == "1869"){ echo "selected";}  ?>>St. Kitts (+1869)</option>
									<option data-countrycode="SC" value="1758" <?php if($userdetails->countrycode == "1758"){ echo "selected";}  ?>>St. Lucia (+1758)</option>
									<option data-countrycode="SD" value="249" <?php if($userdetails->countrycode == "249"){ echo "selected";}  ?>>Sudan (+249)</option>
									<option data-countrycode="SR" value="597" <?php if($userdetails->countrycode == "597"){ echo "selected";}  ?>>Suriname (+597)</option>
									<option data-countrycode="SZ" value="268" <?php if($userdetails->countrycode == "268"){ echo "selected";}  ?>>Swaziland (+268)</option>
									<option data-countrycode="SE" value="46" <?php if($userdetails->countrycode == "46"){ echo "selected";}  ?>>Sweden (+46)</option>
									<option data-countrycode="CH" value="41" <?php if($userdetails->countrycode == "41"){ echo "selected";}  ?>>Switzerland (+41)</option>
									<option data-countrycode="SI" value="963" <?php if($userdetails->countrycode == "963"){ echo "selected";}  ?>>Syria (+963)</option>
									<option data-countrycode="TW" value="886" <?php if($userdetails->countrycode == "886"){ echo "selected";}  ?>>Taiwan (+886)</option>
									<option data-countrycode="TH" value="66" <?php if($userdetails->countrycode == "66"){ echo "selected";}  ?>>Thailand (+66)</option>
									<option data-countrycode="TG" value="228" <?php if($userdetails->countrycode == "228"){ echo "selected";}  ?>>Togo (+228)</option>
									<option data-countrycode="TO" value="676" <?php if($userdetails->countrycode == "676"){ echo "selected";}  ?>>Tonga (+676)</option>
									<option data-countrycode="TT" value="1868" <?php if($userdetails->countrycode == "1868"){ echo "selected";}  ?>>Trinidad &amp; Tobago (+1868)</option>
									<option data-countrycode="TN" value="216" <?php if($userdetails->countrycode == "216"){ echo "selected";}  ?>>Tunisia (+216)</option>
									<option data-countrycode="TR" value="90" <?php if($userdetails->countrycode == "90"){ echo "selected";}  ?>>Turkey (+90)</option>									<option data-countrycode="TM" value="993" <?php if($userdetails->countrycode == "993"){ echo "selected";}  ?>>Turkmenistan (+993)</option>
									<option data-countrycode="TC" value="1649" <?php if($userdetails->countrycode == "1649"){ echo "selected";}  ?>>Turks &amp; Caicos Islands (+1649)</option>
									<option data-countrycode="TV" value="688" <?php if($userdetails->countrycode == "688"){ echo "selected";}  ?>>Tuvalu (+688)</option>
									<option data-countrycode="UG" value="256" <?php if($userdetails->countrycode == "256"){ echo "selected";}  ?>>Uganda (+256)</option>
									<option data-countrycode="UA" value="380" <?php if($userdetails->countrycode == "380"){ echo "selected";}  ?>>Ukraine (+380)</option>
									<option data-countrycode="AE" value="971" <?php if($userdetails->countrycode == "971"){ echo "selected";}  ?>>United Arab Emirates (+971)</option>
									<option data-countrycode="UY" value="598" <?php if($userdetails->countrycode == "598"){ echo "selected";}  ?>>Uruguay (+598)</option>
									<option data-countrycode="VU" value="678" <?php if($userdetails->countrycode == "678"){ echo "selected";}  ?>>Vanuatu (+678)</option>
									<option data-countrycode="VA" value="379" <?php if($userdetails->countrycode == "379"){ echo "selected";}  ?>>Vatican City (+379)</option>
									<option data-countrycode="VE" value="58" <?php if($userdetails->countrycode == "58"){ echo "selected";}  ?>>Venezuela (+58)</option>
									<option data-countrycode="VN" value="84" <?php if($userdetails->countrycode == "84"){ echo "selected";}  ?>>Vietnam (+84)</option>
									<option data-countrycode="WF" value="681" <?php if($userdetails->countrycode == "681"){ echo "selected";}  ?>>Wallis &amp; Futuna (+681)</option>
									<option data-countrycode="YE" value="969" <?php if($userdetails->countrycode == "969"){ echo "selected";}  ?>>Yemen (North)(+969)</option>
									<option data-countrycode="YE" value="967" <?php if($userdetails->countrycode == "967"){ echo "selected";}  ?>>Yemen (South)(+967)</option>
									<option data-countrycode="ZM" value="260" <?php if($userdetails->countrycode == "260"){ echo "selected";}  ?>>Zambia (+260)</option>
									<option data-countrycode="ZW" value="263" <?php if($userdetails->countrycode == "263"){ echo "selected";}  ?>>Zimbabwe (+263)</option>
								</optgroup>
							</select>
							<label for="mobile_no" class="form-label">Mobile No.</label>
							<input type="number" name="mobile_no" id="mobile_no" placeholder="Enter Mobile No" value="<?php echo $userdetails->mobile_no ?>" required="">
						</div>
						<div class="form-group">
							<label for="expiry_date">&nbsp;</label>
							<!-- <input type="submit" name="submit" class="showhid2 showhid3" value="CONTINUE TO REVIEW ORDER"> -->
							<button type="submit" class="showhid2 showhid3">CONTINUE TO REVIEW ORDER</button>
						</div>
						</div>
							
                        <?php
                            }
                            else
                            {
                        ?>
                        <div class="fieldset-content boxshadowdiv">
						<div class="form-group">
							<label for="full_name" class="form-label">Full name</label>
							<input type="text" name="full_name" id="full_name" placeholder="Enter Full Name" required="">
							<label for="email_id" class="form-label">Email ID</label>
							<input type="email" name="email_id" id="email_id" placeholder="Enter Email ID" required="">
						</div>
						<div class="form-group">
							<label for="country code" class="form-label">country code</label>
							<select name="countrycode" id="" style="">
								<option data-countrycode="CG" value="243" selected>Congo (+243)</option>
								<option data-countrycode="US" value="1">USA (+1)</option>
								<option data-countrycode="IN" value="91">India (+91)</option>
								<option data-countrycode="GB" value="44">UK (+44)</option>
								<optgroup label="Other countries">
									<option data-countrycode="DZ" value="213">Algeria (+213)</option>
									<option data-countrycode="AD" value="376">Andorra (+376)</option>
									<option data-countrycode="AO" value="244">Angola (+244)</option>
									<option data-countrycode="AI" value="1264">Anguilla (+1264)</option>
									<option data-countrycode="AG" value="1268">Antigua &amp; Barbuda (+1268)</option>
									<option data-countrycode="AR" value="54">Argentina (+54)</option>
									<option data-countrycode="AM" value="374">Armenia (+374)</option>
									<option data-countrycode="AW" value="297">Aruba (+297)</option>
									<option data-countrycode="AU" value="61">Australia (+61)</option>
									<option data-countrycode="AT" value="43">Austria (+43)</option>
									<option data-countrycode="AZ" value="994">Azerbaijan (+994)</option>
									<option data-countrycode="BS" value="1242">Bahamas (+1242)</option>
									<option data-countrycode="BH" value="973">Bahrain (+973)</option>
									<option data-countrycode="BD" value="880">Bangladesh (+880)</option>
									<option data-countrycode="BB" value="1246">Barbados (+1246)</option>
									<option data-countrycode="BY" value="375">Belarus (+375)</option>
									<option data-countrycode="BE" value="32">Belgium (+32)</option>
									<option data-countrycode="BZ" value="501">Belize (+501)</option>
									<option data-countrycode="BJ" value="229">Benin (+229)</option>
									<option data-countrycode="BM" value="1441">Bermuda (+1441)</option>
									<option data-countrycode="BT" value="975">Bhutan (+975)</option>
									<option data-countrycode="BO" value="591">Bolivia (+591)</option>
									<option data-countrycode="BA" value="387">Bosnia Herzegovina (+387)</option>
									<option data-countrycode="BW" value="267">Botswana (+267)</option>
									<option data-countrycode="BR" value="55">Brazil (+55)</option>
									<option data-countrycode="BN" value="673">Brunei (+673)</option>
									<option data-countrycode="BG" value="359">Bulgaria (+359)</option>
									<option data-countrycode="BF" value="226">Burkina Faso (+226)</option>
									<option data-countrycode="BI" value="257">Burundi (+257)</option>
									<option data-countrycode="KH" value="855">Cambodia (+855)</option>
									<option data-countrycode="CM" value="237">Cameroon (+237)</option>
									<option data-countrycode="CA" value="1">Canada (+1)</option>
									<option data-countrycode="CV" value="238">Cape Verde Islands (+238)</option>
									<option data-countrycode="KY" value="1345">Cayman Islands (+1345)</option>
									<option data-countrycode="CF" value="236">Central African Republic (+236)</option>
									<option data-countrycode="CL" value="56">Chile (+56)</option>
									<option data-countrycode="CN" value="86">China (+86)</option>
									<option data-countrycode="CO" value="57">Colombia (+57)</option>
									<option data-countrycode="KM" value="269">Comoros (+269)</option>
									<option data-countrycode="CK" value="682">Cook Islands (+682)</option>
									<option data-countrycode="CR" value="506">Costa Rica (+506)</option>
									<option data-countrycode="HR" value="385">Croatia (+385)</option>
									<option data-countrycode="CU" value="53">Cuba (+53)</option>
									<option data-countrycode="CY" value="90392">Cyprus North (+90392)</option>
									<option data-countrycode="CY" value="357">Cyprus South (+357)</option>
									<option data-countrycode="CZ" value="42">Czech Republic (+42)</option>
									<option data-countrycode="DK" value="45">Denmark (+45)</option>
									<option data-countrycode="DJ" value="253">Djibouti (+253)</option>
									<option data-countrycode="DM" value="1809">Dominica (+1809)</option>
									<option data-countrycode="DO" value="1809">Dominican Republic (+1809)</option>
									<option data-countrycode="EC" value="593">Ecuador (+593)</option>
									<option data-countrycode="EG" value="20">Egypt (+20)</option>
									<option data-countrycode="SV" value="503">El Salvador (+503)</option>
									<option data-countrycode="GQ" value="240">Equatorial Guinea (+240)</option>
									<option data-countrycode="ER" value="291">Eritrea (+291)</option>
									<option data-countrycode="EE" value="372">Estonia (+372)</option>
									<option data-countrycode="ET" value="251">Ethiopia (+251)</option>
									<option data-countrycode="FK" value="500">Falkland Islands (+500)</option>
									<option data-countrycode="FO" value="298">Faroe Islands (+298)</option>
									<option data-countrycode="FJ" value="679">Fiji (+679)</option>
									<option data-countrycode="FI" value="358">Finland (+358)</option>
									<option data-countrycode="FR" value="33">France (+33)</option>
									<option data-countrycode="GF" value="594">French Guiana (+594)</option>
									<option data-countrycode="PF" value="689">French Polynesia (+689)</option>
									<option data-countrycode="GA" value="241">Gabon (+241)</option>
									<option data-countrycode="GM" value="220">Gambia (+220)</option>
									<option data-countrycode="GE" value="7880">Georgia (+7880)</option>
									<option data-countrycode="DE" value="49">Germany (+49)</option>
									<option data-countrycode="GH" value="233">Ghana (+233)</option>
									<option data-countrycode="GI" value="350">Gibraltar (+350)</option>
									<option data-countrycode="GR" value="30">Greece (+30)</option>
									<option data-countrycode="GL" value="299">Greenland (+299)</option>
									<option data-countrycode="GD" value="1473">Grenada (+1473)</option>
									<option data-countrycode="GP" value="590">Guadeloupe (+590)</option>
									<option data-countrycode="GU" value="671">Guam (+671)</option>
									<option data-countrycode="GT" value="502">Guatemala (+502)</option>
									<option data-countrycode="GN" value="224">Guinea (+224)</option>
									<option data-countrycode="GW" value="245">Guinea - Bissau (+245)</option>
									<option data-countrycode="GY" value="592">Guyana (+592)</option>
									<option data-countrycode="HT" value="509">Haiti (+509)</option>
									<option data-countrycode="HN" value="504">Honduras (+504)</option>
									<option data-countrycode="HK" value="852">Hong Kong (+852)</option>
									<option data-countrycode="HU" value="36">Hungary (+36)</option>
									<option data-countrycode="IS" value="354">Iceland (+354)</option>
									<option data-countrycode="ID" value="62">Indonesia (+62)</option>
									<option data-countrycode="IR" value="98">Iran (+98)</option>
									<option data-countrycode="IQ" value="964">Iraq (+964)</option>
									<option data-countrycode="IE" value="353">Ireland (+353)</option>
									<option data-countrycode="IL" value="972">Israel (+972)</option>
									<option data-countrycode="IT" value="39">Italy (+39)</option>
									<option data-countrycode="JM" value="1876">Jamaica (+1876)</option>
									<option data-countrycode="JP" value="81">Japan (+81)</option>
									<option data-countrycode="JO" value="962">Jordan (+962)</option>
									<option data-countrycode="KZ" value="7">Kazakhstan (+7)</option>
									<option data-countrycode="KE" value="254">Kenya (+254)</option>
									<option data-countrycode="KI" value="686">Kiribati (+686)</option>
									<option data-countrycode="KP" value="850">Korea North (+850)</option>
									<option data-countrycode="KR" value="82">Korea South (+82)</option>
									<option data-countrycode="KW" value="965">Kuwait (+965)</option>
									<option data-countrycode="KG" value="996">Kyrgyzstan (+996)</option>
									<option data-countrycode="LA" value="856">Laos (+856)</option>
									<option data-countrycode="LV" value="371">Latvia (+371)</option>
									<option data-countrycode="LB" value="961">Lebanon (+961)</option>
									<option data-countrycode="LS" value="266">Lesotho (+266)</option>
									<option data-countrycode="LR" value="231">Liberia (+231)</option>
									<option data-countrycode="LY" value="218">Libya (+218)</option>
									<option data-countrycode="LI" value="417">Liechtenstein (+417)</option>
									<option data-countrycode="LT" value="370">Lithuania (+370)</option>
									<option data-countrycode="LU" value="352">Luxembourg (+352)</option>
									<option data-countrycode="MO" value="853">Macao (+853)</option>
									<option data-countrycode="MK" value="389">Macedonia (+389)</option>
									<option data-countrycode="MG" value="261">Madagascar (+261)</option>
									<option data-countrycode="MW" value="265">Malawi (+265)</option>
									<option data-countrycode="MY" value="60">Malaysia (+60)</option>
									<option data-countrycode="MV" value="960">Maldives (+960)</option>
									<option data-countrycode="ML" value="223">Mali (+223)</option>
									<option data-countrycode="MT" value="356">Malta (+356)</option>
									<option data-countrycode="MH" value="692">Marshall Islands (+692)</option>
									<option data-countrycode="MQ" value="596">Martinique (+596)</option>
									<option data-countrycode="MR" value="222">Mauritania (+222)</option>
									<option data-countrycode="YT" value="269">Mayotte (+269)</option>
									<option data-countrycode="MX" value="52">Mexico (+52)</option>
									<option data-countrycode="FM" value="691">Micronesia (+691)</option>
									<option data-countrycode="MD" value="373">Moldova (+373)</option>
									<option data-countrycode="MC" value="377">Monaco (+377)</option>
									<option data-countrycode="MN" value="976">Mongolia (+976)</option>
									<option data-countrycode="MS" value="1664">Montserrat (+1664)</option>
									<option data-countrycode="MA" value="212">Morocco (+212)</option>
									<option data-countrycode="MZ" value="258">Mozambique (+258)</option>
									<option data-countrycode="MN" value="95">Myanmar (+95)</option>
									<option data-countrycode="NA" value="264">Namibia (+264)</option>
									<option data-countrycode="NR" value="674">Nauru (+674)</option>
									<option data-countrycode="NP" value="977">Nepal (+977)</option>
									<option data-countrycode="NL" value="31">Netherlands (+31)</option>
									<option data-countrycode="NC" value="687">New Caledonia (+687)</option>
									<option data-countrycode="NZ" value="64">New Zealand (+64)</option>
									<option data-countrycode="NI" value="505">Nicaragua (+505)</option>
									<option data-countrycode="NE" value="227">Niger (+227)</option>
									<option data-countrycode="NG" value="234">Nigeria (+234)</option>
									<option data-countrycode="NU" value="683">Niue (+683)</option>
									<option data-countrycode="NF" value="672">Norfolk Islands (+672)</option>
									<option data-countrycode="NP" value="670">Northern Marianas (+670)</option>
									<option data-countrycode="NO" value="47">Norway (+47)</option>
									<option data-countrycode="OM" value="968">Oman (+968)</option>
									<option data-countrycode="PW" value="680">Palau (+680)</option>
									<option data-countrycode="PA" value="507">Panama (+507)</option>
									<option data-countrycode="PG" value="675">Papua New Guinea (+675)</option>
									<option data-countrycode="PY" value="595">Paraguay (+595)</option>
									<option data-countrycode="PE" value="51">Peru (+51)</option>
									<option data-countrycode="PH" value="63">Philippines (+63)</option>
									<option data-countrycode="PL" value="48">Poland (+48)</option>
									<option data-countrycode="PT" value="351">Portugal (+351)</option>
									<option data-countrycode="PR" value="1787">Puerto Rico (+1787)</option>
									<option data-countrycode="QA" value="974">Qatar (+974)</option>
									<option data-countrycode="RE" value="262">Reunion (+262)</option>
									<option data-countrycode="RO" value="40">Romania (+40)</option>
									<option data-countrycode="RU" value="7">Russia (+7)</option>
									<option data-countrycode="RW" value="250">Rwanda (+250)</option>
									<option data-countrycode="SM" value="378">San Marino (+378)</option>
									<option data-countrycode="ST" value="239">Sao Tome &amp; Principe (+239)</option>
									<option data-countrycode="SA" value="966">Saudi Arabia (+966)</option>
									<option data-countrycode="SN" value="221">Senegal (+221)</option>
									<option data-countrycode="CS" value="381">Serbia (+381)</option>
									<option data-countrycode="SC" value="248">Seychelles (+248)</option>
									<option data-countrycode="SL" value="232">Sierra Leone (+232)</option>
									<option data-countrycode="SG" value="65">Singapore (+65)</option>
									<option data-countrycode="SK" value="421">Slovak Republic (+421)</option>
									<option data-countrycode="SI" value="386">Slovenia (+386)</option>
									<option data-countrycode="SB" value="677">Solomon Islands (+677)</option>
									<option data-countrycode="SO" value="252">Somalia (+252)</option>
									<option data-countrycode="ZA" value="27">South Africa (+27)</option>
									<option data-countrycode="ES" value="34">Spain (+34)</option>
									<option data-countrycode="LK" value="94">Sri Lanka (+94)</option>
									<option data-countrycode="SH" value="290">St. Helena (+290)</option>
									<option data-countrycode="KN" value="1869">St. Kitts (+1869)</option>
									<option data-countrycode="SC" value="1758">St. Lucia (+1758)</option>
									<option data-countrycode="SD" value="249">Sudan (+249)</option>
									<option data-countrycode="SR" value="597">Suriname (+597)</option>
									<option data-countrycode="SZ" value="268">Swaziland (+268)</option>
									<option data-countrycode="SE" value="46">Sweden (+46)</option>
									<option data-countrycode="CH" value="41">Switzerland (+41)</option>
									<option data-countrycode="SI" value="963">Syria (+963)</option>
									<option data-countrycode="TW" value="886">Taiwan (+886)</option>
									<option data-countrycode="TJ" value="7">Tajikstan (+7)</option>
									<option data-countrycode="TH" value="66">Thailand (+66)</option>
									<option data-countrycode="TG" value="228">Togo (+228)</option>
									<option data-countrycode="TO" value="676">Tonga (+676)</option>
									<option data-countrycode="TT" value="1868">Trinidad &amp; Tobago (+1868)</option>
									<option data-countrycode="TN" value="216">Tunisia (+216)</option>
									<option data-countrycode="TR" value="90">Turkey (+90)</option>
									<option data-countrycode="TM" value="7">Turkmenistan (+7)</option>
									<option data-countrycode="TM" value="993">Turkmenistan (+993)</option>
									<option data-countrycode="TC" value="1649">Turks &amp; Caicos Islands (+1649)</option>
									<option data-countrycode="TV" value="688">Tuvalu (+688)</option>
									<option data-countrycode="UG" value="256">Uganda (+256)</option>
									<!-- <option data-countryCode="GB" value="44">UK (+44)</option> -->
									<option data-countrycode="UA" value="380">Ukraine (+380)</option>
									<option data-countrycode="AE" value="971">United Arab Emirates (+971)</option>
									<option data-countrycode="UY" value="598">Uruguay (+598)</option>
									<!-- <option data-countryCode="US" value="1">USA (+1)</option> -->
									<option data-countrycode="UZ" value="7">Uzbekistan (+7)</option>
									<option data-countrycode="VU" value="678">Vanuatu (+678)</option>
									<option data-countrycode="VA" value="379">Vatican City (+379)</option>
									<option data-countrycode="VE" value="58">Venezuela (+58)</option>
									<option data-countrycode="VN" value="84">Vietnam (+84)</option>
									<option data-countrycode="VG" value="84">Virgin Islands - British (+1284)</option>
									<option data-countrycode="VI" value="84">Virgin Islands - US (+1340)</option>
									<option data-countrycode="WF" value="681">Wallis &amp; Futuna (+681)</option>
									<option data-countrycode="YE" value="969">Yemen (North)(+969)</option>
									<option data-countrycode="YE" value="967">Yemen (South)(+967)</option>
									<option data-countrycode="ZM" value="260">Zambia (+260)</option>
									<option data-countrycode="ZW" value="263">Zimbabwe (+263)</option>
								</optgroup>
							</select>
							<label for="mobile_no" class="form-label">Mobile No.</label>
							<input type="number" name="mobile_no" id="mobile_no" placeholder="Enter Mobile No" required="">
						</div>
						<div class="form-group">
							<label for="expiry_date">&nbsp;</label>
							<!-- <input type="submit" name="submit" class="showhid2 showhid3" value="CONTINUE TO REVIEW ORDER"> -->
							<button type="submit" class="showhid2 showhid3">CONTINUE TO REVIEW ORDER</button>
						</div>
						</div>
                        <?php
                            }
                        ?>
					  
					 
				  </fieldset>
                  </form>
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
            var full_name =  document.getElementById('full_name').value;
            var email_id = document.getElementById('email_id').value;
            var mobile_no = document.getElementById('mobile_no').value;

            if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email_id))
            {
                alert("Invalid Email Format");
                return false;
            }

            // if(!/^[0]?[789]\d{9}$/.test(mobile_no))
            // {
            //     alert("Invalid Mobile Number");
            //     return false;
            // }
            
            // if(!/^[0]?[0]\d{9}$/.test(mobile_no))
            // {
            //     alert("Invalid Mobile Number"); //start from 0
            //     return false;
            // }

            return true;
        }
      </script>
   </body>
</html>