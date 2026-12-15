<?php
/* url da pasta upsites no thema */
$upsites = get_template_directory() . '/upsites/';

/**
 * Rede de segurança operacional para o ACF Pro.
 *
 * Dezenas de templates deste tema chamam get_field()/get_sub_field()/have_rows()
 * sem nenhum guard function_exists() (ver skill "acf"). Se o plugin ACF Pro for
 * desativado ou quebrado por um update incompatível, o site público inteiro
 * passa a dar fatal error. Corrigir cada chamada individualmente não vale o
 * esforço agora, então mitigamos o risco de duas formas: travando updates
 * automáticos do ACF Pro (que poderiam introduzir uma versão incompatível sem
 * ninguém perceber) e avisando no admin caso o plugin esteja inativo.
 */
add_filter('auto_update_plugin', function ($update, $item) {
  if (isset($item->plugin) && $item->plugin === 'advanced-custom-fields-pro/acf.php') {
    return false;
  }
  return $update;
}, 10, 2);

add_action('admin_notices', function () {
  if (function_exists('get_field')) {
    return;
  }
  if (!current_user_can('activate_plugins')) {
    return;
  }
  echo '<div class="notice notice-error"><p><strong>ACF Pro está inativo.</strong> Dezenas de templates do tema chamam <code>get_field()</code>/<code>have_rows()</code> sem proteção — o site público vai quebrar com erro fatal até o plugin ser reativado.</p></div>';
});

/** 
 * After theme setup hook actions
 */
add_action('after_setup_theme', function () {

  add_theme_support('widgets');
  add_theme_support('woocommerce');
  add_theme_support('wc-product-gallery-zoom');
  add_theme_support('wc-product-gallery-lightbox');
  add_theme_support('wc-product-gallery-slider');
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');

  add_image_size('logos-thumb', 186, 118, true);
  add_image_size('portfolio-thumb', 361, 304, true);
  add_image_size('portfolio-card', 581, 268, true);
  add_image_size('blog-thumb', 722, 608, true);

  // This theme uses wp_nav_menu() in two locations.
  register_nav_menus(
    array(
      'menu' => __('Top Menu', 'upsites'),
      'menublog' => __('Top Menu blog', 'upsites'),
      'menuportfolio' => __('Top Menu portfolio', 'upsites'),
      'menuseo' => __('Top Menu seo', 'upsites'),
      'menushop' => __('Top Menu shop', 'upsites'),
      'menusignaturesite' => __('Top Menu signaturesite', 'upsites'),
      'menufooter' => __('Footer Menu', 'upsites'),
      'menufooterSevicos' => __('Footer Menu Seviços', 'upsites'),
      'menudown' => __('Downloads Menu', 'upsites'),
      'menumobile' => __('Mobile Menu', 'upsites'),
      'menusegmentos' => __('Segmentos Menu', 'upsites'),
    )
  );
  add_theme_support(
    'custom-logo',
    array(
      'height'      => 197,
      'width'       => 50,
      'flex-height' => true,
      'flex-width'  => true,
    )
  );
});


/** 
 * Load theme assets
 */
