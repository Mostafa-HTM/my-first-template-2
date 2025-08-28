<?php /* Template Name: shop-download */ ?>
<?php get_header(); ?>
    <div id="products">
        <h3 class="productsTitle">محصولات</h3>
        <div class="mainPattern">

            <?php
                $args = array(
                    'post_type' => 'download',
                    'paged' => get_query_var('paged') ? get_query_var('paged') :1,
                );
                $mft_query = new WP_Query($args);
                if($mft_query -> have_posts()) :
                    while($mft_query -> have_posts()) : $mft_query -> the_post();
            ?>
                <?php get_template_part ('template/section','download') ?>
            <?php
                    endwhile;
            ?>
            </div>
            <div id="pagination">
                <div class="wp-pagenavi">
                    <?php wp_pagenavi(array('query' => $mft_query)); ?>
                </div>
            </div>
            <?php
                else:
                    ?>
                    <p> محصولی وجود ندارد </p>
                    <?php
                endif;
            ?>
   
    </div>
  
    <?php get_footer(); ?>