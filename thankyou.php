<?php

/**
 * Template Name: thankyou 
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */

$vpc_TxnResponseCode = isset($_GET["vpc_TxnResponseCode"]) ? $_GET["vpc_TxnResponseCode"] : 1;

$message = isset($_GET["vpc_Message"]) ? $_GET["vpc_Message"] : '';
$orderInfo = isset($_GET["vpc_OrderInfo"]) ? $_GET["vpc_OrderInfo"] : '';
$vpc_Amount = isset($_GET["vpc_Amount"]) ? $_GET["vpc_Amount"] / 100 : '';
$vpc_Merchant = isset($_GET["vpc_MerchTxnRef"]) ? $_GET["vpc_MerchTxnRef"] : '';

$web = "https://motorbiketourexpert.com";

$customerName = isset($_GET["user_name"]) ? $_GET["user_name"] : '';
$startDate = isset($_GET["user_startDate"]) ? $_GET["user_startDate"] : '';
$duration = isset($_GET["user_duration"]) ? $_GET["user_duration"] : '';
$endDate = isset($_GET["user_endDate"]) ? $_GET["user_endDate"] : '';
$nameTour = isset($_GET["user_nameTour"]) ? $_GET["user_nameTour"] : '';
$phone = isset($_GET["user_phone"]) ? $_GET["user_phone"] : '';
$subject = "Successfull Payment";
$email = isset($_GET["user_email"]) ? $_GET["user_email"] : '';
$tourId = isset($_GET["user_idTour"]) ? $_GET["user_idTour"] : '0';
$quantity = isset($_GET["user_quantity"]) ? $_GET["user_quantity"] : '0';
$rider = isset($_GET["user_rider"]) ? $_GET["user_rider"] : '';
$pilion = isset($_GET["user_pilion"]) ? $_GET["user_pilion"] : '0';
$CRF300L = isset($_GET["user_CRF300L"]) ? $_GET["user_CRF300L"] : '0';
$CRF250L = isset($_GET["user_CRF250L"]) ? $_GET["user_CRF250L"] : '0';
$XR150L = isset($_GET["user_XR150L"]) ? $_GET["user_XR150L"] : '0';
$tourLevel = isset($_GET["user_tourLevel"]) ? $_GET["user_tourLevel"] : 'Chill Level Tours';
$bookMessage = isset($_GET["user_book_message"]) ? $_GET["user_book_message"] : '';
$supportVehicle = isset($_GET["user_support_vehicle"]) ? $_GET["user_support_vehicle"] : 'No';
$paymetOption = isset($_GET["user_payOption"]) ? $_GET["user_payOption"] : '';
$start = isset($_GET["user_start"]) ? $_GET["user_start"] : '';
$finish = isset($_GET["user_finish"]) ? $_GET["user_finish"] : '';
$usdAll = isset($_GET["user_usd_all"]) ? $_GET["user_usd_all"] : '';
$usdDeposit = isset($_GET["user_usd_deposit"]) ? $_GET["user_usd_deposit"] : '';

if ($vpc_Amount) {
    $formatted_number = number_format($vpc_Amount, 0, ',', '.');
} else {
    $formatted_number = 0;
}

// var_dump($vpc_TxnResponseCode);
// die();

if($vpc_TxnResponseCode === "0"){
  $code = "Thanh toán thành công";
}else{
  $code = "Thanh toán thất bại";
}

$price = $formatted_number ." "."VND";

$bike = "(".$CRF300L.")Honda CRF300L - (".$CRF250L.")Honda CRF250L - (".$XR150L.")Honda XR150L";

$new_post = array(
  'post_title'    => $vpc_Merchant,
  'post_content'  => '',
  'post_status'   => 'draft', // or 'draft' or 'pending' based on your requirement
  'post_type'     => 'manager_tour', // replace 'your_custom_post_type' with your custom post type slug
);

$post_id = wp_insert_post($new_post);

if ($post_id) {
  update_field('customer_name', $customerName, $post_id);
  update_field('email', $email, $post_id);
  update_field('phone', $phone, $post_id);
  update_field('name_tour', $nameTour, $post_id);
  update_field('start', $start, $post_id);
  update_field('finish', $finish, $post_id);
  update_field('duration', $duration, $post_id);
  update_field('rider', $rider, $post_id);
  update_field('pillion', $pilion, $post_id);
  update_field('start_date', $startDate, $post_id);
  update_field('end_date', $endDate, $post_id);
  update_field('bike', $bike, $post_id);
  update_field('total', $price, $post_id);
  update_field('statuss', $code, $post_id);
} else {
  echo "Error inserting custom post.";
}
$usd_amount = ($paymetOption === 'Pay deposit') ? $usdDeposit : $usdAll; 
$text = ($paymetOption === 'Pay deposit') ? 'We confirm that the deposit has been paid successfully.' : 'We confirm that you have successfully paid in full for your tour!';
$mess = "
<!DOCTYPE html>
<html>