add_action('wp_enqueue_scripts', function () {
  wp_dequeue_style( 'wp-block-library' );
  wp_dequeue_style( 'wp-block-library-theme' );
  wp_dequeue_style( 'wc-blocks-style' );

  $assets_src = get_template_directory_uri() . '/assets';
  $version = wp_get_theme()->get('Version');

  // Load theme style
  if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
    wp_enqueue_style('structure', "{$assets_src}/css/structure.css", [], $version, 'all');
  } else {
    wp_enqueue_style('structure', "{$assets_src}/css/structure.min.css", [], $version, 'all');
  }

  if(is_page_template( 'template-pages/home.php' ) or is_page_template( 'template-pages/home-old.php' ) or is_page_template( 'template-pages/home-new.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('home', "{$assets_src}/css/home.css", [], $version, 'all');
    } else {
      wp_enqueue_style('home', "{$assets_src}/css/home.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/signature-site.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('signaturesite', "{$assets_src}/css/signature-site.css", [], $version, 'all');
    } else {
      wp_enqueue_style('signaturesite', "{$assets_src}/css/signature-site.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/custom-page.php' )) {
    //var_dump(get_the_id());
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      
    } else {
      
    }
  } else if (is_page_template( 'template-pages/shop.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('shop', "{$assets_src}/css/shop.css", [], $version, 'all');
    } else {
      wp_enqueue_style('shop', "{$assets_src}/css/shop.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/seo.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('seo', "{$assets_src}/css/seo.css", [], $version, 'all');
    } else {
      wp_enqueue_style('seo', "{$assets_src}/css/seo.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/chat.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('chat', "{$assets_src}/css/chat.css", [], $version, 'all');
    } else {
      wp_enqueue_style('chat', "{$assets_src}/css/chat.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/cookies.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('cookies', "{$assets_src}/css/cookies.css", [], $version, 'all');
    } else {
      wp_enqueue_style('cookies', "{$assets_src}/css/cookies.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/segments.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('segments', "{$assets_src}/css/segments.css", [], $version, 'all');
    } else {
      wp_enqueue_style('segments', "{$assets_src}/css/segments.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/portifolios.php' ) or is_tax('categories_portifolios')) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('portfolio', "{$assets_src}/css/portfolio.css", [], $version, 'all');
    } else {
      wp_enqueue_style('portfolio', "{$assets_src}/css/portfolio.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/blog.php' ) or is_archive( )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('blog', "{$assets_src}/css/blog.css", [], $version, 'all');
    } else {
      wp_enqueue_style('blog', "{$assets_src}/css/blog.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/partners.php' ) or is_archive( )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('partners', "{$assets_src}/css/partners.css", [], $version, 'all');
    } else {
      wp_enqueue_style('partners', "{$assets_src}/css/partners.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/cases.php' ) or is_archive( )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('cases', "{$assets_src}/css/cases.css", [], $version, 'all');
    } else {
      wp_enqueue_style('cases', "{$assets_src}/css/cases.min.css", [], $version, 'screen');
    }
  } else if (is_page_template( 'template-pages/glossary.php' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('glossary', "{$assets_src}/css/glossary.css", [], $version, 'all');
    } else {
      wp_enqueue_style('glossary', "{$assets_src}/css/glossary.min.css", [], $version, 'screen');
    }
  } else if (is_singular( 'glossary')) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('single-glossary', "{$assets_src}/css/single-glossary.css", [], $version, 'all');
    } else {
      wp_enqueue_style('single-glossary', "{$assets_src}/css/single-glossary.min.css", [], $version, 'screen');
    }
  } else if(is_singular( 'landings' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('landings', "{$assets_src}/css/landings.css", [], $version, 'all');
    } else {
      wp_enqueue_style('landings', "{$assets_src}/css/landings.min.css", [], $version, 'all');
    }
  } else if(is_singular( 'cases' )) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('single-cases', "{$assets_src}/css/single-cases.css", [], $version, 'all');
    } else {
      wp_enqueue_style('single-cases', "{$assets_src}/css/single-cases.min.css", [], $version, 'all');
      }
      wp_enqueue_style('fancyapps', "https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css", [], $version, 'all');
      wp_enqueue_script('fancyappsJS', "https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js", ['jquery'], $version, array('strategy' => 'defer'));

    add_action('wp_head', function () {
      if( have_rows('fontslist_casesletter') ): 
        while( have_rows('fontslist_casesletter') ): the_row(); ?>
          <?php if(get_sub_field("origem") == 'file') {
            $fontfile = get_sub_field("archive");
            $fontformats = array('woff2' => 'woff2', 'woff' => 'woff', 'ttf' => 'truetype', 'otf' => 'opentype');
            $fontext = strtolower(pathinfo(parse_url($fontfile, PHP_URL_PATH), PATHINFO_EXTENSION));
            $fontformat = isset($fontformats[$fontext]) ? $fontformats[$fontext] : 'woff'; ?>
            <style>
            @font-face {
              font-family: '<?= esc_attr(get_sub_field("fontname")) ?>';
              src: url('<?= esc_url($fontfile) ?>') format('<?= $fontformat ?>');
              font-display: swap;
            }
            </style>
          <?php } elseif(get_sub_field("origem") == 'google') { ?>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="<?= get_sub_field("urlgoogle") ?>" rel="stylesheet">
          <?php }
        endwhile;
      endif;
    });
    wp_enqueue_script('beforeafter', "{$assets_src}/js/beforeafter.jquery.min.js", ['jquery'], $version, array('strategy' => 'defer'));
  } else if (is_single()) {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('postinternal', "{$assets_src}/css/post-internal.css", [], $version, 'all');
    } else {
      wp_enqueue_style('postinternal', "{$assets_src}/css/post-internal.min.css", [], $version, 'screen');
    }
  } else {
    if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
      wp_enqueue_style('theme', "{$assets_src}/css/main.css", [], $version, 'all');
    } else {
      wp_enqueue_style('theme', "{$assets_src}/css/main.min.css", [], $version, 'all');
    }
  }
  wp_enqueue_style('fontawesome', "{$assets_src}/css/font-awesome.min.css", [], $version, 'all');

  // Load theme 
  wp_enqueue_script('exitintent', "{$assets_src}/js/jquery.exitintent.min.js", ['jquery'], $version, array('strategy' => 'defer'));
  wp_enqueue_script('cookie', "//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js", ['jquery'], $version, array('strategy' => 'defer'));
  wp_enqueue_script('mask', "https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.10.3/jquery.mask.min.js", ['jquery'], $version, array('strategy' => 'defer'));
  // wp_enqueue_script('scrollreveal', "{$assets_src}/js/scrollreveal.min.js", ['jquery'], $version, true);
  if (strpos(get_bloginfo('url'), 'local.wp4') !== false or strpos(get_bloginfo('url'), 'localhost') !== false) {
    wp_enqueue_script('theme', "{$assets_src}/js/bundle.js", ['jquery'], $version, array('strategy' => 'defer'));
  } else {
    wp_enqueue_script('theme', "{$assets_src}/js/bundle.min.js", ['jquery'], $version, array('strategy' => 'defer'));
  }

  wp_localize_script('theme', 'usAjax', array(
    'ajaxurl' => admin_url('admin-ajax.php'),
    'nonce'   => wp_create_nonce('nonce')
  ));
  wp_enqueue_script('theme');
  wp_localize_script('theme', 'pathURL', array( 'templateurl' => get_bloginfo("template_url") ));
}, 999, 1);


/**
 * Formulários do CF7 enviados ao middleware de formulários (Railway), e não ao
 * WordPress: com o WAF em modo somente leitura, o POST do CF7 é bloqueado.
 * Repositório: upProjetos/middleware-forms-UP. Script: assets/js/forms-middleware.js.
 *
 * Desligar (volta tudo para o CF7):   define('UPSITES_FORMS_MIDDLEWARE', false);
 * Outro endereço (ex.: teste local): define('UPSITES_FORMS_ENDPOINT', 'http://...');
 *
 * reCAPTCHA v2 ("Não sou um robô"): a caixa entra em cada formulário mapeado e
 * o middleware confere o token (variável RECAPTCHA_SECRET_KEY no Railway).
 * Trocar a chave do site: define('UPSITES_RECAPTCHA_SITE_KEY', '...');
 * Tirar a caixa:          define('UPSITES_RECAPTCHA_SITE_KEY', '');
 */
function US_recaptcha_site_key() {
  return defined('UPSITES_RECAPTCHA_SITE_KEY') ? (string) UPSITES_RECAPTCHA_SITE_KEY : '6LfLakcuAAAAAOa3v0DI7xvIvhClcP_WJ-_4YsvU';
}

function US_forms_middleware_config() {
  // ID do formulário no CF7 => [id no middleware, página de "solicitação enviada"].
  // As páginas são as mesmas das ações do plugin wpcf7-redirect (0 = sem redirecionar).
  $forms = array(
    17996 => array('chatbot', 18740),
    31088 => array('geo', 18737),
    23616 => array('hero', 20195),
    17302 => array('seo', 18737),
    5     => array('solicite-orcamento', 17309),
    25905 => array('cookies', 0),
    18813 => array('landing-advogados', 18807),
    20193 => array('landing', 20195),
    17683 => array('landing-medicos', 18804),
    18746 => array('loja-virtual', 18734),
    23159 => array('parceiros', 0),
  );
  $forms = apply_filters('upsites_forms_middleware_forms', $forms);

  $mapa = array();
  foreach ($forms as $cf7_id => $form) {
    $pagina   = $form[1] ? get_post($form[1]) : null;
    $redirect = ($pagina && $pagina->post_type === 'page' && $pagina->post_status === 'publish') ? get_permalink($pagina) : '';
    $mapa[(string) $cf7_id] = array(
      'id'       => $form[0],
      'redirect' => $redirect ? $redirect : '',
    );
  }

  return array(
    'endpoint'         => defined('UPSITES_FORMS_ENDPOINT') ? UPSITES_FORMS_ENDPOINT : 'https://middleware-forms-up-production.up.railway.app',
    'forms'            => $mapa,
    'recaptchaSiteKey' => US_recaptcha_site_key(),
  );
}

add_action('wp_enqueue_scripts', function () {
  if (defined('UPSITES_FORMS_MIDDLEWARE') && !UPSITES_FORMS_MIDDLEWARE) {
    return;
  }

  $arquivo = get_template_directory() . '/assets/js/forms-middleware.js';
  $deps    = array('contact-form-7');

  if (US_recaptcha_site_key()) {
    // O reCAPTCHA v3 do CF7 (outra chave) não serve mais: o CF7 não envia nada.
    // E dois api.js do Google na mesma página brigam pelo window.grecaptcha.
    wp_dequeue_script('wpcf7-recaptcha');
    wp_deregister_script('wpcf7-recaptcha');
    wp_deregister_script('google-recaptcha');
    // O api.js do Google não entra mais aqui: forms-middleware.js o carrega na
    // primeira interação com um formulário (desempenho no carregamento).
  }

  // Depende do script do CF7: sem ele na página, o WordPress não imprime este.
  wp_enqueue_script(
    'upsites-forms-middleware',
    get_template_directory_uri() . '/assets/js/forms-middleware.js',
    $deps,
    file_exists($arquivo) ? (string) filemtime($arquivo) : null,
    true
  );
  wp_localize_script('upsites-forms-middleware', 'upsitesForms', US_forms_middleware_config());
}, 1000);

add_action('admin_enqueue_scripts', function () {
  $assets_src = get_template_directory_uri() . '/assets';
  $version = wp_get_theme()->get('Version');

  wp_enqueue_style('admincss', "{$assets_src}/css/admin.css", [], $version, 'all');

});

/** 
 * Category
 */
function US_term_list($ID, $cat, $class)
{
  //echo $cat;
  $term_list = wp_get_post_terms($ID, $cat, ['fields' => 'all']);
  $primary_term_bkp = $term_list[0]->name;
  $primary_termid_bkp = $term_list[0]->term_id;
  $class = $class == '' ? 'tag' : $class ;
  $primary_term = '';
  $primary_termid = '';

  foreach ($term_list as $term) {
    if (get_post_meta($ID, '_yoast_wpseo_primary_' . $cat, true) == $term->term_id) {
      $primary_term = $term->name;
      $primary_termid = $term->term_id;
    }
  }
  $primary_term = ($primary_term !== '') ? $primary_term : $primary_term_bkp;
  $primary_termid = ($primary_termid !== '') ? $primary_termid : $primary_termid_bkp;
  if ($class == 'color') {
    return '<span class="tag" style="background-color: ' . get_field( "cor_cat", 'cat_faqs_' . $primary_termid ) . '">' . $primary_term . '</span>';
  } else if ($class == 'link') {
    return '<a rel="dofollow" href="' . get_category_link($primary_termid) . '" class="tag">' . $primary_term . '</a>';
  } else {
    return '<span class="' . $class . '">' . $primary_term . '</span>';
  }
  //return '<a rel="dofollow" href="' . get_category_link($primary_termid) . '" class="tag">' . $primary_term . '</a>';
}


function US_paging_nav($posts, $paged, $maxpages)
{

  /** Stop execution if there's only 1 page */
  if ($posts->max_num_pages <= 1)
    return;

  //$paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
  $max   = intval($maxpages);

  /** Add current page to the array */
  if ($paged >= 1)
    $links[] = $paged;

  /** Add the pages around the current page to the array */
  if ($paged >= 3) {
    $links[] = $paged - 1;
    $links[] = $paged - 2;
  }

  if (($paged + 2) <= $max) {
    $links[] = $paged + 2;
    $links[] = $paged + 1;
  }

  echo '<div class="paginations">' . "\n";

  /** Previous Post Link */
  if (get_previous_posts_link()) {
    
    printf('<a rel="dofollow" href="%s" id="slick-prev" class="slick-prev slick-arrow" aria-label="Previous"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#arrowSlide"></use></svg></a>' . "\n", get_previous_posts_page_link());
  } else {
    printf('<a rel="dofollow" href="#" id="slick-prev" class="slick-prev slick-arrow" aria-label="Previous"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#arrowSlide"></use></svg></a>' . "\n", get_previous_posts_page_link());
  }
  echo '<div class="pagingInfo">';
  /** Link to first page, plus ellipses if necessary */
  if($paged <= 9) {
    echo '0' . $paged;
  } else {
    echo $paged;
  }
  echo ' • ';
  if($maxpages <= 9) {
    echo '0' . $maxpages;
  } else {
    echo $maxpages;
  }
  echo '</div>';
  /** Next Post Link */
  if (get_next_posts_link('next', $posts->max_num_pages)) {
    printf('<a rel="dofollow" href="%s" id="slick-next" class="slick-next slick-arrow" aria-label="Next" type="button"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#arrowSlide"></use></svg></a>' . "\n", get_next_posts_page_link());
  } else {
    printf('<a rel="dofollow" href="#" id="slick-next" class="slick-next slick-arrow" aria-label="Next" type="button"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#arrowSlide"></use></svg></a>' . "\n", get_next_posts_page_link());
  }
  echo '</div>' . "\n";
}

/**
 * Paginação da listagem de cases (navegação via AJAX).
 * Mesmo markup do US_paging_nav, com data-page nas setas; $base gera hrefs reais
 * no carregamento inicial (fallback sem JS), vazio gera '#' nas respostas AJAX.
 */
function US_cases_paging_nav($paged, $maxpages, $base = '')
{
  $max = intval($maxpages);
  if ($max <= 1)
    return '';

  $paged = max(1, min(intval($paged), $max));
  $icon  = '<svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#arrowSlide"></use></svg>';

  $link = function ($page) use ($base) {
    if (!$base) return '#';
    return $page <= 1 ? $base : trailingslashit($base) . 'page/' . $page . '/';
  };

  $html  = '<div class="paginations paginations-cases">' . "\n";
  if ($paged > 1) {
    $html .= '<a rel="dofollow" href="' . esc_url($link($paged - 1)) . '" data-page="' . ($paged - 1) . '" id="slick-prev" class="slick-prev slick-arrow" aria-label="Previous">' . $icon . '</a>' . "\n";
  } else {
    $html .= '<a href="#" id="slick-prev" class="slick-prev slick-arrow" aria-label="Previous">' . $icon . '</a>' . "\n";
  }
  $html .= '<div class="pagingInfo">' . sprintf('%02d', $paged) . ' • ' . sprintf('%02d', $max) . '</div>';
  if ($paged < $max) {
    $html .= '<a rel="dofollow" href="' . esc_url($link($paged + 1)) . '" data-page="' . ($paged + 1) . '" id="slick-next" class="slick-next slick-arrow" aria-label="Next">' . $icon . '</a>' . "\n";
  } else {
    $html .= '<a href="#" id="slick-next" class="slick-next slick-arrow" aria-label="Next">' . $icon . '</a>' . "\n";
  }
  $html .= '</div>' . "\n";

  return $html;
}

function searchFilter($query)
{
  if ($query->is_search) {
    $type = $_GET['post_type'];
    if (isset($query->query_vars['post_type'])) {
      if ($type == 'downloads') {
        $query->set('post_type', $type);
        return locate_template('search-download.php');
      }
    } else {
      $query->set('post_type', 'post');
    }
  }
  /*if ($query->is_search) {
    if (!isset($query->query_vars['post_type'])) {
      $query->set('post_type', 'post');
    }
  }*/
  return $query;
}
add_filter('pre_get_posts', 'searchFilter');

/**
 * Parâmetro das buscas AJAX do tema (get_load_more, get_load_cases,
 * get_load_segment), ou null se não veio. O front pede por GET: com o WAF em
 * modo somente leitura, POST não chega ao WordPress. O POST fica aceito para
 * páginas ainda em cache com o JS antigo.
 */
function US_ajax_param($key) {
  if (isset($_GET[$key]) && is_scalar($_GET[$key])) return wp_unslash($_GET[$key]);
  if (isset($_POST[$key]) && is_scalar($_POST[$key])) return wp_unslash($_POST[$key]);
  return null;
}

// Parâmetro das buscas AJAX já limpo (slug), ou $default se não veio
function US_post_slug($key, $default = '') {
  $valor = US_ajax_param($key);
  return $valor !== null ? sanitize_title($valor) : $default;
}

function get_load_more() {
  check_ajax_referer('nonce', 'nonce');

  // Só os tipos que o front pede, cada um com a sua taxonomia de categoria
  // e o template part usado para renderizar
  $types = array(
    'portifolios' => array('tax' => 'categories_portifolios', 'part' => 'portifolio'),
    'templates'   => array('tax' => 'categories_templates', 'part' => 'template'),
  );
  $type = US_post_slug('type');
  if (!isset($types[$type])) {
    wp_die('', '', array('response' => 400));
  }

  $ajaxpostsArgs = array(
    'post_type' => $type,
    'posts_per_page' => 9,
    'order' => 'DESC',
    'post_status' => 'publish',
    'paged' => max(1, intval(US_ajax_param('page'))),
  );
  $ajaxpostsArgs['tax_query'] = array();
  // "Todos" e "All" viram "todos"/"all" no sanitize_title
  $cat = US_post_slug('cat', 'todos');
  if ($cat !== 'todos') {
      array_push($ajaxpostsArgs['tax_query'], array(
        'taxonomy' => $types[$type]['tax'],
        'field' => 'slug',
        'terms' => $cat
      ));
  }
  $seg = US_post_slug('seg', 'all');
  if ($seg !== 'all') {
    array_push($ajaxpostsArgs['tax_query'], array(
      'taxonomy'  => 'segmentos_portifolios',
      'field'     => 'slug',
      'terms'     => $seg
    ));
  }

  $ajaxposts = new WP_Query($ajaxpostsArgs);

  if($ajaxposts->have_posts()) {
    while($ajaxposts->have_posts()) : $ajaxposts->the_post();
      get_template_part('template-parts/posts/content', $types[$type]['part']);
    endwhile;
    wp_reset_postdata();
  }

  exit;
}
add_action('wp_ajax_get_load_more', 'get_load_more');
add_action('wp_ajax_nopriv_get_load_more', 'get_load_more');



// Quantidade de cases por página (listagem inicial em cases.php e paginação AJAX)
define('US_CASES_PER_PAGE', 12);

/**
 * IDs dos cases que casam com a busca: título/conteúdo, nome de tipo de site,
 * nicho ou tecnologia, e os campos do card (subtitle_case / text_case).
 */
function US_search_cases_ids($search)
{
  global $wpdb;

  // Título e conteúdo (busca padrão do WP)
  $ids = get_posts(array(
    'post_type'      => 'cases',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    's'              => $search,
  ));

  // Nome dos termos: tipo de site, nicho e tecnologia
  $terms = get_terms(array(
    'taxonomy'   => array('types_cases', 'categories_cases', 'technologies_cases'),
    'name__like' => $search,
    'hide_empty' => true,
    'fields'     => 'ids',
  ));
  if (!is_wp_error($terms) && !empty($terms)) {
    $ids = array_merge($ids, get_objects_in_term($terms, array('types_cases', 'categories_cases', 'technologies_cases')));
  }

  // Campos ACF exibidos no card
  $like = '%' . $wpdb->esc_like($search) . '%';
  $ids = array_merge($ids, $wpdb->get_col($wpdb->prepare(
    "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ('subtitle_case', 'text_case') AND meta_value LIKE %s",
    $like
  )));

  $ids = array_unique(array_map('intval', $ids));

  // post__in vazio retornaria todos os posts
  return !empty($ids) ? $ids : array(0);
}

function get_load_cases() {
  check_ajax_referer('nonce', 'nonce');

  $paged = max(1, intval(US_ajax_param('paged')));
  $ajaxpostsArgs = array(
    'post_type' => 'cases',
    'order' => 'DESC',
    'posts_per_page' => US_CASES_PER_PAGE,
    'post_status' => 'publish',
    'paged' => $paged,
  );
  $search = sanitize_text_field((string) US_ajax_param('search'));
  if ($search !== '') {
    $ajaxpostsArgs['post__in'] = US_search_cases_ids($search);
  }
  $arraytax = is_string(US_ajax_param('tax')) ? json_decode(US_ajax_param('tax')) : array();
  if (!is_array($arraytax)) {
    $arraytax = array();
  }
  $types_cases = [];
  $categories_cases = [];
  $technologies_cases = [];
  $ajaxpostsArgs['tax_query'] = array('relation' => 'OR');
  foreach ($arraytax as $val) {
    if (!is_object($val) || !isset($val->tax, $val->value) || !is_scalar($val->value)) {
      continue;
    }
    $value = sanitize_title($val->value);
    if($val->tax === 'types_cases') {
      array_push($types_cases, $value);
    }
    if($val->tax === 'categories_cases') {
      array_push($categories_cases, $value);
    }
    if($val->tax === 'technologies_cases') {
      array_push($technologies_cases, $value);
    }
  }


  if (!empty($types_cases)) {
    array_push($ajaxpostsArgs['tax_query'], array(
      'taxonomy' => 'types_cases',
      'field' => 'slug',
      'terms' => $types_cases
    ));
  }
  if (!empty($categories_cases)) {
    array_push($ajaxpostsArgs['tax_query'], array(
      'taxonomy' => 'categories_cases',
      'field' => 'slug',
      'terms' => $categories_cases
    ));
  }
  if (!empty($technologies_cases)) {
    array_push($ajaxpostsArgs['tax_query'], array(
      'taxonomy' => 'technologies_cases',
      'field' => 'slug',
      'terms' => $technologies_cases
    ));
  }

  $ajaxposts = new WP_Query($ajaxpostsArgs);
  $maxpages = $ajaxposts->max_num_pages;
  ob_start();
  if($ajaxposts->have_posts()) {
    while($ajaxposts->have_posts()) : $ajaxposts->the_post();
      get_template_part('template-parts/posts/content', 'cases');
    endwhile;
    wp_reset_postdata();
  } else {
    echo '<p class="no-results">Nenhum case encontrado.</p>';
  }

  wp_send_json(array(
    'html'       => ob_get_clean(),
    'pagination' => US_cases_paging_nav($paged, $maxpages),
  ));
}
add_action('wp_ajax_get_load_cases', 'get_load_cases');
add_action('wp_ajax_nopriv_get_load_cases', 'get_load_cases');



function US_add_my_tc_button() {
  global $typenow;
  // check user permissions
  if ( !current_user_can('edit_posts') && !current_user_can('edit_pages') ) {
  return;
  }
  // verify the post type
  if( ! in_array( $typenow, array( 'post', 'page' ) ) )
      return;
  // check if WYSIWYG is enabled
  if ( get_user_option('rich_editing') == 'true') {
      add_filter("mce_external_plugins", "US_add_tinymce_plugin");
      add_filter('mce_buttons', 'US_register_my_tc_button');
  }
}
add_action('admin_head', 'US_add_my_tc_button');

function US_add_tinymce_plugin($plugin_array) {
  $assets_src = get_template_directory_uri() . '/assets';
  $plugin_array['US_tc_button'] = get_template_directory_uri() . '/assets/js/text-button.js'; // CHANGE THE BUTTON SCRIPT HERE
  $plugin_array['US_tc_button2'] = get_template_directory_uri() . '/assets/js/text-button.js'; // CHANGE THE BUTTON SCRIPT HERE
  $plugin_array['US_tc_button3'] = get_template_directory_uri() . '/assets/js/text-button.js'; // CHANGE THE BUTTON SCRIPT HERE
  $plugin_array['US_tc_button4'] = get_template_directory_uri() . '/assets/js/text-button.js'; // CHANGE THE BUTTON SCRIPT HERE
  $plugin_array['US_tc_button5'] = get_template_directory_uri() . '/assets/js/text-button.js'; // CHANGE THE BUTTON SCRIPT HERE
  return $plugin_array;
}

function US_register_my_tc_button($buttons) {
  array_push($buttons, "US_tc_button");
  array_push($buttons, "US_tc_button2");
  array_push($buttons, "US_tc_button3");
  array_push($buttons, "US_tc_button4");
  array_push($buttons, "US_tc_button5");
  return $buttons;
}

function auto_id_headings( $content ) {

	$content = preg_replace_callback( '/(\<h[1-6](.*?))\>(.*)(<\/h[1-6]>)/i', function( $matches ) {
		if ( ! stripos( $matches[0], 'id=' ) ) :
			$matches[0] = $matches[1] . $matches[2] . ' id="' . sanitize_title( $matches[3] ) . '">' . $matches[3] . $matches[4];
		endif;
		return $matches[0];
	}, $content );

    return $content;

}
add_filter( 'the_content', 'auto_id_headings' );

/* CUSTOMIZER_REPEATER_VERSION */
define('CUSTOMIZER_REPEATER_VERSION', '1.1.0');
require $upsites . 'customizer-repeater/inc/customizer.php';

/* US_SET_POST_VIEWS */
define('US_SET_POST_VIEWS', '1.1.0');
require $upsites . 'post-views/post-views.php';

/* US_CUSTOMIZER_CONTROLS */
define('US_CUSTOMIZER_CONTROLS', '1.1.0');
require $upsites . 'customizer-controls/customizer-controls.php';

/* US_CUSTOMIZER_REGISTER */
define('US_CUSTOMIZER_REGISTER', '1.1.0');
require $upsites . 'customizer-register/customizer-register.php';

/* US_COMMENTS */
define('US_COMMENTS', '1.1.0');
require $upsites . 'comments/comments.php';

/* US_PAGINATION */
define('US_PAGINATION', '1.1.0');
require $upsites . 'pagination/pagination.php';

/* add_action('wp_footer', function () { ?>
  <style>
    #block-copyright {
      background-color: #f4f4f4;
    }
    #block-copyright .container-copyright {
      max-width: 1200px;
      padding: 20px 20px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
    }
    #block-copyright .container-copyright p{
      font-size: 12px;
      color: #7E7E7E;
    }
  </style>
  <div id="block-copyright">
    <div class="container-copyright">
      <p>© <?= date('Y') ?> TODOS OS DIREITOS RESERVADOS – CNPJ: 25.139.884/0001-90</p>
      <p><a rel="dofollow" href="https://upsites.digital/" target="_blank" runtime_url="https://upsites.digital/" type="url">Criação de sites por UpSites</a></p>
    </div>
  </div>
<?php }); */

add_action('wp_head', function () { 
  if(!is_single()) {
    ?>
      <meta name="developer" content="UpSites - https://upsites.digital/">
    <?php 
  } else {
    $author_name = get_the_author_meta('display_name', get_post()->post_author);
    ?>
      <meta name="developer" content="UpSites - https://upsites.digital/">
      <meta name="author" content="<?= esc_attr($author_name) ?>">
      <meta property="article:author" content="<?= esc_attr($author_name) ?>">
      <meta property="article:published_time" content="<?= get_the_date('c') ?>">
      <meta property="article:modified_time" content="<?= get_the_modified_date('c') ?>">
    <?php
  }
}, 1, 20);


class WPDocs_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * Adds classes to the unordered list sub-menus.
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param array  $args   An array of arguments. @see wp_nav_menu()
	 */
	function start_lvl( &$output, $depth = 0, $args = array() ) {
		// Depth-dependent classes.
		$indent = ( $depth > 0  ? str_repeat( "\t", $depth ) : '' ); // code indent
		$display_depth = ( $depth + 1); // because it counts the first submenu as 0
		$classes = array(
			'sub-menu',
			( $display_depth % 2  ? 'menu-odd' : 'menu-even' ),
			( $display_depth >=2 ? 'sub-sub-menu' : '' ),
			'menu-depth-' . $display_depth
		);
		$class_names = implode( ' ', $classes );

		// Build HTML for output.
		$output .= "\n" . $indent . '<ul class="' . $class_names . '">' . "\n";
	}

	/**
	 * Start the element output.
	 *
	 * Adds main/sub-classes to the list items and links.
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param object $item   Menu item data object.
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param array  $args   An array of arguments. @see wp_nav_menu()
	 * @param int    $id     Current item ID.
	 */
	function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth > 0 ? str_repeat( "\t", $depth ) : '' ); // code indent

		// Depth-dependent classes.
		$depth_classes = array(
			( $depth == 0 ? 'main-menu-item' : 'sub-menu-item' ),
			( $depth >=2 ? 'sub-sub-menu-item' : '' ),
			( $depth % 2 ? 'menu-item-odd' : 'menu-item-even' ),
			'menu-item-depth-' . $depth
		);
		$depth_class_names = esc_attr( implode( ' ', $depth_classes ) );

		// Passed classes.
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$class_names = esc_attr( implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item ) ) );
		$has_children = in_array( 'menu-item-has-children', $classes );
		$is_open = $has_children && ( in_array( 'current-menu-ancestor', $classes ) || in_array( 'current-menu-parent', $classes ) );

		// Build HTML.
		$output .= $indent . '<li id="nav-menu-item-'. $item->ID . '" class="' . $depth_class_names . ' ' . $class_names . ( $is_open ? ' open' : '' ) . '">';

		// Link attributes.
		$attributes  = ! empty( $item->attr_title ) ? ' title="'  . esc_attr( $item->attr_title ) .'"' : '';
		$attributes .= ! empty( $item->target )     ? ' target="' . esc_attr( $item->target     ) .'"' : '';
		$attributes .= ! empty( $item->xfn )        ? ' rel="'    . esc_attr( $item->xfn        ) .'"' : '';
		$attributes .= ! empty( $item->url )        ? ' href="'   . esc_attr( $item->url        ) .'"' : ' href="#"';
		$attributes .= ' class="menu-link ' . ( $depth > 0 ? 'sub-menu-link' : 'main-menu-link' ) . '"';

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		// O menu desktop é cadastrado em caixa alta; no mobile o texto fica em caixa normal
		if ( $title === mb_strtoupper( $title, 'UTF-8' ) ) {
			$title = mb_strtolower( $title, 'UTF-8' );
			$title = mb_strtoupper( mb_substr( $title, 0, 1, 'UTF-8' ), 'UTF-8' ) . mb_substr( $title, 1, null, 'UTF-8' );
			$title = preg_replace( array( '/\bseo\b/iu', '/\bwordpress\b/iu' ), array( 'SEO', 'WordPress' ), $title );
		}

		// Ícone cadastrado no item de menu (Aparência > Menus, campo ACF "Ícone (menu mobile)")
		$icon = function_exists( 'get_field' ) ? get_field( 'menu_icon_image', $item->ID ) : '';
		$icon_html = '';
		$icon_url = $icon ? wp_get_attachment_image_url( $icon, 'full' ) : '';
		if ( $icon_url ) {
			$icon_html = '<div class="box-icon"><img class="icon" src="' . esc_url( $icon_url ) . '" width="20" height="20" alt="" loading="lazy"></div>';
		} elseif ( preg_match( '/^[\w-]+$/', trim( (string) $item->description ) ) ) {
			// Sem imagem cadastrada: usa o ícone do sprite indicado na descrição do item (formato antigo)
			$sprite_fill = in_array( trim( $item->description ), array( 'home', 'blog', 'chatbot', 'loja-virtual', 'ray', 'star-port' ) ) ? ' fill' : '';
			$icon_html = '<div class="box-icon sprite' . $sprite_fill . '"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#' . esc_attr( trim( $item->description ) ) . '"></use></svg></div>';
		}

		// Item com submenu ganha um botão de toggle próprio, fora do link
		$arrow = $has_children ? '' : '<i class="fa fa-angle-right" aria-hidden="true"></i>';
		$toggle = $has_children ? '<button type="button" class="submenu-toggle" aria-expanded="' . ( $is_open ? 'true' : 'false' ) . '" aria-label="' . esc_attr( 'Abrir submenu ' . wp_strip_all_tags( $title ) ) . '"><i class="fa fa-angle-right" aria-hidden="true"></i></button>' : '';

		// Build HTML output and pass through the proper filter.
		$item_output = sprintf( '%1$s<a%2$s>%3$s<span class="label">%4$s%5$s%6$s</span>%7$s</a>%8$s%9$s',
			$args->before,
			$attributes,
			$icon_html,
			$args->link_before,
			$title,
			$args->link_after,
			$arrow,
			$toggle,
			$args->after
		);
		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}


