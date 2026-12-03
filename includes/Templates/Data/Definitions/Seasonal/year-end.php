<?php
/**
 * Year End template definitions.
 *
 * Generated from the approved template content catalogue.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ye-001' => array(
		'id'                    => 'rayslead-ye-001',
		'name'                  => __( 'Year End Main Sale', 'rays-lead-capture' ),
		'description'           => __( 'Wrap up the year with 20% off picks worth checking off your list.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Finish Strong', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'End the Year With 20% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Wrap up the year with 20% off picks worth checking off your list.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Year End', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Limited-time Year End offer.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Year Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Last-Look Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Finish Strong', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Year-End Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'winterberry-sugar-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Flagship Year End sale. Lead with completion and smart end-of-year value rather than Spring-style renewal.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ye-002' => array(
		'id'                    => 'rayslead-ye-002',
		'name'                  => __( 'Year End Premium Edit', 'rays-lead-capture' ),
		'description'           => __( 'Discover elevated picks for ending the year with one thoughtful upgrade.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'End on a High Note', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Finish the Year With Something Better', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Discover elevated picks for ending the year with one thoughtful upgrade.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Premium Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore the Final Edit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Upgrade', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Refined Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'High-Note Pick', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'arctic-prism-platinum',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Premium Year End edit. Position the purchase as a considered closing choice, not a fresh-start upgrade.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-003' => array(
		'id'                    => 'rayslead-ye-003',
		'name'                  => __( 'Year End Gift & Picks Guide', 'rays-lead-capture' ),
		'description'           => __( 'Browse a curated shortlist for finishing the year with fewer loose ends.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'The Final Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Your Last Picks Count', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Browse a curated shortlist for finishing the year with fewer loose ends.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Curated Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore the Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Smart Last Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Year-End Essentials', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Loose Ends Covered', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'golden-frost-celebration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Product-discovery template. Use “last picks” and completion psychology instead of generic seasonal discovery language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-004' => array(
		'id'                    => 'rayslead-ye-004',
		'name'                  => __( 'Year End Coupon Drop', 'rays-lead-capture' ),
		'description'           => __( 'Use FINAL20 and make one more year-end purchase work a little harder.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Code', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Close the Year With 20% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use FINAL20 and make one more year-end purchase work a little harder.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'FINAL20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Use FINAL20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Code', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'One More Deal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Year-End Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'coupon',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'cozy-cinnamon-chalet',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Coupon-led Year End campaign. Keep FINAL20 editable and visually dominant.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-005' => array(
		'id'                    => 'rayslead-ye-005',
		'name'                  => __( 'Year End Bundle & Save', 'rays-lead-capture' ),
		'description'           => __( 'Pair useful picks together and close out more of your list in one move.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Wrap It Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Bundle the Last Few Things', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Pair useful picks together and close out more of your list in one move.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bundle & Save', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Wrap Up My Bundle', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected bundles only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'List Completed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Final Pairing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'More Wrapped Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'End-Year Value', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'frostmint-wonderland',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'AOV-focused template. Use checklist-completion logic rather than Spring’s refresh bundle or Summer’s getaway bundle.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-006' => array(
		'id'                    => 'rayslead-ye-006',
		'name'                  => __( 'Year End Free Shipping', 'rays-lead-capture' ),
		'description'           => __( 'Shop eligible Year End picks with free shipping and cross one more task off.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'One Less Loose End', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Shipping Is One Thing Sorted', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Shop eligible Year End picks with free shipping and cross one more task off.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'FREE SHIPPING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get Shipping Sorted', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Shipping terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Task Crossed Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Shipping Sorted', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Fewer Loose Ends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Order Wrapped Up', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'crystal-snowfall-elegance',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Shipping-benefit template. Avoid delivery deadlines or minimum-spend claims unless verified.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-007' => array(
		'id'                    => 'rayslead-ye-007',
		'name'                  => __( 'Year End Flash Sale', 'rays-lead-capture' ),
		'description'           => __( 'Catch this quick Year End offer while the genuine campaign timer is still running.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Flash', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Short Deal Before Year Closes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Catch this quick Year End offer while the genuine campaign timer is still running.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '2 Hours Only', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Catch the Final Flash', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Flash', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Last-Minute Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Timer Active', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'crimson-polar-eclipse',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Timed sale. Keep urgency tied to actual configuration and use “final flash” rather than Summer heat or Spring freshness.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-008' => array(
		'id'                    => 'rayslead-ye-008',
		'name'                  => __( 'Year End Final Hours', 'rays-lead-capture' ),
		'description'           => __( 'Make your final Year End picks before the configured offer reaches its actual deadline.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Closing Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'One Last Chance Before It Ends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Make your final Year End picks before the configured offer reaches its actual deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Ends Tonight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Before Close', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Closing Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Final Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Last Opportunity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Year-End Deadline', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'obsidian-blizzard-luxe',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Last-chance template. Year End naturally supports closing language, but urgency must remain genuine.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-009' => array(
		'id'                    => 'rayslead-ye-009',
		'name'                  => __( 'Year End VIP Access', 'rays-lead-capture' ),
		'description'           => __( 'Join for early Year End offers, late-season drops, and insider updates before the year wraps.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'End-Year Insider', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Final Word First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join for early Year End offers, late-season drops, and insider updates before the year wraps.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'VIP Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get Insider Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Word Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Late-Year Drops', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Insider Wrap-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Early Notice', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'imperial-glacier-palace',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'email',
				),
			),
		),
		'production_note'       => __( 'VIP subscriber template. Use “final word” and wrap-up language instead of Spring preview or Summer first-dibs language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-010' => array(
		'id'                    => 'rayslead-ye-010',
		'name'                  => __( 'Year End Deal Alerts', 'rays-lead-capture' ),
		'description'           => __( 'Get Year End offers, closing updates, and last-look picks delivered to your inbox.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Don’t Miss the Wrap-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Catch the Deals Before Year Ends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get Year End offers, closing updates, and last-look picks delivered to your inbox.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Deal Alerts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Send Year-End Alerts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Closing Alerts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Last-Look Deals', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Final Drops', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Wrap-Up Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'northern-lights-nocturne',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'email',
				),
			),
		),
		'production_note'       => __( 'Email subscriber template. The reason to subscribe is staying informed through the final stretch.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-011' => array(
		'id'                    => 'rayslead-ye-011',
		'name'                  => __( 'Year End Text Club', 'rays-lead-capture' ),
		'description'           => __( 'Get late-year offers, quick drops, and closing updates delivered by text.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Updates by Text', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Year-End Deals, Right on Cue', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get late-year offers, quick drops, and closing updates delivered by text.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Text Alerts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Text Me the Wrap-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Message and data rates may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Closing Texts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Late-Year Offers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Final Drops', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'On-Cue Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'midnight-aurora-kingdom',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'phone',
				),
			),
		),
		'production_note'       => __( 'SMS/WhatsApp signup. Keep copy concise and deadline-aware without artificial pressure.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-012' => array(
		'id'                    => 'rayslead-ye-012',
		'name'                  => __( 'Year End Waitlist', 'rays-lead-capture' ),
		'description'           => __( 'Join the waitlist and hear when the next Year End release is ready.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'One More Thing Coming', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Be First for the Final Release', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join the waitlist and hear when the next Year End release is ready.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Waitlist Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Join the Final List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Notification does not reserve inventory.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Release', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Late-Year Preview', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Closing Launch', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Release Notice', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'lavender-snowglobe-dreams',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'email',
				),
			),
		),
		'production_note'       => __( 'Waitlist template. Use “final release” and late-year anticipation rather than Spring bloom or Summer wave language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-013' => array(
		'id'                    => 'rayslead-ye-013',
		'name'                  => __( 'Year End Quote Request', 'rays-lead-capture' ),
		'description'           => __( 'Tell us what you need and get an estimate before closing out your plans.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'generate-leads' ),
			'use_cases'  => array( 'submit-inquiry' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Get the Numbers Straight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Price It Before Year End', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us what you need and get an estimate before closing out your plans.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Quick Quote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Year-End Quote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'No obligation.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Estimate', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Decision Numbers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Plan Closure', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'polar-blue-serenity',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Quote lead-generation template. Lean into decision clarity and closing out planning.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-014' => array(
		'id'                    => 'rayslead-ye-014',
		'name'                  => __( 'Year End Consultation', 'rays-lead-capture' ),
		'description'           => __( 'Talk through your options and make one final decision with more confidence.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'generate-leads' ),
			'use_cases'  => array( 'submit-inquiry' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Before You Wrap Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Clarity Before Year Ends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Talk through your options and make one final decision with more confidence.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Free Consultation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Talk It Through', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Decision Support', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Loose Ends Reviewed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Confident Close', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'emerald-ice-cathedral',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Consultation template. The emotional benefit is resolution, not Spring’s fresh perspective.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-015' => array(
		'id'                    => 'rayslead-ye-015',
		'name'                  => __( 'Year End Callback', 'rays-lead-capture' ),
		'description'           => __( 'Leave your details and we’ll help you narrow down the right Year End option.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'generate-leads' ),
			'use_cases'  => array( 'submit-inquiry' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Still Deciding?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Let’s Help You Close the Loop', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Leave your details and we’ll help you narrow down the right Year End option.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Quick Callback', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Help Me Decide', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Decision Help', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Loop Closed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Final Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'One Less Question', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'polar-blue-serenity',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Callback template. “Close the loop” gives the interaction a distinct Year End purpose.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ye-016' => array(
		'id'                    => 'rayslead-ye-016',
		'name'                  => __( 'Year End Inquiry', 'rays-lead-capture' ),
		'description'           => __( 'Send your question and get the information needed to finish your Year End plans.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'generate-leads' ),
			'use_cases'  => array( 'submit-inquiry' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Last Questions?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Answers Before Wrap-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Send your question and get the information needed to finish your Year End plans.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Quick Inquiry', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Ask My Final Question', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Answers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Open Questions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Plan Resolution', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Details Settled', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'alpine-evergreen-hearth',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'General inquiry template. Keep the psychology around resolution and unanswered questions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-017' => array(
		'id'                    => 'rayslead-ye-017',
		'name'                  => __( 'Year End Giveaway', 'rays-lead-capture' ),
		'description'           => __( 'Enter for a chance to finish the year with one unexpected extra.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'One Last Surprise', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'End the Year With a Win', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enter for a chance to finish the year with one unexpected extra.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Win the Prize', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Enter for the Final Win', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Terms and eligibility apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Year Win', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Surprise', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Last Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Unexpected Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'fireside-ruby-festival',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Giveaway template. Merchant supplies the real prize, rules, eligibility, and entry conditions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-018' => array(
		'id'                    => 'rayslead-ye-018',
		'name'                  => __( 'Year End Finder Quiz', 'rays-lead-capture' ),
		'description'           => __( 'Answer a few questions and narrow down the best Year End picks for you.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Decision Helper', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What Should Make Your Shortlist?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Answer a few questions and narrow down the best Year End picks for you.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Quick Quiz', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Build My Final Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Shortlist Builder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Decision Filter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Final Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Choice Narrowed', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'lavender-snowglobe-dreams',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Interactive finder. Center choice reduction and final decision-making rather than Spring refresh matching.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-019' => array(
		'id'                    => 'rayslead-ye-019',
		'name'                  => __( 'Year End Favorite Poll', 'rays-lead-capture' ),
		'description'           => __( 'Vote for your favorite Year End option and see which one finishes on top.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Which Pick Deserves the Last Word?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Vote for your favorite Year End option and see which one finishes on top.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Cast Your Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Cast My Final Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One response per visitor.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Last Word', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Closing Favorite', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Top Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'apricot-winter-sunrise',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Engagement poll. Use “final vote” and “last word” to make participation distinctly Year End.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ye-020' => array(
		'id'                    => 'rayslead-ye-020',
		'name'                  => __( 'Year End Spin to Win', 'rays-lead-capture' ),
		'description'           => __( 'Give the wheel a turn and reveal a Year End perk, saving, or surprise.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Final Spin', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Spin for One Last Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Give the wheel a turn and reveal a Year End perk, saving, or surprise.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Spin to Win', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Take the Final Spin', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Participation terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Spin', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Last Surprise', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'End-Year Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'frostmint-wonderland',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Gamified template. Keep the mechanic tied to “one last bonus” rather than Spring growth or Summer playfulness.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-021' => array(
		'id'                    => 'rayslead-ye-021',
		'name'                  => __( 'Year End Seasonal Booking', 'rays-lead-capture' ),
		'description'           => __( 'Reserve a Year End experience before your calendar turns to what comes next.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Fit It In', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Time Before Year Closes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reserve a Year End experience before your calendar turns to what comes next.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Priority Booking', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Book Before Year End', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Calendar Closure', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Final-Year Plan', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Time Set Aside', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Before the Turn', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'amber-snowbound-retreat',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Booking template. Use completion and calendar closure rather than generic limited-slot messaging.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-022' => array(
		'id'                    => 'rayslead-ye-022',
		'name'                  => __( 'Year End Dining Reservation', 'rays-lead-capture' ),
		'description'           => __( 'Reserve a Year End table for good food, conversation, and a satisfying finish.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'One Last Table', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'End the Year Around the Table', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reserve a Year End table for good food, conversation, and a satisfying finish.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Year End Dining', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Reserve the Final Table', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Table', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Dinner', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Year-End Toast', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Shared Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'mulled-wine-winter-gala',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Dining template. Use end-of-year gathering and closure, not Summer terraces or Thanksgiving gratitude cues.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-023' => array(
		'id'                    => 'rayslead-ye-023',
		'name'                  => __( 'Year End Workshop Signup', 'rays-lead-capture' ),
		'description'           => __( 'Join a Year End workshop and close the year with one useful skill or experience.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Finish With Momentum', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Learn One More Thing This Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join a Year End workshop and close the year with one useful skill or experience.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Special Workshop', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Learn Before Year End', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Registration required.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Year Skill', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'One More Win', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Useful Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Momentum Kept', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'alpine-evergreen-hearth',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Workshop template. The hook is squeezing meaningful progress into the year’s final stretch.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-024' => array(
		'id'                    => 'rayslead-ye-024',
		'name'                  => __( 'Year End Event RSVP', 'rays-lead-capture' ),
		'description'           => __( 'RSVP for a Year End event designed to bring the year to a memorable close.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Before the Year Turns', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Join Us for One Final Moment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'RSVP for a Year End event designed to bring the year to a memorable close.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Special Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Join the Final Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Gathering', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Closing Moment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Year-End Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Memorable Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'golden-frost-celebration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Event RSVP. Keep the central promise around closure and a memorable final moment; only use capacity claims if genuine.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-025' => array(
		'id'                    => 'rayslead-ye-025',
		'name'                  => __( 'Year End Loyalty Reward', 'rays-lead-capture' ),
		'description'           => __( 'Enjoy a Year End reward created for eligible customers who kept coming back.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Thanks for This Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Reward for Staying With Us', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a Year End reward created for eligible customers who kept coming back.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Loyalty Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Year-End Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible customers only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Year Together', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Returning Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Loyalty Recognized', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Closing Thank-You', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'roseberry-winter-romance',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Loyalty template. Use end-of-year recognition of the relationship rather than Thanksgiving gratitude-heavy language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-026' => array(
		'id'                    => 'rayslead-ye-026',
		'name'                  => __( 'Year End Member Perk', 'rays-lead-capture' ),
		'description'           => __( 'Eligible members can unlock an extra Year End benefit before the calendar turns.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Member Year-End Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'One Final Perk for Members', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Eligible members can unlock an extra Year End benefit before the calendar turns.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Member Exclusive', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Unlock My Final Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Membership terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Member Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Year-End Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Membership Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Before Calendar Turns', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'imperial-glacier-palace',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Member-retention template. Frame the benefit as a final membership extra for the current year.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ye-027' => array(
		'id'                    => 'rayslead-ye-027',
		'name'                  => __( 'Year End Comeback Offer', 'rays-lead-capture' ),
		'description'           => __( 'Return before Year End and see the offer waiting for another visit.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Before We Close the Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Come Back for One More Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Return before Year End and see the offer waiting for another visit.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Comeback Deal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Take One More Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible returning customers only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'One More Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Return Before Close', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Unfinished Business', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Final Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'cozy-cinnamon-chalet',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Reactivation template. Use unfinished-business curiosity rather than Spring fresh starts or Summer sunny returns.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ye-028' => array(
		'id'                    => 'rayslead-ye-028',
		'name'                  => __( 'Year End Cart Rescue', 'rays-lead-capture' ),
		'description'           => __( 'Come back to your Year End cart whenever you’re ready to finish the order.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'recover-lost-conversions' ),
			'use_cases'  => array( 'complete-conversion' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Unfinished Business?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Cart Still Needs an Ending', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Come back to your Year End cart whenever you’re ready to finish the order.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Cart Reminder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Finish What I Started', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Unfinished Cart', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Story Needs Ending', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'One Task Left', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Finish the Order', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'winterberry-sugar-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'The source includes “Extra 10% OFF” and “Today only”; omit both unless genuinely configured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-029' => array(
		'id'                    => 'rayslead-ye-029',
		'name'                  => __( 'Year End Checkout Reminder', 'rays-lead-capture' ),
		'description'           => __( 'Your Year End picks are waiting whenever you’re ready to complete checkout.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'recover-lost-conversions' ),
			'use_cases'  => array( 'complete-conversion' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Almost Closed Out', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Finish the Order Before Moving On', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Your Year End picks are waiting whenever you’re ready to complete checkout.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Checkout Reminder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Close Out My Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Order Closure', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Nearly Wrapped', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'One Step Left', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'obsidian-blizzard-luxe',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Checkout-recovery template. Avoid unsupported limited-stock pressure; lean on completion psychology instead.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ye-030' => array(
		'id'                    => 'rayslead-ye-030',
		'name'                  => __( 'Year End Brand Story', 'rays-lead-capture' ),
		'description'           => __( 'Discover what shaped us this year and the values that guided our work.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Looking Back', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See the Year Behind the Brand', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Discover what shaped us this year and the values that guided our work.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Discover More', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Look Back With Us', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Explore anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Year in Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Defining Moments', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'What Shaped Us', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Values in Practice', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'alpine-evergreen-hearth',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Brand-awareness template. Use reflection and retrospective storytelling instead of Spring growth or Summer lifestyle energy.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
	'rayslead-ye-031' => array(
		'id'                    => 'rayslead-ye-031',
		'name'                  => __( 'Year End Collection Spotlight', 'rays-lead-capture' ),
		'description'           => __( 'Explore the products and ideas that deserve a final spotlight before the year closes.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'The Final Edit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'One Last Look at the Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore the products and ideas that deserve a final spotlight before the year closes.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Year End Spotlight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Take the Final Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final Edit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Year Highlights', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Last-Look Collection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Closing Spotlight', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'arctic-prism-platinum',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Collection-awareness template. Make retrospective curation the core creative device.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Announcement / Alert', 'rays-lead-capture' ),
	),
	'rayslead-ye-032' => array(
		'id'                    => 'rayslead-ye-032',
		'name'                  => __( 'Year End Trust Signals', 'rays-lead-capture' ),
		'description'           => __( 'Review the service information behind your Year End purchase before making the final call.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'build-trust-credibility' ),
			'use_cases'  => array( 'view-proof' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Close With Confidence', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Finish the Year Knowing the Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review the service information behind your Year End purchase before making the final call.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Choose Confidently', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review Before I Decide', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Call Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Terms Reviewed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Fewer Unknowns', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Confident Close', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'emerald-ice-cathedral',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Trust template. Only show security, support, return, shipping, or guarantee claims that can be substantiated.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-033' => array(
		'id'                    => 'rayslead-ye-033',
		'name'                  => __( 'Year End Experience Survey', 'rays-lead-capture' ),
		'description'           => __( 'Share your experience and help shape what we improve after this year wraps.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'collect-feedback' ),
			'use_cases'  => array( 'submit-feedback' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Year in Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'How Did We Do This Year?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share your experience and help shape what we improve after this year wraps.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Quick Survey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Share My Year-End Take', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Thanks for helping us improve.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Year-End Take', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Looking Back', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Lessons Learned', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'What Comes Next', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'apricot-winter-sunrise',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Feedback template. Remove the source’s unverified “less than a minute” claim unless measured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ye-034' => array(
		'id'                    => 'rayslead-ye-034',
		'name'                  => __( 'Year End Seasonal Giving', 'rays-lead-capture' ),
		'description'           => __( 'Make a Year End gift supporting work connected to the organization’s stated mission.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'increase-donations' ),
			'use_cases'  => array( 'donate' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'End With Purpose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make One More Act Count', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Make a Year End gift supporting work connected to the organization’s stated mission.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Give Today', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'End With Purpose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Donations support the stated mission.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purposeful Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Final-Year Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Meaningful Action', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Mission Support', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'crystal-snowfall-elegance',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Donation template. Use the natural Year End reflection-and-purpose moment without inventing impact, matching, or tax claims.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ye-035' => array(
		'id'                    => 'rayslead-ye-035',
		'name'                  => __( 'Year End Supporter Drive', 'rays-lead-capture' ),
		'description'           => __( 'Share your time, skills, or voice and end the year supporting something meaningful.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'recruit-supporters-volunteers' ),
			'use_cases'  => array( 'join-volunteer' ),
			'occasions'  => array( 'year-end' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'features',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Finish With Action', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Your Final Move Matter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share your time, skills, or voice and end the year supporting something meaningful.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Join the Team', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Make My Move Matter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Opportunities and requirements may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Final-Year Action', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Time With Purpose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Skills That Matter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Meaningful Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'offer',
			'features',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'fireside-ruby-festival',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'Supporter-recruitment template. Build around purposeful action before the year closes while keeping roles and commitments accurate.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
);
