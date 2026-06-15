<section class="directory_container">
    <div class="sidebar">
        <?php require_once MEMBERSHIP_PATH . 'views/frontend/sidebar/menu.php'; ?>
    </div>
    <div class="rightarea">
        <h2>My Upcoming Events</h2>
        <?php

        if(!empty($memberEvents)){ ?>
        <div class="eventwrapper">
        <?php foreach( $memberEvents as $eachevent){ ?>
        <div class="col-md-6 eachevent">
            <div class="eventdate">
                <span class="date">Date: <?php echo $eachevent->event_date; ?></span>
            </div>
            <div class="eventnamewrapper">
                <h3><?php echo $eachevent->event_name; ?></h3>
                <p><?php echo $eachevent->event_description; ?></p>
            </div>
            <div class="eventmetawrapper">
            <?php if($eachevent->event_type == 'virtual'){ ?>
                <span class="joining">Joining Link : <a href="<?php echo Membership_Users::event_meta('joining_link',$eachevent->id); ?>"><?php echo Membership_Users::event_meta('joining_link',$eachevent->id); ?></a>
            <?php }else{ ?>
                <span class="location">Location : <?php echo Membership_Users::event_meta('location',$eachevent->id); ?>
                <span class="contactperson">Contact Person : <?php echo Membership_Users::event_meta('contactperson',$eachevent->id); ?>
                <span class="contactnumber">Contact Number : <?php echo Membership_Users::event_meta('contactpersoncontact',$eachevent->id); ?>
           <?php } ?>
            </div>
        </div>
        <?php } ?>
        </div>
        <?php }else{ ?>
            No upcoming events or you do not accept any events
        <?php } ?>
    </div>
</div>