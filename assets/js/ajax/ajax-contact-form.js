jQuery(document).ready(function($) {
    $('#load-contact-form').click(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: ajaxurl, // `ajaxurl` là biến toàn cục WordPress
            type: 'post',
            data: {
                action: 'load_contact_form',
            },
            success: function(response) {
                $('#contact-form-container').html(response);
            }
        });
    });
});