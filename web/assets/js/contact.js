$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        const statusDiv = $('#contactStatus');
        const submitBtn = $('#contactBtn');
        const btnText = $('#btnText');
        const btnSpinner = $('#btnSpinner');
        
        // UI Feedback: Show Spinner, Disable Button
        submitBtn.prop('disabled', true);
        btnText.text('Sending...');
        btnSpinner.removeClass('d-none'); // Show the spinning circle
        statusDiv.hide();

        $.ajax({
            url: 'api/contact_handler.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                statusDiv.html(response).fadeIn();
                
                // Reset UI
                submitBtn.prop('disabled', false);
                btnText.text('Send Message');
                btnSpinner.addClass('d-none'); // Hide the spinner
                
                if (response.toLowerCase().includes('success')) {
                    statusDiv.css('color', 'green');
                    $('#contactForm')[0].reset(); 
                } else {
                    statusDiv.css('color', 'red');
                }
            },
            error: function() {
                statusDiv.html('Something went wrong.').css('color', 'red').fadeIn();
                submitBtn.prop('disabled', false);
                btnText.text('Send Message');
                btnSpinner.addClass('d-none');
            }
        });
    });
});