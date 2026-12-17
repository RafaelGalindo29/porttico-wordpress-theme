<?php get_header(); ?>

<?php while (have_posts()):
    the_post(); 
    $cat_name = 'Blog';
    $categories = get_the_category();
    if (empty($categories)) {
        $categories = get_the_terms(get_the_ID(), 'category');
    }
    if (!empty($categories) && !is_wp_error($categories)) {
        $cat_name = $categories[0]->name;
    }
    ?>

    <section class="blog-single">

        <div class="blog-banner">
            <?php if (has_post_thumbnail()) {
                the_post_thumbnail('full');
            } else {
                echo '<img src="/wp-content/themes/porttico/assets/img/placeholder.png" alt="Banner">';
            } ?>
            <div class="blog-banner-overlay"></div>
            <div class="blog-banner-content">
                <h1><?php the_title(); ?></h1>
            </div>
        </div>

        <div class="container blog-container">

            <a href="/blog" class="blog-back">&lt; Volver</a>

            <div class="blog-content">
                <?php the_content(); ?>
            </div>

        </div>

    </section>
    
    <!-- SIGUE LEYENDO SECTION -->
    <section class="blog-related">
        <div class="container">
            <div class="related-header">
                <h2>Sigue leyendo</h2>
                <a href="/blog" class="related-view-all">Ver todos los artículos &gt;</a>
            </div>
            
            <div class="blog-grid">
                <?php
                // Fetch 3 related posts
                $args = array(
                    'post_type' => get_post_type(),
                    'posts_per_page' => 3,
                    'post__not_in' => array(get_the_ID()),
                );
                
                if (!empty($categories) && !is_wp_error($categories)) {
                    $args['category__in'] = array($categories[0]->term_id);
                }

                $related_query = new WP_Query($args);
                
                if ($related_query->have_posts()) :
                    while ($related_query->have_posts()) : $related_query->the_post();
                        $rel_img_url = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : '';
                        ?>
                        <div class="blog-card">
                            <div class="bc-img">
                                <?php if ($rel_img_url): ?>
                                    <img src="<?php echo esc_url($rel_img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="bc-content">
                                <span class="blog-tag"><?php echo esc_html($cat_name); ?></span>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn-leer">Leer artículo</a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
