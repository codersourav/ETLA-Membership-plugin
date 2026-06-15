jQuery(document).ready(function($) { 
    $('input[name="eventtype"]').on('change', function() {
        var selectedValue = $(this).val(); // Get the value of the newly checked radio button
        
        // Check if the selected value matches a specific value
        if (selectedValue === 'virtual') {
            $('div.virtual').show();
            $('div.physical').hide();
        } else if (selectedValue === 'physical') {
            $('div.physical').show();
            $('div.virtual').hide();
        }
    });

    $('.add_more_attendee').on('click', function(){
        $('.moreattendeesec').append('<input type="text" name="moreattendee[]" class="form-control" />');
    });

    $('#postcat').select2({
        placeholder: "Select Category",
        width: '100%'
    });

    new DataTable('#echolisting');
	$('#usersTable').DataTable({
        "order": [[2, "desc"]] // 2 = column index (Registered On)
    });


    // validate Add Comment form on keyup and submit
    $("#etla_event_form").validate({
        rules: {
            event_title: "required",
            event_desc: "required",
            eventdatetime: "required",
            eventurl: "required",
            streetaddress: "required",
            city: "required",
            state: "required",
            zip: "required",
            featuredimage: {
                required: true,
                accept: "image/*"
            },
        },
        messages: {
            event_title: "Please enter event name",
            event_desc: "Please enter event description",
            eventdatetime: "Please select event Date Time",
            eventurl: "Please add event url",
            streetaddress: "Please add street address",
            city: "Please add city",
            state: "Please add state",
            zip: "Please add zip",
            featuredimage: {
                required: "Please upload featured image for the post",
                accept: "Only image accepted"
            },
        },
    
    });
})