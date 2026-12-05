<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});


add_action('pre_get_posts', function ($q) {
  if (is_admin() || !$q->is_main_query()) {
    return;
  }
  if ($q->is_search()) {
    if (!empty($_GET['post_type']) && $_GET['post_type'] === 'produkty') {
      $q->set('post_type', 'produkty');
    }
  }

  // Lista uroczystości (archiwum i kategoria): wszystkie wpisy na jednej stronie, w kolejności z pola „Kolejność” (menu_order)
  if ($q->is_post_type_archive('offer') || $q->is_tax('offer_category')) {
    $q->set('posts_per_page', -1);
    $q->set('orderby', ['menu_order' => 'ASC', 'title' => 'ASC']);
  }
});


/*--- BREACRUMB SEPARATOR ---*/
add_filter( 'woocommerce_breadcrumb_defaults', function ( $defaults ) {
    // Opakowujemy separator w element <span> z własną klasą CSS.
    $defaults['delimiter'] = '<span class="__separator">•</span>';
    return $defaults;
} );



/**
 * Override WooCommerce Coming Soon template
 */
add_filter('woocommerce_coming_soon_template', function ($template) {
    $custom_template = get_theme_file_path('resources/views/patterns/coming-soon.php');
    
    if (file_exists($custom_template)) {
        return $custom_template;
    }
    
    return $template;
});

/*--- Wyłączenie domyślnego canonical z rdzenia WP — własny, szerszy canonical jest w layouts/app.blade.php ---*/
remove_action('wp_head', 'rel_canonical');

/*--- ROBOTS.TXT: jawne dopuszczenie botów AI (sitemap dodaje już rdzeń WP) ---*/
add_filter('robots_txt', function ($output) {
    $output .= "\nUser-agent: GPTBot\nAllow: /\n";
    $output .= "\nUser-agent: ClaudeBot\nAllow: /\n";
    $output .= "\nUser-agent: PerplexityBot\nAllow: /\n";

    return $output;
});

/*--- CHANGE EDIT SECTION ---*/


add_filter('gettext', function ($translated, $text, $domain) {
    if (
        is_admin() &&
        $text === 'Open expanded editor'
    ) {
        return 'Edytuj sekcję';
    }

    return $translated;
}, 10, 3);


add_filter('acf/blocks/default_expanded_editor_button_text', function () {
    return 'Edytuj sekcję';
});
/*--- CATERING (CF7) ---*/

/**
 * [catering-summary] w mailu CF7: pozycje z ukrytego pola catering-order przeliczone cenami ze strony opcji „Catering”.
 */
add_filter('wpcf7_special_mail_tags', function ($output, $name, $html) {
    if ($name !== \App\Support\Catering::SUMMARY_TAG) {
        return $output;
    }

    $submission = \WPCF7_Submission::get_instance();
    $order = $submission ? (string) $submission->get_posted_data(\App\Support\Catering::ORDER_FIELD) : '';

    return \App\Support\Catering::summary($order, (bool) $html);
}, 10, 3);

/**
 * Formularz z polem catering-order nie przejdzie bez co najmniej jednej poprawnej pozycji (walidacja po stronie serwera).
 */
add_filter('wpcf7_validate', function ($result, $tags) {
    foreach ($tags as $tag) {
        if ($tag->name !== \App\Support\Catering::ORDER_FIELD) {
            continue;
        }

        $order = isset($_POST[$tag->name]) ? sanitize_text_field(wp_unslash($_POST[$tag->name])) : '';

        if (!\App\Support\Catering::lines($order)) {
            $result->invalidate($tag, __('Wybierz co najmniej jedną pozycję cateringu.', 'sage'));
        }
    }

    return $result;
}, 10, 2);
