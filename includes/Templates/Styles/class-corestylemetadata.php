<?php
/**
 * Core template style metadata.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Styles;

defined( 'ABSPATH' ) || exit;

/**
 * Provides descriptive metadata for bundled RAYSLEAD styles.
 *
 * This metadata is used by the Campaign Editor style browser for filtering,
 * appearance indicators, recommendations, and human-readable descriptions.
 *
 * Availability is intentionally not represented here because all bundled
 * styles are available to every Ray's Lead Capture user.
 */
final class CoreStyleMetadata {

	/**
	 * Get bundled style metadata.
	 *
	 * Metadata is intentionally kept separate from the physical stylesheet
	 * registry. This allows stylesheets to remain registered even when their
	 * descriptive catalogue metadata has not yet been added.
	 *
	 * @return array<array-key, mixed>
	 */
	public static function get(): array {

		return array(
			/* Easter seasonal styles. */
			'aqua-egg-spring-festival'               => array(
				'name'        => __( 'Aqua Egg Spring Festival', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'blushing-bunny-easter-garden'           => array(
				'name'        => __( 'Blushing Bunny Easter Garden', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'celestial-blue-easter-atelier'          => array(
				'name'        => __( 'Celestial Blue Easter Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'cherry-blossom-easter-parade'           => array(
				'name'        => __( 'Cherry Blossom Easter Parade', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'coral-lily-easter-bliss'                => array(
				'name'        => __( 'Coral Lily Easter Bliss', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'electric-violet-easter-party'           => array(
				'name'        => __( 'Electric Violet Easter Party', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'enchanted-moonflower-easter'            => array(
				'name'        => __( 'Enchanted Moonflower Easter', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'golden-egg-easter-jubilee'              => array(
				'name'        => __( 'Golden Egg Easter Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-sapphire-easter'               => array(
				'name'        => __( 'Imperial Sapphire Easter', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-bunny-wonderland'              => array(
				'name'        => __( 'Lavender Bunny Wonderland', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-burgundy-easter'               => array(
				'name'        => __( 'Midnight Burgundy Easter', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-emerald-easter-gala'           => array(
				'name'        => __( 'Midnight Emerald Easter Gala', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-easter-galaxy'          => array(
				'name'        => __( 'Midnight Indigo Easter Galaxy', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-egg-hunt'              => array(
				'name'        => __( 'Midnight Peacock Egg Hunt', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-easter-estate'          => array(
				'name'        => __( 'Obsidian Copper Easter Estate', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-rose-easter-luxe'              => array(
				'name'        => __( 'Obsidian Rose Easter Luxe', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'rainbow-candy-easter-carnival'          => array(
				'name'        => __( 'Rainbow Candy Easter Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-easter-night'            => array(
				'name'        => __( 'Royal Amethyst Easter Night', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'spring-meadow-bunny-festival'           => array(
				'name'        => __( 'Spring Meadow Bunny Festival', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-tulip-easter'                 => array(
				'name'        => __( 'Tangerine Tulip Easter', 'rays-lead-capture' ),
				'category'    => __( 'Easter', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Easter seasonal styling for promotions, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),

			/* Father's Day seasonal styles. */
			'caramel-coffee-with-dad'                => array(
				'name'        => __( 'Caramel Coffee With Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'crimson-hero-fathers-day'               => array(
				'name'        => __( 'Crimson Hero Fathers Day', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'electric-blue-superhero-dad'            => array(
				'name'        => __( 'Electric Blue Superhero Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'fresh-mint-super-dad'                   => array(
				'name'        => __( 'Fresh Mint Super Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'golden-champion-dad'                    => array(
				'name'        => __( 'Golden Champion Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'golf-green-fathers-day-classic'         => array(
				'name'        => __( 'Golf Green Fathers Day Classic', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-burgundy-fathers-gala'         => array(
				'name'        => __( 'Imperial Burgundy Fathers Gala', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-fathers-day-appreciation'      => array(
				'name'        => __( 'Lavender Fathers Day Appreciation', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-executive-dad'                 => array(
				'name'        => __( 'Midnight Executive Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-fathers-honor'          => array(
				'name'        => __( 'Midnight Indigo Fathers Honor', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-platinum-gentleman'            => array(
				'name'        => __( 'Midnight Platinum Gentleman', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-teal-fathers-retreat'          => array(
				'name'        => __( 'Midnight Teal Fathers Retreat', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-vintage-motoring'              => array(
				'name'        => __( 'Midnight Vintage Motoring', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-gentleman'              => array(
				'name'        => __( 'Obsidian Copper Gentleman', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-fathers-signature'        => array(
				'name'        => __( 'Obsidian Gold Fathers Signature', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'orange-adventure-with-dad'              => array(
				'name'        => __( 'Orange Adventure With Dad', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'peach-sunrise-fathers-day'              => array(
				'name'        => __( 'Peach Sunrise Fathers Day', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'royal-blue-fathers-day-tribute'         => array(
				'name'        => __( 'Royal Blue Fathers Day Tribute', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'royal-emerald-fathers-legacy'           => array(
				'name'        => __( 'Royal Emerald Fathers Legacy', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),
			'sky-blue-fathers-day-brunch'            => array(
				'name'        => __( 'Sky Blue Fathers Day Brunch', 'rays-lead-capture' ),
				'category'    => __( 'Father\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Father\'s Day seasonal styling for gifting, experiences, appreciation, events and lead capture.', 'rays-lead-capture' ),
			),

			/* Valentine's seasonal styles. */
			'valentine-candy-hearts'                 => array(
				'name'        => 'Valentine Candy Hearts',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Cheerful confectionery styling with candy pink, lavender, peach and vanilla.',
			),
			'valentine-champagne-rose'               => array(
				'name'        => 'Valentine Champagne Rose',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Refined romantic styling with champagne gold, vintage rose, pearl cream and rose-gold accents.',
			),
			'valentine-garden-romance'               => array(
				'name'        => 'Valentine Garden Romance',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Botanical romance with peony, sage, forest green, ivory and parchment.',
			),
			'valentine-golden-hour'                  => array(
				'name'        => 'Valentine Golden Hour',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Warm sunset romance with coral, apricot, honey gold and burgundy.',
			),
			'valentine-midnight-bloom'               => array(
				'name'        => 'Valentine Midnight Bloom',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'After-dark botanical styling with plum, orchid, rose and moonlight pearl.',
			),
			'valentine-modern-love'                  => array(
				'name'        => 'Valentine Modern Love',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Clean architectural styling with warm white, graphite and deliberate crimson accents.',
			),
			'valentine-parisian-noir'                => array(
				'name'        => 'Valentine Parisian Noir',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Parisian editorial styling with noir, Bordeaux wine, dusty rose and champagne.',
			),
			'valentine-red-letter'                   => array(
				'name'        => 'Valentine Red Letter',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Romantic correspondence styling with warm ivory, letter red, oxblood and antique gold.',
			),
			'valentine-soft-blush'                   => array(
				'name'        => 'Valentine Soft Blush',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Airy professional styling with soft blush, dusty mauve, warm cream and cocoa.',
			),
			'valentine-velvet-rose'                  => array(
				'name'        => 'Valentine Velvet Rose',
				'category'    => 'Valentine\'s',
				'badge'       => 'seasonal',
				'description' => 'Premium romantic styling with velvet wine, rose, blush and champagne details.',
			),
			'blushing-rose-valentine-romance'        => array(
				'name'        => __( 'Blushing Rose Valentine Romance', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'celestial-blue-love-letters'            => array(
				'name'        => __( 'Celestial Blue Love Letters', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'cherry-blossom-valentine-picnic'        => array(
				'name'        => __( 'Cherry Blossom Valentine Picnic', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'cupids-golden-heart'                    => array(
				'name'        => __( 'Cupids Golden Heart', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'electric-magenta-love-club'             => array(
				'name'        => __( 'Electric Magenta Love Club', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-plum-midnight-romance'         => array(
				'name'        => __( 'Imperial Plum Midnight Romance', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-sweetheart-letters'            => array(
				'name'        => __( 'Lavender Sweetheart Letters', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-burgundy-velvet-hearts'        => array(
				'name'        => __( 'Midnight Burgundy Velvet Hearts', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-love-galaxy'           => array(
				'name'        => __( 'Midnight Crimson Love Galaxy', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-love-masquerade'       => array(
				'name'        => __( 'Midnight Peacock Love Masquerade', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-ruby-valentine-gala'           => array(
				'name'        => __( 'Midnight Ruby Valentine Gala', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-eternal-love'         => array(
				'name'        => __( 'Midnight Sapphire Eternal Love', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'mint-chocolate-valentine'               => array(
				'name'        => __( 'Mint Chocolate Valentine', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-cupids-crown'             => array(
				'name'        => __( 'Obsidian Gold Cupids Crown', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-rose-gold-passion'             => array(
				'name'        => __( 'Obsidian Rose Gold Passion', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'peach-kiss-valentines-delight'          => array(
				'name'        => __( 'Peach Kiss Valentines Delight', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'rainbow-candy-cupid-carnival'           => array(
				'name'        => __( 'Rainbow Candy Cupid Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'raspberry-chocolate-valentine-boutique' => array(
				'name'        => __( 'Raspberry Chocolate Valentine Boutique', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-love-affair'             => array(
				'name'        => __( 'Royal Amethyst Love Affair', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-sunset-lovers'                => array(
				'name'        => __( 'Tangerine Sunset Lovers', 'rays-lead-capture' ),
				'category'    => __( 'Valentine\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Valentine\'s Day seasonal styling for gifting, romance, events, bookings and lead capture.', 'rays-lead-capture' ),
			),

			'blushing-rose-mothers-day-garden'       => array(
				'name'        => __( 'Blushing Rose Mothers Day Garden', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'celestial-blue-mothers-serenity'        => array(
				'name'        => __( 'Celestial Blue Mothers Serenity', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'cherry-blossom-mothers-day'             => array(
				'name'        => __( 'Cherry Blossom Mothers Day', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'coral-lily-mothers-day-bliss'           => array(
				'name'        => __( 'Coral Lily Mothers Day Bliss', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'emerald-orchid-mothers-legacy'          => array(
				'name'        => __( 'Emerald Orchid Mothers Legacy', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'golden-sunshine-for-mom'                => array(
				'name'        => __( 'Golden Sunshine For Mom', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-plum-mothers-evening'          => array(
				'name'        => __( 'Imperial Plum Mothers Evening', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-love-letter'                   => array(
				'name'        => __( 'Lavender Love Letter', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-amethyst-queen'                => array(
				'name'        => __( 'Midnight Amethyst Queen', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-burgundy-rose-estate'          => array(
				'name'        => __( 'Midnight Burgundy Rose Estate', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-magenta-flower-boutique'       => array(
				'name'        => __( 'Midnight Magenta Flower Boutique', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-mother'                => array(
				'name'        => __( 'Midnight Peacock Mother', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-rose-gold-elegance'            => array(
				'name'        => __( 'Midnight Rose Gold Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-motherhood'           => array(
				'name'        => __( 'Midnight Sapphire Motherhood', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'mint-magnolia-mothers-delight'          => array(
				'name'        => __( 'Mint Magnolia Mothers Delight', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-mothers-crown'            => array(
				'name'        => __( 'Obsidian Gold Mothers Crown', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-ruby-rose-gala'                => array(
				'name'        => __( 'Obsidian Ruby Rose Gala', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'peach-blossom-mothers-embrace'          => array(
				'name'        => __( 'Peach Blossom Mothers Embrace', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'rainbow-petal-mothers-carnival'         => array(
				'name'        => __( 'Rainbow Petal Mothers Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-tulip-mothers-day'            => array(
				'name'        => __( 'Tangerine Tulip Mothers Day', 'rays-lead-capture' ),
				'category'    => __( 'Mother\'s Day', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Mother\'s Day seasonal styling for gifting, appreciation, events, bookings and lead capture.', 'rays-lead-capture' ),
			),

			/* New Year seasonal styles. */
			'new-year-aurora'                        => array(
				'name'        => 'New Year Aurora',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Atmospheric polar styling with aurora mint, violet, cyan and rose over midnight blue.',
			),
			'new-year-champagne-glow'                => array(
				'name'        => 'New Year Champagne Glow',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Elegant champagne-lounge styling with gold, rosé, ivory and deep merlot.',
			),
			'new-year-confetti-rush'                 => array(
				'name'        => 'New Year Confetti Rush',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Fast, playful party styling with coral, purple, yellow, aqua and afterparty navy.',
			),
			'new-year-cosmic-party'                  => array(
				'name'        => 'New Year Cosmic Party',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Deep-space celebration styling with cosmic purple, nebula pink, star cyan and gold.',
			),
			'new-year-fireworks'                     => array(
				'name'        => 'New Year Fireworks',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'High-energy midnight styling with firework gold, coral, purple and spark cyan.',
			),
			'new-year-golden-sunrise'                => array(
				'name'        => 'New Year Golden Sunrise',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Optimistic first-light styling with sunrise gold, solar orange, dawn rose and indigo.',
			),
			'new-year-midnight-gold'                 => array(
				'name'        => 'New Year Midnight Gold',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Premium black-tie countdown styling with midnight navy, champagne and metallic gold.',
			),
			'new-year-neon-countdown'                => array(
				'name'        => 'New Year Neon Countdown',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Futuristic countdown styling with neon cyan, violet, pulse pink and deep navy.',
			),
			'new-year-silver-spark'                  => array(
				'name'        => 'New Year Silver Spark',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'Polished metallic styling with silver, platinum, crystal ice and diamond blue.',
			),
			'new-year-times-square'                  => array(
				'name'        => 'New Year Times Square',
				'category'    => 'New Year',
				'badge'       => 'seasonal',
				'description' => 'High-energy city countdown styling with electric blue, signal red, gold and billboard cyan.',
			),
			'aqua-crystal-new-year-splash'           => array(
				'name'        => __( 'Aqua Crystal New Year Splash', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'burgundy-velvet-new-year-soiree'        => array(
				'name'        => __( 'Burgundy Velvet New Year Soiree', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'cherry-red-new-year-jubilee'            => array(
				'name'        => __( 'Cherry Red New Year Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'coral-confetti-new-year-party'          => array(
				'name'        => __( 'Coral Confetti New Year Party', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'electric-magenta-new-year-countdown'    => array(
				'name'        => __( 'Electric Magenta New Year Countdown', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'emerald-midnight-new-year-gala'         => array(
				'name'        => __( 'Emerald Midnight New Year Gala', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'golden-champagne-new-year-celebration'  => array(
				'name'        => __( 'Golden Champagne New Year Celebration', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-wishes-new-year'               => array(
				'name'        => __( 'Lavender Wishes New Year', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-firework-spectacle'    => array(
				'name'        => __( 'Midnight Crimson Firework Spectacle', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-cosmic-new-year'        => array(
				'name'        => __( 'Midnight Indigo Cosmic New Year', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-obsidian-gold-countdown'       => array(
				'name'        => __( 'Midnight Obsidian Gold Countdown', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-fireworks-festival'    => array(
				'name'        => __( 'Midnight Peacock Fireworks Festival', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-new-year-royale'      => array(
				'name'        => __( 'Midnight Sapphire New Year Royale', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'mint-fresh-start-new-year'              => array(
				'name'        => __( 'Mint Fresh Start New Year', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-new-year-estate'        => array(
				'name'        => __( 'Obsidian Copper New Year Estate', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'rainbow-sparkle-new-year-carnival'      => array(
				'name'        => __( 'Rainbow Sparkle New Year Carnival', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'rose-gold-new-year-radiance'            => array(
				'name'        => __( 'Rose Gold New Year Radiance', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-midnight-fireworks'      => array(
				'name'        => __( 'Royal Amethyst Midnight Fireworks', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'silver-frost-new-year-elegance'         => array(
				'name'        => __( 'Silver Frost New Year Elegance', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-sunrise-new-year'             => array(
				'name'        => __( 'Tangerine Sunrise New Year', 'rays-lead-capture' ),
				'category'    => __( 'New Year', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'New Year seasonal styling for celebrations, fresh-start campaigns, offers, events and lead capture.', 'rays-lead-capture' ),
			),

			/* Cyber Monday seasonal styles. */
			'aqua-velocity-cyber-checkout'           => array(
				'name'        => __( 'Aqua Velocity Cyber Checkout', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'arctic-silver-tech-marketplace'         => array(
				'name'        => __( 'Arctic Silver Tech Marketplace', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'electric-blue-cyber-monday-rush'        => array(
				'name'        => __( 'Electric Blue Cyber Monday Rush', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'electric-magenta-cyber-pulse'           => array(
				'name'        => __( 'Electric Magenta Cyber Pulse', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'holographic-candy-cyber-frenzy'         => array(
				'name'        => __( 'Holographic Candy Cyber Frenzy', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-plum-cyber-prestige'           => array(
				'name'        => __( 'Imperial Plum Cyber Prestige', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'lemon-lightning-cyber-sale'             => array(
				'name'        => __( 'Lemon Lightning Cyber Sale', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-cyber-thunder'         => array(
				'name'        => __( 'Midnight Crimson Cyber Thunder', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-emerald-tech-fortune'          => array(
				'name'        => __( 'Midnight Emerald Tech Fortune', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-neon-cyber-blitz'              => array(
				'name'        => __( 'Midnight Neon Cyber Blitz', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-ruby-cyber-vault'              => array(
				'name'        => __( 'Midnight Ruby Cyber Vault', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-digital-royale'       => array(
				'name'        => __( 'Midnight Sapphire Digital Royale', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'mint-pixel-fresh-deals'                 => array(
				'name'        => __( 'Mint Pixel Fresh Deals', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-circuit-sale'           => array(
				'name'        => __( 'Obsidian Copper Circuit Sale', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-cyber-elite'              => array(
				'name'        => __( 'Obsidian Gold Cyber Elite', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'royal-indigo-digital-dominion'          => array(
				'name'        => __( 'Royal Indigo Digital Dominion', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'sunset-amber-cyber-jubilee'             => array(
				'name'        => __( 'Sunset Amber Cyber Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-turbo-cyber-deals'            => array(
				'name'        => __( 'Tangerine Turbo Cyber Deals', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'tropical-lime-cyber-carnival'           => array(
				'name'        => __( 'Tropical Lime Cyber Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),
			'violet-flash-deal-festival'             => array(
				'name'        => __( 'Violet Flash Deal Festival', 'rays-lead-capture' ),
				'category'    => __( 'Cyber Monday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Cyber Monday styling for flash sales, digital shopping, technology promotions, checkout and lead capture.', 'rays-lead-capture' ),
			),

			/* Black Friday seasonal styles. */
			'aqua-crystal-black-friday-marketplace'  => array(
				'name'        => __( 'Aqua Crystal Black Friday Marketplace', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'black-velvet-copper-prestige'           => array(
				'name'        => __( 'Black Velvet Copper Prestige', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'coral-confetti-black-friday-deals'      => array(
				'name'        => __( 'Coral Confetti Black Friday Deals', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'emerald-savings-black-friday'           => array(
				'name'        => __( 'Emerald Savings Black Friday', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'golden-rush-black-friday-celebration'   => array(
				'name'        => __( 'Golden Rush Black Friday Celebration', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-luxury-shopping-weekend'       => array(
				'name'        => __( 'Lavender Luxury Shopping Weekend', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'lemon-lightning-black-friday-rush'      => array(
				'name'        => __( 'Lemon Lightning Black Friday Rush', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-doorbuster'            => array(
				'name'        => __( 'Midnight Crimson Doorbuster', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-electric-magenta-frenzy'       => array(
				'name'        => __( 'Midnight Electric Magenta Frenzy', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-emerald-vip-vault'             => array(
				'name'        => __( 'Midnight Emerald Vip Vault', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-onyx-neon-gold-spectacle'      => array(
				'name'        => __( 'Midnight Onyx Neon Gold Spectacle', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-black-friday-royale'   => array(
				'name'        => __( 'Midnight Peacock Black Friday Royale', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-luxury-sale'          => array(
				'name'        => __( 'Midnight Sapphire Luxury Sale', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'mint-raspberry-black-friday-delight'    => array(
				'name'        => __( 'Mint Raspberry Black Friday Delight', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-burgundy-black-friday-estate'  => array(
				'name'        => __( 'Obsidian Burgundy Black Friday Estate', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-black-friday-royale'      => array(
				'name'        => __( 'Obsidian Gold Black Friday Royale', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'platinum-frost-black-friday-elegance'   => array(
				'name'        => __( 'Platinum Frost Black Friday Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'rose-pink-black-friday-boutique'        => array(
				'name'        => __( 'Rose Pink Black Friday Boutique', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-black-friday-gala'       => array(
				'name'        => __( 'Royal Amethyst Black Friday Gala', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-flash-sale-carnival'          => array(
				'name'        => __( 'Tangerine Flash Sale Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Black Friday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Black Friday seasonal styling for premium retail, flash sales, VIP offers, shopping events and lead capture.', 'rays-lead-capture' ),
			),

			/*
			 * Holiday seasonal styles.
			 */
			'alpine-cranberry-holiday-chalet'        => array(
				'name'        => __( 'Alpine Cranberry Holiday Chalet', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'aqua-crystal-holiday-escape'            => array(
				'name'        => __( 'Aqua Crystal Holiday Escape', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'burgundy-velvet-holiday-estate'         => array(
				'name'        => __( 'Burgundy Velvet Holiday Estate', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'champagne-holiday-celebration'          => array(
				'name'        => __( 'Champagne Holiday Celebration', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'coral-holiday-joy-festival'             => array(
				'name'        => __( 'Coral Holiday Joy Festival', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-holiday-wishes'                => array(
				'name'        => __( 'Lavender Holiday Wishes', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'lemon-sunshine-holiday-jubilee'         => array(
				'name'        => __( 'Lemon Sunshine Holiday Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-holiday-spectacle'     => array(
				'name'        => __( 'Midnight Crimson Holiday Spectacle', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-emerald-holiday-royale'        => array(
				'name'        => __( 'Midnight Emerald Holiday Royale', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-holiday-cosmos'         => array(
				'name'        => __( 'Midnight Indigo Holiday Cosmos', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-onyx-holiday-starfall'         => array(
				'name'        => __( 'Midnight Onyx Holiday Starfall', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-holiday-lights'        => array(
				'name'        => __( 'Midnight Peacock Holiday Lights', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-holiday-splendor'     => array(
				'name'        => __( 'Midnight Sapphire Holiday Splendor', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'mint-holiday-gift-wonderland'           => array(
				'name'        => __( 'Mint Holiday Gift Wonderland', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-holiday-heritage'       => array(
				'name'        => __( 'Obsidian Copper Holiday Heritage', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-holiday-prestige'         => array(
				'name'        => __( 'Obsidian Gold Holiday Prestige', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'platinum-frost-holiday-elegance'        => array(
				'name'        => __( 'Platinum Frost Holiday Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'rose-gold-holiday-radiance'             => array(
				'name'        => __( 'Rose Gold Holiday Radiance', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-holiday-gala'            => array(
				'name'        => __( 'Royal Amethyst Holiday Gala', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-holiday-carnival'             => array(
				'name'        => __( 'Tangerine Holiday Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Holiday', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Holiday seasonal styling for gifting, celebrations, offers, events and lead capture.', 'rays-lead-capture' ),
			),

			/*
			 * Holiday seasonal styles.
			 */
			/* Christmas seasonal styles. */
			'aqua-crystal-christmas-snowglobe'       => array(
				'name'        => __( 'Aqua Crystal Christmas Snowglobe', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'burgundy-velvet-christmas-estate'       => array(
				'name'        => __( 'Burgundy Velvet Christmas Estate', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'candy-cane-christmas-delight'           => array(
				'name'        => __( 'Candy Cane Christmas Delight', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'frosted-mint-christmas-morning'         => array(
				'name'        => __( 'Frosted Mint Christmas Morning', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'gingerbread-christmas-bakery'           => array(
				'name'        => __( 'Gingerbread Christmas Bakery', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'golden-champagne-christmas-celebration' => array(
				'name'        => __( 'Golden Champagne Christmas Celebration', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-christmas-wishes'              => array(
				'name'        => __( 'Lavender Christmas Wishes', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-crimson-santa-spectacle'       => array(
				'name'        => __( 'Midnight Crimson Santa Spectacle', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-evergreen-christmas-royale'    => array(
				'name'        => __( 'Midnight Evergreen Christmas Royale', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-christmas-cosmos'       => array(
				'name'        => __( 'Midnight Indigo Christmas Cosmos', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-onyx-christmas-starfall'       => array(
				'name'        => __( 'Midnight Onyx Christmas Starfall', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-christmas-lights'      => array(
				'name'        => __( 'Midnight Peacock Christmas Lights', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-winter-wonderland'    => array(
				'name'        => __( 'Midnight Sapphire Winter Wonderland', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-christmas-heritage'     => array(
				'name'        => __( 'Obsidian Copper Christmas Heritage', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-christmas-gala'           => array(
				'name'        => __( 'Obsidian Gold Christmas Gala', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'platinum-snowflake-christmas-elegance'  => array(
				'name'        => __( 'Platinum Snowflake Christmas Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'rainbow-ornament-christmas-carnival'    => array(
				'name'        => __( 'Rainbow Ornament Christmas Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'rose-gold-christmas-radiance'           => array(
				'name'        => __( 'Rose Gold Christmas Radiance', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'royal-amethyst-christmas-eve'           => array(
				'name'        => __( 'Royal Amethyst Christmas Eve', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-christmas-sunrise'            => array(
				'name'        => __( 'Tangerine Christmas Sunrise', 'rays-lead-capture' ),
				'category'    => __( 'Christmas', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Christmas seasonal styling for festive offers, gifting, events, bookings and lead capture.', 'rays-lead-capture' ),
			),

			/* Christmas seasonal styles. */

			/*
			 * Transparent styles.
			 */

			/*
			 * Cell phone inspired styles.
			 */

			/*
			 * Feminine styles.
			 */

			/*
			 * Teen and Gen-Z styles.
			 */

			/*
			 * Social media styles.
			 */
			'mono-pulse'                             => array(
				'name'        => 'Mono Pulse',
				'category'    => 'Social Media',
				'badge'       => 'light',
				'description' => 'Vibe: Bold, opinionated, modern. Best for: News, commentary, real-time platforms. Palette: Black, white, charcoal gray.',
			),

			/*
			 * Business styles.
			 */

			/*
			 * Babies and kids styles.
			 */

			/*
			 * Consulting styles.
			 */

			/*
			 * Medical styles.
			 */

			/*
			 * Education styles.
			 *
			 * These category assignments intentionally preserve the catalogue
			 * supplied for the project, even where a description may appear
			 * more corporate than educational.
			 */

			/*
			 * Professional styles.
			 */

			/*
			 * Halloween styles.
			 */
			'black-cat-golden-charm'                 => array(
				'name'        => __( 'Black Cat Golden Charm', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'candy-corn-halloween-delight'           => array(
				'name'        => __( 'Candy Corn Halloween Delight', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'electric-trick-or-treat-parade'         => array(
				'name'        => __( 'Electric Trick Or Treat Parade', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'emerald-zombie-apocalypse'              => array(
				'name'        => __( 'Emerald Zombie Apocalypse', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'enchanted-pumpkin-carnival'             => array(
				'name'        => __( 'Enchanted Pumpkin Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'ghostly-lavender-manor'                 => array(
				'name'        => __( 'Ghostly Lavender Manor', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'haunted-peacock-midnight'               => array(
				'name'        => __( 'Haunted Peacock Midnight', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'haunted-rose-masquerade'                => array(
				'name'        => __( 'Haunted Rose Masquerade', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-haunted-castle'                => array(
				'name'        => __( 'Imperial Haunted Castle', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-gothic-cathedral'              => array(
				'name'        => __( 'Midnight Gothic Cathedral', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-magenta-nightmare'             => array(
				'name'        => __( 'Midnight Magenta Nightmare', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-pumpkin-inferno'               => array(
				'name'        => __( 'Midnight Pumpkin Inferno', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-witchcraft-coven'              => array(
				'name'        => __( 'Midnight Witchcraft Coven', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'monster-mint-mischief'                  => array(
				'name'        => __( 'Monster Mint Mischief', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-sorcery'                  => array(
				'name'        => __( 'Obsidian Gold Sorcery', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-vampire-ball'                  => array(
				'name'        => __( 'Obsidian Vampire Ball', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'pastel-potion-halloween'                => array(
				'name'        => __( 'Pastel Potion Halloween', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'platinum-moonlit-phantom'               => array(
				'name'        => __( 'Platinum Moonlit Phantom', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'spellbound-peach-pumpkin'               => array(
				'name'        => __( 'Spellbound Peach Pumpkin', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'toxic-neon-laboratory'                  => array(
				'name'        => __( 'Toxic Neon Laboratory', 'rays-lead-capture' ),
				'category'    => __( 'Halloween', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Halloween seasonal styling for promotions, events, bookings, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'burgundy-heritage-feast'                => array(
				'name'        => __( 'Burgundy Heritage Feast', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'caramel-peach-homecoming'               => array(
				'name'        => __( 'Caramel Peach Homecoming', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'cornflower-harvest-brunch'              => array(
				'name'        => __( 'Cornflower Harvest Brunch', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'cranberry-rose-harvest'                 => array(
				'name'        => __( 'Cranberry Rose Harvest', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'electric-autumn-festival'               => array(
				'name'        => __( 'Electric Autumn Festival', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'golden-harvest-thanksgiving'            => array(
				'name'        => __( 'Golden Harvest Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'honey-apple-orchard'                    => array(
				'name'        => __( 'Honey Apple Orchard', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-forest-banquet'                => array(
				'name'        => __( 'Imperial Forest Banquet', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'maple-leaf-thanksgiving'                => array(
				'name'        => __( 'Maple Leaf Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-cranberry-feast'               => array(
				'name'        => __( 'Midnight Cranberry Feast', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-indigo-gratitude'              => array(
				'name'        => __( 'Midnight Indigo Gratitude', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-olive-estate'                  => array(
				'name'        => __( 'Midnight Olive Estate', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-sapphire-harvest'              => array(
				'name'        => __( 'Midnight Sapphire Harvest', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-teal-thanksgiving'             => array(
				'name'        => __( 'Midnight Teal Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-copper-harvest'                => array(
				'name'        => __( 'Obsidian Copper Harvest', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'pumpkin-spice-celebration'              => array(
				'name'        => __( 'Pumpkin Spice Celebration', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'royal-aubergine-thanksgiving'           => array(
				'name'        => __( 'Royal Aubergine Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'spiced-cinnamon-thanksgiving'           => array(
				'name'        => __( 'Spiced Cinnamon Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'vibrant-sage-thanksgiving'              => array(
				'name'        => __( 'Vibrant Sage Thanksgiving', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'violet-harvest-jubilee'                 => array(
				'name'        => __( 'Violet Harvest Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'Thanksgiving', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Thanksgiving seasonal styling for offers, dining, events, gifting, gratitude and lead capture.', 'rays-lead-capture' ),
			),
			'campus-blue-horizon'                    => array(
				'name'        => __( 'Campus Blue Horizon', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'copper-executive-learning'              => array(
				'name'        => __( 'Copper Executive Learning', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'coral-creative-classroom'               => array(
				'name'        => __( 'Coral Creative Classroom', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'electric-knowledge-lab'                 => array(
				'name'        => __( 'Electric Knowledge Lab', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'emerald-academic-legacy'                => array(
				'name'        => __( 'Emerald Academic Legacy', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'imperial-sapphire-university'           => array(
				'name'        => __( 'Imperial Sapphire University', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'lavender-study-studio'                  => array(
				'name'        => __( 'Lavender Study Studio', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'lime-innovation-campus'                 => array(
				'name'        => __( 'Lime Innovation Campus', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'midnight-amethyst-academy'              => array(
				'name'        => __( 'Midnight Amethyst Academy', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'midnight-ivy-scholars'                  => array(
				'name'        => __( 'Midnight Ivy Scholars', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'midnight-magenta-scholars'              => array(
				'name'        => __( 'Midnight Magenta Scholars', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'midnight-peacock-research'              => array(
				'name'        => __( 'Midnight Peacock Research', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'mint-future-scholars'                   => array(
				'name'        => __( 'Mint Future Scholars', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'obsidian-gold-institute'                => array(
				'name'        => __( 'Obsidian Gold Institute', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'platinum-scholar-excellence'            => array(
				'name'        => __( 'Platinum Scholar Excellence', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'rosewood-literature-society'            => array(
				'name'        => __( 'Rosewood Literature Society', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'royal-crimson-convocation'              => array(
				'name'        => __( 'Royal Crimson Convocation', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'skybound-graduation-dreams'             => array(
				'name'        => __( 'Skybound Graduation Dreams', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'sunshine-learning-academy'              => array(
				'name'        => __( 'Sunshine Learning Academy', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),
			'tangerine-back-to-school'               => array(
				'name'        => __( 'Tangerine Back To School', 'rays-lead-capture' ),
				'category'    => __( 'Academics', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Academic campaign styling for Back to School, Enrollment, Graduation and School Holiday templates.', 'rays-lead-capture' ),
			),

			/*
			 * Wedding styles.
			 */
			'aqua-crystal-bridal-elegance'           => array(
				'name'        => __( 'Aqua Crystal Bridal Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'blushing-rose-bridal-romance'           => array(
				'name'        => __( 'Blushing Rose Bridal Romance', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'celestial-blue-bridal-atelier'          => array(
				'name'        => __( 'Celestial Blue Bridal Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'celestial-silver-bridal'                => array(
				'name'        => __( 'Celestial Silver Bridal', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'champagne-pearl-wedding-gala'           => array(
				'name'        => __( 'Champagne Pearl Wedding Gala', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'crimson-maharaja-wedding'               => array(
				'name'        => __( 'Crimson Maharaja Wedding', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'enchanted-moonlit-garden'               => array(
				'name'        => __( 'Enchanted Moonlit Garden', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-sapphire-ceremony'             => array(
				'name'        => __( 'Imperial Sapphire Ceremony', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'ivory-magnolia-wedding-bliss'           => array(
				'name'        => __( 'Ivory Magnolia Wedding Bliss', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-lace-bridal-dreams'            => array(
				'name'        => __( 'Lavender Lace Bridal Dreams', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-emerald-vows'                  => array(
				'name'        => __( 'Midnight Emerald Vows', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-peacock-wedding-palace'        => array(
				'name'        => __( 'Midnight Peacock Wedding Palace', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-gold-wedding-luxe'             => array(
				'name'        => __( 'Obsidian Gold Wedding Luxe', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'royal-plum-wedding-dynasty'             => array(
				'name'        => __( 'Royal Plum Wedding Dynasty', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'royal-turquoise-mehndi-festival'        => array(
				'name'        => __( 'Royal Turquoise Mehndi Festival', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'sapphire-champagne-reception'           => array(
				'name'        => __( 'Sapphire Champagne Reception', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'starlit-amethyst-wedding'               => array(
				'name'        => __( 'Starlit Amethyst Wedding', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'sunset-terracotta-vows'                 => array(
				'name'        => __( 'Sunset Terracotta Vows', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'tangerine-blossom-wedding-garden'       => array(
				'name'        => __( 'Tangerine Blossom Wedding Garden', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),
			'velvet-ruby-wedding-soiree'             => array(
				'name'        => __( 'Velvet Ruby Wedding Soiree', 'rays-lead-capture' ),
				'category'    => __( 'Wedding Season', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Wedding Season styling for bridal campaigns, ceremonies, receptions, bookings, offers and lead capture.', 'rays-lead-capture' ),
			),

			/*
			 * Summer / Spring Break styles.
			 */
			'azure-poolside-serenity'                => array(
				'name'        => __( 'Azure Poolside Serenity', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'citrus-garden-fresh'                    => array(
				'name'        => __( 'Citrus Garden Fresh', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'coral-riviera-escape'                   => array(
				'name'        => __( 'Coral Riviera Escape', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'crimson-sunset-regatta'                 => array(
				'name'        => __( 'Crimson Sunset Regatta', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'electric-sunset-afterglow'              => array(
				'name'        => __( 'Electric Sunset Afterglow', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'flamingo-garden-party'                  => array(
				'name'        => __( 'Flamingo Garden Party', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'golden-dune-retreat'                    => array(
				'name'        => __( 'Golden Dune Retreat', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'imperial-hibiscus-nights'               => array(
				'name'        => __( 'Imperial Hibiscus Nights', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'lavender-summer-daydream'               => array(
				'name'        => __( 'Lavender Summer Daydream', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'mango-sorbet-delight'                   => array(
				'name'        => __( 'Mango Sorbet Delight', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'midnight-orchid-oasis'                  => array(
				'name'        => __( 'Midnight Orchid Oasis', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'midnight-tropic-paradise'               => array(
				'name'        => __( 'Midnight Tropic Paradise', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'minty-coastal-breeze'                   => array(
				'name'        => __( 'Minty Coastal Breeze', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'neon-lagoon-festival'                   => array(
				'name'        => __( 'Neon Lagoon Festival', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'obsidian-beach-club'                    => array(
				'name'        => __( 'Obsidian Beach Club', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'platinum-ocean-pearl'                   => array(
				'name'        => __( 'Platinum Ocean Pearl', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'riviera-fig-twilight'                   => array(
				'name'        => __( 'Riviera Fig Twilight', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'royal-sapphire-marina'                  => array(
				'name'        => __( 'Royal Sapphire Marina', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'sunshine-lemonade-carnival'             => array(
				'name'        => __( 'Sunshine Lemonade Carnival', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),
			'watermelon-summer-social'               => array(
				'name'        => __( 'Watermelon Summer Social', 'rays-lead-capture' ),
				'category'    => __( 'Summer / Spring Break', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Seasonal resort, travel, leisure, events and warm-weather styling for Summer and Spring Break campaigns.', 'rays-lead-capture' ),
			),

			/*
			 * July 4th styles.
			 */

			/*
			 * July 4th replacement styles.
			 */
			'americana-summer-picnic'                => array(
				'name'        => __( 'Americana Summer Picnic', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'electric-star-spangled-night'           => array(
				'name'        => __( 'Electric Star Spangled Night', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'firecracker-carnival-pop'               => array(
				'name'        => __( 'Firecracker Carnival Pop', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'freedom-black-tie-gala'                 => array(
				'name'        => __( 'Freedom Black Tie Gala', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'freedom-coast-celebration'              => array(
				'name'        => __( 'Freedom Coast Celebration', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'freedom-lemonade-fair'                  => array(
				'name'        => __( 'Freedom Lemonade Fair', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'golden-independence-jubilee'            => array(
				'name'        => __( 'Golden Independence Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-firework-dynasty'              => array(
				'name'        => __( 'Imperial Firework Dynasty', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'independence-platinum-gala'             => array(
				'name'        => __( 'Independence Platinum Gala', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'liberty-emerald-fireworks'              => array(
				'name'        => __( 'Liberty Emerald Fireworks', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'liberty-fireworks-spectacular'          => array(
				'name'        => __( 'Liberty Fireworks Spectacular', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'liberty-lavender-celebration'           => array(
				'name'        => __( 'Liberty Lavender Celebration', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'liberty-mint-parade'                    => array(
				'name'        => __( 'Liberty Mint Parade', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-rocket-parade'                 => array(
				'name'        => __( 'Midnight Rocket Parade', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'oceanic-independence-regatta'           => array(
				'name'        => __( 'Oceanic Independence Regatta', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'patriotic-rose-garden'                  => array(
				'name'        => __( 'Patriotic Rose Garden', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'presidential-sapphire-soiree'           => array(
				'name'        => __( 'Presidential Sapphire Soiree', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'royal-liberty-velvet'                   => array(
				'name'        => __( 'Royal Liberty Velvet', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'starfire-crimson-authority'             => array(
				'name'        => __( 'Starfire Crimson Authority', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),
			'stars-and-stripes-jubilee'              => array(
				'name'        => __( 'Stars And Stripes Jubilee', 'rays-lead-capture' ),
				'category'    => __( 'July 4th', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Independence Day styling for July 4th campaigns, offers, events, bookings and lead capture.', 'rays-lead-capture' ),
			),

			/*
			 * Winter / Year End styles.
			 */
			'alpine-evergreen-hearth'                => array(
				'name'        => __( 'Alpine Evergreen Hearth', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'amber-snowbound-retreat'                => array(
				'name'        => __( 'Amber Snowbound Retreat', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'apricot-winter-sunrise'                 => array(
				'name'        => __( 'Apricot Winter Sunrise', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'arctic-prism-platinum'                  => array(
				'name'        => __( 'Arctic Prism Platinum', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'cozy-cinnamon-chalet'                   => array(
				'name'        => __( 'Cozy Cinnamon Chalet', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'crimson-polar-eclipse'                  => array(
				'name'        => __( 'Crimson Polar Eclipse', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'crystal-snowfall-elegance'              => array(
				'name'        => __( 'Crystal Snowfall Elegance', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'emerald-ice-cathedral'                  => array(
				'name'        => __( 'Emerald Ice Cathedral', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'fireside-ruby-festival'                 => array(
				'name'        => __( 'Fireside Ruby Festival', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'frostmint-wonderland'                   => array(
				'name'        => __( 'Frostmint Wonderland', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'golden-frost-celebration'               => array(
				'name'        => __( 'Golden Frost Celebration', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'imperial-glacier-palace'                => array(
				'name'        => __( 'Imperial Glacier Palace', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'lavender-snowglobe-dreams'              => array(
				'name'        => __( 'Lavender Snowglobe Dreams', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'midnight-aurora-kingdom'                => array(
				'name'        => __( 'Midnight Aurora Kingdom', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'mulled-wine-winter-gala'                => array(
				'name'        => __( 'Mulled Wine Winter Gala', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'northern-lights-nocturne'               => array(
				'name'        => __( 'Northern Lights Nocturne', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'obsidian-blizzard-luxe'                 => array(
				'name'        => __( 'Obsidian Blizzard Luxe', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'polar-blue-serenity'                    => array(
				'name'        => __( 'Polar Blue Serenity', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'roseberry-winter-romance'               => array(
				'name'        => __( 'Roseberry Winter Romance', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),
			'winterberry-sugar-market'               => array(
				'name'        => __( 'Winterberry Sugar Market', 'rays-lead-capture' ),
				'category'    => __( 'Winter / Year End', 'rays-lead-capture' ),
				'badge'       => 'seasonal',
				'description' => __( 'Winter and Year End seasonal styling for offers, bookings, events, engagement and lead capture.', 'rays-lead-capture' ),
			),

			/* B2B Manufacturing & Industrial industry styles. */
			'blacksmith-gold-reserve'                => array(
				'name'        => __( 'Blacksmith Gold Reserve', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Forged gold, bronze, copper and carbon styling for tooling, materials and heavy manufacturing campaigns.', 'rays-lead-capture' ),
			),
			'brassworks-engineering-club'            => array(
				'name'        => __( 'Brassworks Engineering Club', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Heritage brass, bronze and workshop styling for engineering, tooling and industrial operations.', 'rays-lead-capture' ),
			),
			'carbon-electric-manufacturing'          => array(
				'name'        => __( 'Carbon Electric Manufacturing', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Electric teal, mint and carbon styling for modern manufacturing, components and smart production.', 'rays-lead-capture' ),
			),
			'cerulean-quality-works'                 => array(
				'name'        => __( 'Cerulean Quality Works', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Cerulean, metrology teal and inspection-slate styling for quality, audit and compliance workflows.', 'rays-lead-capture' ),
			),
			'copperworks-premium'                    => array(
				'name'        => __( 'Copperworks Premium', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Premium copper, terracotta, brass and patina styling for fabrication and production campaigns.', 'rays-lead-capture' ),
			),
			'crimson-heavy-industries'               => array(
				'name'        => __( 'Crimson Heavy Industries', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Crimson, rust, amber and machinery tones for heavy-industry quality and corrective-action workflows.', 'rays-lead-capture' ),
			),
			'emerald-process-engineering'            => array(
				'name'        => __( 'Emerald Process Engineering', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Emerald, mineral teal and process-aqua styling for process engineering and supplier-quality workflows.', 'rays-lead-capture' ),
			),
			'executive-mechatronics-cold-light'      => array(
				'name'        => __( 'Executive Mechatronics', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Cold-light mechatronics styling with technical teal, cyan and precision engineering details.', 'rays-lead-capture' ),
			),
			'graphite-mint-precision-cold-light'     => array(
				'name'        => __( 'Graphite Mint Precision', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Graphite and mint precision styling for tolerance, inspection and technical labeling workflows.', 'rays-lead-capture' ),
			),
			'imperial-machine-works'                 => array(
				'name'        => __( 'Imperial Machine Works', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Burgundy, brass and workshop-metal styling for machine works, commercial production and order planning.', 'rays-lead-capture' ),
			),
			'ironclad-amber-works'                   => array(
				'name'        => __( 'Ironclad Amber Works', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Industrial amber, oxide orange and iron styling for containment, rework and rugged plant workflows.', 'rays-lead-capture' ),
			),
			'molten-foundry-reserve'                 => array(
				'name'        => __( 'Molten Foundry Reserve', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Molten copper, furnace red and heated gold styling for foundry, metals and material campaigns.', 'rays-lead-capture' ),
			),
			'neon-robotics-lab'                      => array(
				'name'        => __( 'Neon Robotics Lab', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Violet, cyan and neon robotics styling for prototypes, traceability and new-product introduction.', 'rays-lead-capture' ),
			),
			'platinum-automation-systems'            => array(
				'name'        => __( 'Platinum Automation Systems', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Platinum, automation teal and robotics cyan styling for capacity, forecasting and automated production.', 'rays-lead-capture' ),
			),
			'precision-cobalt-engineering'           => array(
				'name'        => __( 'Precision Cobalt Engineering', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Cobalt, indigo and laser-cyan styling for drawings, manufacturability and production-part approval.', 'rays-lead-capture' ),
			),
			'quantum-factory-modern'                 => array(
				'name'        => __( 'Quantum Factory Modern', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Industry 4.0 teal, violet and data-cyan styling for digital production, traceability and pilot runs.', 'rays-lead-capture' ),
			),
			'saffron-production-systems'             => array(
				'name'        => __( 'Saffron Production Systems', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Saffron, coral and warm-alloy styling for volume planning, ramp-up and inventory programs.', 'rays-lead-capture' ),
			),
			'terracotta-production-house'            => array(
				'name'        => __( 'Terracotta Production House', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'light',
				'description' => __( 'Terracotta, ochre and saffron styling for recurring production and release scheduling.', 'rays-lead-capture' ),
			),
			'titanium-forge-executive'               => array(
				'name'        => __( 'Titanium Forge Executive', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Titanium blue, steel and electric-cyan styling for supplier qualification, capability and program leadership.', 'rays-lead-capture' ),
			),
			'vanguard-copper-command'                => array(
				'name'        => __( 'Vanguard Copper Command', 'rays-lead-capture' ),
				'category'    => __( 'B2B Manufacturing & Industrial', 'rays-lead-capture' ),
				'badge'       => 'dark',
				'description' => __( 'Executive copper, mahogany and gold styling for RFQs, customer communication and production control.', 'rays-lead-capture' ),
			),

			/* Beauty & Personal Care industry styles. */
			'amethyst-aesthetic-clinic'              => array(
				'name'        => __( 'Amethyst Aesthetic Clinic', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Amethyst, violet and rose styling for facial, evening and treatment-oriented beauty experiences.', 'rays-lead-capture' ),
			),
			'aqua-glow-dermal-studio'                => array(
				'name'        => __( 'Aqua Glow Dermal Studio', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Aqua, hydro-blue and mint styling for cleanser, hydration and aftercare campaigns.', 'rays-lead-capture' ),
			),
			'black-orchid-beauty-reserve'            => array(
				'name'        => __( 'Black Orchid Beauty Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Dark orchid, magenta and rose-metal styling for fragrance, brow and prestige beauty experiences.', 'rays-lead-capture' ),
			),
			'bronze-sun-body-luxe'                   => array(
				'name'        => __( 'Bronze Sun Body Luxe', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Bronze, copper and amber styling for body, foot and sun-kissed personal-care routines.', 'rays-lead-capture' ),
			),
			'cherry-blossom-beauty-studio'           => array(
				'name'        => __( 'Cherry Blossom Beauty Studio', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cherry blossom, coral and mauve styling for bridal, nail and soft-glam beauty campaigns.', 'rays-lead-capture' ),
			),
			'coral-silk-haircare'                    => array(
				'name'        => __( 'Coral Silk Haircare', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Coral, raspberry and gloss-peach styling for hair routines, curls and heat styling.', 'rays-lead-capture' ),
			),
			'electric-fuchsia-glam'                  => array(
				'name'        => __( 'Electric Fuchsia Glam', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Fuchsia, violet and hot-pink styling for occasion makeup and bold beauty inspiration.', 'rays-lead-capture' ),
			),
			'emerald-botanical-beauty'               => array(
				'name'        => __( 'Emerald Botanical Beauty', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Emerald, botanical green and marigold styling for ingredient-led, vegan and scalp-care experiences.', 'rays-lead-capture' ),
			),
			'golden-papaya-beauty-house'             => array(
				'name'        => __( 'Golden Papaya Beauty House', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Papaya, mango and hibiscus styling for exfoliation and seasonal beauty edits.', 'rays-lead-capture' ),
			),
			'honey-almond-spa-classic'               => array(
				'name'        => __( 'Honey Almond Spa Classic', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Honey, almond, terracotta and marigold styling for moisturizer, hand and replenishment routines.', 'rays-lead-capture' ),
			),
			'lavender-cloud-wellness'                => array(
				'name'        => __( 'Lavender Cloud Wellness', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Lavender, lilac and periwinkle styling for preparation, maintenance and fragrance-free beauty guidance.', 'rays-lead-capture' ),
			),
			'mint-pearl-clean-beauty'                => array(
				'name'        => __( 'Mint Pearl Clean Beauty', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mint, jade and coral styling for clean-beauty refills, wash-day care and container-return programs.', 'rays-lead-capture' ),
			),
			'ocean-mineral-beauty'                   => array(
				'name'        => __( 'Ocean Mineral Beauty', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Ocean teal, mineral blue and seafoam styling for fresh morning and body-care routines.', 'rays-lead-capture' ),
			),
			'peach-sorbet-skincare'                  => array(
				'name'        => __( 'Peach Sorbet Skincare', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Peach, apricot, coral and citrus styling for skincare and quick beauty routines.', 'rays-lead-capture' ),
			),
			'platinum-skin-laboratory'               => array(
				'name'        => __( 'Platinum Skin Laboratory', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Clinical cobalt, cyan and silver styling for serum, complexion and facial-service campaigns.', 'rays-lead-capture' ),
			),
			'rose-quartz-beauty-atelier'             => array(
				'name'        => __( 'Rose Quartz Beauty Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Rose quartz, raspberry and champagne styling for discovery, consultation and routine-finder experiences.', 'rays-lead-capture' ),
			),
			'ruby-rouge-maison'                      => array(
				'name'        => __( 'Ruby Rouge Maison', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Ruby, crimson and gold styling for shade, lip-color and makeup-service campaigns.', 'rays-lead-capture' ),
			),
			'sapphire-salon-executive'               => array(
				'name'        => __( 'Sapphire Salon Executive', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Sapphire, indigo and aqua styling for grooming, color-treated hair and styling services.', 'rays-lead-capture' ),
			),
			'tangerine-beauty-bar'                   => array(
				'name'        => __( 'Tangerine Beauty Bar', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Tangerine, coral and magenta styling for nail color and playful beauty-bar experiences.', 'rays-lead-capture' ),
			),
			'velvet-plum-cosmetics'                  => array(
				'name'        => __( 'Velvet Plum Cosmetics', 'rays-lead-capture' ),
				'category'    => __( 'Beauty & Personal Care', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Plum, berry, violet and fuchsia styling for makeup, lash and luxe cosmetics campaigns.', 'rays-lead-capture' ),
			),

			/* Coaches & Consultants industry styles. */
			'amber-breakthrough-institute'           => array(
				'name'        => __( 'Amber Breakthrough Institute', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Amber, orange and gold styling for breakthrough, intensive and action-oriented coaching.', 'rays-lead-capture' ),
			),
			'aqua-leadership-forum'                  => array(
				'name'        => __( 'Aqua Leadership Forum', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Aqua, jade and fresh-lime styling for leadership development, facilitation and group learning.', 'rays-lead-capture' ),
			),
			'arctic-vision-consulting'               => array(
				'name'        => __( 'Arctic Vision Consulting', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cyan, teal and periwinkle styling for future-focused consulting, transformation and strategic vision.', 'rays-lead-capture' ),
			),
			'clarity-azure-studio'                   => array(
				'name'        => __( 'Clarity Azure Studio', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Azure, teal and aqua styling for clarity sessions, diagnostic work and focused advisory conversations.', 'rays-lead-capture' ),
			),
			'cobalt-performance-lab'                 => array(
				'name'        => __( 'Cobalt Performance Lab', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cobalt, cyan and progress-green styling for performance, productivity and accountability coaching.', 'rays-lead-capture' ),
			),
			'coral-momentum-collective'              => array(
				'name'        => __( 'Coral Momentum Collective', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Coral, tangerine and raspberry styling for momentum, habits, confidence and community coaching.', 'rays-lead-capture' ),
			),
			'emerald-executive-circle'               => array(
				'name'        => __( 'Emerald Executive Circle', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Emerald, jade and mint styling for executive coaching, leadership teams and senior advisory work.', 'rays-lead-capture' ),
			),
			'gilded-authority-advisory'              => array(
				'name'        => __( 'Gilded Authority Advisory', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Burgundy, plum and gold styling for premium strategic advisory, executive counsel and VIP sessions.', 'rays-lead-capture' ),
			),
			'golden-compass-consulting'              => array(
				'name'        => __( 'Golden Compass Consulting', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Gold, copper and amber styling for roadmap, direction-setting and strategic consulting.', 'rays-lead-capture' ),
			),
			'indigo-strategy-council'                => array(
				'name'        => __( 'Indigo Strategy Council', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Indigo, violet and cyan styling for strategy, offsites, decision-making and boardroom consulting.', 'rays-lead-capture' ),
			),
			'jade-growth-advisory'                   => array(
				'name'        => __( 'Jade Growth Advisory', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Jade, emerald and mint styling for growth, business coaching and implementation support.', 'rays-lead-capture' ),
			),
			'mandarin-success-society'               => array(
				'name'        => __( 'Mandarin Success Society', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mandarin, coral and gold styling for mastermind, group coaching and success programmes.', 'rays-lead-capture' ),
			),
			'paprika-business-mentor'                => array(
				'name'        => __( 'Paprika Business Mentor', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Paprika, orange and gold styling for founder, business and practical mentor-led coaching.', 'rays-lead-capture' ),
			),
			'platinum-insight-partners'              => array(
				'name'        => __( 'Platinum Insight Partners', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Teal, cobalt and platinum styling for diagnostics, insight, process review and operational consulting.', 'rays-lead-capture' ),
			),
			'rosewood-personal-brand-counsel'        => array(
				'name'        => __( 'Rosewood Personal Brand Counsel', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Rosewood, coral and gold styling for communication, confidence and personal-positioning coaching.', 'rays-lead-capture' ),
			),
			'royal-persimmon-mentor'                 => array(
				'name'        => __( 'Royal Persimmon Mentor', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Persimmon, crimson and saffron styling for career, founder and decision coaching.', 'rays-lead-capture' ),
			),
			'saffron-visionary-studio'               => array(
				'name'        => __( 'Saffron Visionary Studio', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Saffron, papaya and berry styling for vision, ideation, workshops and future planning.', 'rays-lead-capture' ),
			),
			'terracotta-leadership-house'            => array(
				'name'        => __( 'Terracotta Leadership House', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Terracotta, brick and brass styling for leadership, delegation, difficult conversations and team alignment.', 'rays-lead-capture' ),
			),
			'turquoise-clarity-practice'             => array(
				'name'        => __( 'Turquoise Clarity Practice', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Turquoise, green and violet styling for reflection, boundaries, coaching fit and clarity work.', 'rays-lead-capture' ),
			),
			'violet-transformation-office'           => array(
				'name'        => __( 'Violet Transformation Office', 'rays-lead-capture' ),
				'category'    => __( 'Coaches & Consultants', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Violet, orchid and aqua styling for transition, change leadership and transformation coaching.', 'rays-lead-capture' ),
			),

			/* Ecommerce & Retail industry styles. */
			'arctic-fulfillment-pro'                 => array(
				'name'        => __( 'Arctic Fulfillment Pro', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cold fulfillment, logistics and tracking styling for shipping, stock and returns workflows.', 'rays-lead-capture' ),
			),
			'burgundy-boutique-club'                 => array(
				'name'        => __( 'Burgundy Boutique Club', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Burgundy, wine and rose-copper styling for boutique collections, wishlists and social shopping.', 'rays-lead-capture' ),
			),
			'cerulean-storefront-pro'                => array(
				'name'        => __( 'Cerulean Storefront Pro', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cerulean, teal and aqua styling for storefront discovery, categories and store navigation.', 'rays-lead-capture' ),
			),
			'copper-merchant-house'                  => array(
				'name'        => __( 'Copper Merchant House', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Copper, amber and parchment styling for gift cards, gifting and traditional retail experiences.', 'rays-lead-capture' ),
			),
			'coral-checkout-studio'                  => array(
				'name'        => __( 'Coral Checkout Studio', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Coral, watermelon and gold styling for cart recovery, checkout reminders and conversion offers.', 'rays-lead-capture' ),
			),
			'crimson-cartelier'                      => array(
				'name'        => __( 'Crimson Cartelier', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Crimson, merlot and gold styling for urgency-led promotions and premium commerce campaigns.', 'rays-lead-capture' ),
			),
			'electric-marketplace'                   => array(
				'name'        => __( 'Electric Marketplace', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cobalt, cyan and mint styling for product discovery, comparison and marketplace interactions.', 'rays-lead-capture' ),
			),
			'emerald-commerce-society'               => array(
				'name'        => __( 'Emerald Commerce Society', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Emerald, jade and cyan styling for loyalty, referrals and customer-community experiences.', 'rays-lead-capture' ),
			),
			'golden-cart-classic'                    => array(
				'name'        => __( 'Golden Cart Classic', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Amber, caramel and gold styling for storewide offers and classic retail promotions.', 'rays-lead-capture' ),
			),
			'indigo-cart-executive'                  => array(
				'name'        => __( 'Indigo Cart Executive', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Indigo, blue and cyan styling for pre-orders, waitlists and executive commerce flows.', 'rays-lead-capture' ),
			),
			'mahogany-retail-reserve'                => array(
				'name'        => __( 'Mahogany Retail Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mahogany, copper and amber styling for in-store exclusives and premium product care.', 'rays-lead-capture' ),
			),
			'mango-conversion-market'                => array(
				'name'        => __( 'Mango Conversion Market', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mango, orange and raspberry styling for first-order incentives and spend-and-save campaigns.', 'rays-lead-capture' ),
			),
			'midnight-mint-commerce'                 => array(
				'name'        => __( 'Midnight Mint Commerce', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Dark mint and teal styling for subscriptions, replenishment and recurring commerce.', 'rays-lead-capture' ),
			),
			'platinum-retail-grid'                   => array(
				'name'        => __( 'Platinum Retail Grid', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Platinum, steel and cyan styling for product comparison, preference and FAQ experiences.', 'rays-lead-capture' ),
			),
			'royal-azure-department-store'           => array(
				'name'        => __( 'Royal Azure Department Store', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Azure, sapphire and turquoise styling for department-store discovery and cross-sell campaigns.', 'rays-lead-capture' ),
			),
			'ruby-flash-commerce'                    => array(
				'name'        => __( 'Ruby Flash Commerce', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Ruby, vermilion and gold styling for product drops, low-stock urgency and launches.', 'rays-lead-capture' ),
			),
			'saffron-bazaar-premium'                 => array(
				'name'        => __( 'Saffron Bazaar Premium', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Saffron, orange and pomegranate styling for bundles, multi-buy and gift-led retail.', 'rays-lead-capture' ),
			),
			'terracotta-artisan-market'              => array(
				'name'        => __( 'Terracotta Artisan Market', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Terracotta, clay and gold styling for personalized, sampled and build-your-own products.', 'rays-lead-capture' ),
			),
			'turquoise-click-collect'                => array(
				'name'        => __( 'Turquoise Click & Collect', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Turquoise, aqua and mint styling for pickup, locator and order-experience flows.', 'rays-lead-capture' ),
			),
			'violet-commerce-lab'                    => array(
				'name'        => __( 'Violet Commerce Lab', 'rays-lead-capture' ),
				'category'    => __( 'Ecommerce & Retail', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Violet, indigo and cyan styling for product education, how-to and interactive commerce.', 'rays-lead-capture' ),
			),

			/* Education & Training industry styles. */
			'amber-masterclass-guild'                => array(
				'name'        => __( 'Amber Masterclass Guild', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Warm masterclass and expert-training styling for premium workshops, intensives and advanced instruction.', 'rays-lead-capture' ),
			),
			'aqua-language-academy'                  => array(
				'name'        => __( 'Aqua Language Academy', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Aqua, teal and violet styling for language learning, placement, communication and international study.', 'rays-lead-capture' ),
			),
			'azure-career-accelerator'               => array(
				'name'        => __( 'Azure Career Accelerator', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Azure, cobalt and teal styling for employability, career development and professional upskilling.', 'rays-lead-capture' ),
			),
			'burgundy-lecture-society'               => array(
				'name'        => __( 'Burgundy Lecture Society', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Burgundy, mahogany and gold styling for lecture programs, continuing education and traditional academic events.', 'rays-lead-capture' ),
			),
			'cobalt-certification-institute'         => array(
				'name'        => __( 'Cobalt Certification Institute', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cobalt, teal and verification-cyan styling for credentials, assessment and certification programs.', 'rays-lead-capture' ),
			),
			'copper-apprenticeship-hall'             => array(
				'name'        => __( 'Copper Apprenticeship Hall', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Copper, rust and brass styling for practical instruction, apprenticeships and hands-on in-person training.', 'rays-lead-capture' ),
			),
			'coral-graduation-studio'                => array(
				'name'        => __( 'Coral Graduation Studio', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Coral, raspberry and gold styling for graduation, completion and learner-success campaigns.', 'rays-lead-capture' ),
			),
			'crimson-achievement-college'            => array(
				'name'        => __( 'Crimson Achievement College', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Crimson, ruby and honors-gold styling for admissions, scholarships and achievement-focused education.', 'rays-lead-capture' ),
			),
			'emerald-learning-conservatory'          => array(
				'name'        => __( 'Emerald Learning Conservatory', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Emerald, jade and mint styling for advanced learning communities, cohorts and continuing study.', 'rays-lead-capture' ),
			),
			'golden-thesis-institute'                => array(
				'name'        => __( 'Golden Thesis Institute', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Auburn, burgundy and scholar-gold styling for postgraduate study, thesis support and research mentoring.', 'rays-lead-capture' ),
			),
			'indigo-research-forum'                  => array(
				'name'        => __( 'Indigo Research Forum', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Indigo, analytical blue and cyan styling for research, methodology and advanced academic learning.', 'rays-lead-capture' ),
			),
			'marigold-tutor-house'                   => array(
				'name'        => __( 'Marigold Tutor House', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Marigold, amber and coral styling for tutoring, study planning and learner support.', 'rays-lead-capture' ),
			),
			'mint-discovery-school'                  => array(
				'name'        => __( 'Mint Discovery School', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mint, jade and explorer-blue styling for beginner learning, enrichment and progress-led education.', 'rays-lead-capture' ),
			),
			'papaya-skills-workshop'                 => array(
				'name'        => __( 'Papaya Skills Workshop', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Papaya, coral and yellow styling for practical workshops, bootcamps and skills training.', 'rays-lead-capture' ),
			),
			'platinum-faculty-network'               => array(
				'name'        => __( 'Platinum Faculty Network', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Platinum, cobalt and cyan styling for faculty, enterprise learning and professional development.', 'rays-lead-capture' ),
			),
			'sapphire-scholar-academy'               => array(
				'name'        => __( 'Sapphire Scholar Academy', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Sapphire, indigo and cyan styling for selective programs, enrollment and academic credentials.', 'rays-lead-capture' ),
			),
			'scarlet-seminar-club'                   => array(
				'name'        => __( 'Scarlet Seminar Club', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Scarlet, paprika and gold styling for seminars, custom training and instructor-led programs.', 'rays-lead-capture' ),
			),
			'sunrise-learning-studio'                => array(
				'name'        => __( 'Sunrise Learning Studio', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Orange, coral and raspberry styling for online learning, course previews and flexible study.', 'rays-lead-capture' ),
			),
			'turquoise-knowledge-lab'                => array(
				'name'        => __( 'Turquoise Knowledge Lab', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Turquoise, blue and mint styling for digital lessons, labs, resources and interactive learning.', 'rays-lead-capture' ),
			),
			'violet-future-classroom'                => array(
				'name'        => __( 'Violet Future Classroom', 'rays-lead-capture' ),
				'category'    => __( 'Education & Training', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Violet, indigo and cyan styling for virtual, hybrid and future-skills education.', 'rays-lead-capture' ),
			),

			/* Finance, Insurance & Accounting industry styles. */
			'banknote-heritage-private-finance'      => array(
				'name'        => __( 'Banknote Heritage Private Finance', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Classic banknote, ledger and private-finance styling for reviews, records and advisory workflows.', 'rays-lead-capture' ),
			),
			'black-ledger-quant'                     => array(
				'name'        => __( 'Black Ledger Quant', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Quantitative ledger, risk-model and audit-analytics styling for forecasting, controls and analytical reviews.', 'rays-lead-capture' ),
			),
			'bullion-bordeaux-wealth-office'         => array(
				'name'        => __( 'Bullion & Bordeaux Wealth Office', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Private-wealth, estate and premium advisory styling inspired by bullion and investment certificates.', 'rays-lead-capture' ),
			),
			'cheque-rose-accounting'                 => array(
				'name'        => __( 'Cheque Rose Accounting', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Boutique accounting styling for bookkeeping, reconciliation and small-business finance workflows.', 'rays-lead-capture' ),
			),
			'copper-claim-registry'                  => array(
				'name'        => __( 'Copper Claim Registry', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Archival policy, claims and underwriting styling for insurance documentation and claims guidance.', 'rays-lead-capture' ),
			),
			'copper-coin-retirement-reserve'         => array(
				'name'        => __( 'Copper Coin Retirement Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Retirement, pension and long-horizon savings styling with reserve-ledger and minted-coin details.', 'rays-lead-capture' ),
			),
			'credit-mint-financial-desk'             => array(
				'name'        => __( 'Credit Mint Financial Desk', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Modern consumer-finance styling for credit reviews, lending, refinancing and loan preparation.', 'rays-lead-capture' ),
			),
			'cyan-compliance-matrix'                 => array(
				'name'        => __( 'Cyan Compliance Matrix', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Compliance, AML, controls and regulatory-reporting styling for audit and risk workflows.', 'rays-lead-capture' ),
			),
			'ice-mint-actuarial-office'              => array(
				'name'        => __( 'Ice Mint Actuarial Office', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Actuarial, pricing and benefits-risk styling for insurance modeling and coverage analysis.', 'rays-lead-capture' ),
			),
			'indigo-security-treasury'               => array(
				'name'        => __( 'Indigo Security Treasury', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Treasury, corporate banking and secure-document styling for controlled financial operations.', 'rays-lead-capture' ),
			),
			'mahogany-fiscal-chamber'                => array(
				'name'        => __( 'Mahogany Fiscal Chamber', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive tax, forensic accounting and complex fiscal-advisory styling.', 'rays-lead-capture' ),
			),
			'oxblood-assurance-guild'                => array(
				'name'        => __( 'Oxblood Assurance Guild', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Formal assurance and underwriting styling inspired by historic policies, certificates and brokerage registers.', 'rays-lead-capture' ),
			),
			'peacock-insurance-exchange'             => array(
				'name'        => __( 'Peacock Insurance Exchange', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Institutional insurance styling for policy comparison, underwriting and premium exchange workflows.', 'rays-lead-capture' ),
			),
			'petrol-market-intelligence'             => array(
				'name'        => __( 'Petrol Market Intelligence', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Investment-research and market-intelligence styling for portfolio, performance and forecasting reviews.', 'rays-lead-capture' ),
			),
			'royal-credit-bureau'                    => array(
				'name'        => __( 'Royal Credit Bureau', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Credit, lending and mortgage-assessment styling with verification and approval cues.', 'rays-lead-capture' ),
			),
			'saffron-balance-sheet'                  => array(
				'name'        => __( 'Saffron Balance Sheet', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Accounting-report and balance-sheet styling for statements, management accounts and reconciliations.', 'rays-lead-capture' ),
			),
			'sterling-bond-advisory'                 => array(
				'name'        => __( 'Sterling Bond Advisory', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Fixed-income and capital-markets styling for investment review, advisory and financial planning.', 'rays-lead-capture' ),
			),
			'terracotta-invoice-bureau'              => array(
				'name'        => __( 'Terracotta Invoice Bureau', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Invoicing, receivables and bookkeeping styling inspired by organized office records and payment slips.', 'rays-lead-capture' ),
			),
			'vault-signal-capital'                   => array(
				'name'        => __( 'Vault Signal Capital', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Institutional capital, treasury and executive-finance styling for high-trust financial reviews.', 'rays-lead-capture' ),
			),
			'vermilion-tax-ledger'                   => array(
				'name'        => __( 'Vermilion Tax Ledger', 'rays-lead-capture' ),
				'category'    => __( 'Finance, Insurance & Accounting', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Tax, filing and bookkeeping styling influenced by official documents, ledgers and reconciliation marks.', 'rays-lead-capture' ),
			),

			/* Fitness & Wellness industry styles. */
			'arctic-mobility-clinic'                 => array(
				'name'        => __( 'Arctic Mobility Clinic', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Clinical movement, mobility, posture and recovery styling for assessment and flexibility-focused fitness experiences.', 'rays-lead-capture' ),
			),
			'cerulean-fitness-institute'             => array(
				'name'        => __( 'Cerulean Fitness Institute', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Professional training, assessment and fitness-education styling for orientations, technique and coaching workflows.', 'rays-lead-capture' ),
			),
			'champagne-body-atelier'                 => array(
				'name'        => __( 'Champagne Body Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium Pilates, barre, sculpting and private-conditioning styling with an editorial wellness character.', 'rays-lead-capture' ),
			),
			'copper-peak-athletics'                  => array(
				'name'        => __( 'Copper Peak Athletics', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive athletic, outdoor and endurance styling for functional training and performance preparation.', 'rays-lead-capture' ),
			),
			'electric-indigo-athlete-lab'            => array(
				'name'        => __( 'Electric Indigo Athlete Lab', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Technical performance, HIIT and fitness-technology styling for high-intensity and competitive programs.', 'rays-lead-capture' ),
			),
			'emerald-recovery-reserve'               => array(
				'name'        => __( 'Emerald Recovery Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium recovery, longevity and restorative-performance styling for recovery and wellness facilities.', 'rays-lead-capture' ),
			),
			'glacier-pulse-training'                 => array(
				'name'        => __( 'Glacier Pulse Training', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Performance-focused strength, conditioning and cardio styling for structured athletic training.', 'rays-lead-capture' ),
			),
			'golden-hour-wellness-club'              => array(
				'name'        => __( 'Golden Hour Wellness Club', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Warm premium wellness styling for restorative movement, retreats, memberships and holistic programs.', 'rays-lead-capture' ),
			),
			'jade-vitality-practice'                 => array(
				'name'        => __( 'Jade Vitality Practice', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Preventive wellness and sustainable-fitness styling for healthy movement, beginner and long-term wellbeing programs.', 'rays-lead-capture' ),
			),
			'lagoon-balance-collective'              => array(
				'name'        => __( 'Lagoon Balance Collective', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Approachable yoga, stretching, mindful movement and balanced-lifestyle styling.', 'rays-lead-capture' ),
			),
			'mandarin-strength-house'                => array(
				'name'        => __( 'Mandarin Strength House', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Disciplined strength-programming styling for free weights, progressive overload and technique sessions.', 'rays-lead-capture' ),
			),
			'midnight-aqua-wellness'                 => array(
				'name'        => __( 'Midnight Aqua Wellness', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Immersive meditation, breathwork, sleep and restorative-wellness styling.', 'rays-lead-capture' ),
			),
			'obsidian-teal-performance'              => array(
				'name'        => __( 'Obsidian Teal Performance', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Elite performance-lab styling for diagnostics, private coaching and technical fitness assessment.', 'rays-lead-capture' ),
			),
			'paprika-endurance-society'              => array(
				'name'        => __( 'Paprika Endurance Society', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Heritage endurance-sport styling for running, cycling, race preparation and training communities.', 'rays-lead-capture' ),
			),
			'royal-amethyst-movement'                => array(
				'name'        => __( 'Royal Amethyst Movement', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Boutique Pilates, barre, dance fitness and posture-program styling.', 'rays-lead-capture' ),
			),
			'ruby-power-collective'                  => array(
				'name'        => __( 'Ruby Power Collective', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Bold strength, group training and transformation styling for energetic fitness communities.', 'rays-lead-capture' ),
			),
			'saffron-transformation-camp'            => array(
				'name'        => __( 'Saffron Transformation Camp', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Challenge, accountability and intensive-program styling for transformation sprints and fitness campaigns.', 'rays-lead-capture' ),
			),
			'solar-peach-fitness-club'               => array(
				'name'        => __( 'Solar Peach Fitness Club', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Friendly community-fitness styling for memberships, day passes, beginner programs and active living.', 'rays-lead-capture' ),
			),
			'vitality-coral-performance'             => array(
				'name'        => __( 'Vitality Coral Performance', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Energetic personal-training and active-lifestyle styling for express, transformation and general fitness programs.', 'rays-lead-capture' ),
			),
			'watermelon-active-studio'               => array(
				'name'        => __( 'Watermelon Active Studio', 'rays-lead-capture' ),
				'category'    => __( 'Fitness & Wellness', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Social studio styling for group fitness, dance, class schedules and creator-led programs.', 'rays-lead-capture' ),
			),

			/* Home Services & Improvement industry styles. */
			'aqua-pool-spa-engineering'              => array(
				'name'        => __( 'Aqua Pool & Spa Engineering', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium pool, spa, filtration and aquatic-upgrade styling for water-system and backyard-improvement projects.', 'rays-lead-capture' ),
			),
			'arctic-hvac-engineering'                => array(
				'name'        => __( 'Arctic HVAC Engineering', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Technical heating, cooling, ventilation and climate-control styling for HVAC service and maintenance.', 'rays-lead-capture' ),
			),
			'azure-plumbing-works'                   => array(
				'name'        => __( 'Azure Plumbing Works', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Professional plumbing, drainage, leak-detection and emergency water-service styling.', 'rays-lead-capture' ),
			),
			'brick-brass-restoration'                => array(
				'name'        => __( 'Brick & Brass Restoration', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Luxury heritage-restoration styling for masonry, conservation, period-home and architectural repair projects.', 'rays-lead-capture' ),
			),
			'bronze-garage-gate-works'               => array(
				'name'        => __( 'Bronze Garage & Gate Works', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive garage-door, gate, access-system and exterior-hardware styling.', 'rays-lead-capture' ),
			),
			'cobalt-contractor-command'              => array(
				'name'        => __( 'Cobalt Contractor Command', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'General-contractor and project-management styling for estimates, site visits, scheduling and project coordination.', 'rays-lead-capture' ),
			),
			'copper-hearth-renovation'               => array(
				'name'        => __( 'Copper Hearth Renovation', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium whole-home renovation styling for remodeling, planning, materials and residential improvement projects.', 'rays-lead-capture' ),
			),
			'electric-home-systems'                  => array(
				'name'        => __( 'Electric Home Systems', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Contemporary electrical-service styling for wiring, lighting, breakers and residential electrical systems.', 'rays-lead-capture' ),
			),
			'ember-roofing-reserve'                  => array(
				'name'        => __( 'Ember Roofing Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium roofing styling for inspections, repair, gutters and weather-resistance projects.', 'rays-lead-capture' ),
			),
			'emerald-landscape-exterior'             => array(
				'name'        => __( 'Emerald Landscape & Exterior', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Professional landscaping, garden, irrigation and exterior-property improvement styling.', 'rays-lead-capture' ),
			),
			'garnet-flooring-atelier'                => array(
				'name'        => __( 'Garnet Flooring Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Luxury flooring and surface-material styling for flooring, tile and interior-finish projects.', 'rays-lead-capture' ),
			),
			'jade-solar-home-systems'                => array(
				'name'        => __( 'Jade Solar Home Systems', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Modern solar, battery, efficiency and sustainable-home-upgrade styling.', 'rays-lead-capture' ),
			),
			'mahogany-interior-guild'                => array(
				'name'        => __( 'Mahogany Interior Guild', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'High-end cabinetry, millwork and interior-detailing styling for bespoke home-improvement projects.', 'rays-lead-capture' ),
			),
			'marigold-handyman-workshop'             => array(
				'name'        => __( 'Marigold Handyman Workshop', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Friendly general-repair and handyman styling for maintenance, installation and household fixes.', 'rays-lead-capture' ),
			),
			'paprika-kitchen-remodel'                => array(
				'name'        => __( 'Paprika Kitchen Remodel', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Contemporary kitchen, countertop and cabinetry-remodel styling for culinary interior projects.', 'rays-lead-capture' ),
			),
			'persimmon-painting-company'             => array(
				'name'        => __( 'Persimmon Painting Company', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Modern painting and finish-selection styling for interior and exterior transformation projects.', 'rays-lead-capture' ),
			),
			'saffron-craftsman-house'                => array(
				'name'        => __( 'Saffron Craftsman House', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Classic carpentry, joinery and craftsman-renovation styling for measured residential construction.', 'rays-lead-capture' ),
			),
			'sapphire-window-glass'                  => array(
				'name'        => __( 'Sapphire Window & Glass', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Architectural glazing, skylight and replacement-window styling for precision fenestration projects.', 'rays-lead-capture' ),
			),
			'turquoise-smart-home-studio'            => array(
				'name'        => __( 'Turquoise Smart Home Studio', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Connected-home automation styling for sensors, smart controls and intelligent residential systems.', 'rays-lead-capture' ),
			),
			'ultraviolet-security-automation'        => array(
				'name'        => __( 'Ultraviolet Security & Automation', 'rays-lead-capture' ),
				'category'    => __( 'Home Services & Improvement', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium residential-security styling for monitoring, access control, smart locks and sensors.', 'rays-lead-capture' ),
			),

			/* Legal Services industry styles. */
			'arctic-compliance-bureau'               => array(
				'name'        => __( 'Arctic Compliance Bureau', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Regulatory compliance, governance, policy review and institutional legal-process styling.', 'rays-lead-capture' ),
			),
			'aubergine-counsel-crown'                => array(
				'name'        => __( 'Aubergine Counsel Crown', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Prestigious private counsel styling for retainers, formal engagements and high-trust legal advisory.', 'rays-lead-capture' ),
			),
			'bronze-corporate-counsel'               => array(
				'name'        => __( 'Bronze Corporate Counsel', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive corporate-law styling for contracts, negotiations, founders, boards and commercial matters.', 'rays-lead-capture' ),
			),
			'cerulean-maritime-law'                  => array(
				'name'        => __( 'Cerulean Maritime Law', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'International, jurisdictional and cross-border legal styling inspired by maritime registries and trade documents.', 'rays-lead-capture' ),
			),
			'cobalt-justice-partners'                => array(
				'name'        => __( 'Cobalt Justice Partners', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Contemporary institutional legal styling for structured case management, representation and document review.', 'rays-lead-capture' ),
			),
			'copper-estate-counsel'                  => array(
				'name'        => __( 'Copper Estate Counsel', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Estate-planning, wills, probate and legacy-document styling with a warm archival legal character.', 'rays-lead-capture' ),
			),
			'coral-family-law-studio'                => array(
				'name'        => __( 'Coral Family Law Studio', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Approachable family-law styling for separation, mediation, custody and compassionate legal guidance.', 'rays-lead-capture' ),
			),
			'crimson-advocacy-society'               => array(
				'name'        => __( 'Crimson Advocacy Society', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Courtroom advocacy and dispute styling for demands, legal notices, pleadings and litigation preparation.', 'rays-lead-capture' ),
			),
			'electric-indigo-legal-lab'              => array(
				'name'        => __( 'Electric Indigo Legal Lab', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Technology-law and intellectual-property styling for trademarks, copyright, patents and digital rights.', 'rays-lead-capture' ),
			),
			'emerald-counsel-reserve'                => array(
				'name'        => __( 'Emerald Counsel Reserve', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Private-client advisory styling for confidential legal relationships, retainers and long-running matters.', 'rays-lead-capture' ),
			),
			'garnet-defense-chambers'                => array(
				'name'        => __( 'Garnet Defense Chambers', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Criminal-defense and urgent-matter styling for investigations, court deadlines and confidential consultations.', 'rays-lead-capture' ),
			),
			'golden-verdict-atelier'                 => array(
				'name'        => __( 'Golden Verdict Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium consultation and settlement styling for bespoke legal review and client-facing advisory work.', 'rays-lead-capture' ),
			),
			'imperial-burgundy-chambers'             => array(
				'name'        => __( 'Imperial Burgundy Chambers', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Formal litigation-chambers styling for hearings, deadlines, depositions and judicial procedures.', 'rays-lead-capture' ),
			),
			'jade-immigration-counsel'               => array(
				'name'        => __( 'Jade Immigration Counsel', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'International mobility and immigration styling for visas, residency, citizenship and document-heavy matters.', 'rays-lead-capture' ),
			),
			'marigold-legal-advocates'               => array(
				'name'        => __( 'Marigold Legal Advocates', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Accessible community-law styling for initial inquiries, legal notices and everyday client assistance.', 'rays-lead-capture' ),
			),
			'midnight-azure-arbitration'             => array(
				'name'        => __( 'Midnight Azure Arbitration', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Professional arbitration and mediation styling for negotiated resolution and confidential dispute proceedings.', 'rays-lead-capture' ),
			),
			'obsidian-teal-legal-authority'          => array(
				'name'        => __( 'Obsidian Teal Legal Authority', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive investigations and complex-matter styling for discovery, disputes and senior legal case management.', 'rays-lead-capture' ),
			),
			'persimmon-injury-advocates'             => array(
				'name'        => __( 'Persimmon Injury Advocates', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Personal-injury and compensation styling for claims, settlements, insurance disputes and accident matters.', 'rays-lead-capture' ),
			),
			'sapphire-litigation-house'              => array(
				'name'        => __( 'Sapphire Litigation House', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium litigation styling for court matters, filings, discovery and confidential dispute strategy.', 'rays-lead-capture' ),
			),
			'turquoise-legal-clarity'                => array(
				'name'        => __( 'Turquoise Legal Clarity', 'rays-lead-capture' ),
				'category'    => __( 'Legal Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'General-practice legal styling for matter intake, document review, consultations and transparent case workflows.', 'rays-lead-capture' ),
			),

			/* Marketing & Creative Services industry styles. */
			'amber-creative-commerce'                => array(
				'name'        => __( 'Amber Creative Commerce', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Retail, e-commerce and conversion-focused creative styling for product promotion and commercial campaigns.', 'rays-lead-capture' ),
			),
			'arctic-prism-creative-agency'           => array(
				'name'        => __( 'Arctic Prism Creative Agency', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium multidisciplinary creative-agency styling for brand transformation, design systems and integrated marketing.', 'rays-lead-capture' ),
			),
			'blush-brand-society'                    => array(
				'name'        => __( 'Blush Brand Society', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Beauty, lifestyle and influencer-brand styling for boutique campaigns, product imagery and premium creative consulting.', 'rays-lead-capture' ),
			),
			'bronze-letterpress-collective'          => array(
				'name'        => __( 'Bronze Letterpress Collective', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Heritage branding and editorial craft styling for naming, typography, packaging and traditional print-led creative.', 'rays-lead-capture' ),
			),
			'cobalt-campaign-intelligence'           => array(
				'name'        => __( 'Cobalt Campaign Intelligence', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Data-driven marketing styling for audits, campaign analytics, acquisition strategy and optimization workflows.', 'rays-lead-capture' ),
			),
			'coral-creative-network'                 => array(
				'name'        => __( 'Coral Creative Network', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Collaborative agency styling for multidisciplinary teams, distributed production and integrated creative services.', 'rays-lead-capture' ),
			),
			'electric-fuchsia-creative-lab'          => array(
				'name'        => __( 'Electric Fuchsia Creative Lab', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Experimental campaign and concept-development styling for bold creative sprints, testing and disruptive brand work.', 'rays-lead-capture' ),
			),
			'emerald-motion-foundry'                 => array(
				'name'        => __( 'Emerald Motion Foundry', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Video, motion, multimedia and production styling for animation, cinematic storytelling and creative direction.', 'rays-lead-capture' ),
			),
			'graphite-minimal-design-bureau'         => array(
				'name'        => __( 'Graphite Minimal Design Bureau', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Minimalist design-system styling for visual identity, logo, presentation and structured brand communication.', 'rays-lead-capture' ),
			),
			'neon-growth-engine'                     => array(
				'name'        => __( 'Neon Growth Engine', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Growth-marketing and automation styling for landing pages, conversion technology and scalable acquisition campaigns.', 'rays-lead-capture' ),
			),
			'obsidian-pixel-collective'              => array(
				'name'        => __( 'Obsidian Pixel Collective', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Digital-product, web, UI/UX and interactive-experience styling for modern creative technology work.', 'rays-lead-capture' ),
			),
			'ruby-editorial-atelier'                 => array(
				'name'        => __( 'Ruby Editorial Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Luxury editorial styling for thought leadership, premium publishing, photography and sophisticated visual storytelling.', 'rays-lead-capture' ),
			),
			'saffron-muse-creative-house'            => array(
				'name'        => __( 'Saffron Muse Creative House', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Boutique premium creative styling for portfolio, packaging, pitch and proposal-led brand experiences.', 'rays-lead-capture' ),
			),
			'scarlet-launch-syndicate'               => array(
				'name'        => __( 'Scarlet Launch Syndicate', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Launch, event, PR and premiere-campaign styling for high-profile reveals and experiential promotion.', 'rays-lead-capture' ),
			),
			'sunrise-concept-agency'                 => array(
				'name'        => __( 'Sunrise Concept Agency', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Ideation and workshop styling for campaign concepts, creative strategy, brainstorming and collaborative direction.', 'rays-lead-capture' ),
			),
			'sunset-storytelling-studio'             => array(
				'name'        => __( 'Sunset Storytelling Studio', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Content, copywriting and narrative-brand styling for messaging, editorial planning and audience-focused communication.', 'rays-lead-capture' ),
			),
			'tangerine-adworks-studio'               => array(
				'name'        => __( 'Tangerine Adworks Studio', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Bold advertising styling for ad creative, seasonal campaigns, promotions and high-impact visual communication.', 'rays-lead-capture' ),
			),
			'teal-social-momentum'                   => array(
				'name'        => __( 'Teal Social Momentum', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Social-media and creator-marketing styling for content creation, engagement, communities and social growth.', 'rays-lead-capture' ),
			),
			'verdant-brand-architects'               => array(
				'name'        => __( 'Verdant Brand Architects', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Strategic brand-architecture styling for discovery, positioning, identity systems and corporate brand consulting.', 'rays-lead-capture' ),
			),
			'violet-experience-architects'           => array(
				'name'        => __( 'Violet Experience Architects', 'rays-lead-capture' ),
				'category'    => __( 'Marketing & Creative Services', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Customer-experience and omnichannel styling for journey design, retainers and sophisticated digital-touchpoint strategy.', 'rays-lead-capture' ),
			),

			/* Nonprofit & Charities industry styles. */
			'arctic-platinum-aid-network'            => array(
				'name'        => __( 'Arctic Platinum Aid Network', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Institutional international-aid and philanthropy styling for partnerships, grants, major donors and impact reporting.', 'rays-lead-capture' ),
			),
			'copper-legacy-endowment'                => array(
				'name'        => __( 'Copper Legacy Endowment', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Heritage foundation and planned-giving styling for endowments, bequests, legacy programs and institutional giving.', 'rays-lead-capture' ),
			),
			'coral-kindness-collective'              => array(
				'name'        => __( 'Coral Kindness Collective', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Warm community-charity styling for neighborhood support, family assistance, donation drives and inclusive participation.', 'rays-lead-capture' ),
			),
			'crimson-compassion-society'             => array(
				'name'        => __( 'Crimson Compassion Society', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Formal humanitarian and donor-society styling for tribute giving, campaigns, major gifts and philanthropic engagement.', 'rays-lead-capture' ),
			),
			'deep-teal-wildlife-sanctuary'           => array(
				'name'        => __( 'Deep Teal Wildlife Sanctuary', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium conservation styling for wildlife rescue, biodiversity, habitat restoration and environmental field programs.', 'rays-lead-capture' ),
			),
			'ember-humanity-movement'                => array(
				'name'        => __( 'Ember Humanity Movement', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Bold social-advocacy styling for human rights, grassroots action, awareness campaigns and community mobilization.', 'rays-lead-capture' ),
			),
			'emerald-earth-guardians'                => array(
				'name'        => __( 'Emerald Earth Guardians', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Environmental nonprofit styling for conservation, reforestation, sustainability, ecological restoration and impact reporting.', 'rays-lead-capture' ),
			),
			'fresh-meadow-community-fund'            => array(
				'name'        => __( 'Fresh Meadow Community Fund', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Approachable community-development styling for local improvement, cooperative assistance and neighborhood revitalization.', 'rays-lead-capture' ),
			),
			'golden-hearts-giving-foundation'        => array(
				'name'        => __( 'Golden Hearts Giving Foundation', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Elegant donor-focused styling for individual giving, recurring gifts, giving levels and philanthropic fundraising.', 'rays-lead-capture' ),
			),
			'imperial-maroon-philanthropy-circle'    => array(
				'name'        => __( 'Imperial Maroon Philanthropy Circle', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Prestigious major-donor styling for sponsorships, matching campaigns, donor circles and foundation partnerships.', 'rays-lead-capture' ),
			),
			'lavender-dignity-foundation'            => array(
				'name'        => __( 'Lavender Dignity Foundation', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Inclusive social-support styling for accessibility, dignity, donor preferences and community participation.', 'rays-lead-capture' ),
			),
			'midnight-ocean-relief-alliance'         => array(
				'name'        => __( 'Midnight Ocean Relief Alliance', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive disaster-relief styling for humanitarian response, emergency fundraising and coordinated crisis assistance.', 'rays-lead-capture' ),
			),
			'peach-blossom-volunteer-hub'            => array(
				'name'        => __( 'Peach Blossom Volunteer Hub', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Friendly volunteer-recruitment styling for service programs, shifts, orientation and community participation.', 'rays-lead-capture' ),
			),
			'rose-petal-childrens-trust'             => array(
				'name'        => __( 'Rose Petal Children\'s Trust', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Nurturing children\'s-charity styling for sponsorship, family assistance, program stories and donor appreciation.', 'rays-lead-capture' ),
			),
			'sapphire-education-promise'             => array(
				'name'        => __( 'Sapphire Education Promise', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Education-charity styling for scholarships, literacy programs, school sponsorship and grant-funded initiatives.', 'rays-lead-capture' ),
			),
			'scarlet-beacon-rescue-mission'          => array(
				'name'        => __( 'Scarlet Beacon Rescue Mission', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Urgent humanitarian styling for shelters, crisis intervention, rescue missions and emergency donation appeals.', 'rays-lead-capture' ),
			),
			'skyward-youth-empowerment'              => array(
				'name'        => __( 'Skyward Youth Empowerment', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Youth-development styling for mentorship, leadership, volunteering, peer fundraising and opportunity programs.', 'rays-lead-capture' ),
			),
			'sunflower-hope-initiative'              => array(
				'name'        => __( 'Sunflower Hope Initiative', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Hunger-relief and community-development styling for food banks, supply drives, nourishment programs and local giving.', 'rays-lead-capture' ),
			),
			'turquoise-wellness-outreach'            => array(
				'name'        => __( 'Turquoise Wellness Outreach', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Public-health nonprofit styling for healthcare access, wellness outreach, safeguarding and beneficiary-centered programs.', 'rays-lead-capture' ),
			),
			'ultraviolet-equality-alliance'          => array(
				'name'        => __( 'Ultraviolet Equality Alliance', 'rays-lead-capture' ),
				'category'    => __( 'Nonprofit & Charities', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Digital-advocacy styling for equality, civic participation, petitions, public comment and transparent community action.', 'rays-lead-capture' ),
			),

			/* Real Estate industry styles. */
			'amber-heritage-realty'                  => array(
				'name'        => __( 'Amber Heritage Realty', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Classic residential and heritage-property styling for established brokerages, historic homes, estate consultations and private viewings.', 'rays-lead-capture' ),
			),
			'apricot-courtyard-homes'                => array(
				'name'        => __( 'Apricot Courtyard Homes', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Warm boutique-residential styling for courtyard homes, suburban villas, retirement communities and lifestyle-focused housing.', 'rays-lead-capture' ),
			),
			'arctic-glass-properties'                => array(
				'name'        => __( 'Arctic Glass Properties', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Contemporary luxury styling for premium apartments, glass-fronted residences, architectural developments and exclusive property inquiries.', 'rays-lead-capture' ),
			),
			'azure-coastal-residences'               => array(
				'name'        => __( 'Azure Coastal Residences', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium waterfront styling for beachfront villas, ocean-view apartments, holiday properties and coastal investment opportunities.', 'rays-lead-capture' ),
			),
			'burgundy-manor-collection'              => array(
				'name'        => __( 'Burgundy Manor Collection', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Formal luxury styling for heritage mansions, historic estates, private manor collections and discreet high-end enquiries.', 'rays-lead-capture' ),
			),
			'champagne-estate-signature'             => array(
				'name'        => __( 'Champagne Estate Signature', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Ultra-luxury estate styling for prestigious listings, executive brokerages and high-net-worth residential buyers.', 'rays-lead-capture' ),
			),
			'cobalt-commercial-bureau'               => array(
				'name'        => __( 'Cobalt Commercial Bureau', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive commercial-property styling for office leasing, business parks, retail space and professional brokerage.', 'rays-lead-capture' ),
			),
			'copper-penthouse-atelier'               => array(
				'name'        => __( 'Copper Penthouse Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Luxury city-residence styling for designer penthouses, curated portfolios, private viewings and architectural showpieces.', 'rays-lead-capture' ),
			),
			'coral-keys-residential'                 => array(
				'name'        => __( 'Coral Keys Residential', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Approachable residential styling for first-time buyers, family homes, rentals, neighborhood agencies and open houses.', 'rays-lead-capture' ),
			),
			'emerald-tower-capital'                  => array(
				'name'        => __( 'Emerald Tower Capital', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Institutional property-investment styling for office towers, asset portfolios, real estate funds and investment inquiries.', 'rays-lead-capture' ),
			),
			'obsidian-metro-developments'            => array(
				'name'        => __( 'Obsidian Metro Developments', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Modern urban-development styling for mixed-use projects, smart towers and next-generation city property.', 'rays-lead-capture' ),
			),
			'rosewood-estate-prive'                  => array(
				'name'        => __( 'Rosewood Estate Privé', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Private-estate styling for invitation-only portfolios, celebrity residences, gated communities and discreet acquisitions.', 'rays-lead-capture' ),
			),
			'royal-sapphire-landmark-estates'        => array(
				'name'        => __( 'Royal Sapphire Landmark Estates', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Prestige landmark-property styling for major developments, international investment portfolios and premium estate opportunities.', 'rays-lead-capture' ),
			),
			'sapphire-skyline-realty'                => array(
				'name'        => __( 'Sapphire Skyline Realty', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive metropolitan styling for high-rise residences, investment advisory and premium urban property.', 'rays-lead-capture' ),
			),
			'scarlet-property-exchange'              => array(
				'name'        => __( 'Scarlet Property Exchange', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'High-impact property-launch and auction styling for listing releases, buyer registration and competitive sales campaigns.', 'rays-lead-capture' ),
			),
			'sunrise-home-collective'                => array(
				'name'        => __( 'Sunrise Home Collective', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Friendly residential styling for starter homes, affordable housing, suburban communities and family-focused neighborhoods.', 'rays-lead-capture' ),
			),
			'teal-urban-habitat'                     => array(
				'name'        => __( 'Teal Urban Habitat', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Contemporary urban-living styling for co-living, sustainable apartments, mixed-use hubs and modern communities.', 'rays-lead-capture' ),
			),
			'terracotta-living-estates'              => array(
				'name'        => __( 'Terracotta Living Estates', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Warm boutique-residential styling for Mediterranean villas, architect-designed homes, viewings and lifestyle-led listings.', 'rays-lead-capture' ),
			),
			'verdant-garden-residences'              => array(
				'name'        => __( 'Verdant Garden Residences', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Green residential styling for landscaped communities, sustainable housing, gated developments and nature-oriented amenities.', 'rays-lead-capture' ),
			),
			'violet-horizon-properties'              => array(
				'name'        => __( 'Violet Horizon Properties', 'rays-lead-capture' ),
				'category'    => __( 'Real Estate', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'PropTech styling for smart homes, virtual tours, digital-first brokerages and connected residential experiences.', 'rays-lead-capture' ),
			),

			/* SaaS & Software industry styles. */
			'aqua-connect-collaboration'             => array(
				'name'        => __( 'Aqua Connect Collaboration', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Collaboration and communications styling for team messaging, meetings, remote work and shared SaaS workspaces.', 'rays-lead-capture' ),
			),
			'arctic-data-prism'                      => array(
				'name'        => __( 'Arctic Data Prism', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Analytics and business-intelligence styling for reporting, KPI dashboards, data visualization and executive insights.', 'rays-lead-capture' ),
			),
			'blush-customer-experience-hub'          => array(
				'name'        => __( 'Blush Customer Experience Hub', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Customer-success and support styling for helpdesks, feedback, engagement, satisfaction and service workflows.', 'rays-lead-capture' ),
			),
			'cerulean-clientflow-crm'                => array(
				'name'        => __( 'Cerulean ClientFlow CRM', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'CRM and revenue-operations styling for lead management, pipeline workflows, sales enablement and customer success.', 'rays-lead-capture' ),
			),
			'copper-automation-forge'                => array(
				'name'        => __( 'Copper Automation Forge', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Workflow automation styling for no-code orchestration, integrations, RPA and process optimization.', 'rays-lead-capture' ),
			),
			'coral-cloud-workspace'                  => array(
				'name'        => __( 'Coral Cloud Workspace', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Modern collaborative SaaS styling for project management, productivity, shared workspaces and team coordination.', 'rays-lead-capture' ),
			),
			'deepwater-api-nexus'                    => array(
				'name'        => __( 'Deepwater API Nexus', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Developer-platform styling for API access, SDKs, integrations, webhooks and backend infrastructure.', 'rays-lead-capture' ),
			),
			'electric-magenta-designops'             => array(
				'name'        => __( 'Electric Magenta DesignOps', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Creative-product styling for design systems, prototyping, asset workflows and digital experience operations.', 'rays-lead-capture' ),
			),
			'imperial-crimson-enterprise'            => array(
				'name'        => __( 'Imperial Crimson Enterprise', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive enterprise-software styling for ERP, governance, implementation and corporate digital systems.', 'rays-lead-capture' ),
			),
			'lime-operations-canvas'                 => array(
				'name'        => __( 'Lime Operations Canvas', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Operations-software styling for task tracking, scheduling, everyday workflows and small-business administration.', 'rays-lead-capture' ),
			),
			'molten-amber-revenueos'                 => array(
				'name'        => __( 'Molten Amber RevenueOS', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Revenue-intelligence styling for pricing, monetization, subscription finance and enterprise growth operations.', 'rays-lead-capture' ),
			),
			'neon-terminal-systems'                  => array(
				'name'        => __( 'Neon Terminal Systems', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Developer-productivity styling for CLI tools, databases, DevOps, observability and cloud-native engineering.', 'rays-lead-capture' ),
			),
			'obsidian-ai-command'                    => array(
				'name'        => __( 'Obsidian AI Command', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'AI-platform styling for intelligent automation, predictive analytics, agents and machine-learning products.', 'rays-lead-capture' ),
			),
			'persimmon-creator-suite'                => array(
				'name'        => __( 'Persimmon Creator Suite', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Creator-software styling for publishing, content workflows, editorial planning and creative productivity.', 'rays-lead-capture' ),
			),
			'quantum-azure-infrastructure'           => array(
				'name'        => __( 'Quantum Azure Infrastructure', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cloud-infrastructure styling for hosting, deployment, DevOps, integrations and scalable technical systems.', 'rays-lead-capture' ),
			),
			'royal-indigo-intelligence-suite'        => array(
				'name'        => __( 'Royal Indigo Intelligence Suite', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Enterprise intelligence styling for strategic planning, reporting, analytics and executive decision systems.', 'rays-lead-capture' ),
			),
			'ruby-commerce-engine'                   => array(
				'name'        => __( 'Ruby Commerce Engine', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Commerce SaaS styling for merchant analytics, checkout, conversion optimization and retail software.', 'rays-lead-capture' ),
			),
			'saffron-subscription-studio'            => array(
				'name'        => __( 'Saffron Subscription Studio', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Subscription-management styling for billing, recurring revenue, lifecycle workflows and membership software.', 'rays-lead-capture' ),
			),
			'vermilion-launch-platform'              => array(
				'name'        => __( 'Vermilion Launch Platform', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Product-launch styling for trials, activation, announcements, growth campaigns and startup SaaS conversion.', 'rays-lead-capture' ),
			),
			'viridian-secure-cloud'                  => array(
				'name'        => __( 'Viridian Secure Cloud', 'rays-lead-capture' ),
				'category'    => __( 'SaaS & Software', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Security SaaS styling for identity, access control, compliance, privacy and enterprise trust workflows.', 'rays-lead-capture' ),
			),

			/* Telecommunications & IT industry styles. */
			'aubergine-tech-directorate'             => array(
				'name'        => __( 'Aubergine Tech Directorate', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Executive IT strategy and governance styling for enterprise architecture, transformation, policy and senior technology advisory.', 'rays-lead-capture' ),
			),
			'brassline-telecom-engineering'          => array(
				'name'        => __( 'Brassline Telecom Engineering', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Telecom engineering styling for structured cabling, fiber splicing, field installation and infrastructure handover.', 'rays-lead-capture' ),
			),
			'cerulean-rack-authority'                => array(
				'name'        => __( 'Cerulean Rack Authority', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Data-center and hosting styling for rack infrastructure, backup, recovery, maintenance and continuity operations.', 'rays-lead-capture' ),
			),
			'champagne-circuit-concierge'            => array(
				'name'        => __( 'Champagne Circuit Concierge', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium IT support styling for executive assistance, white-glove troubleshooting and high-touch technical service.', 'rays-lead-capture' ),
			),
			'cobalt-global-exchange'                 => array(
				'name'        => __( 'Cobalt Global Exchange', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Global carrier and WAN styling for international connectivity, internet exchange, interconnection and high-capacity transport.', 'rays-lead-capture' ),
			),
			'electric-petroleum-backbone'            => array(
				'name'        => __( 'Electric Petroleum Backbone', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Carrier backbone and NOC styling for routing, outages, network monitoring, high availability and core infrastructure.', 'rays-lead-capture' ),
			),
			'fluoro-signal-broadcast'                => array(
				'name'        => __( 'Fluoro Signal Broadcast', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Messaging and notification styling for broadcast communications, alerts, bulk messaging and customer engagement platforms.', 'rays-lead-capture' ),
			),
			'fuchsia-roaming-world'                  => array(
				'name'        => __( 'Fuchsia Roaming World', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Travel connectivity styling for roaming, international eSIM, destination data plans and global mobile activation.', 'rays-lead-capture' ),
			),
			'imperial-garnet-communications'         => array(
				'name'        => __( 'Imperial Garnet Communications', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Premium telecom styling for enterprise connectivity, service activation, managed communications and executive carrier services.', 'rays-lead-capture' ),
			),
			'inferno-edge-systems'                   => array(
				'name'        => __( 'Inferno Edge Systems', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Edge and industrial IT styling for endpoint systems, connected devices, distributed compute and real-time infrastructure.', 'rays-lead-capture' ),
			),
			'jade-service-matrix'                    => array(
				'name'        => __( 'Jade Service Matrix', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Managed IT and helpdesk styling for ticketing, troubleshooting, support workflows and incident resolution.', 'rays-lead-capture' ),
			),
			'krypton-cyber-defense'                  => array(
				'name'        => __( 'Krypton Cyber Defense', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cybersecurity styling for threat response, phishing, device security, malware incidents and managed defense operations.', 'rays-lead-capture' ),
			),
			'lilac-wireless-atelier'                 => array(
				'name'        => __( 'Lilac Wireless Atelier', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Wireless networking styling for Wi-Fi, mesh systems, access points, hospitality networks and managed wireless installations.', 'rays-lead-capture' ),
			),
			'opaline-voice-network'                  => array(
				'name'        => __( 'Opaline Voice Network', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Cloud telephony styling for VoIP, virtual PBX, business calling, number provisioning and unified communications.', 'rays-lead-capture' ),
			),
			'polar-mesh-architecture'                => array(
				'name'        => __( 'Polar Mesh Architecture', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Enterprise networking styling for SD-WAN, hybrid infrastructure, backup connectivity and managed interconnects.', 'rays-lead-capture' ),
			),
			'solaris-orbital-systems'                => array(
				'name'        => __( 'Solaris Orbital Systems', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Satellite-connectivity styling for rural broadband, remote networks, orbital communications and backup internet.', 'rays-lead-capture' ),
			),
			'spectrum-black-5g'                      => array(
				'name'        => __( 'Spectrum Black 5G', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Private 5G and mobile-infrastructure styling for wireless capacity, device connectivity and next-generation radio networks.', 'rays-lead-capture' ),
			),
			'vermilion-mobile-exchange'              => array(
				'name'        => __( 'Vermilion Mobile Exchange', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Mobile-service styling for plan selection, SIM activation, number portability, prepaid data and digital onboarding.', 'rays-lead-capture' ),
			),
			'viridian-digital-commons'               => array(
				'name'        => __( 'Viridian Digital Commons', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Community connectivity styling for affordable broadband, fixed wireless access and digital inclusion programs.', 'rays-lead-capture' ),
			),
			'voltline-fiber-network'                 => array(
				'name'        => __( 'Voltline Fiber Network', 'rays-lead-capture' ),
				'category'    => __( 'Telecommunications & IT', 'rays-lead-capture' ),
				'badge'       => 'industry',
				'description' => __( 'Fiber broadband styling for FTTH, gigabit internet, optical networks, availability checks and installation workflows.', 'rays-lead-capture' ),
			),

		);
	}
}
