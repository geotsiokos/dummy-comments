<?php
/*
Plugin Name: Dummy Comments
Version: 1.0.0
Description: Minimal block to display dummy comments using core blocks via REST API
Author: Your Name
Text Domain: dummy-comments
*/

// Prevent direct access
if (!defined('ABSPATH')) {
	exit;
}

// Define plugin constants
define('DUMMY_PLUGIN_URL', trailingslashit(plugin_dir_url(__FILE__)));
define('DUMMY_PLUGIN_DIR', trailingslashit(plugin_dir_path(__FILE__)));

add_action('init', 'dummy_register_comments_block');
// Enqueue block assets
function dummy_register_comments_block() {
	//if (is_admin()) {
		//error_log( 'URL: ' . DUMMY_PLUGIN_URL . 'build/index.js');
		wp_enqueue_script(
			'dummy-comments-block',
			DUMMY_PLUGIN_URL . 'build/index.js',
			['wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'],
			'1.0.0',
			['strategy' => 'defer']
		);
		wp_set_script_translations('dummy-comments-block', 'dummy-comments');
	//}

	wp_enqueue_style(
		'dummy-comments-styles',
		DUMMY_PLUGIN_URL . 'build/index.css',
		[],
		'1.0.0'
	);

//add_action('enqueue_block_editor_assets', 'dummy_enqueue_block_assets');
//add_action('init', 'dummy_enqueue_block_assets');

// Register dynamic block

	register_block_type( __DIR__ . '/build/block.json', [
		'api_version' => 3,
		'editor_script' => 'dummy-comments-block',
		'style' => 'dummy-comments-styles',
		'attributes' => [
			'title' => ['type' => 'string', 'default' => '']
		],
		'render_callback' => 'dummy_comments_block_render',
	]);
}


// Register custom REST endpoint
function dummy_register_rest_endpoint() {
	register_rest_route('dummy-comments/v1', '/comments', [
		'methods' => 'GET',
		'callback' => 'dummy_comments_rest_callback',
		'permission_callback' => '__return_true',
	]);
}
add_action('rest_api_init', 'dummy_register_rest_endpoint');

// REST endpoint callback
function dummy_comments_rest_callback($request) {
	$comments = [
		[
			'id' => 1,
			'author' => 'John Doe',
			'avatar' => 'https://via.placeholder.com/48',
			'date' => '2025-08-06 12:00:00',
			'content' => 'This is a great post!'
		],
		[
			'id' => 2,
			'author' => 'Jane Smith',
			'avatar' => 'https://via.placeholder.com/48',
			'date' => '2025-08-06 12:30:00',
			'content' => 'Thanks for sharing!'
		]
	];
	return rest_ensure_response(['comments' => $comments]);
}

// Server-side render callback
function dummy_comments_block_render($attributes) {
	error_log( "Inside Block Render" );
	$response = wp_remote_get(rest_url('dummy-comments/v1/comments'));
	if (is_wp_error($response)) {
		return '<div class="wp-block-itthinx-dummy-comments"><p>' . __('Error fetching comments.', 'dummy-comments') . '</p></div>';
	}

	$body = wp_remote_retrieve_body($response);
	$data = json_decode($body, true);
	$comments = isset($data['comments']) ? $data['comments'] : [];
error_log( "Comments: " . print_r( $comments, true ) );
$comments = [
		[
				'id' => 1,
				'author' => 'John Doe',
				'avatar' => 'https://via.placeholder.com/48',
				'date' => '2025-08-06 12:00:00',
				'content' => 'This is a great post!'
		],
		[
				'id' => 2,
				'author' => 'Jane Smith',
				'avatar' => 'https://via.placeholder.com/48',
				'date' => '2025-08-06 12:30:00',
				'content' => 'Thanks for sharing!'
		]
];
	if (empty($comments)) {
		return '<div class="wp-block-itthinx-dummy-comments"><p>' . __('No comments found.', 'dummy-comments') . '</p></div>';
	}

	$output = '<div class="wp-block-itthinx-dummy-comments">';
	if (!empty($attributes['title'])) {
		$output .= '<!-- wp:heading {"level":3, "className":"dummy-comments-heading"} --><h3 class="dummy-comments-heading">' . esc_html($attributes['title']) . '</h3><!-- /wp:heading -->';
	}
	$output .= '<!-- wp:list {"className":"dummy-comments"} --><ul class="dummy-comments">';
	foreach ($comments as $comment) {
		$avatar = $comment['avatar'] ? '<!-- wp:image {"className":"comment-avatar"} --><figure class="wp-block-image comment-avatar"><img src="' . esc_url($comment['avatar']) . '" alt="' . esc_attr($comment['author']) . ' avatar" width="48" height="48" /></figure><!-- /wp:image -->' : '';

		$meta = '';
		if ($comment['author'] || $comment['date']) {
			$meta .= $comment['author'] ? '<span class="comment-author">' . esc_html($comment['author']) . '</span>' : '';
			$meta .= $comment['author'] && $comment['date'] ? ' ' : '';
			$meta .= $comment['date'] ? '<span class="comment-date">' . esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($comment['date']))) . '</span>' : '';
			$meta = $meta ? '<!-- wp:paragraph {"className":"comment-meta"} --><p class="comment-meta">' . $meta . '</p><!-- /wp:paragraph -->' : '';
		}

		$excerpt = $comment['content'] ? '<!-- wp:paragraph {"className":"comment-excerpt"} --><p class="comment-excerpt">' . esc_html($comment['content']) . '</p><!-- /wp:paragraph -->' : '';

		$output .= '<!-- wp:list-item {"className":"comment"} --><li class="comment">';
		$output .= '<!-- wp:columns --><div class="wp-block-columns">';
		if ($avatar) {
			$output .= '<!-- wp:column {"width":"48px"} --><div class="wp-block-column" style="flex-basis:48px">' . $avatar . '</div><!-- /wp:column -->';
		}
		$output .= '<!-- wp:column {"className":"comment-content"} --><div class="wp-block-column comment-content">';
		$output .= $meta;
		$output .= $excerpt;
		$output .= '</div><!-- /wp:column -->';
		$output .= '</div><!-- /wp:columns -->';
		$output .= '</li><!-- /wp:list-item -->';
	}
	$output .= '</ul><!-- /wp:list -->';
	$output .= '</div>';

	return $output;
}
?>