/* basic shortcode */
function calltoaction($atts = [])
{
  ob_start();
  $link_budgets    		    = get_theme_mod('US_link_budgets');
  $slug = get_post_field( 'post_name', get_post() );
  $title = 'Precisando de um site profissional?';
  if(isset($atts["title"])) {
    $title = $atts["title"];
  }
  $text = 'Descubra quanto custa o seu site';
  if(isset($atts["text"])) {
    $text = $atts["text"];
  }
?>
<div class="box-banner-calltoaction">
  <div class="item">
    <p class="cta-title"><?= $title ?></p>
    <p><?= $text ?></p>
    <a rel="dofollow" target="_blank" href="<?= $link_budgets ?>?origin=<?= $slug ?>" class="btnBudgets">
      <svg class="icon">
        <use xlink:href="<?= get_template_directory_uri() ?>/assets/img/icons.svg#ray"></use>
      </svg>
      Peça um Orçamento
    </a>
  </div>
  <div class="image">
    <img src="<?= get_template_directory_uri() ?>/assets/img/box-banner-calltoaction.svg" alt="">
  </div>
</div>
<?php
  return ob_get_clean();
}
add_shortcode('calltoaction', 'calltoaction');
/* end:basic shortcode */

add_filter( 'rank_math/json_ld', function( $data, $jsonld ) {
  if (isset( $data['publisher'] ) ) {
      unset( $data['publisher'] );
  }
  unset($data['place']);
  unset($data['WebSite']);
  unset($data['WebPage']);
  unset($data['webpage']);
  unset($data['ImageObject']);
  unset($data['ProfilePage']);
  unset($data['primaryImage']);
  unset($data['BreadcrumbList']);
  unset($data['BlogPosting']);
  return $data;
}, 99, 2);


