<?php
/**
 * Article anatomy (2.96.10): the pieces a single article adds to what the
 * template already prints (breadcrumbs, standfirst, date, reading time, last
 * updated, contents, notes, citation, related articles and further reading).
 *
 *   [abr_answer_box]    "In short": the key points near the top, from the Key
 *                       points and review box or from summary="" points="".
 *   the_content 12      the answer box before the text, and the mid-article
 *                       next step before the third section. An article with
 *                       no Pullquote block is given one from its own text.
 *   [abr_last_reviewed] the review note, styled like the Citation box.
 *   render_block        tables scroll as named regions on a phone.
 *
 * A next step is only ever keep reading, check the sources or ask a question.
 * Nothing here prints the owner's name; it stays in the JSON-LD alone.
 *
 * @package Abrahamic
 */

defined( 'ABSPATH' ) || exit;

/**
 * The article a piece is about: the queried post, when it is not behind a password.
 *
 * @return WP_Post|null
 */
function abr_article_post() {
	if ( ! is_singular( 'post' ) ) {
		return null;
	}
	$post = get_queried_object();
	return ( $post instanceof WP_Post && '' === $post->post_password ) ? $post : null;
}

/**
 * Whether a the_content call is the main text of the queried article.
 *
 * @return bool
 */
function abr_article_is_main() {
	$post = abr_article_post();
	return $post && ! is_admin() && ! is_feed() && is_main_query() && ! doing_filter( 'get_the_excerpt' ) && (int) get_the_ID() === $post->ID;
}

/**
 * Key points from text: one a line, or separated by ";;".
 *
 * @param string $text Text.
 * @return string[]
 */
function abr_article_points( $text ) {
	return array_values( array_filter( array_map( 'trim', (array) preg_split( '/\r\n|\r|\n|\s*;;\s*/', (string) $text ) ), 'strlen' ) );
}

/**
 * Whether the answer box shows on a post: the switch is on and the post has
 * key points, or carries its own [abr_answer_box] with text.
 *
 * @param WP_Post $post Post.
 * @return bool
 */
