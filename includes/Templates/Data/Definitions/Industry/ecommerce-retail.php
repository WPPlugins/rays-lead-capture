<?php
/**
 * Ecommerce & Retail template definitions.
 *
 * Generated from the approved template content catalogue.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-001' => array(
		'id'                    => 'rayslead-ecom-001',
		'name'                  => __( 'Storewide Offer', 'rays-lead-capture' ),
		'description'           => __( 'Save 20% on eligible products and turn today’s browse into something worth bringing home.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Something Worth Browsing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Next Find Costs Less', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Save 20% on eligible products and turn today’s browse into something worth bringing home.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop the Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible products only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Wider Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Basket Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Storewide Discovery', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'More for Less', 'rays-lead-capture' ),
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
			'style' => 'golden-cart-classic',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Broad ecommerce conversion template. Discount and eligibility remain merchant-configurable.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-002' => array(
		'id'                    => 'rayslead-ecom-002',
		'name'                  => __( 'New Arrivals', 'rays-lead-capture' ),
		'description'           => __( 'Explore the latest additions before your usual favourites steal all your attention again.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array(),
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
				'value'    => __( 'Just Landed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Meet What’s New in Store', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore the latest additions before your usual favourites steal all your attention again.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'New Arrivals', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See What’s New', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Fresh Additions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Latest Drop', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'New Selection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'First Browse', 'rays-lead-capture' ),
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
			'style' => 'royal-azure-department-store',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Discovery is driven by novelty, not urgency or discounting.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-003' => array(
		'id'                    => 'rayslead-ecom-003',
		'name'                  => __( 'Bestseller Collection', 'rays-lead-capture' ),
		'description'           => __( 'Browse genuine bestsellers and see which products customers keep choosing from the range.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array(),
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
				'value'    => __( 'Customer Favourites', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Start With What Shoppers Choose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Browse genuine bestsellers and see which products customers keep choosing from the range.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bestsellers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Browse Customer Favourites', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Based on actual sales data.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Frequently Chosen', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Proven Demand', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Shopper Favourites', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Popular Starting Point', 'rays-lead-capture' ),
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
			'style' => 'burgundy-boutique-club',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Use “Bestsellers” only when merchant data supports it; otherwise switch to “Featured Picks.”', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-004' => array(
		'id'                    => 'rayslead-ecom-004',
		'name'                  => __( 'Category Discovery', 'rays-lead-capture' ),
		'description'           => __( 'Jump straight into the category that best matches what you came here looking for.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array(),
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
				'value'    => __( 'Start Somewhere Good', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find the Aisle Made for You', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Jump straight into the category that best matches what you came here looking for.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Explore Categories', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Category', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Browse anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Faster Navigation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Relevant Department', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Browsing Shortcut', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Catalogue Direction', 'rays-lead-capture' ),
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
			'style' => 'cerulean-storefront-pro',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Ideal for larger catalogues where navigation friction can suppress discovery.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-005' => array(
		'id'                    => 'rayslead-ecom-005',
		'name'                  => __( 'First-Order Coupon', 'rays-lead-capture' ),
		'description'           => __( 'Use WELCOME15 for 15% off an eligible first order and start with a little extra value.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'New Here?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Your First Basket Better', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use WELCOME15 for 15% off an eligible first order and start with a little extra value.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '15% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'WELCOME15', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Welcome Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'New customers and eligible items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'First-Order Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Welcome Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'New-Customer Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Easier First Purchase', 'rays-lead-capture' ),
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
			'style' => 'mango-conversion-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Merchant must configure actual first-order eligibility and discount terms.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-006' => array(
		'id'                    => 'rayslead-ecom-006',
		'name'                  => __( 'Product Bundle', 'rays-lead-capture' ),
		'description'           => __( 'Pair complementary eligible products and get more usefulness from the purchase you’re already making.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Better Together', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Build More From One Basket', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Pair complementary eligible products and get more usefulness from the purchase you’re already making.', 'rays-lead-capture' ),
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
				'value'    => __( 'Build My Bundle', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected combinations only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Complementary Products', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Combined Utility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Basket Pairing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Fewer Separate Decisions', 'rays-lead-capture' ),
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
			'style' => 'saffron-bazaar-premium',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Pair products based on genuine complementary use, not arbitrary basket inflation.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-007' => array(
		'id'                    => 'rayslead-ecom-007',
		'name'                  => __( 'Free Shipping Threshold', 'rays-lead-capture' ),
		'description'           => __( 'Add eligible items to reach the configured free-shipping threshold and remove the delivery charge.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Nearly There', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Basket Is Close to Shipping', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Add eligible items to reach the configured free-shipping threshold and remove the delivery charge.', 'rays-lead-capture' ),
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
				'value'    => __( 'Reach Free Shipping', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Threshold and shipping terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Threshold Progress', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Delivery Cost Removed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Basket Opportunity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Spend Gap Visible', 'rays-lead-capture' ),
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
			'style' => 'arctic-fulfillment-pro',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Threshold must be dynamically calculated from actual cart value and shipping rules.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-008' => array(
		'id'                    => 'rayslead-ecom-008',
		'name'                  => __( 'Limited-Time Promotion', 'rays-lead-capture' ),
		'description'           => __( 'Shop the configured promotion before its genuine campaign window reaches the stated end.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Price Window Open', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Today’s Offer Has a Deadline', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Shop the configured promotion before its genuine campaign window reaches the stated end.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Limited-Time Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Before It Ends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Defined Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Current Promotion', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Deadline Visible', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Timely Purchase', 'rays-lead-capture' ),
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
			'style' => 'crimson-cartelier',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Only display genuine merchant-configured deadlines. Never manufacture scarcity.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-009' => array(
		'id'                    => 'rayslead-ecom-009',
		'name'                  => __( 'Product Finder', 'rays-lead-capture' ),
		'description'           => __( 'Answer a few questions and narrow the catalogue to products matching your preferences.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Too Many Options?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find What Fits You Faster', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Answer a few questions and narrow the catalogue to products matching your preferences.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Product Finder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Preferences Matched', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Catalogue Narrowed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Relevant Shortlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Choice Overload Reduced', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Questions should use meaningful product attributes rather than superficial engagement.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-010' => array(
		'id'                    => 'rayslead-ecom-010',
		'name'                  => __( 'Size / Fit Finder', 'rays-lead-capture' ),
		'description'           => __( 'Use available sizing information to narrow your options before adding the product to basket.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Find Your Fit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Choose With More Fit Confidence', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use available sizing information to narrow your options before adding the product to basket.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Fit Finder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Fit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Fit may vary by product.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Size Guidance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Measurements Considered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Fit Preference', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Sizing Clarity', 'rays-lead-capture' ),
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
			'style' => 'platinum-retail-grid',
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
		'production_note'       => __( 'Particularly useful for fashion and wearable products. Never guarantee fit.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-011' => array(
		'id'                    => 'rayslead-ecom-011',
		'name'                  => __( 'Product Comparison', 'rays-lead-capture' ),
		'description'           => __( 'Put relevant product differences side by side and decide which option better suits your needs.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Stuck Between Two?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Compare Before You Add to Cart', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Put relevant product differences side by side and decide which option better suits your needs.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Compare Products', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Compare My Choices', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Product specifications may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Specs Compared', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Differences Visible', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Options Evaluated', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Trade-Offs Clear', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Comparison attributes must come from accurate merchant product data.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-012' => array(
		'id'                    => 'rayslead-ecom-012',
		'name'                  => __( 'Recently Viewed', 'rays-lead-capture' ),
		'description'           => __( 'Return to products you recently viewed without searching through the catalogue all over again.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'recover-lost-conversions' ),
			'use_cases'  => array( 'complete-conversion' ),
			'occasions'  => array(),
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
				'value'    => __( 'Look Familiar?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Pick Up Where You Browsed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Return to products you recently viewed without searching through the catalogue all over again.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Recently Viewed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Revisit My Browsing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Based on recent activity.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Browsing Remembered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Products Recovered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Search Avoided', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Journey Resumed', 'rays-lead-capture' ),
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
			'style' => 'indigo-cart-executive',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Only use when session/customer browsing data genuinely supports the module.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-013' => array(
		'id'                    => 'rayslead-ecom-013',
		'name'                  => __( 'Wishlist', 'rays-lead-capture' ),
		'description'           => __( 'Keep products you like in one place and return when you’re ready to decide.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Not Ready Yet?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Save the Good Stuff for Later', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Keep products you like in one place and return when you’re ready to decide.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Save Your Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Save to My Wishlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Sign-in may be required.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Picks Preserved', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Decision Deferred', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Wishlist Organised', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Easy Return', 'rays-lead-capture' ),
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
			'style' => 'burgundy-boutique-club',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Soft conversion for shoppers still researching or waiting before purchase.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-014' => array(
		'id'                    => 'rayslead-ecom-014',
		'name'                  => __( 'Back-in-Stock Alert', 'rays-lead-capture' ),
		'description'           => __( 'Get notified when the selected product becomes available again through supported inventory alerts.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array(),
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
				'value'    => __( 'Want It When It Returns?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Don’t Keep Checking the Product Page', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get notified when the selected product becomes available again through supported inventory alerts.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Stock Alert', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Notify Me', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Restock timing is not guaranteed.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Restock Notification', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Less Rechecking', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Product Watched', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Availability Update', 'rays-lead-capture' ),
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
			'style' => 'arctic-fulfillment-pro',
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
		'production_note'       => __( 'Never imply the product definitely will return unless merchant inventory supports that claim.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-015' => array(
		'id'                    => 'rayslead-ecom-015',
		'name'                  => __( 'Low-Stock Product', 'rays-lead-capture' ),
		'description'           => __( 'Complete your purchase if this product still suits you before current inventory is exhausted.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Stock Is Running Low', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Fewer Are Available Right Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Complete your purchase if this product still suits you before current inventory is exhausted.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Low Stock', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get Mine', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Based on live inventory.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Live Inventory', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Quantity Remaining', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Stock Visibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Availability Risk', 'rays-lead-capture' ),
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
			'style' => 'ruby-flash-commerce',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Display only from genuine inventory data. Never simulate low-stock pressure.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-016' => array(
		'id'                    => 'rayslead-ecom-016',
		'name'                  => __( 'Gift Finder', 'rays-lead-capture' ),
		'description'           => __( 'Narrow gift options by recipient, interest, budget, or occasion and find a stronger match.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Shopping for Someone Else?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find a Gift Without Guesswork', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Narrow gift options by recipient, interest, budget, or occasion and find a stronger match.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Gift Finder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find Their Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Recipient Matched', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Budget Filtered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Interests Considered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Gift Shortlist', 'rays-lead-capture' ),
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
			'style' => 'copper-merchant-house',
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
		'production_note'       => __( 'Evergreen gifting mechanic independent of any specific holiday.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-017' => array(
		'id'                    => 'rayslead-ecom-017',
		'name'                  => __( 'Gift Card', 'rays-lead-capture' ),
		'description'           => __( 'Choose an available gift-card value and leave the final product decision to them.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Let Them Choose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give Choice Instead of Guessing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Choose an available gift-card value and leave the final product decision to them.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Gift Card', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Choose a Gift Card', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Gift-card terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Recipient Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Flexible Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'No Size Guessing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Open Selection', 'rays-lead-capture' ),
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
			'style' => 'copper-merchant-house',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not claim instant delivery, expiry terms, or redemption conditions unless confirmed.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-018' => array(
		'id'                    => 'rayslead-ecom-018',
		'name'                  => __( 'Email Signup', 'rays-lead-capture' ),
		'description'           => __( 'Join for new products, selected offers, restocks, and useful reasons to come back.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array(),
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
				'value'    => __( 'Worth Opening', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put the Good Drops in Inbox', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join for new products, selected offers, restocks, and useful reasons to come back.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Store Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Keep Me Updated', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Launch News', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Restock Notes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Selected Offers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Catalogue Updates', 'rays-lead-capture' ),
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
			'style' => 'cerulean-storefront-pro',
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
		'production_note'       => __( 'Value proposition combines merchandising and availability rather than promising constant discounts.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-019' => array(
		'id'                    => 'rayslead-ecom-019',
		'name'                  => __( 'Loyalty Programme', 'rays-lead-capture' ),
		'description'           => __( 'Join the configured loyalty programme and access genuine benefits attached to eligible repeat purchases.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array(),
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
				'value'    => __( 'Make Repeat Shopping Count', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get More From Coming Back', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join the configured loyalty programme and access genuine benefits attached to eligible repeat purchases.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Member Benefits', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Join the Programme', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Programme terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purchase Recognition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Member Benefits', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Repeat Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Reward Progress', 'rays-lead-capture' ),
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
			'style' => 'emerald-commerce-society',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Merchant must supply real earning, redemption, tier, and benefit rules.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-020' => array(
		'id'                    => 'rayslead-ecom-020',
		'name'                  => __( 'Abandoned Cart', 'rays-lead-capture' ),
		'description'           => __( 'Return to your basket and decide whether those selected products still deserve a place in it.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'recover-lost-conversions' ),
			'use_cases'  => array( 'complete-conversion' ),
			'occasions'  => array(),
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
				'value'    => __( 'Your Basket Waited', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Still Want What You Picked?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Return to your basket and decide whether those selected products still deserve a place in it.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Basket Reminder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Return to My Basket', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Price and availability may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Basket Restored', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Picks Remembered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Checkout Resumed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Decision Reopened', 'rays-lead-capture' ),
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
			'style' => 'coral-checkout-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not automatically add a discount; first recover through purchase intent.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-021' => array(
		'id'                    => 'rayslead-ecom-021',
		'name'                  => __( 'Checkout Reminder', 'rays-lead-capture' ),
		'description'           => __( 'Complete the remaining checkout step when you’re ready to finish your eligible order.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'recover-lost-conversions' ),
			'use_cases'  => array( 'complete-conversion' ),
			'occasions'  => array(),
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
				'value'    => __( 'Almost Yours', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'One Step Left at Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Complete the remaining checkout step when you’re ready to finish your eligible order.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Complete Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Finish My Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Final totals shown at checkout.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Details Nearly Complete', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Order Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Payment Step', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Purchase Completion', 'rays-lead-capture' ),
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
			'style' => 'coral-checkout-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Use only after genuine checkout initiation. Avoid fake countdowns or pressure.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-022' => array(
		'id'                    => 'rayslead-ecom-022',
		'name'                  => __( 'Cross-Sell Recommendation', 'rays-lead-capture' ),
		'description'           => __( 'Explore genuinely complementary products that can extend, protect, refill, or support your selected item.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Complete the Setup', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Pick May Need a Partner', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore genuinely complementary products that can extend, protect, refill, or support your selected item.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Complete Your Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Matching Extras', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations vary by product.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Useful Accessory', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Compatible Addition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Refill Option', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Product Support', 'rays-lead-capture' ),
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
			'style' => 'royal-azure-department-store',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Cross-sells should be functionally relevant, not arbitrary additions designed only to increase order value.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-023' => array(
		'id'                    => 'rayslead-ecom-023',
		'name'                  => __( 'Post-Purchase Replenishment', 'rays-lead-capture' ),
		'description'           => __( 'Reorder an eligible consumable or repeat-use product when your usual supply is genuinely due.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array(),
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
				'value'    => __( 'Running Low Yet?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Time for Another One?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reorder an eligible consumable or repeat-use product when your usual supply is genuinely due.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Reorder Reminder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Reorder My Usual', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Based on previous purchase activity.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Previous Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Supply Cycle', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Repeat Product', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Reorder Shortcut', 'rays-lead-capture' ),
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
			'style' => 'midnight-mint-commerce',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Timing should derive from real purchase history or merchant-configured replenishment cycles.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-024' => array(
		'id'                    => 'rayslead-ecom-024',
		'name'                  => __( 'Product Preference Survey', 'rays-lead-capture' ),
		'description'           => __( 'Tell us which styles, categories, features, or products deserve more attention in the store.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'collect-feedback' ),
			'use_cases'  => array( 'submit-feedback' ),
			'occasions'  => array(),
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
				'value'    => __( 'Help Us Merchandise Better', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What Do You Want More Of?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us which styles, categories, features, or products deserve more attention in the store.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Shopper Survey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Share My Preferences', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Thanks for your feedback.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Category Demand', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Style Preference', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Feature Interest', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Assortment Direction', 'rays-lead-capture' ),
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
			'style' => 'platinum-retail-grid',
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
		'production_note'       => __( 'Survey focuses specifically on assortment and merchandising decisions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-025' => array(
		'id'                    => 'rayslead-ecom-025',
		'name'                  => __( 'Review Request', 'rays-lead-capture' ),
		'description'           => __( 'Share your genuine experience with the product and give future shoppers useful purchase context.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'collect-feedback' ),
			'use_cases'  => array( 'submit-feedback' ),
			'occasions'  => array(),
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
				'value'    => __( 'Tried It Already?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Help the Next Shopper Decide', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share your genuine experience with the product and give future shoppers useful purchase context.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Product Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Write My Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Share your genuine experience.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Real Experience', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Product Feedback', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Shopper Context', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Purchase Insight', 'rays-lead-capture' ),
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
			'style' => 'emerald-commerce-society',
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
		'production_note'       => __( 'Never require positive sentiment or fabricate reviews. Incentivised reviews require appropriate disclosure.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-026' => array(
		'id'                    => 'rayslead-ecom-026',
		'name'                  => __( 'Product Launch', 'rays-lead-capture' ),
		'description'           => __( 'Discover the newly launched product and see what makes this addition worth exploring.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-brand-awareness' ),
			'use_cases'  => array( 'learn-more' ),
			'occasions'  => array(),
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
				'value'    => __( 'Meet the Latest', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Something New Just Joined the Range', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Discover the newly launched product and see what makes this addition worth exploring.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'New Product', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Meet the New Arrival', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Launch Spotlight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Product Debut', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'New Proposition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Range Addition', 'rays-lead-capture' ),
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
			'style' => 'ruby-flash-commerce',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike Template 2’s collection-level new arrivals, this focuses attention on one specific launch.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-027' => array(
		'id'                    => 'rayslead-ecom-027',
		'name'                  => __( 'Pre-Order', 'rays-lead-capture' ),
		'description'           => __( 'Pre-order the upcoming product before its configured release or fulfilment period begins.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Coming Soon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Your Order in Early', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Pre-order the upcoming product before its configured release or fulfilment period begins.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'PRE-ORDER', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Pre-Order Mine', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Release and fulfilment terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Early Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Upcoming Release', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Advance Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Launch Reservation', 'rays-lead-capture' ),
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
			'style' => 'indigo-cart-executive',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Merchant must provide accurate release, payment, cancellation, and fulfilment information.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-028' => array(
		'id'                    => 'rayslead-ecom-028',
		'name'                  => __( 'Product Waitlist', 'rays-lead-capture' ),
		'description'           => __( 'Join the interest list for updates about this product’s future availability or release.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'grow-subscriber-list' ),
			'use_cases'  => array( 'join-list' ),
			'occasions'  => array(),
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
				'value'    => __( 'Not Available Yet', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Be Ready When It Becomes Available', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join the interest list for updates about this product’s future availability or release.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Join Waitlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Add Me to Waitlist', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability is not guaranteed.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Interest Registered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Availability News', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Release Update', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Demand Captured', 'rays-lead-capture' ),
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
			'style' => 'indigo-cart-executive',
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
		'production_note'       => __( 'Distinct from Template 14: this covers unreleased or unavailable products without claiming a restock.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-029' => array(
		'id'                    => 'rayslead-ecom-029',
		'name'                  => __( 'Product Sample', 'rays-lead-capture' ),
		'description'           => __( 'Explore an eligible sample, tester, trial size, or introductory format before choosing more.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Try a Little First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Sample Before Going Full Size', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore an eligible sample, tester, trial size, or introductory format before choosing more.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Try a Sample', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Try It First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Sample terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Smaller Format', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Lower Commitment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'First Impression', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Trial Experience', 'rays-lead-capture' ),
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
			'style' => 'terracotta-artisan-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Suitable only where genuine samples/testers exist; never imply they are free unless configured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-030' => array(
		'id'                    => 'rayslead-ecom-030',
		'name'                  => __( 'Personalized Product', 'rays-lead-capture' ),
		'description'           => __( 'Customize available details to create a version better suited to your preference or occasion.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Make It Yours', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Your Touch on It', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Customize available details to create a version better suited to your preference or occasion.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Personalize It', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Customize Mine', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Customization options vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Personal Detail', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Configurable Finish', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Individual Version', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Made to Preference', 'rays-lead-capture' ),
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
			'style' => 'terracotta-artisan-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Only display customization controls genuinely supported by the product.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
	'rayslead-ecom-031' => array(
		'id'                    => 'rayslead-ecom-031',
		'name'                  => __( 'Build-Your-Own Product', 'rays-lead-capture' ),
		'description'           => __( 'Select available components, flavours, colours, formats, or options to create your preferred combination.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Start With the Basics', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Build the Combination You Actually Want', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Select available components, flavours, colours, formats, or options to create your preferred combination.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Build Your Own', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Build My Combination', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Available options may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Component Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Combination Control', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Modular Selection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Configuration Freedom', 'rays-lead-capture' ),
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
			'style' => 'terracotta-artisan-market',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike personalization, this is configuration from selectable components rather than adding personal identifiers.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Announcement / Alert', 'rays-lead-capture' ),
	),
	'rayslead-ecom-032' => array(
		'id'                    => 'rayslead-ecom-032',
		'name'                  => __( 'Colour / Variant Selector', 'rays-lead-capture' ),
		'description'           => __( 'Compare available colours, finishes, flavours, styles, or variants before choosing your preferred version.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Same Product, Different Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Which Version Feels More You?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Compare available colours, finishes, flavours, styles, or variants before choosing your preferred version.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Choose Your Variant', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Pick My Version', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Variant availability may differ.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Colour Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Finish Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Variant Preview', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Style Selection', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Use actual variant data and imagery wherever possible.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-033' => array(
		'id'                    => 'rayslead-ecom-033',
		'name'                  => __( 'Product Education', 'rays-lead-capture' ),
		'description'           => __( 'See the key functions, intended uses, and relevant details before deciding whether it fits.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Before You Choose', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Know What This Product Actually Does', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'See the key functions, intended uses, and relevant details before deciding whether it fits.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Product Explained', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See How It Works', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Refer to current product details.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Function Explained', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Use Cases', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Key Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Purpose Clarified', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Claims must match merchant-supplied specifications and substantiated benefits.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-034' => array(
		'id'                    => 'rayslead-ecom-034',
		'name'                  => __( 'How-To Guide', 'rays-lead-capture' ),
		'description'           => __( 'Explore practical instructions for setting up, using, styling, caring for, or enjoying the product.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Get More From It', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Your Purchase to Better Use', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore practical instructions for setting up, using, styling, caring for, or enjoying the product.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'How-To Guide', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Show Me How', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Follow product instructions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Setup Help', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Usage Tips', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Care Guidance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Ownership Know-How', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Education supports ownership rather than pushing another immediate purchase.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-035' => array(
		'id'                    => 'rayslead-ecom-035',
		'name'                  => __( 'Product FAQ', 'rays-lead-capture' ),
		'description'           => __( 'Find answers to common product, ordering, compatibility, care, or purchasing questions before deciding.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'Questions Before Checkout?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Details You’re Missing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Find answers to common product, ordering, compatibility, care, or purchasing questions before deciding.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Product FAQ', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Common Questions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Information may vary by product.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Common Questions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Purchase Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Uncertainty Addressed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Answers Centralized', 'rays-lead-capture' ),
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
			'style' => 'platinum-retail-grid',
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
		'production_note'       => __( 'Populate from genuine merchant FAQs; do not invent policies.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-036' => array(
		'id'                    => 'rayslead-ecom-036',
		'name'                  => __( 'Ask a Product Question', 'rays-lead-capture' ),
		'description'           => __( 'Send your product question when the information you need isn’t already on the page.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'generate-leads' ),
			'use_cases'  => array( 'submit-inquiry' ),
			'occasions'  => array(),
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
				'value'    => __( 'Need Something Specific?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Ask Before You Add to Basket', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Send your product question when the information you need isn’t already on the page.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Product Question', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Ask My Question', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Specific Question', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Detail Requested', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Buying Barrier', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Human Response', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Captures purchase-blocking questions rather than forcing shoppers to abandon the product page.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-037' => array(
		'id'                    => 'rayslead-ecom-037',
		'name'                  => __( 'Store Pickup', 'rays-lead-capture' ),
		'description'           => __( 'Choose eligible store pickup when you’d rather collect your order from an available location.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Skip the Delivery Wait', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Order Online. Collect in Person.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Choose eligible store pickup when you’d rather collect your order from an available location.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Store Pickup', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Check Pickup Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Location and availability vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Collection Option', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Pickup Location', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Delivery Alternative', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Collection Control', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Never promise same-day or immediate pickup unless supported by live fulfilment data.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-038' => array(
		'id'                    => 'rayslead-ecom-038',
		'name'                  => __( 'Store Locator', 'rays-lead-capture' ),
		'description'           => __( 'Locate an available physical store and check its current details before making the trip.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Prefer to Browse Offline?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find the Store That’s Closest', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Locate an available physical store and check its current details before making the trip.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Find a Store', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Nearest Store', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Check current store information.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Nearby Location', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Store Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Opening Information', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Visit Planning', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Requires accurate location, hours, and store data.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-039' => array(
		'id'                    => 'rayslead-ecom-039',
		'name'                  => __( 'In-Store Exclusive', 'rays-lead-capture' ),
		'description'           => __( 'Visit a participating location for the genuine product, service, or promotion offered there.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Available In Store', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Some Finds Need a Store Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Visit a participating location for the genuine product, service, or promotion offered there.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'In-Store Exclusive', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find a Participating Store', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Participating locations only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Store-Only Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Physical Availability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Location Specific', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Offline Discovery', 'rays-lead-capture' ),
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
			'style' => 'mahogany-retail-reserve',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( '“Exclusive” must be true. Otherwise use “In-Store Feature.”', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-040' => array(
		'id'                    => 'rayslead-ecom-040',
		'name'                  => __( 'Subscription Product', 'rays-lead-capture' ),
		'description'           => __( 'Choose an eligible subscription frequency and reduce the need to reorder manually each time.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array(),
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
				'value'    => __( 'Need It Regularly?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Repeat Orders on Autopilot', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Choose an eligible subscription frequency and reduce the need to reorder manually each time.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Subscribe & Receive', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Choose My Frequency', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subscription terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Scheduled Supply', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Recurring Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Frequency Control', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Fewer Reorders', 'rays-lead-capture' ),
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
			'style' => 'midnight-mint-commerce',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Clearly disclose billing, renewal, cancellation, frequency, and any genuine subscription saving.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-041' => array(
		'id'                    => 'rayslead-ecom-041',
		'name'                  => __( 'Multi-Buy Offer', 'rays-lead-capture' ),
		'description'           => __( 'Get the configured benefit when purchasing the eligible quantity of participating products.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Need More Than One?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Buying Multiples Can Change the Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get the configured benefit when purchasing the eligible quantity of participating products.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Multi-Buy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Multi-Buy Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Quantity and product terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Quantity Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Multi-Unit Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Volume Option', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Per-Item Difference', 'rays-lead-capture' ),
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
			'style' => 'saffron-bazaar-premium',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike bundles, this rewards quantity rather than complementary combinations.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-042' => array(
		'id'                    => 'rayslead-ecom-042',
		'name'                  => __( 'Spend-and-Save', 'rays-lead-capture' ),
		'description'           => __( 'Reach the configured eligible spend level to unlock the genuine promotional benefit.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Basket Value Unlocks More', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Order Can Reach Another Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reach the configured eligible spend level to unlock the genuine promotional benefit.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Spend & Save', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See My Next Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Spend and eligibility terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Spend Level', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Reward Threshold', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Basket Progress', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Next Benefit', 'rays-lead-capture' ),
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
			'style' => 'crimson-cartelier',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Show actual cart progress. Distinct from free-shipping thresholds because the reward is promotional value.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Editorial / Brief', 'rays-lead-capture' ),
	),
	'rayslead-ecom-043' => array(
		'id'                    => 'rayslead-ecom-043',
		'name'                  => __( 'Free Gift With Purchase', 'rays-lead-capture' ),
		'description'           => __( 'Receive the configured gift when your eligible order meets the stated promotional conditions.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'There’s Something Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Purchase Could Unlock a Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Receive the configured gift when your eligible order meets the stated promotional conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'FREE GIFT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Unlock My Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Gift and eligibility terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Added Item', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Gift Threshold', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Purchase Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Extra in Basket', 'rays-lead-capture' ),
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
			'style' => 'golden-cart-classic',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Display actual gift, qualification criteria, and availability. Never imply unlimited supply.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ecom-044' => array(
		'id'                    => 'rayslead-ecom-044',
		'name'                  => __( 'Returns Confidence', 'rays-lead-capture' ),
		'description'           => __( 'Review the merchant’s actual return or exchange policy before deciding whether to place your order.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'form-lead-capture',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'build-trust-credibility' ),
			'use_cases'  => array( 'view-proof' ),
			'occasions'  => array(),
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
				'value'    => __( 'Before You Commit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Know Your Options After Purchase', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review the merchant’s actual return or exchange policy before deciding whether to place your order.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Returns Information', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review Return Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Merchant return terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Policy Visibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Return Conditions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Exchange Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Post-Purchase Options', 'rays-lead-capture' ),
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
			'style' => 'arctic-fulfillment-pro',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Never invent “hassle-free,” free returns, timeframes, refunds, or exchange rights.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Guide / Download', 'rays-lead-capture' ),
	),
	'rayslead-ecom-045' => array(
		'id'                    => 'rayslead-ecom-045',
		'name'                  => __( 'Product Care Add-On', 'rays-lead-capture' ),
		'description'           => __( 'Explore compatible care, maintenance, storage, or protection products for your selected item.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Keep It Looking Good', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give Your Purchase the Right Care', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore compatible care, maintenance, storage, or protection products for your selected item.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Care Essentials', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Care Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Compatibility may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Maintenance Support', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Proper Storage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Care Routine', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Product Upkeep', 'rays-lead-capture' ),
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
			'style' => 'mahogany-retail-reserve',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Different from general cross-selling: every recommendation should support maintenance or preservation.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ecom-046' => array(
		'id'                    => 'rayslead-ecom-046',
		'name'                  => __( 'Complete-the-Look', 'rays-lead-capture' ),
		'description'           => __( 'Discover products styled or merchandised together and recreate more of the featured combination.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-sales' ),
			'use_cases'  => array( 'shop-purchase' ),
			'occasions'  => array(),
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
				'value'    => __( 'Like the Whole Look?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Shop What Goes With It', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Discover products styled or merchandised together and recreate more of the featured combination.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Shop the Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Complete the Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Items sold separately unless stated.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Styled Pairing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Coordinated Pieces', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Visual Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Look Recreated', 'rays-lead-capture' ),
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
			'style' => 'royal-azure-department-store',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Suitable for fashion, interiors, beauty and visual merchandising. Use genuine featured products.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Card / Panel', 'rays-lead-capture' ),
	),
	'rayslead-ecom-047' => array(
		'id'                    => 'rayslead-ecom-047',
		'name'                  => __( 'Customer Photo / UGC', 'rays-lead-capture' ),
		'description'           => __( 'Explore genuine customer-submitted photos or content showing the product beyond standard catalogue imagery.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-engagement' ),
			'use_cases'  => array( 'engage-interact' ),
			'occasions'  => array(),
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
				'value'    => __( 'See It in Real Life', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See How Customers Make It Theirs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore genuine customer-submitted photos or content showing the product beyond standard catalogue imagery.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Customer Gallery', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Customer Looks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Shared with appropriate permission.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Real-World Styling', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Customer Creativity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Everyday Context', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Community Gallery', 'rays-lead-capture' ),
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
			'style' => 'burgundy-boutique-club',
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
		'production_note'       => __( 'Use only genuine authorized customer content. Never fabricate users, images, quotes, or experiences.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ecom-048' => array(
		'id'                    => 'rayslead-ecom-048',
		'name'                  => __( 'Referral Programme', 'rays-lead-capture' ),
		'description'           => __( 'Share the store through its genuine referral programme and access configured benefits when eligible.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array(),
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
				'value'    => __( 'Know Who’d Like This?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Turn a Recommendation Into an Introduction', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share the store through its genuine referral programme and access configured benefits when eligible.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Referral Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Dynamic', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Refer a Friend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Referral terms apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Friend Introduction', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Referral Credit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Shared Recommendation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'New Shopper', 'rays-lead-capture' ),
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
			'style' => 'emerald-commerce-society',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Merchant supplies genuine referrer/referee rewards, eligibility, attribution, and limits.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Editorial / Brief', 'rays-lead-capture' ),
	),
	'rayslead-ecom-049' => array(
		'id'                    => 'rayslead-ecom-049',
		'name'                  => __( 'Post-Purchase Thank You', 'rays-lead-capture' ),
		'description'           => __( 'Confirm the purchase, acknowledge the customer, and point them toward useful next-order or ownership information.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'increase-customer-retention' ),
			'use_cases'  => array( 'claim-customer-perk' ),
			'occasions'  => array(),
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
				'value'    => __( 'Order Received', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Thanks for Shopping With Us', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Confirm the purchase, acknowledge the customer, and point them toward useful next-order or ownership information.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Thank You', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View My Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Order details appear separately.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Purchase Acknowledged', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Order Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Next-Step Clarity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Customer Appreciation', 'rays-lead-capture' ),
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
			'style' => 'copper-merchant-house',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Relationship-building template; avoid immediately turning every thank-you into another sales pitch.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-050' => array(
		'id'                    => 'rayslead-ecom-050',
		'name'                  => __( 'Order Experience Feedback', 'rays-lead-capture' ),
		'description'           => __( 'Tell us how browsing, ordering, checkout, fulfilment, or collection worked during your recent purchase.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array( 'collect-feedback' ),
			'use_cases'  => array( 'submit-feedback' ),
			'occasions'  => array(),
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
				'value'    => __( 'How Did We Do?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Rate the Shopping Journey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us how browsing, ordering, checkout, fulfilment, or collection worked during your recent purchase.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Shopping Feedback', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Rate My Experience', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Thanks for your feedback.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Browsing Experience', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Checkout Experience', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Fulfilment Feedback', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Journey Friction', 'rays-lead-capture' ),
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
			'style' => 'turquoise-click-collect',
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
		'production_note'       => __( 'Different from Template 24’s merchandising preferences and Template 25’s product review; this evaluates the retail journey itself.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
);
