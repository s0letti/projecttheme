<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $layout = get_row_layout();
  $opts = [
    'name'       => $layout,
    'container'  => in_array($layout, ['carousel_w', 'c_hormonal', 'c_non_hormonal', 'footer'], true) ? 'none' : (get_sub_field('container') ?: 'container-lg'),
    'padding_y'  => $layout === 'footer' ? 'py-0' : (get_sub_field('padding_y') ?: 'py-5'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'hero':
      get_template_part('template-parts/flex/layout', 'hero'); break;

    case 'hero_logo':
      get_template_part('template-parts/flex/layout', 'hero-logo'); break;

    case 'quote':
      get_template_part('template-parts/flex/layout', 'quote'); break;

    case 'how_it_works':
      get_template_part('template-parts/flex/layout', 'how-it-works'); break;

    case 'calendarl':
      get_template_part('template-parts/flex/layout', 'calendarl'); break;

    case 'cycle_counter':
      get_template_part('template-parts/flex/layout', 'cycle-counter'); break;

    case 'htsy':
      get_template_part('template-parts/flex/layout', 'htsy'); break;

    case 'body_mind':
      get_template_part('template-parts/flex/layout', 'body-mind'); break;

    case 'footer':
      get_template_part('template-parts/flex/layout', 'footer'); break;

    case 'button':
      get_template_part('template-parts/flex/layout', 'button'); break;

    case 'mood':
      get_template_part('template-parts/flex/layout', 'mood'); break;

    case 'activities':
      get_template_part('template-parts/flex/layout', 'activities'); break;

    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'text_img':
      get_template_part('template-parts/flex/layout', 'text-img'); break;

    case 'c_hormonal':
      get_template_part('template-parts/flex/layout', 'c-hormonal'); break;

    case 'c_non_hormonal':
      get_template_part('template-parts/flex/layout', 'c-non-hormonal'); break;

    case 'contraction_possibilities':
      get_template_part('template-parts/flex/layout', 'contraction-possibilities'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'carousel_w':
      get_template_part('template-parts/flex/layout', 'carousel-w'); break;

    case 'carousel_nav':
      get_template_part('template-parts/flex/layout', 'carousel-nav'); break;

    case 'carousel_w_intro':
      get_template_part('template-parts/flex/layout', 'text-block'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'contractions':
      get_template_part('template-parts/flex/layout', 'contractions'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;