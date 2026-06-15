<div class="content_container">
    <h1>Contents Settings</h1>
    <?php 
    $member_category = get_option( 'etla_member_categories' );
    $etla_publicaccess = get_option( 'etla_publicaccess' );

    $selectedCat = array();
    $canAccess = 0;
    if(isset($member_category)){
        $selectedCat = json_decode($member_category);
    }
    if(isset($etla_publicaccess)){
        $canAccess = $etla_publicaccess;
    }
    ?>
    <form name="etla_member_settings" class="etla_form" method="post">
    <input type="hidden" name="member_content_settings_nonce" value="<?php echo wp_create_nonce('member_content_settings_submit'); ?>">
        <div class="row">
            <label>Member Category</label>
            <?php 
            $args = array(
                'hide_empty'      => false,
            );
            $categories = get_categories($args); 
            ?>
            <select name="member_categories[]" class="form-control" id="postcat" multiple>
                <?php foreach($categories as $eachcat){ ?>
                    <option <?php if(!empty($selectedCat) && in_array($eachcat->slug, $selectedCat)){ ?>selected<?php } ?> value="<?php echo $eachcat->slug; ?>"><?php echo $eachcat->name; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="row">
            <label>Publicly Accessible</label>
            <input type="checkbox" name="publicaccess" value="1" class="checkbox-form-control" <?php if($canAccess == 1){ ?>checked<?php } ?> />No
        </div>
        <div class="row">
            <input type="submit" name="submit" value="submit" class="form-btn" />
        </div>
    </form>
</div>