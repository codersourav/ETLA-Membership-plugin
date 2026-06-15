<section class="member_container">
        <h2>Add Event</h2>
        <?php
            // Retrieve any stored error message
            $error_message = get_transient('content_notification');

            // Delete it after showing, so it doesn’t persist
            if ($error_message) {
                delete_transient('content_notification');
            }
            ?>
            <?php if (!empty($error_message)) : ?>
                <div class="notification_massage">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
        <form name="etla_member_add_event" class="etla_form" id="etla_event_form" enctype="multipart/form-data" method="post">
            <input type="hidden" name="member_add_event_nonce" value="<?php echo wp_create_nonce('member_add_event_submit'); ?>">
                <div class="row">
                    <label>Title</label>
                    <input type="text" name="event_title" value="" class="form-control" />
                </div>
                <div class="row">
                    <label>Description</label>
                    <textarea name="event_desc" class="form-control"></textarea>
                </div>
                <div class="row">
                    <label>Featured Image</label>
                    <input type="file" name="featuredimage" class="form-control" />
                </div>
                <div class="row">
                    <label>Event Date and Time</label>
                    <input type="datetime-local" name="eventdatetime" class="form-control" />
                </div>
                <div class="row">
                    <label>Is virtual Event</label><br>
                    <input type="radio" name="eventtype" value="virtual" class="form-control-radio" id="virtual" checked><label for="virtual">Virtual</label><br>
                    <input type="radio" name="eventtype" value="physical" class="form-control-radio"id="physical"><label for="physical">Physical</label>
                </div>
                <div class="row virtual">
                    <label>Event URL</label>
                    <input type="text" name="eventurl" class="form-control" />
                </div>
                <div class="row physical">
                    <label>Event Address</label><br/>
                    <span>Street Address</span><input type="text" name="streetaddress" class="form-control" />
                    <span>Street Address 2</span><input type="text" name="streetaddresstwo" class="form-control" />
                    <span>City</span><input type="text" name="city" class="form-control" />
                    <span>State</span><input type="text" name="state" class="form-control" />
                    <span>Zip</span><input type="text" name="zip" class="form-control" />

                    <label>Contact Person</label>
                    <input type="text" name="contactperson" class="form-control" />

                    <label>Contact Person Contact Number</label>
                    <input type="text" name="contactpersoncontact" class="form-control" />

                    <label>Location Map</label>
                    <input type="text" name="locationmap" class="form-control" />
                </div>

                <div class="row">
                    <label>Attendees</label>
                    <input type="radio" name="attendees" checked>All Members
                    <button type="button" class="add_more_attendee">Add More Attendees</button>
                    <div class="moreattendeesec"></div>
                </div>
                <div class="row">
                    <input type="submit" name="submit" value="submit" class="form-btn" />
                </div>
        </form>
</section>