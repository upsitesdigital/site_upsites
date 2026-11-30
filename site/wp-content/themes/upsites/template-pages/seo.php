<?php
/*
Template Name: SEO
Template Post Type: services, page
*/
get_header();


?>
  <!-- main -->
  <main id="main">
    <!-- slideFull -->
    <?php if(get_field('desativar_seccao_toppage') !== 'inativo') { ?>
    <section class="slideFull">
      <div class="container">
        <div class="grid">
          <div class="text">
            <?php 
              if(get_field('subtitulo_toppage')) {
                echo '<div class="tag noBox" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s"><h1>' . get_field('subtitulo_toppage') . '</h1></div>';
              }
              if(get_field('titulo_toppage')) {
                echo '<h2 data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('titulo_toppage') . '</h2>';
              }
              if(get_field('texto_toppage')) {
                echo '<p data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">' . get_field('texto_toppage') . '</p>';
              }
              if(get_field('texto_botao_toppage')) {
                echo '<div data-scroll-reveal="enter bottom move 50px over 0.6s after 0.5s"><a rel="dofollow" href="' . get_field('link_botao_toppage') . '" class="btnBudgets"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#ray"></use></svg> ' . get_field('texto_botao_toppage') . '</a></div>';
              }
            ?>
          </div>
          <div class="image" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.7s">
            <?php 
              if(get_field('imagem_toppage')) {
                echo wp_get_attachment_image(get_field('imagem_toppage'), 'full');
              }
            ?>
          </div>
        </div>
      </div>
    </section>
    <?php } ?>
    <!-- end:slideFull -->

    <!-- howToWork -->
    <?php if(get_field('desativar_seccao_howtowork4') !== 'inativo') { ?>
    <section class="howToWork big">
      <div class="container relative">
        <?php 
          if(get_field('subtitulo_howtowork4')) {
            echo '<h3 class="subtitle" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('subtitulo_howtowork4') . '</h3>';
          }
          if(get_field('titulo_howtowork4')) {
            echo '<h2 data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('titulo_howtowork4') . '</h2>';
          }
          if( have_rows('box_howtowork4') ):
            $cont = 1;
            echo '<div class="grid fourCols">';
            while ( have_rows('box_howtowork4') ) : the_row();
              if(get_sub_field('icone')) {
                $image = '<div class="icons">' . wp_get_attachment_image(get_sub_field('icone'), 'full') . '</div>';
              } else {
                $image = '<div class="icons"><svg class="icon clearFill"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#screen"></use></svg></div>';
              }
              echo '<div class="item cols-0' . $cont . ' pbottom-20" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.' . $cont . 's">' . $image . '
                <h3>' . get_sub_field('titulo') . '</h3>
                <p><b>' . get_sub_field('texto') . '</b></p>
              </div>';
              $cont++;
            endwhile;
            echo '</div>';
          endif;
        ?>
      </div>
    </section>
    <?php } ?>
    <!-- end:howToWork -->

    <!-- dados -->
    <?php if(get_field('desativar_seccao_dados') !== 'inativo') { ?>
    <section class="dados">
      <div class="container">
        <?php
          if( have_rows('itens_dados') ):
            $cont = 1;
            echo '<div class="grid fourCols">';
            while ( have_rows('itens_dados') ) : the_row();
              echo '<div class="item" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.' . $cont . 's">
                <h2><strong>' . get_sub_field('numero') . '</strong> ' . get_sub_field('titulo') . '</h2>
                <p>' . get_sub_field('texto') . '</p>
              </div>';
              $cont++;
            endwhile;
            echo '</div>';
          endif;
        ?>
      </div>
    </section>
    <?php } ?>
    <!-- end:dados -->

    <!-- functions -->
    <?php if(get_field('desativar_seccao_func2') !== 'inativo') { ?>
    <section class="functions">
      <div class="container">
        <div class="grid pbottom">
          <div class="image">
            <div class="box" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
              <?php
                if(get_field('imagem_func2')) {
                  echo '<div class="image">' . wp_get_attachment_image(get_field('imagem_func2'), 'full') . '</div>';
                }
                if(get_field('texto2_func2')) {
                  echo '<h3>' . get_field('texto2_func2') . '</h3>';
                }
                if(get_field('texto_botao_func2')) {
                  echo '<a rel="dofollow" href="' . get_field('link_botao_func2') . '" class="btnBudgets"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#ray"></use></svg> ' . get_field('texto_botao_func2') . '</a>';
                }
              ?>
            </div>
          </div>
          <div class="text">
            <?php 
              if(get_field('subtitulo_func2')) {
                echo '<h3 class="subtitle" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('subtitulo_func2') . '</h3>';
              }
              if(get_field('titulo_func2')) {
                echo '<h2 class="small" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('titulo_func2') . '</h2>';
              }
              if(get_field('texto_func2')) {
                echo '<div class="description">' . get_field('texto_func2') . '</div>';
              }
            ?>
            <?php
              if( have_rows('funcionalidades_func2') ):
                echo '<ul>';
                while ( have_rows('funcionalidades_func2') ) : the_row();
                  if(get_sub_field('icone')) {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s">' . wp_get_attachment_image(get_sub_field('icone'), 'full') . '</div>';
                  } else {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#responsive"></use></svg></div>';
                  }
                  echo '<li>' . $image . '
                    <h3 data-scroll-reveal="enter right move 50px over 0.6s after 0.3s">' . get_sub_field('titulo') . '</h3>
                    <p data-scroll-reveal="enter right move 50px over 0.6s after 0.4s">' . get_sub_field('texto') . '</p>
                  </li>';
                endwhile;
                echo '</ul>';
              endif;
            ?>
          </div>
        </div>
      </div>
    </section>
    <?php } ?>
    <!-- end:functions -->

    <!-- functions -->
    <?php if(get_field('desativar_seccao_conseo') !== 'inativo') { ?>
    <section class="functions white left ptop-30 smallp">
      <div class="container">
        <div class="grid">
          <div class="image big">
            <div class="box" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
              <?php
                if(get_field('imagem_conseo')) {
                  echo '<div class="image">' . wp_get_attachment_image(get_field('imagem_conseo'), 'full') . '</div>';
                }
                if(get_field('texto2_conseo')) {
                  echo '<h3>' . get_field('texto2_conseo') . '</h3>';
                }
                if(get_field('texto_botao_conseo')) {
                  echo '<a href="' . get_field('link_botao_conseo') . '" class="btnBudgets"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#ray"></use></svg> ' . get_field('texto_botao_conseo') . '</a>';
                }
              ?>
            </div>
          </div>
          <div class="text">
            <?php 
              if(get_field('subtitulo_conseo')) {
                echo '<h3 class="subtitle" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('subtitulo_conseo') . '</h3>';
              }
              if(get_field('titulo_conseo')) {
                echo '<h2 class="small" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('titulo_conseo') . '</h2>';
              }
              if(get_field('texto_conseo')) {
                echo '<p data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">' . get_field('texto_conseo') . '</p>';
              }
            ?>
            <?php
              if( have_rows('funcionalidades_conseo') ):
                echo '<ul class="green small">';
                while ( have_rows('funcionalidades_conseo') ) : the_row();
                  if(get_sub_field('icone')) {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s">' . wp_get_attachment_image(get_sub_field('icone'), 'full') . '</div>';
                  } else {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#responsive"></use></svg></div>';
                  }
                  echo '<li>' . $image . '
                    <h3 data-scroll-reveal="enter right move 50px over 0.6s after 0.3s">' . get_sub_field('titulo') . '</h3>
                    <p data-scroll-reveal="enter right move 50px over 0.6s after 0.4s">' . get_sub_field('texto') . '</p>
                  </li>';
                endwhile;
                echo '</ul>';
              endif;
            ?>
          </div>
        </div>
      </div>
    </section>
    <?php } ?>
    <!-- end:functions -->

    <!-- clients -->
    <?php
      // grupo ACF "Casos de sucesso SEO"; os textos fixos valem até a página ser salva com os campos
      $args = array(
        'subtitle' => get_field('subtitulo_clientsseo') ?: 'CONSULTORIA SEO',
        'titulo' => get_field('titulo_clientsseo') ?: 'CASOS DE SUCESSO SEO',
        'text' => get_field('texto_clientsseo') ?: 'Veja alguns dos resultados incríveis de nossos clientes com a consultoria de SEO.',
        'testimonySlide' => get_field('exibir_depoimentos_clientsseo') ? NULL : 'false',
        'google' => get_field('exibir_google_clientsseo') ? NULL : 'false',
        // grupo ACF "Textos fixos SEO"; o partial usa os textos atuais quando o campo está vazio
        'ariaPrev' => get_field('aria_anterior_clients_textosseo'),
        'ariaNext' => get_field('aria_proximo_clients_textosseo'),
        'notaGoogle' => get_field('nota_google_textosseo'),
        'altEstrela' => get_field('alt_estrela_textosseo'),
      );
      get_template_part( 'template-parts/inc','clients', $args ); ?>
    <!-- end:clients -->
    
    <?php if(get_field('desativar_seccao_slide') !== 'inativo') { ?>
    <div class="slide-grafics" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
      <div class="container-small">
        <div class="box-slide">
          <?php
            if( have_rows('imagens_slide') ):
              while ( have_rows('imagens_slide') ) : the_row();
                echo '<div class="item">';
                  echo wp_get_attachment_image(get_sub_field('imagem'), 'full');
                  echo '<div class="text">'.get_sub_field('titulo').'</div>';
                echo '</div>';
              endwhile;
            endif;
          ?>
        </div>
        <a rel="dofollow" href="#" class="prev" aria-label="<?= esc_attr(get_field('aria_anterior_slide_textosseo') ?: 'Slide anterior') ?>">
          <svg class="icon">
            <use xlink:href="<?= get_template_directory_uri() ?>/assets/img/icons.svg#arrow"></use>
          </svg>
        </a>
        <a rel="dofollow" href="#" class="next" aria-label="<?= esc_attr(get_field('aria_proximo_slide_textosseo') ?: 'Próximo slide') ?>">
          <svg class="icon">
            <use xlink:href="<?= get_template_directory_uri() ?>/assets/img/icons.svg#arrow"></use>
          </svg>
        </a>
      </div>
      <div class="box-dots"></div>
    </div>
    <?php } ?>

    <!-- functions -->
    <?php if(get_field('desativar_seccao_otimseo') !== 'inativo') { ?>
    <section class="functions ptop">
      <div class="container">
        <div class="grid">
          <div class="image" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
            <div class="box">
              <?php
                if(get_field('imagem_otimseo')) {
                  echo '<div class="image">' . wp_get_attachment_image(get_field('imagem_otimseo'), 'full') . '</div>';
                }
                if(get_field('texto2_otimseo')) {
                  echo '<h3>' . get_field('texto2_otimseo') . '</h3>';
                }
                if(get_field('texto_botao_otimseo')) {
                  echo '<a rel="dofollow" href="' . get_field('link_botao_otimseo') . '" class="btnBudgets"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#ray"></use></svg> ' . get_field('texto_botao_otimseo') . '</a>';
                }
              ?>
            </div>
          </div>
          <div class="text">
            <?php 
              if(get_field('subtitulo_otimseo')) {
                echo '<h3 class="subtitle" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('subtitulo_otimseo') . '</h3>';
              }
              if(get_field('titulo_otimseo')) {
                echo '<h2 data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('titulo_otimseo') . '</h2>';
              }
              if(get_field('texto_otimseo')) {
                echo '<p class="small" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">' . get_field('texto_otimseo') . '</p>';
              }
            ?>
            <?php
              if( have_rows('funcionalidades_otimseo') ):
                echo '<ul>';
                while ( have_rows('funcionalidades_otimseo') ) : the_row();
                  if(get_sub_field('icone')) {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s">' . wp_get_attachment_image(get_sub_field('icone'), 'full') . '</div>';
                  } else {
                    $image = '<div class="icons" data-scroll-reveal="enter right move 50px over 0.6s after 0.2s"><svg class="icon"><use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#responsive"></use></svg></div>';
                  }
                  $class = get_sub_field('item_pequeno') == 1 ? ' class="small"' : '' ;
                  echo '<li '. $class . '>' . $image . '
                    <h3 data-scroll-reveal="enter right move 50px over 0.6s after 0.3s">' . get_sub_field('titulo') . '</h3>
                    <p data-scroll-reveal="enter right move 50px over 0.6s after 0.4s">' . get_sub_field('texto') . '</p>
                  </li>';
                endwhile;
                echo '</ul>';
              endif;
            ?>
          </div>
        </div>

        <div class="recovery-penalties">
          <?php 
            if(get_field('titulo_recpen')) {
              echo '<h2 data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('titulo_recpen') . '</h2>';
            }
            if(get_field('texto_recpen')) {
              echo '<p data-scroll-reveal="enter bottom move 50px over 0.6s after 0.3s">' . get_field('texto_recpen') . '</p>';
            }
          ?>

          <!-- a rel="dofollow" href="#" class="prev">
            <svg class="icon">
              <use xlink:href="<?= get_template_directory_uri() ?>/assets/img/icons.svg#arrow"></use>
            </svg>
          </a>
          <a rel="dofollow" href="#" class="next">
            <svg class="icon">
              <use xlink:href="<?= get_template_directory_uri() ?>/assets/img/icons.svg#arrow"></use>
            </svg>
          </a -->
          <?php
            if( have_rows('box_slide_recpen') ):
              $cont = 1;
              echo '<div class="recovery-penalties-slide"><div class="grid-slide">';
              while ( have_rows('box_slide_recpen') ) : the_row();
                echo '<div class="item" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.'.$cont.'s">
                  <div class="icons">
                    <svg class="icon clearFill">
                      <use xlink:href="' . get_template_directory_uri() . '/assets/img/icons.svg#check"></use>
                    </svg>
                  </div>
                  <p class="mtop-10">' . get_sub_field('texto') . '</p>
                </div>';
                $cont++;
              endwhile;
              echo '</div></div>';
            endif;
          ?>
          <?php 
            if(get_field('texto_abaixo_dos_box_recpen')) {
              echo '<p data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">' . get_field('texto_abaixo_dos_box_recpen') . '</p>';
            }
          ?>
        </div>
      </div>
    </section>
    <?php } ?>
    <!-- end:functions -->

    <!-- faq -->
    <?php 
    // campo de taxonomia pode vir como objeto ou ID; vazio usa a categoria "seo"
    $faq_categoria = get_field('categoria_faq_textosseo');
    $faq_categoria = $faq_categoria ? get_term($faq_categoria, 'categories_faqs') : null;
    $args = array(
      'type' => ($faq_categoria && !is_wp_error($faq_categoria)) ? $faq_categoria->slug : 'seo',
    );
    // subtítulo e título próprios da página; vazio usa os textos da Home
    if (get_field('subtitulo_faq_textosseo')) {
      $args['title'] = get_field('subtitulo_faq_textosseo');
    }
    $args['heading'] = get_field('titulo_faq_textosseo');
    get_template_part( 'template-parts/inc','faqs', $args ); ?>
    <!-- end:faq -->

    <!-- formRequestQuote -->
    <?php if(get_field('desativar_seccao_requestquote') !== 'inativo') { ?>
    <section id="contato" class="formRequestQuote" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
      <div class="container">
        <div class="grid">
          <div class="text">
            <?php 
              if(get_field('subtitulo_requestquote')) {
                echo '<h3 class="subtitle">' . get_field('subtitulo_requestquote') . '</h3>';
              }
              if(get_field('titulo_requestquote')) {
                echo '<h2>' . get_field('titulo_requestquote') . '</h2>';
              }
              if(get_field('texto_requestquote')) {
                echo '<p>' . get_field('texto_requestquote') . '</p>';
              }
              if(get_field('imagem_requestquote')) {
                echo wp_get_attachment_image(get_field('imagem_requestquote'), 'full');
              }
            ?>
          </div>
          <div class="form">
            <?= do_shortcode(get_field('formulario_requestquote')) ?>
          </div>
        </div>

      </div>
    </section>
    <?php } ?>
    <!-- end:formRequestQuote -->

    <!-- featuredArticles -->
    <?php $args = array(
      'idpage' => get_the_ID(),
      'ids' => get_field('selecionar_posts'),
      'textoBotao' => get_field('texto_botao_articles_textosseo'),
      'ariaBotao' => get_field('aria_botao_articles_textosseo'),
    );
    get_template_part( 'template-parts/inc','articles',$args ); ?>
    <!-- end:featuredArticles -->

  </main>
  <!-- end:main -->
<?php get_footer(); ?>