add_filter('script_loader_tag', 'US_remove_type_attr', 10, 2);

function US_remove_type_attr($tag, $handle) {
  if (preg_match("/id=['\"]jquery-core-js['\"]/", $tag)) {
    return preg_replace( "/type=['\"]text\/(javascript|css)['\"]/", '', $tag );
  } else {
    return $tag;
  }
}

/**
 * Adia (defer) o JS do plugin CleanTalk (Anti-Spam by CleanTalk / "apbct") —
 * ele não é instalado neste ambiente local, então isto não roda/testa aqui.
 * Achado real via Lighthouse em produção: ~20KB de apbct-public-bundle.min.js
 * bloqueando a renderização, no meio do caminho crítico de LCP. `defer` ainda
 * roda o script antes de qualquer interação do usuário (e antes de
 * DOMContentLoaded), então não deveria comprometer a detecção de bot/spam —
 * mas valide em produção após o deploy antes de considerar resolvido.
 */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
  if (stripos($handle, 'apbct') !== false || stripos($src, 'cleantalk') !== false || stripos($src, 'apbct') !== false) {
    if (strpos($tag, ' defer') === false && strpos($tag, ' async') === false) {
      $tag = str_replace(' src=', ' defer src=', $tag);
    }
  }
  return $tag;
}, 10, 3);

