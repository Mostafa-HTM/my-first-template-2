        <div class="mainSidebar">
            <section class="sidebar">
                <h3 class="sidebarTitle">جدیدترین محصولات</h3>
                <ul>
                    <?php
                        $args = [
                            'post_type' => 'download',
                            'orderby' => 'id',
                            'order' => 'DESC',
                            'posts_per_page' =>4,
                        ];
                        $mft_new_query = new WP_Query($args);
                        if ($mft_new_query -> have_posts(  )) :
                            while ($mft_new_query -> have_posts(  )) : $mft_new_query -> the_post(  );
                                
                    ?>
                    <li>
                        <a href="<?php the_permalink(  ); ?>">
                            <?php the_post_thumbnail([30, 30]); ?>
                            <?php echo "&nbsp"; ?>
                            <?php the_title(  ); ?>
                        </a>
                    </li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                    <?php wp_reset_postdata(  ); ?>
                </ul>
            </section>
            <?php dynamic_sidebar('sidebar-1'); ?>
            <section class="sidebar">
                <h3 class="sidebarTitle">پر بازدید‌ترین‌ها</h3>
                <ul>
                    <li><a href="#">آموزش دوره‌ی اول</a></li>
                    <li><a href="#">آموزش دوره‌ی دوم</a></li>
                    <li><a href="#">آموزش دوره‌ی سوم</a></li>
                    <li><a href="#">آموزش دوره‌ی چهارم</a></li>
                </ul>
            </section>
            <section class="sidebar">
                <h3 class="sidebarTitle">پر فروش‌ترین‌ها</h3>
                <ul>
                    <li><a href="#">آموزش دوره‌ی اول</a></li>
                    <li><a href="#">آموزش دوره‌ی دوم</a></li>
                    <li><a href="#">آموزش دوره‌ی سوم</a></li>
                    <li><a href="#">آموزش دوره‌ی چهارم</a></li>
                </ul>
            </section>
                <?php dynamic_sidebar('sidebar-2'); ?>
            <section class="sidebarCommTxt">
                <h3 class="sidebarTitle">تبلیغات متنی</h3>
                <ul>
                    <li>
                        <a href="http://www.greenly.ir">با گیاهان خونتو زنده کن!</a>
                        <a href="http://www.greenly.ir">www.greenly.ir</a>
                    </li>
                    <li>
                        <a href="http://www.roocket.ir">یادگیری برنامه‌نویسی از صفر تا شغل واقعی</a>
                        <a href="http://www.roocket.ir">www.roocket.ir</a>
                    </li>
                    <li>
                        <a href="http://www.digikala.com">هدفون‌های بی‌سیم نسل جدید</a>
                        <a href="http://www.digikala.com">www.digikala.com</a>
                    </li>
                </ul>
            </section>
        </div>