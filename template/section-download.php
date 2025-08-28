<section class="pattern">
    <h3 class="patternTitle"><a href=" <?php the_permalink(  ); ?> "><?php the_title( ); ?></a></h3>
    <div class="patternImage">
        <a class="patternImageLink" href=" <?php the_permalink(  ); ?> "><?php the_post_thumbnail( ); ?></a>
    </div>
    <div class="patternFooter">
        <a class="patternPrice" href="#"><p><?php echo get_post_meta( get_the_ID(  ), 'price', true ); ?></p>تومان</a>
        <a class="patternShopping" href="http://localhost/mft_query/wp-content/uploads/2025/08/v1.mp4" target="_blank">خرید محصول</a>
    </div>
</section>