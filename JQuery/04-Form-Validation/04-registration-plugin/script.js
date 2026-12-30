// Registration Form with the jQuery Validate Plugin
// The rules use the name of the field, not the id.

// Searchable country list
$('.chosen').chosen();

// Check the country again after the user selects one
$('#select_id').change(function(){
    $(this).valid();
});

jQuery('#form').validate({
    // The plugin skips hidden fields. Chosen hides the real select,
    // so check hidden fields too when they have the class chosen.
    ignore: ':hidden:not(.chosen)',
    rules:{
        name:"required",
        email:{
            required:true,
            email:true,
        },
        phone:{
            required:true,
            digits:true,
            minlength:10,
            maxlength:10,
        },
        user:"required",
        country:{
            required:true,
        },
        // pass:"required",        // for multiple validation of password field
        pass:{
            required:true,
            minlength:6,
        },
        cpass:{
            required:true,
            minlength:6,
            equalTo:'#t5',        // must be the same as the password
        }
    },
    messages:{
        name:"Please enter your name",
        email:{
            required:"Please enter your email",
            email:"Please enter valid email"
        },
        phone:{
            required:"Please enter your number",
            digits:"Enter valid phone number",
            minlength:"Enter valid phone number",
            maxlength:"Enter valid phone number"
        },
        user:"Please enter username",
        country:{
            required:"Please select your Country",
        },
        pass:{
            required:"Please enter your password",
            minlength:"Please enter minimum 6 letters",
        },
        cpass:{
            required:"Please enter your password again",
            minlength:"Please enter minimum 6 letters",
            equalTo:"Password Not Matched",
        },
    },

    submitHandler:function(form){
        form.submit();
    }
});