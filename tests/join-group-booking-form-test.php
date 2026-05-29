<?php
$header = file_get_contents(__DIR__ . '/../header.php');
$single = file_get_contents(__DIR__ . '/../single-tour-guide.php');
$booktour = file_get_contents(__DIR__ . '/../booktour.php');
$thankyou = file_get_contents(__DIR__ . '/../thankyou.php');
$join_form_path = __DIR__ . '/../template-parts/join-group-booking-form.php';
$join_form = file_exists($join_form_path) ? file_get_contents($join_form_path) : '';

function assert_contains($haystack, $needle, $message)
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, "FAIL: {$message}\nMissing: {$needle}\n");
        exit(1);
    }
}

function assert_not_contains($haystack, $needle, $message)
{
    if (strpos($haystack, $needle) !== false) {
        fwrite(STDERR, "FAIL: {$message}\nUnexpected: {$needle}\n");
        exit(1);
    }
}

function assert_true($condition, $message)
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

assert_contains($header, '$is_join_group_booking_popup', 'header detects join group popup mode independently from single tour template variables');
assert_contains($header, "get_template_part('template-parts/join-group-booking-form')", 'join group mode renders the dedicated booking form partial');
assert_contains($header, '[contact-form-7 id="1cf31be" title="Form Ready To Book Tour"]', 'standard booking form remains available for non-join bookings');

assert_true(file_exists($join_form_path), 'dedicated join group booking form partial exists');
assert_contains($join_form, 'join-group-booking-form', 'join group form has a stable scoped class');
assert_contains($join_form, 'name="booking_type" value="join_group"', 'join group form submits booking_type');
assert_contains($join_form, 'name="room_type"', 'join group form submits room type');
assert_contains($join_form, 'Twin Room', 'join group form offers Twin Room');
assert_contains($join_form, 'Single Room', 'join group form offers Single Room');
assert_contains($join_form, 'name="CRF250L"', 'join group form offers CRF250L');
assert_contains($join_form, 'name="CRF300L"', 'join group form offers CRF300L');
assert_not_contains($join_form, 'name="XR150L"', 'join group form does not submit XR150L');
assert_contains($join_form, 'name="supportVehicle"', 'join group form still submits support vehicle preference');

assert_contains($single, 'const joinGroupPriceMatrix', 'tour detail defines fixed join group pricing matrix');
assert_contains($single, 'crf250l: { twin: 160, single: 185 }', 'join group CRF250L pricing is fixed by room type');
assert_contains($single, 'crf300l: { twin: 180, single: 205 }', 'join group CRF300L pricing is fixed by room type');
assert_contains($single, 'setupJoinGroupBookingForm', 'tour detail has a separate join group booking setup function');
assert_contains($single, 'support vehicle does not change join group pricing', 'join group support vehicle branch is intentionally non-pricing');
assert_not_contains($single, 'document.querySelector("input[name=\'XR150L\']").value = inputRider3.value', 'join group pricing branch does not write XR150L hidden values');

assert_contains($booktour, "\$bookingType = \$_POST['booking_type'] ?? 'standard';", 'payment handler reads booking type');
assert_contains($booktour, "\$roomType = \$_POST['room_type'] ?? '';", 'payment handler reads room type');
assert_contains($booktour, "'user_booking_type' => \$bookingType", 'payment handler forwards booking type to thank-you page');
assert_contains($booktour, "'user_room_type' => \$roomType", 'payment handler forwards room type to thank-you page');
assert_contains($booktour, "\$isJoinGroupBooking = \$bookingType === 'join_group';", 'payment handler branches join group bookings');

assert_contains($thankyou, '$bookingType = isset($_GET["user_booking_type"])', 'thank-you page reads booking type');
assert_contains($thankyou, '$roomType = isset($_GET["user_room_type"])', 'thank-you page reads room type');
assert_contains($thankyou, "\$isJoinGroupBooking = \$bookingType === 'join_group';", 'thank-you page branches join group bookings');
assert_contains($thankyou, 'Room Type', 'thank-you email includes room type');
assert_contains($thankyou, 'Honda CRF300L - ($CRF250L) Honda CRF250L', 'join group bike summary excludes XR150L');

echo "join group booking form tests passed\n";