<head>
  <style>
    *{
      padding: 0;
      margin: 0;
      box-sizing: border-box;
      font-family: Arial, Helvetica, sans-serif;
    }
   html{
      font-size: 1vw;
   }
    body{
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .body{
      background: #F1F1F1;
      width: 100%;
      margin: 0 auto;
    }
    #mail{
      width: 38.375rem;
      max-width: 1600px;
      padding: 2rem;
    }
    .header-mail{
      display: flex;
      align-items: center;
      text-decoration: none;
      justify-content: center;
      background: #fff;
      padding: 1rem 1.5rem;
      border-radius: 0.5rem;
      margin-bottom: 0.75rem;
    }
    .header-mail > img {
      width: 3.75rem;
      height: 3.2rem;
      object-fit: contain;
      margin-right: 1rem;
    }
    .header-mail > h1 {
      font-size: 1.7rem;
      font-style: normal;
      font-weight: 800;
      white-space: nowrap;
      letter-spacing: 0.005rem;
      color: #F96515;
      text-shadow: 0px 6.703px 19.498px rgba(249, 101, 21, 0.24);
    text-align: center;
    }
    .table-content{
      background-color: #fff;
      border-radius: 0.5rem;
      padding: 1.5rem;
      margin-bottom: 0.75rem;
    }
    .table-content > p {
      color: #262626;
      font-size: 1.25rem;
      font-weight: 700;
      line-height: 120%; 
      margin-bottom: 0.75rem;
    }
  
    .table-content > table{
      background: #F6FFFB;
      border-collapse: collapse;
      margin-bottom: 0.75rem;
    width: 100%;
    }
    .table-content > table th,td{
      border: 1px solid #dddddd;
      text-align: left;
      padding: 0.65rem;
    }
    #mail .total-amount{
      padding: 0.5rem 0.75rem;
      background: #E35C13;
      border-radius: 0.25rem;
    }
    #mail .total-amount .total-amount-result{
      display: flex;
      color:  #FFF;
      text-align: center;
      font-size: 1rem;
      font-weight: 800;
      line-height: 120%; 
      letter-spacing: 0.0125rem;
    }
    .total-amount-result-left{
      margin-right: 0.5rem;
    }
  
    #mail .footer-mail{
      padding: 1.5rem;
      background: #fff;
      border-radius: 0.5rem;
    }
    #mail .footer-mail > p {
      color:  #828282;
      font-size: 0.875rem;
      line-height: 120%;
      letter-spacing: 0.00875rem;
    }
    #mail .social-mail{
      display: flex;
      margin: 1.5rem auto;
    max-width: max-content;
    }
  
    #mail .social-mail img{
      width: 2.25rem;
      height: 2.25rem;
      object-fit: cover;
      margin-right: 0.5rem;
    }
    #mail .link-internal{
      display: flex;
    margin-left: auto;
    margin-right: auto;
      margin-bottom: 1.5rem;
    max-width: max-content;
    }
    #mail .link-internal > a {
      margin-right: 0.5rem;
      text-decoration: none;
      color:  #828282;
      font-size: 0.875rem;
      font-weight: 500;
      line-height: 120%;
      letter-spacing: 0.00875rem;
    text-align: center;
    }
    #mail .link-internal > img {
      width: 0.0625rem;
      height: 1rem;
    margin-right: 0.5rem;
    }
    .copyright{
      text-align: center;
      color:  #828282;
      font-size: 0.875rem;
      line-height: 120%;
      letter-spacing: 0.00875rem;
    }
  
  .main{
    width: 100%;
    margin: 0 auto;
    max-width: max-content;
  }
  .footer-mail > p {
	 margin-bottom: 0.5rem;
	}
    @media screen and (max-width: 767px) {
      #mail{
          width: 100%;
      }
      .header-mail > h1{
          font-size: 1.5rem;
          line-height: 3.2rem;
       }
    }
  </style>
  <title>Document</title>
</head>