add_filter( 'acf/fields/wysiwyg/toolbars' , 'my_toolbars'  );
function my_toolbars( $toolbars )
{
    $toolbars['Very Simple' ] = array();
    $toolbars['Very Simple' ][1] = array('bold' , 'bullist' );
    return $toolbars;
}




function get_load_segment() {
  check_ajax_referer('nonce', 'nonce');

  // Só as landings de segmento, filtradas pela categoria delas
  $ajaxpostsArgs = array(
    'post_type' => 'landings',
    'posts_per_page' => -1,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $ajaxpostsArgs['tax_query'] = array();
  $cat = US_post_slug('cat', 'all');
  if ($cat !== 'all') {
      array_push($ajaxpostsArgs['tax_query'], array(
        'taxonomy' => 'categories_landings',
        'field' => 'slug',
        'terms' => $cat
      ));
  }

  $ajaxposts = new WP_Query($ajaxpostsArgs);
  $response = '';

  if($ajaxposts->have_posts()) {
    while($ajaxposts->have_posts()) : $ajaxposts->the_post();
      $response .= '<a href="' . esc_url(get_the_permalink()) . '" class="item">
                <div class="box-icon" style="background-color: '. esc_attr(get_field('cor_seglanding')) . ';">
                  ' . wp_get_attachment_image(get_field('icone_seglanding'), 'full') . '
                </div>
                <h3>Site para ' . esc_html(get_field('texto_seglanding')) . '</h3>
              </a>';
    endwhile;
    wp_reset_postdata();
  }

  echo $response;
  exit;
}
add_action('wp_ajax_get_load_segment', 'get_load_segment');
add_action('wp_ajax_nopriv_get_load_segment', 'get_load_segment');


function custom_mime_types($mimes) {
    $mimes['woff'] = 'font/woff';
    $mimes['woff2'] = 'font/woff2';
    $mimes['ttf'] = 'font/ttf';
    $mimes['otf'] = 'font/otf';

    return $mimes;
}
add_filter('upload_mimes', 'custom_mime_types');

// O finfo do PHP detecta fontes com MIME variado (font/sfnt, application/octet-stream...),
// o que faz o WordPress recusar o upload; para fontes, confia na extensão
function custom_font_filetype($data, $file, $filename, $mimes) {
  if (empty($data['ext'])) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (in_array($ext, array('woff', 'woff2', 'ttf', 'otf'), true)) {
      $filetype = wp_check_filetype($filename, $mimes);
      if ($filetype['ext']) {
        $data['ext'] = $filetype['ext'];
        $data['type'] = $filetype['type'];
      }
    }
  }
  return $data;
}
add_filter('wp_check_filetype_and_ext', 'custom_font_filetype', 10, 4);

