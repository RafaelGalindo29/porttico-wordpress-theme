<?php

/**
 * ==========================================
 * CARGAR ESTILOS Y SCRIPTS (FRONTEND)
 * ==========================================
 */
function mi_child_theme_assets()
{

    // Estilo tema padre
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Header
    wp_enqueue_style(
        'header-style',
        get_stylesheet_directory_uri() . '/assets/css/header.css',
        array('parent-style'),
        '1.0'
    );

    // Bloques globales
    wp_enqueue_style(
        'blocks-style',
        get_stylesheet_directory_uri() . '/assets/css/blocks.css?v=' . time(),
        array(),
        null
    );

    // HOME
    if (is_page_template('templates/template-home.php')) {
        wp_enqueue_style(
            'home-style',
            get_stylesheet_directory_uri() . '/assets/css/home.css',
            array(),
            time()
        );
    }

    // QUIENES SOMOS
    if (is_page('quienes-somos')) {
        wp_enqueue_style(
            'nosotros-style',
            get_stylesheet_directory_uri() . '/assets/css/nosotros.css',
            array(),
            time()
        );
    }

    // SERVICIOS
    if (is_page('servicios')) {
        wp_enqueue_style(
            'servicios-style',
            get_stylesheet_directory_uri() . '/assets/css/servicios.css',
            array(),
            time()
        );
    }

    // LANDING PROYECTOS
    if (is_page('proyectos')) {
        wp_enqueue_style(
            'proyectos-style',
            get_stylesheet_directory_uri() . '/assets/css/proyectos.css',
            array(),
            time()
        );
    }

    // SINGLE PROYECTO
    if (is_singular('proyecto')) {
        wp_enqueue_style(
            'single-proyecto-style',
            get_stylesheet_directory_uri() . '/assets/css/proyectos.css',
            array(),
            time()
        );
    }

    // LANDING BLOG
    if (is_page('blog')) {
        wp_enqueue_style(
            'blog-style',
            get_stylesheet_directory_uri() . '/assets/css/blog.css',
            array(),
            time()
        );
    }

    // SINGLE BLOG
    if (is_single() && get_post_type() === 'post') {
        wp_enqueue_style(
            'single-blog-style',
            get_stylesheet_directory_uri() . '/assets/css/blog.css',
            array(),
            time()
        );
    }

    // GRACIAS
    if (is_page('gracias') || is_page_template('templates/template-gracias.php')) {
        wp_enqueue_style(
            'gracias-style',
            get_stylesheet_directory_uri() . '/assets/css/gracias.css',
            array(),
            time()
        );
    }

    // FOOTER
    wp_enqueue_style(
        'footer-style',
        get_stylesheet_directory_uri() . '/assets/css/footer.css',
        array(),
        time()
    );

    // FONT AWESOME
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );
}
add_action('wp_enqueue_scripts', 'mi_child_theme_assets');


/**
 * ==========================================
 * ESTILOS EDITOR GUTENBERG
 * ==========================================
 */
function mi_child_theme_editor_styles()
{
    add_editor_style('assets/css/blocks.css');
}
add_action('after_setup_theme', 'mi_child_theme_editor_styles');

function mi_editor_assets()
{
    wp_enqueue_style(
        'editor-style',
        get_stylesheet_directory_uri() . '/assets/css/blocks.css',
        array(),
        time()
    );
}
add_action('enqueue_block_editor_assets', 'mi_editor_assets');


/**
 * ==========================================
 * BLOQUES ACF
 * ==========================================
 */
function registrar_bloques_acf()
{

    if (function_exists('acf_register_block_type')) {

        acf_register_block_type(array(
            'name' => 'hero',
            'title' => 'Hero',
            'description' => 'Bloque Hero personalizado',
            'render_template' => get_stylesheet_directory() . '/template-parts/blocks/hero.php',
            'category' => 'formatting',
            'icon' => 'cover-image',
            'keywords' => array('hero', 'banner', 'inicio'),
            'mode' => 'edit'
        ));
    }
}
add_action('acf/init', 'registrar_bloques_acf');


/**
 * ==========================================
 * MENÚS
 * ==========================================
 */
function mi_child_theme_menus()
{
    register_nav_menus(array(
        'primary' => 'Menú Principal'
    ));
}
add_action('after_setup_theme', 'mi_child_theme_menus');


/**
 * ==========================================
 * SOPORTE TEMA
 * ==========================================
 */
function mi_child_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'mi_child_theme_setup');


/**
 * ==========================================
 * JS
 * ==========================================
 */
