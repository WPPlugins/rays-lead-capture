<?php
/**
 * EOFY / Mid-Year Sales template definitions.
 *
 * Generated from the approved template content catalogue.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-eofy-001' => array(
		'id'                    => 'rayslead-eofy-001',
		'name'                  => __( 'EOFY / Mid-Year Sales Main Sale', 'rays-lead-capture' ),
		'description'           => __( 'Use the sale period to review what you need and save 20% on selected picks.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Mid-Year Checkpoint', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make 20% Off Work Harder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use the sale period to review what you need and save 20% on selected picks.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop the Mid-Year Sale', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Limited-time offer.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Budget Checkpoint', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Smarter Spend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Mid-Year Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Planned Saving', 'rays-lead-capture' ),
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
			'style' => 'sunrise-learning-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Flagship sale template. Lead with smart timing and practical value rather than Boxing Day bargain-hunt energy.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-eofy-002' => array(
		'id'                    => 'rayslead-eofy-002',
		'name'                  => __( 'EOFY / Mid-Year Sales Premium Edit', 'rays-lead-capture' ),
		'description'           => __( 'Explore elevated options for replacing, improving, or investing in something more suitable.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Time to Upgrade', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make the Mid-Year Upgrade Count', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore elevated options for replacing, improving, or investing in something more suitable.', 'rays-lead-capture' ),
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
				'value'    => __( 'Explore Better Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Upgrade Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Better Fit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Considered Investment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Higher-Spec Choice', 'rays-lead-capture' ),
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
			'style' => 'aqua-crystal-christmas-snowglobe',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Premium-sale template. Frame premium as a considered upgrade at a natural review point.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-003' => array(
		'id'                    => 'rayslead-eofy-003',
		'name'                  => __( 'EOFY / Mid-Year Sales Gift & Picks Guide', 'rays-lead-capture' ),
		'description'           => __( 'Compare useful picks and narrow the sale down to what actually deserves your budget.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Review the Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find What’s Worth Buying Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Compare useful picks and narrow the sale down to what actually deserves your budget.', 'rays-lead-capture' ),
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
				'value'    => __( 'Review the Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purchase Priorities', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Useful Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Spend-Worthy Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Decision Filter', 'rays-lead-capture' ),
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
			'style' => 'tangerine-sunrise-new-year',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Discovery template. Replace the worksheet’s generic seasonal-pick language with comparison and prioritization psychology.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-004' => array(
		'id'                    => 'rayslead-eofy-004',
		'name'                  => __( 'EOFY / Mid-Year Sales Coupon Drop', 'rays-lead-capture' ),
		'description'           => __( 'Use MID20 and create a little more room in your mid-year budget.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Budget Boost', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take 20% Off the Plan', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use MID20 and create a little more room in your mid-year budget.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'MID20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Apply MID20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Budget Room', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Mid-Year Code', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Planned Discount', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Spend Relief', 'rays-lead-capture' ),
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
			'style' => 'golden-rush-black-friday-celebration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Coupon-led sale. Keep MID20 editable and position the code as a practical budget advantage.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-005' => array(
		'id'                    => 'rayslead-eofy-005',
		'name'                  => __( 'EOFY / Mid-Year Sales Bundle & Save', 'rays-lead-capture' ),
		'description'           => __( 'Bundle complementary needs and get more value from a single mid-year order.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Consolidate the Spend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Cover More in One Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Bundle complementary needs and get more value from a single mid-year order.', 'rays-lead-capture' ),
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
				'value'    => __( 'Build the Value Bundle', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected bundles only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Consolidated Buy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Purchase Efficiency', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Multi-Need Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Smarter Bundle', 'rays-lead-capture' ),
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
			'style' => 'champagne-holiday-celebration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'AOV template. Use consolidation and purchase efficiency rather than Boxing Day haul-building.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-006' => array(
		'id'                    => 'rayslead-eofy-006',
		'name'                  => __( 'EOFY / Mid-Year Sales Free Shipping', 'rays-lead-capture' ),
		'description'           => __( 'Shop eligible mid-year picks with free shipping on qualifying orders.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Keep Costs in Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take Shipping Off the Total', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Shop eligible mid-year picks with free shipping on qualifying orders.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop With Shipping Covered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Shipping terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Cost Control', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Shipping Removed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Cleaner Total', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Budget Efficiency', 'rays-lead-capture' ),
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
			'style' => 'platinum-insight-partners',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Free-shipping template. The worksheet mentions qualifying orders; avoid hard-coded spend thresholds unless verified.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-007' => array(
		'id'                    => 'rayslead-eofy-007',
		'name'                  => __( 'EOFY / Mid-Year Sales Flash Sale', 'rays-lead-capture' ),
		'description'           => __( 'Act during the genuine flash-sale window if the offer fits what you already need.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Short Decision Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Move While the Price Is Lower', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Act during the genuine flash-sale window if the offer fits what you already need.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop the Flash Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Decision Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Temporary Price', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Timed Opportunity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Act With Purpose', 'rays-lead-capture' ),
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
			'style' => 'aqua-crystal-new-year-splash',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Timed sale. Keep the urgency factual and decision-led rather than emotionally hyped.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-008' => array(
		'id'                    => 'rayslead-eofy-008',
		'name'                  => __( 'EOFY / Mid-Year Sales Final Hours', 'rays-lead-capture' ),
		'description'           => __( 'Review your options before the configured sale period ends and regular pricing resumes.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Pricing Window Closing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make the Call Before Prices Reset', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review your options before the configured sale period ends and regular pricing resumes.', 'rays-lead-capture' ),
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
				'value'    => __( 'Make My Final Call', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Pricing Reset', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Final Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Decision Deadline', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Current Rate Window', 'rays-lead-capture' ),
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
			'style' => 'midnight-crimson-doorbuster',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Final-hours template. The worksheet explicitly frames this around regular pricing returning; preserve that only where pricing configuration supports it.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-009' => array(
		'id'                    => 'rayslead-eofy-009',
		'name'                  => __( 'EOFY / Mid-Year Sales VIP Access', 'rays-lead-capture' ),
		'description'           => __( 'Join for early mid-year offers, private updates, and first notice of upcoming sale activity.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Plan Ahead', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Sale Intelligence Earlier', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join for early mid-year offers, private updates, and first notice of upcoming sale activity.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get Early Sale Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Advance Notice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Planning Lead', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Private Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Earlier Decisions', 'rays-lead-capture' ),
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
			'style' => 'mint-fresh-start-new-year',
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
		'production_note'       => __( 'VIP-list template. Make advance planning the benefit rather than Boxing Day deal-hunter status.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-010' => array(
		'id'                    => 'rayslead-eofy-010',
		'name'                  => __( 'EOFY / Mid-Year Sales Deal Alerts', 'rays-lead-capture' ),
		'description'           => __( 'Get mid-year sale updates and timely offers so you can compare before buying.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Watch the Numbers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Know When the Next Offer Lands', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get mid-year sale updates and timely offers so you can compare before buying.', 'rays-lead-capture' ),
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
				'value'    => __( 'Send Me Sale Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Offer Tracking', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Price Awareness', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Timely Comparison', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Sale Monitoring', 'rays-lead-capture' ),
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
			'style' => 'midnight-crimson-doorbuster',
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
		'production_note'       => __( 'Email-alert template. Emphasize monitoring and comparison rather than generic inbox perks.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-011' => array(
		'id'                    => 'rayslead-eofy-011',
		'name'                  => __( 'EOFY / Mid-Year Sales Text Club', 'rays-lead-capture' ),
		'description'           => __( 'Receive timely mid-year offers, pricing updates, and useful sale alerts on your phone.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Sale Updates, Quickly', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Numbers by Text', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Receive timely mid-year offers, pricing updates, and useful sale alerts on your phone.', 'rays-lead-capture' ),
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
				'value'    => __( 'Text Me Sale Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Message and data rates may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Price Pings', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Mobile Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Sale Timing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Quick Comparison', 'rays-lead-capture' ),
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
			'style' => 'mint-fresh-start-new-year',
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
		'production_note'       => __( 'SMS/WhatsApp template. Use speed for practical information delivery rather than hype.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-012' => array(
		'id'                    => 'rayslead-eofy-012',
		'name'                  => __( 'EOFY / Mid-Year Sales Waitlist', 'rays-lead-capture' ),
		'description'           => __( 'Join the waitlist and hear when the next mid-year offer or release becomes available.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Upcoming Opportunity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Notice Before It Launches', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join the waitlist and hear when the next mid-year offer or release becomes available.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get Launch Notice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Notification does not reserve inventory.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Launch Notice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Planning Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Upcoming Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Early Awareness', 'rays-lead-capture' ),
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
			'style' => 'golden-rush-black-friday-celebration',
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
		'production_note'       => __( 'Waitlist template. The worksheet implies priority entry; avoid that unless the system genuinely provides priority access.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-013' => array(
		'id'                    => 'rayslead-eofy-013',
		'name'                  => __( 'EOFY / Mid-Year Sales Quote Request', 'rays-lead-capture' ),
		'description'           => __( 'Tell us what you need and receive an estimate tailored to your mid-year requirements.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Check the Cost', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Real Numbers Around the Plan', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us what you need and receive an estimate tailored to your mid-year requirements.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get My Estimate', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'No obligation.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Cost Visibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Tailored Estimate', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Budget Planning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Scope Pricing', 'rays-lead-capture' ),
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
			'style' => 'obsidian-copper-holiday-heritage',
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
		'production_note'       => __( 'Quote-generation template. Center financial clarity, not generic speed claims.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-014' => array(
		'id'                    => 'rayslead-eofy-014',
		'name'                  => __( 'EOFY / Mid-Year Sales Consultation', 'rays-lead-capture' ),
		'description'           => __( 'Talk through your options and get useful guidance before committing budget or resources.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Review Before You Decide', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make the Mid-Year Decision Smarter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Talk through your options and get useful guidance before committing budget or resources.', 'rays-lead-capture' ),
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
				'value'    => __( 'Review My Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Decision Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Guidance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Option Analysis', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Smarter Commitment', 'rays-lead-capture' ),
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
			'style' => 'electric-marketplace',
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
		'production_note'       => __( 'Consultation template. Replace generic “expert help” with review-and-decision logic.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-015' => array(
		'id'                    => 'rayslead-eofy-015',
		'name'                  => __( 'EOFY / Mid-Year Sales Callback', 'rays-lead-capture' ),
		'description'           => __( 'Leave your details and get help weighing the options before you make the call.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Need a Second Look?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Talk Through the Purchase First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Leave your details and get help weighing the options before you make the call.', 'rays-lead-capture' ),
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
				'value'    => __( 'Talk Through My Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Second Opinion', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Purchase Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Option Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Human Check', 'rays-lead-capture' ),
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
			'style' => 'golden-rush-black-friday-celebration',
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
		'production_note'       => __( 'Callback template. Position human help as decision support, not generic customer service.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-eofy-016' => array(
		'id'                    => 'rayslead-eofy-016',
		'name'                  => __( 'EOFY / Mid-Year Sales Inquiry', 'rays-lead-capture' ),
		'description'           => __( 'Ask your question and gather the information needed before making a mid-year decision.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Check Before Committing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Missing Detail First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Ask your question and gather the information needed before making a mid-year decision.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get the Missing Detail', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Missing Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Decision Inputs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Pre-Buy Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Informed Choice', 'rays-lead-capture' ),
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
			'style' => 'electric-marketplace',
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
		'production_note'       => __( 'Inquiry template. Make information completeness the reason to engage.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-017' => array(
		'id'                    => 'rayslead-eofy-017',
		'name'                  => __( 'EOFY / Mid-Year Sales Giveaway', 'rays-lead-capture' ),
		'description'           => __( 'Enter for a chance to win the configured prize during the mid-year sale period.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Mid-Year Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Add a Bonus to the Budget', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enter for a chance to win the configured prize during the mid-year sale period.', 'rays-lead-capture' ),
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
				'value'    => __( 'Enter the Mid-Year Draw', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Terms and eligibility apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Budget Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Mid-Year Prize', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Extra Upside', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Sale-Period Draw', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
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
		'production_note'       => __( 'Giveaway template. Merchant supplies prize, rules, eligibility, and campaign terms.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-018' => array(
		'id'                    => 'rayslead-eofy-018',
		'name'                  => __( 'EOFY / Mid-Year Sales Finder Quiz', 'rays-lead-capture' ),
		'description'           => __( 'Answer a few questions and identify the options that best match your current priorities.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Prioritize the Spend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What’s Actually Worth Buying?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Answer a few questions and identify the options that best match your current priorities.', 'rays-lead-capture' ),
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
				'value'    => __( 'Prioritize My Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Priority Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Need Assessment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Budget Fit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Purchase Logic', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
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
		'production_note'       => __( 'Interactive finder. Build around need, budget, urgency, replacement cycle, or intended outcome.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-019' => array(
		'id'                    => 'rayslead-eofy-019',
		'name'                  => __( 'EOFY / Mid-Year Sales Favorite Poll', 'rays-lead-capture' ),
		'description'           => __( 'Vote for the pick you think delivers the strongest mid-year value.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Your Value Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Which Option Earns Your Budget?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Vote for the pick you think delivers the strongest mid-year value.', 'rays-lead-capture' ),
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
				'value'    => __( 'Cast My Value Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One response per visitor.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Value Vote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Pick', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Priority Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Shopper Verdict', 'rays-lead-capture' ),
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
			'style' => 'golden-rush-black-friday-celebration',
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
		'production_note'       => __( 'Engagement poll. Focus on perceived value and prioritization instead of Boxing Day deal competition.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-eofy-020' => array(
		'id'                    => 'rayslead-eofy-020',
		'name'                  => __( 'EOFY / Mid-Year Sales Spin to Win', 'rays-lead-capture' ),
		'description'           => __( 'Take a spin and reveal a configured saving, perk, or bonus for the sale period.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Find an Extra Edge', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Spin for a Mid-Year Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Take a spin and reveal a configured saving, perk, or bonus for the sale period.', 'rays-lead-capture' ),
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
				'value'    => __( 'Reveal My Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Participation terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Value Booster', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Sale Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Added Advantage', 'rays-lead-capture' ),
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
			'style' => 'royal-amethyst-black-friday-gala',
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
		'production_note'       => __( 'Gamified template. Keep the reward framed as extra value, not Boxing Day surprise-gift language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-021' => array(
		'id'                    => 'rayslead-eofy-021',
		'name'                  => __( 'EOFY / Mid-Year Sales Seasonal Booking', 'rays-lead-capture' ),
		'description'           => __( 'Reserve your preferred slot during the mid-year period while actual availability remains.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Review the Calendar', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Lock In the Time You Need', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reserve your preferred slot during the mid-year period while actual availability remains.', 'rays-lead-capture' ),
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
				'value'    => __( 'Reserve My Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Calendar Planning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Time Allocation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Schedule Control', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Preferred Slot', 'rays-lead-capture' ),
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
			'style' => 'midnight-onyx-neon-gold-spectacle',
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
		'production_note'       => __( 'Booking template. Use scheduling and planning efficiency; only mention scarcity when live availability supports it.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-022' => array(
		'id'                    => 'rayslead-eofy-022',
		'name'                  => __( 'EOFY / Mid-Year Sales Dining Reservation', 'rays-lead-capture' ),
		'description'           => __( 'Reserve a table for a mid-year meal, catch-up, or well-timed pause.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Plan the Mid-Year Catch-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put a Proper Break on Calendar', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reserve a table for a mid-year meal, catch-up, or well-timed pause.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Seasonal Dining', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Reserve My Table', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Mid-Year Catch-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Calendar Break', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Planned Pause', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Table Time', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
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
		'production_note'       => __( 'Dining template. Avoid the worksheet’s unsupported “popular times disappear” wording unless live booking data supports it.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-023' => array(
		'id'                    => 'rayslead-eofy-023',
		'name'                  => __( 'EOFY / Mid-Year Sales Workshop Signup', 'rays-lead-capture' ),
		'description'           => __( 'Join a practical workshop and put part of the year into learning something useful.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Invest in Capability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Use Mid-Year to Build a Skill', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join a practical workshop and put part of the year into learning something useful.', 'rays-lead-capture' ),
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
				'value'    => __( 'Build a Useful Skill', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Registration required.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Skill Investment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Practical Capability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Useful Learning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Mid-Year Development', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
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
		'production_note'       => __( 'Workshop template. Focus on practical capability-building rather than Boxing Day downtime or Spring personal growth.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-024' => array(
		'id'                    => 'rayslead-eofy-024',
		'name'                  => __( 'EOFY / Mid-Year Sales Event RSVP', 'rays-lead-capture' ),
		'description'           => __( 'RSVP for a mid-year event designed around relevant ideas, connections, or opportunities.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Mid-Year Check-In', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Time for a Useful Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'RSVP for a mid-year event designed around relevant ideas, connections, or opportunities.', 'rays-lead-capture' ),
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
				'value'    => __( 'Add It to Calendar', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Useful Connections', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Relevant Ideas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Mid-Year Check-In', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Calendar Value', 'rays-lead-capture' ),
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
			'style' => 'violet-commerce-lab',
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
		'production_note'       => __( 'Event template. Keep the reason to attend useful and outcome-oriented; avoid unverified limited-space claims.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-025' => array(
		'id'                    => 'rayslead-eofy-025',
		'name'                  => __( 'EOFY / Mid-Year Sales Loyalty Reward', 'rays-lead-capture' ),
		'description'           => __( 'Eligible returning customers can unlock a mid-year reward tied to their continued business.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Value for Returning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Loyalty Pay at Mid-Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Eligible returning customers can unlock a mid-year reward tied to their continued business.', 'rays-lead-capture' ),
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
				'value'    => __( 'Claim My Loyalty Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible customers only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Loyalty Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Return Advantage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Customer Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Mid-Year Reward', 'rays-lead-capture' ),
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
			'style' => 'platinum-frost-black-friday-elegance',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Retention template. Use tangible customer value rather than Boxing Day “regulars get more” phrasing.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-026' => array(
		'id'                    => 'rayslead-eofy-026',
		'name'                  => __( 'EOFY / Mid-Year Sales Member Perk', 'rays-lead-capture' ),
		'description'           => __( 'Eligible members can access a private benefit during the mid-year sales period.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Membership Pays Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Unlock Your Mid-Year Member Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Eligible members can access a private benefit during the mid-year sales period.', 'rays-lead-capture' ),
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
				'value'    => __( 'Access My Member Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Membership terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Member ROI', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Private Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Membership Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Mid-Year Advantage', 'rays-lead-capture' ),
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
			'style' => 'electric-magenta-cyber-pulse',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Member-retention template. Frame membership as practical ongoing value, not festive exclusivity.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-eofy-027' => array(
		'id'                    => 'rayslead-eofy-027',
		'name'                  => __( 'EOFY / Mid-Year Sales Comeback Offer', 'rays-lead-capture' ),
		'description'           => __( 'Return during the sale period and review the offer available to eligible customers.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Worth Reconsidering', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take Another Look at Mid-Year', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Return during the sale period and review the offer available to eligible customers.', 'rays-lead-capture' ),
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
				'value'    => __( 'Recheck My Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible returning customers only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Reconsidered Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Return Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Updated Economics', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Second Assessment', 'rays-lead-capture' ),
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
			'style' => 'midnight-onyx-neon-gold-spectacle',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Reactivation template. Use reconsideration and changed economics rather than Boxing Day bargain curiosity.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-eofy-028' => array(
		'id'                    => 'rayslead-eofy-028',
		'name'                  => __( 'EOFY / Mid-Year Sales Cart Rescue', 'rays-lead-capture' ),
		'description'           => __( 'Return to your cart and review the order while configured sale pricing remains active.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Still Fits the Budget?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Recheck the Cart Before Deciding', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Return to your cart and review the order while configured sale pricing remains active.', 'rays-lead-capture' ),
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
				'value'    => __( 'Recheck My Cart', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability and pricing may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Cart Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Recheck', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Purchase Reassessment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Pricing Context', 'rays-lead-capture' ),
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
			'style' => 'golden-rush-black-friday-celebration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'The worksheet hard-codes “Extra 10% OFF” and “Today only.” Remove both unless genuinely configured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-029' => array(
		'id'                    => 'rayslead-eofy-029',
		'name'                  => __( 'EOFY / Mid-Year Sales Checkout Reminder', 'rays-lead-capture' ),
		'description'           => __( 'Your mid-year picks are waiting whenever you’re ready to finish checkout.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Decision Nearly Made', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Complete It While Terms Still Fit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Your mid-year picks are waiting whenever you’re ready to finish checkout.', 'rays-lead-capture' ),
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
				'value'    => __( 'Complete My Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability and pricing may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purchase Pending', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Decision Completion', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Terms Reviewed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Checkout Ready', 'rays-lead-capture' ),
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
			'style' => 'violet-flash-deal-festival',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Checkout recovery. Keep the motivation grounded in decision completion rather than artificial scarcity.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-eofy-030' => array(
		'id'                    => 'rayslead-eofy-030',
		'name'                  => __( 'EOFY / Mid-Year Sales Brand Story', 'rays-lead-capture' ),
		'description'           => __( 'Discover the priorities, decisions, and principles shaping the way we do business.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Behind the Business', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See How We Think About Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Discover the priorities, decisions, and principles shaping the way we do business.', 'rays-lead-capture' ),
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
				'value'    => __( 'See What Drives Us', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Explore anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Business Principles', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Value Philosophy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Decision Culture', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'How We Operate', 'rays-lead-capture' ),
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
			'style' => 'turquoise-click-collect',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Brand-story template. Make business thinking and value philosophy the seasonal bridge rather than Boxing Day “beyond the sale.”', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
	'rayslead-eofy-031' => array(
		'id'                    => 'rayslead-eofy-031',
		'name'                  => __( 'EOFY / Mid-Year Sales Collection Spotlight', 'rays-lead-capture' ),
		'description'           => __( 'Explore the products and ideas currently earning attention in our mid-year collection.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'The Mid-Year Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See What Deserves a Closer Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore the products and ideas currently earning attention in our mid-year collection.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Brand Spotlight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review the Collection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Review Worthy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Current Priorities', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Closer Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Mid-Year Selection', 'rays-lead-capture' ),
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
			'style' => 'royal-amethyst-black-friday-gala',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Collection-awareness template. Treat the collection as a considered review, not a Boxing Day deal-day spotlight.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Announcement / Alert', 'rays-lead-capture' ),
	),
	'rayslead-eofy-032' => array(
		'id'                    => 'rayslead-eofy-032',
		'name'                  => __( 'EOFY / Mid-Year Sales Trust Signals', 'rays-lead-capture' ),
		'description'           => __( 'Review the service and purchase details before allocating your mid-year budget.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Know Before You Commit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make the Purchase With Clear Terms', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review the service and purchase details before allocating your mid-year budget.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Shop Confidently', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review the Terms', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Clear Terms', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Purchase Governance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Service Visibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Informed Commitment', 'rays-lead-capture' ),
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
			'style' => 'electric-marketplace',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Trust template. Only use security, returns, support, delivery, or guarantee claims the merchant can substantiate.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-033' => array(
		'id'                    => 'rayslead-eofy-033',
		'name'                  => __( 'EOFY / Mid-Year Sales Experience Survey', 'rays-lead-capture' ),
		'description'           => __( 'Share what worked and help us make the next sales period more useful.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Mid-Year Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Was the Sale Worth Your Time?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share what worked and help us make the next sales period more useful.', 'rays-lead-capture' ),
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
				'value'    => __( 'Share My Assessment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Thanks for helping us improve.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Sale Assessment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Value Feedback', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Process Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Useful Improvements', 'rays-lead-capture' ),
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
			'style' => 'sapphire-scholar-academy',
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
		'production_note'       => __( 'Feedback template. Remove the worksheet’s unverified “less than a minute” claim unless measured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-eofy-034' => array(
		'id'                    => 'rayslead-eofy-034',
		'name'                  => __( 'EOFY / Mid-Year Sales Seasonal Giving', 'rays-lead-capture' ),
		'description'           => __( 'Make a mid-year gift supporting work connected to the organization’s stated mission.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Allocate With Purpose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Part of the Budget Toward Good', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Make a mid-year gift supporting work connected to the organization’s stated mission.', 'rays-lead-capture' ),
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
				'value'    => __( 'Allocate to the Mission', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Donations support the stated mission.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purpose Allocation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Mission Budget', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Intentional Giving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Resources for Good', 'rays-lead-capture' ),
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
			'style' => 'electric-marketplace',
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
		'production_note'       => __( 'Donation template. Use allocation and purposeful spending carefully; do not imply tax benefits, matching, or impact without evidence.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-eofy-035' => array(
		'id'                    => 'rayslead-eofy-035',
		'name'                  => __( 'EOFY / Mid-Year Sales Supporter Drive', 'rays-lead-capture' ),
		'description'           => __( 'Contribute time, skills, or voice to work that genuinely needs additional support.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'eofy-mid-year-sales' ),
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
				'value'    => __( 'Invest More Than Money', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Your Capacity Somewhere Useful', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Contribute time, skills, or voice to work that genuinely needs additional support.', 'rays-lead-capture' ),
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
				'value'    => __( 'Contribute My Capacity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Opportunities and requirements may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Capacity Shared', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Skill Allocation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Useful Contribution', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Resource Support', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Supporter-recruitment template. Use resource allocation and useful capacity as the seasonal idea while keeping actual roles accurate.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
);