// Valida o link do Google Fonts dos cases: o Google responde 400 para fonte ou peso
// inexistente e o navegador cai na fonte padrão sem nenhum aviso
function US_validate_google_font_url($valid, $value) {
  if ($valid !== true || empty($value)) {
    return $valid;
  }
  if (parse_url($value, PHP_URL_HOST) !== 'fonts.googleapis.com') {
    return $valid;
  }
  $response = wp_remote_get($value, array('timeout' => 10));
  if (is_wp_error($response)) {
    return $valid;
  }
  if (wp_remote_retrieve_response_code($response) !== 200) {
    return 'O Google Fonts recusou esse link: a fonte não existe no Google ou algum peso (wght) não está disponível para ela.';
  }
  return $valid;
}
add_filter('acf/validate_value/key=field_692725f57e967', 'US_validate_google_font_url', 10, 2);


add_filter('trp_flags_path', 'trpc_flags_path', 10, 2);
function trpc_flags_path($original_flags_path, $language_code)
{

  // only change the folder path for the following languages:
  $languages_with_custom_flags = array('en_US', 'pt_BR', 'es_ES');

  if (in_array($language_code, $languages_with_custom_flags)) {
    return get_stylesheet_directory_uri() . '/assets/img/flags/';
  } else {
    return $original_flags_path;
  }
}