function mi_child_theme_scripts()
{
    wp_enqueue_script(
        'main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'mi_child_theme_scripts');


/**
 * ==========================================
 * CUSTOM POST TYPE: PROYECTOS
 * ==========================================
 */
function crear_post_type_proyectos()
{

    register_post_type('proyecto', array(
        'labels' => array(
            'name' => 'Proyectos',
            'singular_name' => 'Proyecto'
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'proyectos-cpt'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-portfolio'
    ));
}
add_action('init', 'crear_post_type_proyectos');


/**
 * ==========================================
 * TAXONOMÍA PROYECTOS
 * ==========================================
 */
function crear_taxonomia_proyectos()
{

    register_taxonomy('categoria_proyecto', 'proyecto', array(
        'label' => 'Categorías de Proyecto',
        'hierarchical' => true,
        'rewrite' => array('slug' => 'categoria-proyecto')
    ));
}
add_action('init', 'crear_taxonomia_proyectos');


/**
 * ==========================================
 * SHORTCODE PROYECTOS
 * ==========================================
 */
function proyectos_por_categoria($atts)
{

    $atts = shortcode_atts(array(
        'cat' => ''
    ), $atts);

    $args = array(
        'post_type' => 'proyecto',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'categoria_proyecto',
                'field' => 'slug',
                'terms' => $atts['cat'],
            ),
        ),
    );

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()):

        echo '<div class="grid-proyectos">';

        while ($query->have_posts()):
            $query->the_post();

            $title = get_the_title();
            $link = get_permalink();
            $img = get_the_post_thumbnail(get_the_ID(), 'medium_large');
            $anio = get_field('anio');

            echo '
            <a href="' . $link . '" class="card-proyecto">
                <div class="card-img">
                    ' . $img . '
                    <div class="overlay"></div>
                </div>

                <div class="card-info">
                    <h3>' . $title . '</h3>
                    <p>' . $anio . '</p>
                </div>
            </a>
            ';
        endwhile;

        echo '</div>';

    endif;

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('proyectos_cat', 'proyectos_por_categoria');


/**
 * ==========================================
 * SHORTCODE BLOG
 * ==========================================
 */
function mostrar_blog_posts($atts)
{

    $atts = shortcode_atts(array(
        'cat' => '',
        'limit' => 10
    ), $atts);

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $atts['limit'],
    );

    // Filtrar por categoría
    if (!empty($atts['cat'])) {
        $args['category_name'] = $atts['cat'];
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        return '<p style="text-align:center;">No hay artículos disponibles.</p>';
    }

    ob_start();

    $index = 0;

    echo '<div class="porttico-blog-wrapper">';

    while ($query->have_posts()) {

        $query->the_post();

        $categories = get_the_category();

        $tags_html = '';
        if (!empty($categories)) {
            foreach ($categories as $cat) {
                $tags_html .= '<span class="blog-tag">' . esc_html($cat->name) . '</span>';
            }
        } else {
            $tags_html = '<span class="blog-tag">Artículo</span>';
        }

        // Imagen
        $img_url = '';
        if (has_post_thumbnail()) {
            $img_url = get_the_post_thumbnail_url(null, 'large');
        } else {
            $acf_img = get_field('imagen');
            if ($acf_img) {
                $img_url = is_array($acf_img) ? $acf_img['url'] : $acf_img;
            }
        }

        // Título
        $title = get_field('titulo');
        if (!$title) {
            $title = get_the_title();
        }

        // Descripción / Excerpt
        $desc = get_field('descripcion');
        if (!$desc) {
            $desc = get_the_excerpt();
        }
        $excerpt = wp_trim_words($desc, 15, '...');

        // Link
        $link = get_field('link_boton');
        if (!$link) {
            $link = get_permalink();
        }

        // Texto Botón
        $texto_boton = get_field('texto_boton');
        if (!$texto_boton) {
            $texto_boton = 'Leer artículo';
        }

        // PRIMER POST GRANDE
        if ($index === 0) {
            ?>
            <div class="blog-post-large">

                <a href="<?php echo esc_url($link); ?>" class="bpl-img">

                    <?php if ($img_url): ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    <?php endif; ?>

                </a>

                <div class="bpl-content">

                    <div class="blog-tags-container">
                        <?php echo $tags_html; ?>
                    </div>

                    <a href="<?php echo esc_url($link); ?>" style="text-decoration:none;">
                        <h2><?php echo esc_html($title); ?></h2>
                    </a>

                    <p><?php echo esc_html($excerpt); ?></p>

                    <a href="<?php echo esc_url($link); ?>" class="btn-leer">
                        <?php echo esc_html($texto_boton); ?>
                    </a>

                </div>

            </div>
            <?php
        } else {

            // GRID POSTS
            if ($index === 1) {

                echo '<h3 class="blog-grid-title">Últimos artículos</h3>';
                echo '<div class="blog-grid">';
            }
            ?>

            <div class="blog-card">

                <a href="<?php echo esc_url($link); ?>" class="bc-img">

                    <?php if ($img_url): ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    <?php endif; ?>

                </a>

                <div class="bc-content">

                    <div class="blog-tags-container">
                        <?php echo $tags_html; ?>
                    </div>

                    <a href="<?php echo esc_url($link); ?>" style="text-decoration:none;">
                        <h3><?php echo esc_html($title); ?></h3>
                    </a>

                    <p><?php echo esc_html($excerpt); ?></p>

                    <a href="<?php echo esc_url($link); ?>" class="btn-leer">
                        <?php echo esc_html($texto_boton); ?>
                    </a>

                </div>

            </div>

            <?php
        }

        $index++;
    }

    if ($index > 1) {
        echo '</div>';
    }

    echo '</div>';

    wp_reset_postdata();

    return ob_get_clean();
}

function cargar_aos() {
    wp_enqueue_style(
        'aos-css',
        'https://unpkg.com/aos@2.3.4/dist/aos.css'
    );

    wp_enqueue_script(
        'aos-js',
        'https://unpkg.com/aos@2.3.4/dist/aos.js',
        array(),
        null,
        true
    );

    wp_add_inline_script('aos-js', '
        AOS.init({
            duration: 800,
            once: true
        });
    ');
}
add_action('wp_enqueue_scripts', 'cargar_aos');
add_shortcode('blog_posts', 'mostrar_blog_posts');