// Form Validation without a Plugin
// Every validate function shows or hides its message
// and returns true (valid) or false (not valid).

// Document is ready
$(document).ready(function(){

    // Hide all messages at the start
    $('#usercheck').hide();
    $('#passcheck').hide();
    $('#conpasscheck').hide();

    // Validate Username
    $('#usernames').keyup(function(){
        validateUsername();
    });

    function validateUsername(){
        let usernameValue = $('#usernames').val();
        if(usernameValue.length == 0){
            $('#usercheck').show();
            $('#usercheck').html('**Username is missing');
            return false;
        }
        else if((usernameValue.length < 3) || (usernameValue.length > 10)){
            $('#usercheck').show();
            $('#usercheck').html('**length of username must be between 3 and 10');
            return false;
        } else {
            $('#usercheck').hide();
            return true;
        }
    }

    // Validate Email
    // blur runs when the user leaves the field
    $('#email').blur(function(){
        validateEmail();
    });

    function validateEmail(){
        let regEx = /^([_\-\.0-9a-zA-Z]+)@([_\-\.0-9a-zA-Z]+)\.([a-zA-Z]){2,7}$/;
        let emailValue = $('#email').val();
        if(regEx.test(emailValue)){
            // Bootstrap shows the message below the field only with the class is-invalid
            $('#email').removeClass('is-invalid');
            return true;
        } else {
            $('#email').addClass('is-invalid');
            return false;
        }
    }

    // Validate Password
    $('#password').keyup(function(){
        validatePassword();
    });

    function validatePassword(){
        let passwordValue = $('#password').val();
        if(passwordValue.length == 0){
            $('#passcheck').show();
            $('#passcheck').html('**Please Fill the password');
            return false;
        }
        else if((passwordValue.length < 3) || (passwordValue.length > 10)){
            $('#passcheck').show();
            $('#passcheck').html('**length of your password must be between 3 and 10');
            return false;
        } else {
            $('#passcheck').hide();
            return true;
        }
    }

    // Validate Confirm Password
    $('#conpassword').keyup(function(){
        validateConfirmPassword();
    });

    function validateConfirmPassword(){
        let confirmPasswordValue = $('#conpassword').val();
        let passwordValue = $('#password').val();
        if(passwordValue != confirmPasswordValue){
            $('#conpasscheck').show();
            $('#conpasscheck').html("**Password didn't Match");
            return false;
        } else {
            $('#conpasscheck').hide();
            return true;
        }
    }

    // Submit button
    $('#submitbtn').click(function(){
        // Run all functions first, so all messages are shown together
        let usernameOk = validateUsername();
        let emailOk = validateEmail();
        let passwordOk = validatePassword();
        let confirmPasswordOk = validateConfirmPassword();

        // true submits the form, false stops it
        return usernameOk && emailOk && passwordOk && confirmPasswordOk;
    });
});