function abr_article_answer_shows( $post ) {
	// A post behind a password shows none of its text, the box included.
	if ( ! $post instanceof WP_Post || '' !== $post->post_password || ! abr_get_option( 'article_answer' ) ) {
		return false;
	}
	if ( abr_article_points( get_post_meta( $post->ID, '_abr_takeaways', true ) ) ) {
		return true;
	}
	// A box placed in the text shows only with a summary or a point left after
	// the split; an escaped [[abr_answer_box]] prints as text.
	if ( preg_match_all( '/(?<!\[)\[abr_answer_box(\s[^\]]*)?\]/', (string) $post->post_content, $found ) ) {
		foreach ( $found[1] as $raw ) {
			$atts = (array) shortcode_parse_atts( trim( (string) $raw ) );
			if ( '' !== trim( (string) ( $atts['summary'] ?? '' ) ) || abr_article_points( $atts['points'] ?? '' ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * [abr_answer_box summary="" points=""]: "In short", near the top. Without
 * attributes it lists the article's key points.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function abr_article_answer_box( $atts = array() ) {
	$post = abr_article_post();
	if ( ! $post || ! abr_get_option( 'article_answer' ) ) {
		return '';
	}
	$atts    = shortcode_atts(
		array(
			'summary' => '',
			'points'  => '',
		),
		$atts,
		'abr_answer_box'
	);
	$summary = trim( (string) $atts['summary'] );
	$points  = abr_article_points( $atts['points'] );
	if ( '' === $summary && ! $points ) {
		$points = abr_article_points( get_post_meta( $post->ID, '_abr_takeaways', true ) );
	}
	if ( '' === $summary && ! $points ) {
		return '';
	}
	// Each box gets its own heading id, so two on one page stay valid.
	static $count = 0;
	++$count;
	$hid = 1 === $count ? 'abr-answer-title' : 'abr-answer-title-' . $count;
	$out = '<section class="abr-answer" aria-labelledby="' . $hid . '"><h2 id="' . $hid . '" class="abr-answer__title">' . esc_html__( 'In short', 'abrahamic' ) . '</h2>';
	if ( '' !== $summary ) {
		$out .= '<p class="abr-answer__summary">' . esc_html( $summary ) . '</p>';
	}
	if ( $points ) {
		$out .= '<ul class="abr-answer__points"><li>' . implode( '</li><li>', array_map( 'esc_html', $points ) ) . '</li></ul>';
	}
	return $out . '</section>';
}
add_shortcode( 'abr_answer_box', 'abr_article_answer_box' );

/**
 * The next article in the reading path: the next newer one in the article's
 * topic (abr_article_topic()), or, at the end of the path, the one before it.
 *
 * @param WP_Post $post Post.
 * @return array{0:WP_Post,1:string}|null The post and the category name.
 */
function abr_article_path_next( $post ) {
	$cat = abr_article_topic( $post );
	if ( ! $cat ) {
		return null;
	}
	$base = array(
		// The topic itself: a child category is a topic of its own.
		'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_tax_query -- one category, a handful of posts.
			array(
				'taxonomy'         => 'category',
				'field'            => 'term_id',
				'terms'            => (int) $cat->term_id,
				'include_children' => false,
			),
		),
		'post__not_in'        => array( $post->ID ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'abr_hide_unlisted'   => true,
	);
	foreach ( array( array( 'after', 'ASC', 1 ), array( 'before', 'DESC', -1 ) ) as $way ) {
		// Posts at the article's own time come first, ordered by ID.
		$same = get_posts(
			$base + array(
				'posts_per_page' => -1,
				'orderby'        => 'ID',
				'order'          => $way[1],
				'date_query'     => array(
					array(
						'after'     => $post->post_date,
						'before'    => $post->post_date,
						'inclusive' => true,
					),
				),
			)
		);
		foreach ( $same as $candidate ) {
			if ( ( $candidate->ID - $post->ID ) * $way[2] > 0 ) {
				return array( $candidate, $cat->name );
			}
		}
		$next = get_posts(
			$base + array(
				'posts_per_page' => 1,
				'orderby'        => array(
					'date' => $way[1],
					'ID'   => $way[1],
				),
				'date_query'     => array(
					array(
						$way[0]     => $post->post_date,
						'inclusive' => false,
					),
				),
			)
		);
		if ( $next ) {
			return array( $next[0], $cat->name );
		}
	}
	return null;
}

/**
 * The article's topic: the primary category Rank Math records, else its
 * first category other than the default one, else the default one.
 *
 * @param WP_Post $post Post.
 * @return WP_Term|null
 */
function abr_article_topic( $post ) {
	$cats = get_the_category( $post->ID );
	if ( ! $cats ) {
		return null;
	}
	$primary = (int) get_post_meta( $post->ID, 'rank_math_primary_category', true );
	$default = (int) get_option( 'default_category' );
	foreach ( $cats as $cat ) {
		if ( $primary && (int) $cat->term_id === $primary ) {
			return $cat;
		}
	}
	foreach ( $cats as $cat ) {
		if ( (int) $cat->term_id !== $default ) {
			return $cat;
		}
	}
	return $cats[0];
}

/**
 * The mid-article next step: check the notes, the next article in the
 * reading path, and the Contact page for a question.
 *
 * @param WP_Post $post    Post.
 * @param string  $content The text, to see whether it has notes.
 * @return string
 */
function abr_article_next_step( $post, $content ) {
	$items = array();
	if ( false !== strpos( (string) $content, 'id="notes"' ) ) {
		$items[] = sprintf(
			/* translators: %s: link to the notes. */
			esc_html__( 'Check each claim against its source: %s are at the end.', 'abrahamic' ),
			'<a href="#notes">' . esc_html__( 'the notes', 'abrahamic' ) . '</a>'
		);
	}
	$next = abr_article_path_next( $post );
	if ( $next ) {
		$items[] = sprintf(
			/* translators: 1: category name, 2: link to the next article. */
			esc_html__( 'Next in %1$s: %2$s', 'abrahamic' ),
			esc_html( $next[1] ),
			'<a href="' . esc_url( get_permalink( $next[0] ) ) . '">' . esc_html( get_the_title( $next[0] ) ) . '</a>'
		);
	}
	$contact = abr_seed_id( 'page:contact' );
	if ( $contact && 'publish' === get_post_status( $contact ) ) {
		$items[] = sprintf(
			/* translators: %s: link to the Contact page. */
			esc_html__( 'A question about this article? %s.', 'abrahamic' ),
			'<a href="' . esc_url( get_permalink( $contact ) ) . '">' . esc_html__( 'Ask it here', 'abrahamic' ) . '</a>'
		);
	}
	if ( ! $items ) {
		return '';
	}
	return '<aside class="abr-cite abr-next" aria-label="' . esc_attr__( 'Next step', 'abrahamic' ) . '"><p class="abr-next__kicker">' . esc_html__( 'Next step', 'abrahamic' ) . '</p><ul class="abr-next__list"><li>' . implode( '</li><li>', $items ) . '</li></ul></aside>';
}

/**
 * Put a piece of HTML before the third level-two heading of the text, the
 * Notes heading and the title of an "In short" box not counted.
 *
 * @param string $html  Text.
 * @param string $aside Piece to insert.
 * @return string
 */
function abr_article_insert_mid( $html, $aside ) {
	if ( '' === $aside || ! preg_match_all( '#<h2(?![^>]*(?:abr-notes-title|abr-answer__title))[\s>]#i', $html, $found, PREG_OFFSET_CAPTURE ) || count( $found[0] ) < 3 ) {
		return $html;
	}
	$at = (int) $found[0][2][1];
	return substr( $html, 0, $at ) . $aside . substr( $html, $at );
}

/**
 * The sentence to set as a pull quote when the writer has placed none: the
 * first one carrying bold text, otherwise the first from the middle of the
 * article onwards. Only whole sentences of plain body paragraphs count, and
 * never one with a quotation in it. A second, looser pass takes a shorter,
 * longer or dependent sentence when the article has no better one.
 *
 * @param string $content Rendered text.
 * @return string Plain text, or an empty string.
 */
function abr_article_pull_sentence( $content ) {
	// Quotations, boxes, lists and tables are not the article's own running text.
	$body = (string) preg_replace( '#<(blockquote|aside|figure|details|table|ul|ol|nav)\b.*?</\1>#is', '', (string) $content );
	preg_match_all( '#<p(?:\s+class="wp-block-paragraph")?>(.*?)</p>#is', $body, $found );
	$plain = array();
	$bold  = array();
	$loose = array();
	foreach ( $found[1] as $i => $inner ) {
		$inner = (string) preg_replace( '#<sup\b.*?</sup>#is', '', $inner );
		$text  = trim( html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) );
		foreach ( (array) preg_split( '/(?<=[.?!])\s+(?=\p{Lu})/u', $text ) as $sentence ) {
			if ( preg_match( '/^\\p{Lu}[^"\\x{201C}\\x{201D}:]{20,300}[.?!]$/u', (string) $sentence ) ) {
				$loose[] = $sentence;
			}
			if ( ! preg_match( '/^(?!(?:This|These|That|It|He|She|They|Such|Both|Here|His|Her|Their|But|And|So)\b)\p{Lu}[^"\x{201C}\x{201D}:]{60,200}[.?!]$/u', (string) $sentence ) ) {
				continue;
			}
			preg_match_all( '#<(strong|b)\b[^>]*>(.*?)</\1>#is', $inner, $spans );
			foreach ( $spans[2] as $span ) {
				$phrase = trim( html_entity_decode( wp_strip_all_tags( $span ), ENT_QUOTES, 'UTF-8' ) );
				if ( '' !== $phrase && false !== strpos( $sentence, $phrase ) ) {
					$bold[] = $sentence;
					break;
				}
			}
			if ( $i >= (int) floor( count( $found[1] ) / 2 ) ) {
				$plain[] = $sentence;
			}
		}
	}
	return (string) ( $bold[0] ?? $plain[0] ?? $loose[0] ?? '' );
}

/**
 * Give an article without a Pullquote block one, before its second section, or
 * half way through when it has fewer.
 *
 * @param string $content Rendered text.
 * @return string
 */
function abr_article_add_pullquote( $content ) {
	$content = (string) $content;
	if ( false !== strpos( $content, 'wp-block-pullquote' ) ) {
		return $content;
	}
	$sentence = abr_article_pull_sentence( $content );
	if ( '' === $sentence ) {
		return $content;
	}
	$quote = '<figure class="wp-block-pullquote"><blockquote><p>' . esc_html( $sentence ) . '</p></blockquote></figure>';
	if ( preg_match_all( '#<h2(?![^>]*(?:abr-notes-title|abr-answer__title))[\s>]#i', $content, $heads, PREG_OFFSET_CAPTURE ) && count( $heads[0] ) > 1 ) {
		$at = (int) $heads[0][1][1];
	} elseif ( preg_match_all( '#</p>#i', $content, $ends, PREG_OFFSET_CAPTURE ) ) {
		$at = (int) $ends[0][ intdiv( count( $ends[0] ) - 1, 2 ) ][1] + 4;
	} else {
		return $content;
	}
	return substr( $content, 0, $at ) . $quote . substr( $content, $at );
}

add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! abr_article_is_main() ) {
			return $content;
		}
		$post    = abr_article_post();
		$content = abr_article_add_pullquote( $content );
		if ( abr_get_option( 'article_mid_next' ) ) {
			$content = abr_article_insert_mid( $content, abr_article_next_step( $post, $content ) );
		}
		// The box goes first, unless one placed in the text has rendered. The
		// shortcodes ran at priority 11, so an escaped [[abr_answer_box]] has
		// printed as text and does not count.
		if ( false === strpos( (string) $content, 'class="abr-answer"' ) ) {
			$content = abr_article_answer_box() . $content;
		}
		return $content;
	},
	12
);

