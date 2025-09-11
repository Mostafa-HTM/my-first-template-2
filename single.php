<?php get_header(); ?>
<div id="main" role="main">
        <div class="mainDownload">
            <?php
                $args = [
                    'post_type' => 'download',
                    'post__in' => [$post -> ID],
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
                        <?php the_content( ); ?>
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
</div>
<div id="products">
        <h3 class="productsTitle">محصولات مرتبط</h3>
        <div class="mainPattern">

            <?php
            $mft_tags = wp_get_post_tags( $post -> ID, ['fields' => 'ids'] );
                $args = array(
                    'post_type' => 'download',
                    'posts_per_page' => 3,
                    'post__not_in' => array (get_the_ID ()),
                    'tax_query' => [
                        [
                            'taxonomy' => 'post_tag',
                            'terms' => $mft_tags,
                        ]
                    ]
                );
                $mft_related_query = new WP_Query($args);
                if($mft_related_query -> have_posts()) :
                    while($mft_related_query -> have_posts()) : $mft_related_query -> the_post();
            ?>
            <?php get_template_part ('template/section','download') ?>
            <?php
                    endwhile;
            ?>
        </div>
        <?php
            else:
                 ?>
                 <p> محصول مرتبطی وجود ندارد. </p>
                 <?php
             endif;
                ?>
</div>
<div id="comments">
    <h3 class="commentsTitle">نظرات</h3>
    <div class="commentsContent">
        <div class="mft_comment">
            <?php comments_template( ); ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>