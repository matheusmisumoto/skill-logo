<?php
/**
 * Plugin Name:       Skills SVG Logo Block
 * Description:       Displays configurable tech-stack logos and certification badges.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            Matheus Misumoto
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       skill-logo
 *
 * @package TechStack
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'TECH_STACK_SKILL_LOGO_VERSION', '0.1.0' );
define( 'TECH_STACK_SKILL_LOGO_OPTION', 'tech_stack_skill_logo_logos' );

/**
 * Registers the block metadata and all assets.
 */
function tech_stack_skill_logo_block_init() {
	wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
}
add_action( 'init', 'tech_stack_skill_logo_block_init' );

/**
 * Allowed SVG tags and attributes for stored logos.
 *
 * @return array<string, array<int, string>>
 */
function tech_stack_skill_logo_get_allowed_svg_tags() {
	return array(
		'svg' => array(
			'class' => true,
			'xmlns' => true,
			'xmlns:xlink' => true,
			'viewBox' => true,
			'viewbox' => true,
			'width' => true,
			'height' => true,
			'role' => true,
			'aria-hidden' => true,
			'focusable' => true,
			'preserveAspectRatio' => true,
			'preserveaspectratio' => true,
			'version' => true,
		),
		'g' => array(
			'class' => true,
			'transform' => true,
			'clip-path' => true,
			'fill' => true,
			'stroke' => true,
			'opacity' => true,
		),
		'path' => array(
			'class' => true,
			'd' => true,
			'fill' => true,
			'fill-rule' => true,
			'clip-rule' => true,
			'stroke' => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'stroke-miterlimit' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'rect' => array(
			'class' => true,
			'x' => true,
			'y' => true,
			'width' => true,
			'height' => true,
			'rx' => true,
			'ry' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'circle' => array(
			'class' => true,
			'cx' => true,
			'cy' => true,
			'r' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'ellipse' => array(
			'class' => true,
			'cx' => true,
			'cy' => true,
			'rx' => true,
			'ry' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'line' => array(
			'class' => true,
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'polyline' => array(
			'class' => true,
			'points' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'polygon' => array(
			'class' => true,
			'points' => true,
			'fill' => true,
			'stroke' => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'text' => array(
			'class' => true,
			'x' => true,
			'y' => true,
			'fill' => true,
			'font-size' => true,
			'font-weight' => true,
			'text-anchor' => true,
			'font-family' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'tspan' => array(
			'class' => true,
			'x' => true,
			'y' => true,
			'fill' => true,
			'font-size' => true,
			'font-weight' => true,
			'text-anchor' => true,
			'font-family' => true,
			'transform' => true,
			'opacity' => true,
			'style' => true,
		),
		'defs' => array(
			'class' => true,
		),
		'symbol' => array(
			'id' => true,
			'class' => true,
			'viewBox' => true,
			'viewbox' => true,
		),
		'use' => array(
			'href' => true,
			'xlink:href' => true,
			'class' => true,
		),
		'linearGradient' => array(
			'id' => true,
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
			'gradientUnits' => true,
			'gradientunits' => true,
			'gradientTransform' => true,
			'gradienttransform' => true,
		),
		'lineargradient' => array(
			'id' => true,
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
			'gradientUnits' => true,
			'gradientunits' => true,
			'gradientTransform' => true,
			'gradienttransform' => true,
		),
		'radialGradient' => array(
			'id' => true,
			'cx' => true,
			'cy' => true,
			'r' => true,
			'fx' => true,
			'fy' => true,
			'gradientUnits' => true,
			'gradientunits' => true,
			'gradientTransform' => true,
			'gradienttransform' => true,
		),
		'radialgradient' => array(
			'id' => true,
			'cx' => true,
			'cy' => true,
			'r' => true,
			'fx' => true,
			'fy' => true,
			'gradientUnits' => true,
			'gradientunits' => true,
			'gradientTransform' => true,
			'gradienttransform' => true,
		),
		'stop' => array(
			'offset' => true,
			'stop-color' => true,
			'stop-opacity' => true,
			'style' => true,
		),
		'mask' => array(
			'id' => true,
			'x' => true,
			'y' => true,
			'width' => true,
			'height' => true,
			'fill' => true,
		),
		'clipPath' => array(
			'id' => true,
			'transform' => true,
			'clipPathUnits' => true,
			'clippathunits' => true,
		),
		'clippath' => array(
			'id' => true,
			'transform' => true,
			'clipPathUnits' => true,
			'clippathunits' => true,
		),
		'pattern' => array(
			'id' => true,
			'patternUnits' => true,
			'patternunits' => true,
			'width' => true,
			'height' => true,
			'viewBox' => true,
			'viewbox' => true,
		),
		'title' => array(),
		'desc' => array(),
		'style' => array(
			'type' => true,
		),
	);
}

/**
 * Reads an XML attribute case-insensitively.
 *
 * @param DOMElement $element Element to read from.
 * @param string     $name    Attribute name.
 * @return string
 */
function tech_stack_skill_logo_get_xml_attribute( DOMElement $element, $name ) {
	$needle = strtolower( $name );

	if ( $element->hasAttribute( $name ) ) {
		return trim( (string) $element->getAttribute( $name ) );
	}

	foreach ( $element->attributes as $attribute ) {
		if ( $needle === strtolower( $attribute->name ) ) {
			return trim( (string) $attribute->value );
		}
	}

	return '';
}

/**
 * Extracts a numeric SVG dimension (supports plain numbers and px units).
 *
 * @param string $dimension SVG width/height value.
 * @return string
 */
function tech_stack_skill_logo_parse_svg_dimension( $dimension ) {
	$dimension = trim( (string) $dimension );

	if ( preg_match( '/^(\d+(?:\.\d+)?)(?:px)?$/i', $dimension, $matches ) ) {
		return $matches[1];
	}

	return '';
}

/**
 * Parse stored SVG markup into runtime-ready symbol data.
 *
 * @param string $svg_markup Raw SVG markup.
 * @return array<string, string>
 */
function tech_stack_skill_logo_parse_svg_markup( $svg_markup ) {
	$svg_markup = trim( (string) $svg_markup );

	if ( '' === $svg_markup ) {
		return array();
	}

	$sanitized_svg = wp_kses( $svg_markup, tech_stack_skill_logo_get_allowed_svg_tags() );

	if ( '' === $sanitized_svg ) {
		return array();
	}

	$previous_use_internal_errors = libxml_use_internal_errors( true );
	$document = new DOMDocument();
	$loaded = $document->loadXML( $sanitized_svg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous_use_internal_errors );

	if ( ! $loaded || ! $document->documentElement || 'svg' !== strtolower( $document->documentElement->nodeName ) ) {
		return array();
	}

	$svg = $document->documentElement;
	$view_box = tech_stack_skill_logo_get_xml_attribute( $svg, 'viewBox' );

	if ( '' === $view_box ) {
		$width = tech_stack_skill_logo_parse_svg_dimension(
			tech_stack_skill_logo_get_xml_attribute( $svg, 'width' )
		);
		$height = tech_stack_skill_logo_parse_svg_dimension(
			tech_stack_skill_logo_get_xml_attribute( $svg, 'height' )
		);

		if ( '' !== $width && '' !== $height ) {
			$view_box = sprintf( '0 0 %s %s', $width, $height );
		} else {
			$view_box = '0 0 96 96';
		}
	}

	$content = '';

	foreach ( $svg->childNodes as $child_node ) {
		$content .= $document->saveXML( $child_node, LIBXML_NOEMPTYTAG );
	}

	return array(
		'viewBox' => $view_box,
		'content' => trim( $content ),
	);
}

/**
 * Builds a unique logo key from the logo name.
 *
 * @param string             $label     Logo label.
 * @param int                $index     Row index.
 * @param array<int, string> $used_keys Already used keys.
 * @return string
 */
function tech_stack_skill_logo_generate_logo_key( $label, $index, array &$used_keys ) {
	$key = sanitize_title( $label );

	if ( '' === $key ) {
		$key = 'logo-' . ( $index + 1 );
	}

	$base_key = $key;
	$suffix = 1;

	while ( in_array( $key, $used_keys, true ) ) {
		$key = $base_key . $suffix;
		++$suffix;
	}

	$used_keys[] = $key;

	return $key;
}

/**
 * Sanitizes a single logo row from the settings page.
 *
 * @param array<string, mixed> $entry Logo row.
 * @param int                  $index Row index.
 * @param array<int, string>   $used_keys Already used keys.
 * @return array<string, string>|null
 */
function tech_stack_skill_logo_sanitize_logo_entry( $entry, $index, array &$used_keys ) {
	if ( ! is_array( $entry ) ) {
		return null;
	}

	$label = sanitize_text_field( $entry['label'] ?? '' );
	$svg_markup = trim( (string) ( $entry['svg'] ?? '' ) );
	$key = tech_stack_skill_logo_generate_logo_key( $label, $index, $used_keys );

	$sanitized_svg = wp_kses( $svg_markup, tech_stack_skill_logo_get_allowed_svg_tags() );

	if ( '' === $sanitized_svg ) {
		return null;
	}

	if ( '' === $label ) {
		$label = ucwords( str_replace( array( '-', '_' ), ' ', $key ) );
	}

	return array(
		'key' => $key,
		'label' => $label,
		'svg' => $sanitized_svg,
	);
}

/**
 * Sanitizes the full logo list from the settings page.
 *
 * @param mixed $value Raw option value.
 * @return array<int, array<string, string>>
 */
function tech_stack_skill_logo_sanitize_logo_list( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$logos = array();
	$used_keys = array();
	$rows = wp_unslash( $value );

	foreach ( array_values( $rows ) as $index => $entry ) {
		$sanitized_entry = tech_stack_skill_logo_sanitize_logo_entry( $entry, $index, $used_keys );

		if ( null === $sanitized_entry ) {
			continue;
		}

		$logos[] = $sanitized_entry;
	}

	return $logos;
}

/**
 * Returns the stored logo list.
 *
 * @return array<int, array<string, string>>
 */
function tech_stack_skill_logo_get_saved_logos() {
	$logos = get_option( TECH_STACK_SKILL_LOGO_OPTION, array() );

	return is_array( $logos ) ? $logos : array();
}

/**
 * Builds the runtime logo payload used by the editor and frontend.
 *
 * @return array<string, array<int, array<string, string>>>
 */
function tech_stack_skill_logo_get_runtime_data() {
	$logos = array();

	foreach ( tech_stack_skill_logo_get_saved_logos() as $logo ) {
		$parsed_logo = tech_stack_skill_logo_parse_svg_markup( $logo['svg'] ?? '' );

		if ( empty( $parsed_logo['content'] ) ) {
			continue;
		}

		$logos[] = array(
			'key' => $logo['key'] ?? '',
			'label' => $logo['label'] ?? '',
			'symbolId' => 'skill-logo-' . ( $logo['key'] ?? '' ),
			'viewBox' => $parsed_logo['viewBox'],
			'content' => $parsed_logo['content'],
		);
	}

	return array(
		'logos' => $logos,
	);
}

/**
 * REST callback for loading saved logos in the block editor.
 *
 * @return WP_REST_Response
 */
function tech_stack_skill_logo_rest_get_logos() {
	return rest_ensure_response( tech_stack_skill_logo_get_runtime_data() );
}

/**
 * Registers the REST route used by the editor.
 */
function tech_stack_skill_logo_register_rest_routes() {
	register_rest_route(
		'skill-logo/v1',
		'/logos',
		array(
			'methods' => WP_REST_Server::READABLE,
			'callback' => 'tech_stack_skill_logo_rest_get_logos',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'tech_stack_skill_logo_register_rest_routes' );

/**
 * Prints the runtime logo payload as an inline script.
 */
function tech_stack_skill_logo_print_runtime_data() {
	$data = tech_stack_skill_logo_get_runtime_data();

	$script = 'window.techStackSkillLogoData = ' . wp_json_encode(
		$data,
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	) . ';';

    // The 'before' parameter ensures the data is loaded before your script runs.
    wp_add_inline_script( 'tech-stack-skill-logo', $script, 'before' );
}
add_action( 'enqueue_block_editor_assets', 'tech_stack_skill_logo_print_runtime_data' );

/**
 * Registers the plugin option used by the Media page.
 */
function tech_stack_skill_logo_register_settings() {
	register_setting(
		'tech_stack_skill_logo',
		TECH_STACK_SKILL_LOGO_OPTION,
		array(
			'type' => 'array',
			'default' => array(),
			'sanitize_callback' => 'tech_stack_skill_logo_sanitize_logo_list',
		)
	);
}
add_action( 'admin_init', 'tech_stack_skill_logo_register_settings' );

/**
 * Adds the Skill Logo settings page to the Media menu.
 */
function tech_stack_skill_logo_add_media_page() {
	add_media_page(
		__( 'Manage Logos', 'skill-logo' ),
		__( 'Manage Logos', 'skill-logo' ),
		'manage_options',
		'tech-stack-skill-logo',
		'tech_stack_skill_logo_render_admin_page'
	);
}
add_action( 'admin_menu', 'tech_stack_skill_logo_add_media_page' );

/**
 * Renders a single logo row.
 *
 * @param int|string            $index Row index.
 * @param array<string, string> $logo  Logo data.
 */
function tech_stack_skill_logo_render_logo_row( $index, array $logo = array() ) {
	$label = $logo['label'] ?? '';
	$key = $logo['key'] ?? '';
	$svg = $logo['svg'] ?? '';
	$summary_label = '' !== $label ? $label : __( 'Untitled logo', 'skill-logo' );

	?>
	<details class="skill-logo-row">
		<summary class="skill-logo-row__summary">
			<span class="skill-logo-row__summary-label" data-skill-logo-summary><?php echo esc_html( $summary_label ); ?></span>
			<svg class="skill-logo-row__summary-icon" viewBox="0 0 17 8.85">
				<polyline data-accordion-icon-shape="" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" fill="none" fill-rule="evenodd" points="15 1.13 8.5 7.72 2 1.13">
					<animate data-accordion-animate="expand" attributeName="points" values="15 1.13 8.5 7.72 2 1.13;
					15.85 4.42 8.5 4.42 1.15 4.42;
					15 7.72 8.5 1.13 2 7.72" dur="320ms" begin="indefinite" fill="freeze" keyTimes="0;
					0.5;
					1" calcMode="spline" keySplines="0.12, 0, 0.38, 0;
						0.2, 1, 0.68, 1"></animate>
					<animate data-accordion-animate="collapse" attributeName="points" values="15 7.72 8.5 1.13 2 7.72;
					15.85 4.42 8.5 4.42 1.15 4.42;
					15 1.13 8.5 7.72 2 1.13" dur="320ms" begin="indefinite" fill="freeze" keyTimes="0;
					0.5;
					1" calcMode="spline" keySplines="0.2, 0, 0.68, 0;
						0.2, 1, 0.68, 1"></animate>
				</polyline>
			</svg>
		</summary>
		<div class="skill-logo-row__fields">
			<div>
				<label for="skill-logo-label-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Label', 'skill-logo' ); ?></label>
				<input
					type="text"
					class="regular-text"
					id="skill-logo-label-<?php echo esc_attr( $index ); ?>"
					name="<?php echo esc_attr( TECH_STACK_SKILL_LOGO_OPTION . '[' . $index . '][label]' ); ?>"
					placeholder="TypeScript"
					value="<?php echo esc_attr( $label ); ?>"
					data-skill-logo-label
				/>
			</div>
			<div>
				<label for="skill-logo-svg-<?php echo esc_attr( $index ); ?>"><?php esc_html_e( 'Raw SVG', 'skill-logo' ); ?></label>
				<textarea
					class="code"
					rows="10"
					id="skill-logo-svg-<?php echo esc_attr( $index ); ?>"
					name="<?php echo esc_attr( TECH_STACK_SKILL_LOGO_OPTION . '[' . $index . '][svg]' ); ?>"
					placeholder="<?php echo esc_attr( '<svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>' ); ?>"
					required
				><?php echo esc_textarea( $svg ); ?></textarea>
			</div>
			<div>
				<div></div>
				<button type="button" class="button button-secondary delete" data-skill-logo-remove><?php esc_html_e( 'Remove logo', 'skill-logo' ); ?></button>
			</div>
		</div>
	</details>
	<?php
}

/**
 * Renders the Media page settings form.
 */
function tech_stack_skill_logo_render_admin_page() {
	$logos = tech_stack_skill_logo_get_saved_logos();
	?>
	<style>
		h1 > span {
			display: block;
			font-size: 13px;
			font-weight: normal;
			margin: 13px 0;	
		}
		#skill-logo-rows {
			display: flex;
			flex-direction: column;
			gap: 1rem;
			max-width: 600px;
			margin: 2em 0;
		}
		.skill-logo-row {
			padding: 1rem;
			border: 1px solid #949494;
			border-radius: 1rem;
		}
		.skill-logo-row__summary {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 1rem;
			cursor: pointer;
			font-weight: 600;
			list-style: none;
		}
		.skill-logo-row__summary::-webkit-details-marker {
			display: none;
		}
		.skill-logo-row__summary-label {
			font-size: 1.3em;
			min-width: 0;
			flex-grow: 2;
		}
		.skill-logo-row__summary-icon {
			height: .75em;
			width: auto;
		}
		.skill-logo-row__fields {
			display: flex;
			flex-direction: column;
			gap: 2em;
			flex-wrap: wrap;
			padding: 1rem 0;
		}
		.skill-logo-row__fields > div {
			flex: 1 1;
			display: flex;
			flex-direction: row;
		}
		.skill-logo-row__fields > div > label,
		.skill-logo-row__fields > div > div {
			width: 150px;
			font-weight: 600;
		}
		.skill-logo-row__fields > div > label:not(:has(+ textarea)) {
			align-content: center;
		}
		.skill-logo-row__fields > div > textarea {
			width: 350px;
		}
		.skill-logo-row__fields > div > .delete,
		.skill-logo-row__fields > div > .delete:hover {
			border-color: #b32d2e;
			color: #b32d2e;
		}
		.skill-logo-row__fields > div > .delete:hover {
			background-color: rgba(179, 45, 46, 0.04);
		}
	</style>
	<div class="wrap">
		<h1 class="wp-heading-inline">
			<?php esc_html_e( 'Manage logos', 'skill-logo' ); ?>
			<button type="button" class="page-title-action" id="skill-logo-add-row"><?php esc_html_e( 'Add Logo', 'skill-logo' ); ?></button>
			<span><?php esc_html_e( 'Add SVG logos here and they will appear in the block editor selector.', 'skill-logo' ); ?></span>
		</h1>		
		
		<form method="post" action="options.php">
			<?php settings_fields( 'tech_stack_skill_logo' ); ?>
			<?php settings_errors(); ?>
			<div id="skill-logo-rows" data-next-index="<?php echo esc_attr( count( $logos ) ); ?>">
				<?php foreach ( $logos as $index => $logo ) : ?>
					<?php tech_stack_skill_logo_render_logo_row( $index, $logo ); ?>
				<?php endforeach; 
					if ( empty( $logos ) ) :
						tech_stack_skill_logo_render_logo_row( 0, array() );
					endif;
				?>
			</div>
			<?php submit_button(); ?>
		</form>
		<template id="skill-logo-row-template">
			<?php tech_stack_skill_logo_render_logo_row( '__INDEX__', array() ); ?>
		</template>
	</div>
	<script>
	(function() {
		const container = document.getElementById( 'skill-logo-rows' );
		const template = document.getElementById( 'skill-logo-row-template' );
		const addButton = document.getElementById( 'skill-logo-add-row' );
		const untitledLabel = '<?php echo esc_js( __( 'Untitled logo', 'skill-logo' ) ); ?>';

		if ( ! container || ! template || ! addButton ) {
			return;
		}

		const getNextIndex = () => {
			const nextIndex = Number( container.dataset.nextIndex || container.children.length );
			container.dataset.nextIndex = String( nextIndex + 1 );
			return nextIndex;
		};

		const getRowLabel = ( value ) => value.trim() || untitledLabel;

		const updateRowSummary = ( row ) => {
			if ( ! row ) {
				return;
			}

			const input = row.querySelector( '[data-skill-logo-label]' );
			const summary = row.querySelector( '[data-skill-logo-summary]' );

			if ( ! input || ! summary ) {
				return;
			}

			summary.textContent = getRowLabel( input.value || '' );
		};

		const createRow = ( index ) => {
			const wrapper = document.createElement( 'div' );
			wrapper.innerHTML = template.innerHTML.replace( /__INDEX__/g, String( index ) );
			const row = wrapper.firstElementChild;

			updateRowSummary( row );

			return row;
		};

		const triggerAccordionAnimation = ( row ) => {
			if ( ! row ) {
				return;
			}

			const isOpen = row.open;
			const animationType = isOpen ? 'expand' : 'collapse';
			const animation = row.querySelector( `[data-accordion-animate="${animationType}"]` );

			if ( animation ) {
				animation.beginElement();
			}
		};

		container.querySelectorAll( '.skill-logo-row' ).forEach( updateRowSummary );

		// Attach accordion animation listeners
		document.addEventListener( 'toggle', ( event ) => {
			if ( event.target.classList.contains( 'skill-logo-row' ) ) {
				triggerAccordionAnimation( event.target );
			}
		}, true );

		addButton.addEventListener( 'click', () => {
			const row = createRow( getNextIndex() );
			if ( row ) {
				container.appendChild( row );
			}
		} );

		container.addEventListener( 'click', ( event ) => {
			const removeButton = event.target.closest( '[data-skill-logo-remove]' );

			if ( ! removeButton ) {
				return;
			}

			const row = removeButton.closest( '.skill-logo-row' );

			if ( row ) {
				row.remove();
			}
		} );

		container.addEventListener( 'input', ( event ) => {
			if ( ! event.target.matches( '[data-skill-logo-label]' ) ) {
				return;
			}

			updateRowSummary( event.target.closest( '.skill-logo-row' ) );
		} );

	} )();
	</script>
<?php
}

/**
 * Render template for the SVG Sprite Sheet block.
 * * This scans the post content for the `data-skill-logo-logos` attribute
 * and dynamically renders only the SVGs required for this specific post.
 */

function tech_stack_render_svg_sprite_sheet() {
    global $post;

    // Bail early if we are not on a single post/page or if there's no content
    if ( ! $post instanceof WP_Post || empty( $post->post_content ) ) {
        return;
    }

    // 1. Scan the post's raw HTML content for your data attribute
    // This catches the logos regardless of block nesting or layout
    preg_match_all( '/data-skill-logo-logos="([^"]+)"/', $post->post_content, $matches );

    if ( empty( $matches[1] ) ) {
        return; // No logos found on this page, output nothing.
    }

    // 2. Extract and deduplicate the logos
    $used_logos = [];
    foreach ( $matches[1] as $match ) {
        // Splitting by comma in case you ever support multiple logos in one block (e.g., "html5,css3")
        $logos = array_map( 'trim', explode( ',', $match ) );
        $used_logos = array_merge( $used_logos, $logos );
    }
    $used_logos = array_unique( $used_logos );

    // 3. Define your SVG library (or fetch it from a JSON file / helper function)
    // Replace these with your actual paths and viewBoxes
    $data = tech_stack_skill_logo_get_runtime_data();
    $svg_library = array();

    foreach ( $data['logos'] ?? array() as $logo ) {
        if ( ! is_array( $logo ) || empty( $logo['key'] ) ) {
            continue;
        }

        $svg_library[ $logo['key'] ] = $logo;
    }

    if ( empty( $svg_library ) ) {
        return;
    }

	$symbols_markup = '';

	foreach ( $used_logos as $logo_key ) {
		if ( ! isset( $svg_library[ $logo_key ] ) ) {
			continue;
		}

		$logo = $svg_library[ $logo_key ];
		$symbol_id = $logo['symbolId'] ?? 'skill-logo-' . $logo_key;
		$symbols_markup .= sprintf(
			'<symbol id="%s" viewBox="%s">%s</symbol>',
			esc_attr( $symbol_id ),
			esc_attr( $logo['viewBox'] ),
			$logo['content']
		);
	}

	if ( '' === $symbols_markup ) {
		return;
	}

	$allowed_svg_tags = tech_stack_skill_logo_get_allowed_svg_tags();
	$allowed_svg_tags['svg']['style'] = true;

	$sprite_sheet = sprintf(
		'<svg class="skill-logo__sprite-sheet" aria-hidden="true" focusable="false" width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;pointer-events:none;">%s</svg>',
		$symbols_markup
	);

	echo wp_kses( $sprite_sheet, $allowed_svg_tags );
}
add_action( 'wp_body_open', 'tech_stack_render_svg_sprite_sheet' );
