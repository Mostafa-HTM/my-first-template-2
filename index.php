<?php get_header(); ?>
<div id="main" role="main">
        <div class="mainDownload">
            <?php
                $args = [
                    'post_type' => 'download',
                    'paged' => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1,
                ];
                $mft_query = new WP_Query ($args);
                if ($mft_query -> have_posts( )) :
                    while ($mft_query -> have_posts(  )) : $mft_query -> the_post ( );
            ?>
                        <section class="download">
                <h3 class="downloadTitle"><a href=" <?php the_permalink(  ); ?> "><?php the_title( ); ?></a></h3>
                <div class="downloadImage">
                    <a class="downloadImageLink" href=" <?php the_permalink(  ); ?> "><?php the_post_thumbnail( ); ?></a>
                </div>
                <div class="downloadDescription">
                    <p>
                        <?php the_excerpt( ); ?>
                    </p>
                </div>
                <div class="downloadFooter">
                    <a class="downloadPrice" href="#"><p><?php echo get_post_meta( get_the_ID(  ), 'price', true ); ?></p>تومان</a>
                    <a class="downloadShopping" href="http://localhost/mft_query/wp-content/uploads/2025/08/v1.mp4" target="_blank">خرید محصول</a>
                </div>
            </section>
            <?php
                    endwhile;
            ?>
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
        <?php get_sidebar(); ?>
    </div>
    <br>
<?php get_footer(); ?>