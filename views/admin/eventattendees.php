<h1>Events Attendees [<?php echo $event->event_name; ?>]</h1>
<a href="admin.php?page=etla-members-events" class="addbtn"><- Back to Event Listing</a>

<table id="echolisting" class="display">
    <thead>
        <tr>
            <th>#</th>
            <th>Attendee</th>
            <th>Is Email Fired?</th>
            <th>Response</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($eventattendees as $key=>$eachattendee){ ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $eachattendee->user_email; ?></td>
            <td><?php echo ($eachattendee->email_fired == 1) ? 'Yes' : 'No'; ?></td>
            <td><?php echo ($eachattendee->email_response == 1) ? 'Attend' : 'Waiting for Response'; ?></td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr>
            <th>#</th>
            <th>Attendee</th>
            <th>Is Email Fired?</th>
            <th>Response</th>
        </tr>
    </tfoot>
</table>