<?php
/**
 * Inline SVG icons (static, no external icon font).
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get or echo a static SVG icon.
 *
 * @param string $name Icon key.
 * @param bool   $echo Whether to echo. Default true.
 * @return string
 */
function namafilm_icon( $name, $echo = true ) {
	$attrs = 'xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';

	$icons = array(
		'play'         => '<svg ' . $attrs . '><polygon points="6 3 20 12 6 21 6 3" fill="currentColor" stroke="none"/></svg>',
		'search'       => '<svg ' . $attrs . '><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
		'heart'        => '<svg ' . $attrs . '><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.7-7.5 1.1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>',
		'heart-fill'   => '<svg ' . $attrs . '><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.7-7.5 1.1-1.1a5.5 5.5 0 0 0 0-7.8z" fill="currentColor"/></svg>',
		'menu'         => '<svg ' . $attrs . '><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'        => '<svg ' . $attrs . '><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'star'         => '<svg ' . $attrs . '><polygon points="12 2.5 15 8.6 21.7 9.5 16.8 14.2 18 20.9 12 17.7 6 20.9 7.2 14.2 2.3 9.5 9 8.6 12 2.5" fill="currentColor" stroke="none"/></svg>',
		'calendar'     => '<svg ' . $attrs . '><rect x="3" y="5" width="18" height="16" rx="2"/><line x1="16" y1="3" x2="16" y2="7"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="3" y1="11" x2="21" y2="11"/></svg>',
		'clock'        => '<svg ' . $attrs . '><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>',
		'film'         => '<svg ' . $attrs . '><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="7" y1="3" x2="7" y2="21"/><line x1="17" y1="3" x2="17" y2="21"/><line x1="3" y1="8" x2="7" y2="8"/><line x1="3" y1="16" x2="7" y2="16"/><line x1="17" y1="8" x2="21" y2="8"/><line x1="17" y1="16" x2="21" y2="16"/></svg>',
		'tv'           => '<svg ' . $attrs . '><rect x="2" y="5" width="20" height="14" rx="2"/><polyline points="8 21 12 17 16 21"/></svg>',
		'chevron-left' => '<svg ' . $attrs . '><polyline points="15 18 9 12 15 6"/></svg>',
		'chevron-right'=> '<svg ' . $attrs . '><polyline points="9 18 15 12 9 6"/></svg>',
		'download'     => '<svg ' . $attrs . '><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
		'link'         => '<svg ' . $attrs . '><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>',
		'arrow-up'     => '<svg ' . $attrs . '><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
		'arrow-left'   => '<svg ' . $attrs . '><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>',
		'list'         => '<svg ' . $attrs . '><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
		'user'         => '<svg ' . $attrs . '><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>',
		'info'         => '<svg ' . $attrs . '><circle cx="12" cy="12" r="9"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="12" y1="7.5" x2="12.01" y2="7.5"/></svg>',
	);

	$svg = isset( $icons[ $name ] ) ? $icons[ $name ] : '';

	if ( $echo ) {
		echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, hard-coded SVG.
	}

	return $svg;
}
