<?php
/**
 * Template Name: booktour 
 * Template Post Type: page
 * 
 * Displays the Home Template of the tourList-category-title section-title.
 */

if ($_POST['payment-option'] === "Pay deposit") {
    $vpc_Amount = $_POST['vnd-deposit-hidden'] * 100;
} else {
    $vpc_Amount = $_POST['vnd-hidden'] * 100;
}
/* -----------------------------------------------------------------------------

 Version 2.0

 @author OnePAY

------------------------------------------------------------------------------*/

// *********************
// START OF MAIN PROGRAM
// *********************

// Define Constants
// ----------------
// This is secret for encoding the MD5 hash
// This secret will vary from merchant to merchant
// To not create a secure hash, let SECURE_SECRET be an empty string - ""
// $SECURE_SECRET = "secure-hash-secret";
// Khóa bí mật - được cấp bởi OnePAY

$SECURE_SECRET = "E3E55835B92F99A6759702F589D15030";

// add the start of the vpcURL querystring parameters
// *****************************Lấy giá trị url cổng thanh toán*****************************
$vpcURL = 'https://onepay.vn/paygate/vpcpay.op' . "?";

// Remove the Virtual Payment Client URL from the parameter hash as we 
// do not want to send these fields to the Virtual Payment Client.
// bỏ giá trị url và nút submit ra khỏi mảng dữ liệu
// unset($_POST["virtualPaymentClientURL"]);
// unset($_POST["SubButL"]);

//$stringHashData = $SECURE_SECRET; *****************************Khởi tạo chuỗi dữ liệu mã hóa trống*****************************


$stringHashData = "";
$vpc_Merchant = "OP_MOTOREP";
$vpc_AccessCode = "A1403B02";
$vpc_MerchTxnRef = mt_rand(1, 10000);
$vpc_OrderInfo = time();
$vpc_ReturnURL = "https://motorbiketourexpert.com/thankyou";
$vpc_Version = 2;
$vpc_Command = 'pay';
$vpc_Locale = 'vn';
$vpc_CurrencyCode = 'VND';
$vpc_DRExists = 'Y';
$vpc_AdditionData = 999999;
$vpc_TransactionNo = 0;
if(isset($_SERVER['REMOTE_ADDR'])) {
    $vpc_TicketNo = $_SERVER['REMOTE_ADDR'];
}
$Title = 'PAY TOUR';
$AgainLink = 'onepay.vn';
if(isset($_POST['book-email'])) {
    $vpc_Customer_Email = $_POST['book-email'];
}
$name = $_POST['fullname'];
$phone = $_POST['book-tel'];
$nameTour = $_POST['nameTour'];
$fullNameHidden = $_POST['fullNameHidden'];
$duration = $_POST['duration'];
$startDate = $_POST['departure-date'];
$endDate = $_POST['end-date'];

$idTour = $_POST['idTour'];
$quantity = $_POST['quantity'] ?? 1;

$rider = $_POST['rider'];
$pilion = $_POST['pilion'];
$CRF300L = $_POST['CRF300L'];
$CRF250L = $_POST['CRF250L'];
$XR150L = $_POST['XR150L'];
$start = $_POST['startCity'];
$finish = $_POST['finishCity'];
$tourLevel = $_POST['tourLevel'];
$bookMessage = $_POST['book-message'];
$supportVehicle = $_POST['supportVehicle'];
$paymentOption = $_POST['payment-option'];
$usdAll = $_POST['usd-hidden'];
$usdDeposit = $_POST['usd-deposit-hidden'];
$data = [
    'vpc_Merchant'      => $vpc_Merchant,
    'vpc_AccessCode'    => $vpc_AccessCode,
    'vpc_MerchTxnRef'   => $vpc_MerchTxnRef,
    'vpc_OrderInfo'     => $vpc_OrderInfo,
    'vpc_Amount'        => $vpc_Amount,
    'vpc_ReturnURL'     => $vpc_ReturnURL,
    'vpc_Locale'        => $vpc_Locale,
    'vpc_TicketNo'      => $vpc_TicketNo ?? '',
    'vpc_Currency'      => $vpc_CurrencyCode,
    'vpc_Version'       => $vpc_Version,
    'vpc_Command'       => $vpc_Command,
    'Title'             => $Title,
    'AgainLink'         => $AgainLink,
    'user_email'        => $vpc_Customer_Email,
    'user_name'         => $name,
	'user_full_name'    => $fullNameHidden,
    'user_phone'        => $phone,
    'user_nameTour'     => $nameTour,
    'user_duration'     => $duration,
    'user_startDate'    => $startDate,
    'user_endDate'      => $endDate,
    'user_idTour'       => $idTour,
    'user_quantity'     => $quantity,
    'user_rider'        => $rider,
    'user_pilion'       => $pilion,
    'user_CRF300L'      => $CRF300L,
    'user_CRF250L'      => $CRF250L,
    'user_XR150L'       => $XR150L,
    'user_start'       => $start,
    'user_finish'       => $finish,
	'user_tourLevel'    => $tourLevel,
	'user_book_message'    => $bookMessage,
	'user_support_vehicle'    => $supportVehicle,
	'user_payOption'    => $paymentOption,
	'user_usd_all'      => $usdAll,
	'user_usd_deposit'  => $usdDeposit
];

// sắp xếp dữ liệu theo thứ tự a-z trước khi nối lại
// arrange array data a-z before make a hash
ksort($data);
// set a parameter to show the first pair in the URL
// đặt tham số đếm = 0
$appendAmp = 0;

foreach ($data as $key => $value) {

    // create the md5 input and URL leaving out any fields that have no value
    // tạo chuỗi đầu dữ liệu những tham số có dữ liệu
    if (strlen($value) > 0) {
        // this ensures the first paramter of the URL is preceded by the '?' char
        if ($appendAmp == 0) {
            $vpcURL .= urlencode($key) . '=' . urlencode($value);
            $appendAmp = 1;
        } else {
            $vpcURL .= '&' . urlencode($key) . "=" . urlencode($value);
        }
        //$stringHashData .= $value; *****************************sử dụng cả tên và giá trị tham số để mã hóa*****************************
        if ((strlen($value) > 0) && ((substr($key, 0, 4) == "vpc_") || (substr($key, 0, 5) == "user_"))) {
            $stringHashData .= $key . "=" . $value . "&";
        }
    }
}

//*****************************xóa ký tự & ở thừa ở cuối chuỗi dữ liệu mã hóa*****************************
$stringHashData = rtrim($stringHashData, "&");
// Create the secure hash and append it to the Virtual Payment Client Data if
// the merchant secret has been provided.
// thêm giá trị chuỗi mã hóa dữ liệu được tạo ra ở trên vào cuối url
if (strlen($SECURE_SECRET) > 0) {
    //$vpcURL .= "&vpc_SecureHash=" . strtoupper(md5($stringHashData));
    // *****************************Thay hàm mã hóa dữ liệu*****************************
    $vpcURL .= "&vpc_SecureHash=" . strtoupper(hash_hmac('SHA256', $stringHashData, pack('H*', $SECURE_SECRET)));
}

// FINISH TRANSACTION - Redirect the customers using the Digital Order
// ===================================================================
// chuyển trình duyệt sang cổng thanh toán theo URL được tạo ra
// 
// var_dump($vpcURL);
// die();

header("Location: " . $vpcURL);

// *******************
// END OF MAIN PROGRAM
// *******************