<body>
  <div class='body'>
    <div class='main'>
      <div id='mail'>
      <a href='https://motorbiketourexpert.com/' class='header-mail'>
        <img src='https://drive.google.com/thumbnail?id=1Yt_KFPveqMU658WpPvhfePB8nglSmqNI' alt=''>
        <h1>MOTORBIKE TOUR EXPERT</h1>
      </a>
      <div class='table-content'>
        <p>Reservation summary:</p>
        <table>
          <tr>
            <th>Tour Name</th>
            <td>$nameTour</td>
          </tr>
          <tr>
            <th>Participants</th>
            <td>
              <span>$rider</span> Riders, <span>$pilion</span> Pillion Riders
            </td>
          </tr>
          <tr>
            <th>Contact Info</th>
            <td><span>$phone</span> - <span>$email</span></td>
          </tr>
          <tr>
            <th>Start City - Finish City</th>
            <td><span>$start</span> - <span>$finish</span></td>
          </tr>
          <tr>
            <th>Departure Date</th>
            <td>$startDate</td>
          </tr>
          <tr>
            <th>End Date</th>
            <td>$endDate</td>
          </tr>
          <tr>
            <th>Tour Duration</th>
            <td>$duration</td>
          </tr>
          <tr>
            <th>Tour Level</th>
            <td>$tourLevel</td>
          </tr>
          <tr>
            <th>Kind of Bikes</th>
            <td>
              ($CRF300L) Honda CRF300L - ($CRF250L) Honda CRF250L - ($XR150L) Honda XR150L
            </td>
          </tr>
          <tr>
            <th>Support Vehicle</th>
            <td>$supportVehicle</td>
          </tr>
          <tr>
            <th>Message</th>
            <td>
              <div>$bookMessage</div>
            </td>
          </tr>
          <tr>
            <th>Payment Option</th>
            <td>
              <div>$paymetOption</div>
            </td>
          </tr>
        </table>
        <div class='total-amount'>
          <div class='total-amount-result'>
            <div class='total-amount-result-left'>Total amount:</div>
            <div class='total-amount-result-right'>
              <span class='vietnamese-price'>$formatted_number</span> VND
              <span class='dollar-price'> ~ $usd_amount</span> USD
            </div>
          </div>
        </div>
      </div>
      <div class='footer-mail'>
		<p>Dear $customerName,</p>
		<p>$text</p>
		<p>Thank you very much. We look forward to the tour with you!</p>
		<p>Best regards,</p>
		<p>Vietnam Motorbike Tour Expert Team</p>
        <div class='social-mail'>
          <a href='https://www.facebook.com/Motorbiketourexpert'>
        <img src='https://drive.google.com/thumbnail?id=1iI69QJOnGDSh-uDjOsDZPHBcWJmstrdb' alt='fb' />
      </a>
          
          <a href='https://www.instagram.com/motorbike_tour_expert/'>
        <img src='https://drive.google.com/thumbnail?id=1XmLwrSLsQw40L8JrP8SdwtGExrEq5eCf' alt='inst' />
      </a>
          
      <a href='https://www.youtube.com/channel/UCxGrzn9AyddodBeHfHDFuWw/videos'>
        <img src='https://drive.google.com/thumbnail?id=1MgCBxyRS3wMfIBkxbcHFqUdq9isx618X' alt='youtube' />
      </a>
          
      <a href='https://x.com/VietnamBikers'>
        <img src='https://drive.google.com/thumbnail?id=1gjz1tz619pt9LDVsojSra862imYAHRoe' alt='twitter' />
      </a>
          
        </div>
  
        <div class='link-internal'>
        <a href='https://motorbiketourexpert.com/'>Homepage</a>
           <img src='https://motorbiketourexpert.com/wp-content/uploads/2024/05/line.svg' alt='line' />
       
          <a href='https://motorbiketourexpert.com/our-motorbikes-to-tour-in-vietnam/'>Blog</a>
           <img src='https://motorbiketourexpert.com/wp-content/uploads/2024/05/line.svg' alt='line' />
  
          <a href='https://motorbiketourexpert.com/contact-us/'>Contact Us</a>
           <img src='https://motorbiketourexpert.com/wp-content/uploads/2024/05/line.svg' alt='line' />
  
          <a href='https://motorbiketourexpert.com/vietnam-motorbike-tour-expert'>About Us</a>
           <img src='https://motorbiketourexpert.com/wp-content/uploads/2024/05/line.svg' alt='line' />
  
          <a href='https://motorbiketourexpert.com/our-motorcycles-in-vietnam/'>Our Bikes</a>
           <img src='https://motorbiketourexpert.com/wp-content/uploads/2024/05/line.svg' alt='line' />
  
          <a href='https://motorbiketourexpert.com/motorbike-accessories/'>Souvenir Shop</a>
        </div>
  
        <p class='copyright'>
          © 2024 Motorbike Tour Expert  All Rights Reserved
        </p>
      </div>
    </div>
    </div>
  </div>
</body>

</html>";
$headers = array('Content-Type: text/html; charset=UTF-8');
$admin_email = 'contact@motorbiketourexpert.com';
if ($vpc_TxnResponseCode === "0") {
	// new
    checkTour($tourId, $quantity, $startDate, $endDate);
	wp_mail($admin_email , $subject, $mess, $headers);
    send_email_and_redirect_to_homepage($email, $subject, $mess, $headers, $vpc_TxnResponseCode);
}else {
  $redirect_url = home_url();
  wp_redirect($redirect_url);
}
