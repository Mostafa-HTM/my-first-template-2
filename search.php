<?php get_header(); ?>
    <div id="products">
        <h3 class="productsTitle">محصولات</h3>
        <div class="mainPattern">

            <?php
                
                if(have_posts()) :
                    while(have_posts()) : the_post();
            ?>
            <?php get_template_part ('template/section','download') ?>
            <?php
                    endwhile;
            ?>
            </div>
            <div id="pagination">
                <div class="wp-pagenavi">
                    <?php wp_pagenavi(); ?>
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