/*add_filter('rank_math/frontend/robots', function ($robots) {
  if (is_page_template( 'template-pages/budgets.php' )) {
    return ['index' => 'noindex', 'follow' => 'follow'];
  }
  return $robots;
});*/


add_filter( 'user_contactmethods', function( $methods ) {
    $methods['linkedin'] = 'LinkedIn URL';
    return $methods;
});



function US_set_post_like($postID)
{
  $count_key = 'US_post_like_count';
  $count = get_post_meta($postID, $count_key, true);
  if ($count == '') {
    $count = 0;
    delete_post_meta($postID, $count_key);
    add_post_meta($postID, $count_key, '1');
  } else {
    $count++;
    update_post_meta($postID, $count_key, $count);
  }
}
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);

function get_load_like() {
  check_ajax_referer('nonce', 'nonce');

  $id = $_POST['id'];
  
  US_set_post_like(intval($id));
  echo get_post_meta(intval($id), 'US_post_like_count', true);
  exit;
}
add_action('wp_ajax_get_load_like', 'get_load_like');
add_action('wp_ajax_nopriv_get_load_like', 'get_load_like');

// página do glossário achada pelo template, pois o slug muda entre ambientes (glossario / glossarios)
function US_glossary_page() {
  static $page = null;
  if ($page === null) {
    $pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'template-pages/glossary.php', 'number' => 1));
    $page = $pages ? $pages[0] : false;
  }
  return $page;
}

// páginas antigas do glossário (por temas e busca) agora são modos do template glossary.php
add_action('template_redirect', function () {
  global $wp;
  $slug = basename($wp->request);
  if (!in_array($slug, array('glossary-theme', 'glossario-tema', 'glossario-search')) || !(is_page($slug) || is_404())) {
    return;
  }

  if (!US_glossary_page()) {
    return;
  }
  $url = get_permalink(US_glossary_page());
  if ($slug == 'glossario-search') {
    if (!empty($_GET['search'])) {
      $url = add_query_arg('search', rawurlencode(wp_unslash($_GET['search'])), $url);
    }
  } else {
    $url = add_query_arg('view', 'temas', $url);
  }
  wp_safe_redirect($url, 301);
  exit;
});