/**
 * [abr_last_reviewed]: the date the article was last checked against its
 * sources, set in the Key points and review box. Shown only when set.
 *
 * @return string
 */
function abr_article_last_reviewed() {
	$post = abr_article_post();
	$date = $post ? (string) get_post_meta( $post->ID, '_abr_reviewed', true ) : '';
	$time = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? strtotime( $date . ' 12:00:00 UTC' ) : false;
	if ( ! $time ) {
		return '';
	}
	$text = sprintf(
		/* translators: %s: date. */
		esc_html__( 'Last reviewed against its sources on %s.', 'abrahamic' ),
		'<time datetime="' . esc_attr( $date ) . '">' . esc_html( wp_date( (string) get_option( 'date_format' ), $time, new DateTimeZone( 'UTC' ) ) ) . '</time>'
	);
	$contact = abr_seed_id( 'page:contact' );
	if ( $contact && 'publish' === get_post_status( $contact ) ) {
		$text .= ' ' . sprintf(
			/* translators: %s: link to the Contact page. */
			esc_html__( 'Found an error? %s.', 'abrahamic' ),
			'<a href="' . esc_url( get_permalink( $contact ) ) . '">' . esc_html__( 'Tell us', 'abrahamic' ) . '</a>'
		);
	}
	// Each note gets its own heading id, so two on one page stay valid.
	static $count = 0;
	++$count;
	$hid = 1 === $count ? 'abr-reviewed-title' : 'abr-reviewed-title-' . $count;
	return '<aside class="abr-cite abr-reviewed" aria-labelledby="' . $hid . '"><div class="abr-cite__head"><h2 id="' . $hid . '">' . esc_html__( 'Review', 'abrahamic' ) . '</h2></div><p class="abr-cite__text">' . $text . '</p></aside>';
}
add_shortcode( 'abr_last_reviewed', 'abr_article_last_reviewed' );

