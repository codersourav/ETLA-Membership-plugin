<section class="directory_container">
    <div class="sidebar">
        <?php require_once MEMBERSHIP_PATH . 'views/frontend/sidebar/menu.php'; ?>
    </div>
    <div class="rightarea">
        <?php 
        if(isset($_REQUEST['cat'])){
            $catselected = $_REQUEST['cat'];
            if($_REQUEST['cat'] == 18){
                $label = "Trade Blog";
            }else{
                $label = "Young Professional";
            }
        }else{
            $label = "Trade Blog";
        }
        ?>
        <h2>Add <?php echo $label; ?></h2>
        <?php if (!empty($notification_message)) : ?>
            <div class="notification-error">
                <?php echo $notification_message; ?>
            </div>
        <?php endif; ?>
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
        <form name="etla_member_add_content" id="etla_member_add_content" class="etla_form" method="post">
            <input type="hidden" name="member_add_content_nonce" value="<?php echo wp_create_nonce('member_add_content_submit'); ?>">
                <div class="row">
                    <label>Title</label>
                    <input type="text" name="post_title" value="" class="form-control" />
                </div>
                <div class="row">
                    <!--<label>Category</label>-->
                    <?php 
                    /*$args = array(
                        'hide_empty'      => false,
                        'slug'       => $selectedCat,
                    );
                    $categories = get_categories($args); */
                    ?>
                    <!--<select name="member_categories" class="form-control">
                        <?php //foreach($categories as $eachcat){ ?>
                            <option value="<?php //echo $eachcat->term_id; ?>"><?php //echo $eachcat->name; ?></option>
                        <?php //} ?>
                    </select>-->
                    
                    <input type="hidden" name="member_categories" value="<?php echo $catselected ?>" />
                </div>
                <div class="content">
                    <label>Content</label>
                    <?php
                    wp_editor('', 'frontend_editor_shortcode', array(
                        'textarea_name' => 'content',
                        'media_buttons' => false,
                        'teeny'         => false,
                        'quicktags'     => true,
                    ));             
                    ?>
                </div>
                <div class="row">
                    <input type="submit" name="submit" value="submit" class="form-control" />
                </div>
        </form>
    </div>
</section>