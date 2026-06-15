<h1>Events</h1>
<a href="admin.php?page=etla-add-event" class="addbtn">Add Event</a>

<table id="echolisting" class="display">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Event Date Time</th>
            <th>View Detail</th>
            <th>Attendees</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($event as $key=>$eachevent){ ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $eachevent->event_name; ?></td>
            <td><?php echo $eachevent->event_date; ?></td>
            <td><a href="admin.php?page=etla-members-events&eventdetail=<?php echo $eachevent->id ?>">View Detail</a></td>
            <td><a href="admin.php?page=etla-members-events&eventattaendees=<?php echo $eachevent->id ?>">Attendees</a></td>
            <td><a href="admin.php?page=etla-members-events&eventatdelete=<?php echo $eachevent->id ?>">Delete</a></td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Event Date Time</th>
            <th>Published On</th>
            <th>Attendees</th>
        </tr>
    </tfoot>
</table>