/*
 * A table scrolls on its own on a phone: a focusable region named by its
 * caption, so a keyboard can scroll it too. It applies to every front-end
 * table (articles and pages), never to the editor or feeds (WCAG 2.1.1).
 */
add_filter(
	'render_block_core/table',
	static function ( $html ) {
		if ( is_admin() || is_feed() || preg_match( '#^\s*<figure\b[^>]*\brole="region"#i', (string) $html ) ) {
			return $html;
		}
		$label = preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#is', (string) $html, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '';
		$label = '' !== $label ? $label : __( 'Table', 'abrahamic' );
		return (string) preg_replace( '#<figure\b([^>]*)>#i', '<figure$1 role="region" tabindex="0" aria-label="' . esc_attr( wp_html_excerpt( $label, 120, '…' ) ) . '">', (string) $html, 1 );
	}
);

/* The edit screen: key points and review ---------------------------------- */

add_action(
	'init',
	static function () {
		$args = array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_textarea_field',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		);
		register_post_meta( 'post', '_abr_takeaways', $args );
		$args['sanitize_callback'] = 'abr_article_sanitize_date';
		register_post_meta( 'post', '_abr_reviewed', $args );
	}
);

/**
 * A review date as Y-m-d, or '' when it is not a real date.
 *
 * @param mixed $value Value.
 * @return string
 */
