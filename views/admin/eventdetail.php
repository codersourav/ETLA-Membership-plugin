<h1>Events Details [<?php echo $event->event_name; ?>]</h1>
<a href="admin.php?page=etla-members-events" class="addbtn"><- Back to Event Listing</a>

<table id="eventListing" class="display">
    <tr>
        <th>Event Name</th>
        <td><?php echo $event->event_name; ?></td>
    </tr>
    <tr>
        <th>Event Description</th>
        <td><?php echo $event->event_description; ?></td>
    </tr>
    <tr>
        <th>Event Date Time</th>
        <td><?php echo $event->event_date; ?></td>
    </tr>
    <?php
    $metastr = ['joining_link'=>'Joining Link','location'=>'Location','locationmap'=>'Location Map','contactperson'=>'Contact Person','contactpersoncontact'=>'Contact Number']
    ?>
    <?php foreach($eventmeta as $eachmeta){ ?>
        <tr>
            <th><?php echo $metastr[$eachmeta->event_option]; ?></th>
            <td><?php echo $eachmeta->event_value; ?></td>
        </tr>
    <?php } ?>
</table