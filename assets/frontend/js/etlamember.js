jQuery(document).ready(function($) { 

    $('.agree-btn').click(function(){
        var post_id = $(this).data('post');

        $.post(etlaMemberAjax.ajax_url, {
            action: 'vote_action',
            post_id: post_id,
            type: 'agree'
        }, function(){
            location.reload();
        });
    });

    $('.disagree-btn').click(function(){
        var post_id = $(this).data('post');

        $.post(etlaMemberAjax.ajax_url, {
            action: 'vote_action',
            post_id: post_id,
            type: 'disagree'
        }, function(){
            location.reload();
        });
    });


    // validate Add Comment form on keyup and submit
		$("#etla_member_add_content").validate({
            ignore: [], 
			rules: {
				post_title: "required",
				content: "required",
			},
			messages: {
				post_title: "Please enter post title",
				content: "Please enter post content",
			},
            submitHandler: function(form) {

                tinymce.triggerSave(); // sync content
        
                if (tinymce.get("content").getContent({ format: "text" }).trim() === "") {
                    alert("Description cannot be empty");
                    return false;
                }
        
                form.submit();
            }
        
		});

    //Edit user validate
    $("#edituser").validate({
        rules: {
            firstname: "required",
            lastname: "required",
            password: {
                minlength: 8,
                strongPassword: true    
            }
        },
        messages: {
            firstname: "First name could not be empty",
            lastname: "Last name could not be empty",
            password: {
                minlength: "Password must be at least 8 characters",
                strongPassword: "Must include 1 lowercase letter, 1 number, and valid symbols (@*_-.!)"
            },
        },
    });

    //Edit user validate
    $("#contact").validate({
        rules: {
            subject: "required",
            message: "required"
        },
        messages: {
            subject: "Subject could not be empty",
            message: "Message could not be empty",
        },
    });

    //Forgot Password validate
    $("#userforgotpsw").validate({
        rules: {
            username: "required",
        },
        messages: {
            username: "User Name / Email could not be empty",
        },
    });

    //Reset Password validate
    $("#userresetpsw").validate({
        rules: {
            password: {
                minlength: 8,
                strongPassword: true    
            },
            cfmpassword: {
                minlength: 8,
                strongPassword: true,
                equalTo: "#password"    
            },
        },
        messages: {
            password: {
                minlength: "Password must be at least 8 characters",
                strongPassword: "Must include 1 lowercase letter, 1 number, and valid symbols (@*_-.!)"
            },
            cfmpassword: {
                minlength: "Password must be at least 8 characters",
                strongPassword: "Must include 1 lowercase letter, 1 number, and valid symbols (@*_-.!)",
                equalTo: "Password should match with confirm password"
            },
        },
    });

    //Add user validation
    $("#adduser").validate({
        rules: {
            firstname: "required",
            lastname: "required",
            email: {
                required: true,
                email: true
            },
            password: {
                minlength: 8,
                strongPassword: true    
            }
        },
        messages: {
            firstname: "First name could not be empty",
            lastname: "Last name could not be empty",
            email: {
                required: "Email could not be empty",
                email: "Please enter a valid email"
            },
            password: {
                minlength: "Password must be at least 8 characters",
                strongPassword: "Must include 1 lowercase letter, 1 number, and valid symbols (@*_-.!)"
            },
        },
    });

    $.validator.addMethod("strongPassword", function(value, element) {

        return this.optional(element) || 
        /^(?=.*[a-z])(?=.*\d)[A-Za-z\d@*_!.\-]{8,}$/.test(value);
    
    }, "Password must be at least 8 characters, contain one lowercase letter and one digit, and use only allowed characters.");
})

function deletecontent(postId){
    if (confirm("Are you sure you want to delete this?")) {
        // If the user clicks "OK", allow the default action (following the link) to proceed

        jQuery.ajax({
            type: "post",
            dataType: "json",
            url: etlaMemberAjax.ajax_url,
            data: {
                action:'delete_content',
                nonce: etlaMemberAjax.nonce,
                contentId: postId,
                processData: false,
                contentType: false
            },
            beforeSend: function() {

            },            
            success: function(response) {
                location.reload();
            },
            error: function(xhr, status, error) {
                // Handle error (e.g., display error message)
                location.reload();
            }

        });  
        return true;
    }

}