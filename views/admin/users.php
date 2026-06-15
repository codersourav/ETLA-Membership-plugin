<?php
global $wpdb;
$args = array(
    'role__in'    => array('etla_member'), 
    'orderby' => 'display_name',
    'order'   => 'ASC',
);

$storeusers = get_users( $args );
?>
<h1>Members</h1>
<table id="usersTable" class="display">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
			<th>Registered On</th>
            <th>Email Verified</th>
            <th>Active</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($storeusers as $key=>$eachuser): 
            $user_meta = get_user_meta($eachuser->ID);
        ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $eachuser->data->display_name; ?></td>
			<td><?php echo date('d M Y, h:i A', strtotime($eachuser->user_registered)); ?></td>
            <td><?php echo ($user_meta['email_verified'][0] == 1) ? 'Yes' : 'No'; ?></td>
            <td><a href="admin.php?page=etla-members-users&statusupdate=1&user_id=<?php echo $eachuser->ID; ?>"><?php echo ($user_meta['active'][0] == 1) ? 'Yes' : 'No'; ?></a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th>#</th>
            <th>Name</th>
			<th>Registered On</th>
            <th>Email Verified</th>
            <th>Active</th>
        </tr>
    </tfoot>
</table>