function abr_article_sanitize_date( $value ) {
	$value = trim( (string) $value );
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) || ! checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
		return '';
	}
	return $value;
}

add_action(
	'add_meta_boxes_post',
	static function () {
		add_meta_box( 'abr_article_parts', __( 'Key points and review', 'abrahamic' ), 'abr_article_meta_box', 'post', 'normal', 'default' );
	}
);

/**
 * The Key points and review box.
 *
 * @param WP_Post $post Post.
 */
function abr_article_meta_box( $post ) {
	wp_nonce_field( 'abr_article_parts', 'abr_article_parts_nonce' );
	?>
	<p>
		<label for="abr-takeaways"><strong><?php esc_html_e( 'Key points, one a line', 'abrahamic' ); ?></strong></label>
		<textarea id="abr-takeaways" name="abr_takeaways" rows="4" class="widefat"><?php echo esc_textarea( (string) get_post_meta( $post->ID, '_abr_takeaways', true ) ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Shown in the "In short" box at the top of the article. The excerpt stays under the title.', 'abrahamic' ); ?></span>
	</p>
	<p>
		<label for="abr-reviewed"><strong><?php esc_html_e( 'Last reviewed', 'abrahamic' ); ?></strong></label><br>
		<input type="date" id="abr-reviewed" name="abr_reviewed" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_abr_reviewed', true ) ); ?>">
		<span class="description"><?php esc_html_e( 'The day the article was last checked against its sources. Leave it empty to show no review note.', 'abrahamic' ); ?></span>
	</p>
	<?php
}

add_action(
	'save_post_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['abr_article_parts_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['abr_article_parts_nonce'] ) ), 'abr_article_parts' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$values = array(
			'_abr_takeaways' => implode( "\n", abr_article_points( sanitize_textarea_field( wp_unslash( $_POST['abr_takeaways'] ?? '' ) ) ) ),
			'_abr_reviewed'  => abr_article_sanitize_date( sanitize_text_field( wp_unslash( $_POST['abr_reviewed'] ?? '' ) ) ),
		);
		foreach ( $values as $key => $value ) {
			if ( '' !== $value ) {
				update_post_meta( $post_id, $key, $value );
			} else {
				delete_post_meta( $post_id, $key );
			}
		}
	}
);

/* Assets -------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_singular( 'post' ) ) {
			wp_enqueue_style( 'abr-article', ABR_URI . '/assets/css/article.css', array( 'abr-theme' ), ABR_VERSION );
		}
	},
	20
);
