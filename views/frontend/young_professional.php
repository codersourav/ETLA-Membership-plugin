<section class="directory_container">
    <div class="sidebar">
        <?php require_once MEMBERSHIP_PATH . 'views/frontend/sidebar/menu.php'; ?>
    </div>
    <div class="rightarea">
        <a href="<?php echo home_url('/add-content/?cat=19'); ?>" class="btn btn-submit">Add Young Professional</a>
    <?php
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;
 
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

    if(!empty($selectedCat)){
        $args = array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 6, // posts per page
            'paged'          => $paged,
            'category_name'  => 'young-professionals', // category slugs
            'author'         => get_current_user_id(), // only logged-in user's posts
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) : ?>
        <div class="contentwrapper">
        <?php
            while ($query->have_posts()) : $query->the_post(); ?>
                <div class="col-md-3 eachcontnt">
                    <div class="img-holder">
                    <a target="_blank" href="<?php echo get_permalink(); ?>"><?php echo get_the_post_thumbnail(); ?></a>
                    </div>
                    <div class="contentnamewrap">
                        <h3><a target="_blank" href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php the_excerpt(); ?></p>

                        <?php 
                        // Get the logged-in user's ID
                        $current_user_id = get_current_user_id();

                        // Get the current post's author ID
                        $author_id = get_the_author_meta('ID');
                        if( $current_user_id == $author_id){
                        ?>
                        <a href="javascript:void(0)" class="deletecont" onclick="deletecontent(<?php echo get_the_ID(); ?>)">Delete Content</a>
                        <?php } ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <?php 
            // Pagination
            echo paginate_links(array(
                'total'   => $query->max_num_pages,
                'current' => $paged,
            ));

            wp_reset_postdata();
        else :
            echo 'You have not published any post yet.';
        endif;
    }
    ?>
    </div>
</section>