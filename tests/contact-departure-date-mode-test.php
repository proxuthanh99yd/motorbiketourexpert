<?php
$single = file_get_contents(__DIR__ . '/../single-tour-guide.php');
$home = file_get_contents(__DIR__ . '/../assets/js/home.js');
$contact_styles = file_get_contents(__DIR__ . '/../assets/css/contact.css');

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

foreach ([$single, $home] as $script) {
    assert_contains($script, 'ensureDepartureDateModeControls', 'contact date mode controls are injected near the CF7 departure select');
    assert_contains($script, 'departureDateModeUi', 'contact date mode radios are named consistently');
    assert_contains($script, 'departureDateCustomUi', 'custom departure date input exists');
    assert_contains($script, 'data-departure-date-mode', 'date mode wrapper has a stable data hook');
    assert_contains($script, 'data-departure-date-custom-ui', 'custom date wrapper has a stable data hook');
    assert_contains($script, 'syncDepartureDateModeValue', 'radio/select/date changes sync the submitted hidden value');
    assert_contains($script, 'contact_departure_mode_wrap.style.setProperty("display", "none", "important")', 'no-calendar tours hide the radio mode controls');
    assert_contains($script, 'contact_departure_custom_wrap.style.setProperty("display", "none", "important")', 'no-calendar tours hide the custom date input');
    assert_contains($script, 'contact_departure_hidden.value = "";', 'no-calendar tours clear submitted departure date');
    assert_contains($script, 'contact_departure_select.required = false;', 'no-calendar tours do not require the scheduled select');
}

assert_contains($contact_styles, '.departure-date-mode', 'global contact styles include date mode radio wrapper');
assert_contains($contact_styles, '.departure-date-custom-ui', 'global contact styles include custom date wrapper');
assert_contains($contact_styles, '@media screen and (max-width: 639.98px)', 'new contact date controls use the theme mobile breakpoint');
assert_not_contains($contact_styles, '.departure-date-mode { display: flex; gap:', 'date mode styles do not use gap');

echo "contact departure date mode tests passed\n";
