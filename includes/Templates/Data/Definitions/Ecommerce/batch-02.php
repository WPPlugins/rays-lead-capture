<?php
/**
 * Ecommerce & Retail template definitions, batch 02.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-011' => array(
		'id'                    => 'rayslead-ecom-011',
		'name'                  => __( 'Christmas Discovery Gift', 'rays-lead-capture' ),
		'description'           => __( 'Use a free Christmas extra to encourage product discovery and bring shoppers back.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'drive-website-traffic',
				'build-authority-trust',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'christmas' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CHRISTMAS EXTRA', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Try Something New', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Add a complimentary Christmas extra to your next purchase.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Try It Free', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible purchases only.', 'rays-lead-capture' ),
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
					'name',
					'email',
				),
			),
		),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-012' => array(
		'id'                    => 'rayslead-ecom-012',
		'name'                  => __( 'Christmas VIP Checkout', 'rays-lead-capture' ),
		'description'           => __( 'Make Christmas checkout feel exclusive with early-access messaging and a clear buying path.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'build-authority-trust',
				'increase-brand-awareness',
			),
			'use_cases'  => array(
				'buy-now-start-checkout',
				'claim-free-gift-sample',
			),
			'occasions'  => array( 'christmas' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CHRISTMAS VIP ACCESS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Christmas Picks Await', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get priority access and move straight to checkout.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Start Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability is not guaranteed.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-013' => array(
		'id'                    => 'rayslead-ecom-013',
		'name'                  => __( 'Christmas Brand Gift', 'rays-lead-capture' ),
		'description'           => __( 'Build Christmas visibility with a complimentary extra shoppers can understand at a glance.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'increase-brand-awareness',
				'reach-new-audiences',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'christmas' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CHRISTMAS SAMPLE', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Little Christmas Surprise', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a free sample with your next eligible order.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Free Sample', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Sample', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One sample per eligible order.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-014' => array(
		'id'                    => 'rayslead-ecom-014',
		'name'                  => __( 'Back-to-School Member Discount', 'rays-lead-capture' ),
		'description'           => __( 'Reward back-to-school shoppers with member-focused savings that encourage longer-term loyalty.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'grow-loyalty-membership',
				'increase-customer-retention',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'back-to-school' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BACK-TO-SCHOOL MEMBER DEAL', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Members Save 10%', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Save on back-to-school essentials with a member-only coupon.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '10% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'SCHOOL10',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Coupon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Member terms may apply.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-015' => array(
		'id'                    => 'rayslead-ecom-015',
		'name'                  => __( 'Back-to-School Stock Alert', 'rays-lead-capture' ),
		'description'           => __( 'Keep shoppers informed when essential back-to-school products return or availability changes.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'recruit-volunteers-supporters',
				'increase-engagement',
			),
			'use_cases'  => array(
				'product-availability-back-in-stock',
				'donation-fundraising',
			),
			'occasions'  => array( 'back-to-school' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BACK-TO-SCHOOL RESTOCK', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Be First to Know', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get notified when the school essentials you want return.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Back-in-Stock Alert', 'rays-lead-capture' ),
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
				'value'    => __( 'Notifications do not reserve stock.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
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
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-016' => array(
		'id'                    => 'rayslead-ecom-016',
		'name'                  => __( 'Back-to-School Easy Savings', 'rays-lead-capture' ),
		'description'           => __( 'Make back-to-school savings convenient for returning customers with a simple discount path.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'increase-customer-lifetime-value',
				'grow-loyalty-membership',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'back-to-school' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'countdown',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BACK-TO-SCHOOL SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Save 15% on Essentials', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Take 15% off selected back-to-school picks today.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '15% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'SCHOOL15',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Coupon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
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
			'countdown',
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
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-017' => array(
		'id'                    => 'rayslead-ecom-017',
		'name'                  => __( 'Back-to-School Quick Discount', 'rays-lead-capture' ),
		'description'           => __( 'Give repeat shoppers an easy back-to-school discount that keeps the buying experience simple.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'increase-customer-retention',
				'increase-customer-lifetime-value',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'back-to-school' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'QUICK SCHOOL SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take 20% Off Today', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Save quickly on eligible back-to-school items before checkout.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'SCHOOL20',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim 20% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Offer restrictions may apply.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-018' => array(
		'id'                    => 'rayslead-ecom-018',
		'name'                  => __( 'Black Friday Checkout Reward', 'rays-lead-capture' ),
		'description'           => __( 'Move Black Friday shoppers toward checkout with a timely reward for taking action.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'promote-products-services',
				'recover-abandoned-purchases-leads',
			),
			'use_cases'  => array(
				'buy-now-start-checkout',
				'claim-free-gift-sample',
			),
			'occasions'  => array( 'black-friday' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BLACK FRIDAY CHECKOUT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Deal Is Ready', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Complete your Black Friday order while the offer is active.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Available Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Limited-time availability.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-019' => array(
		'id'                    => 'rayslead-ecom-019',
		'name'                  => __( 'Black Friday VIP Savings', 'rays-lead-capture' ),
		'description'           => __( 'Create urgency with exclusive Black Friday savings designed for ready-to-buy shoppers.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'create-urgency',
				'increase-sales',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'black-friday' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BLACK FRIDAY VIP', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Unlock 10% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Claim exclusive Black Friday savings before the window closes.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '10% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'BF10',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Coupon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Offer expires as stated.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-020' => array(
		'id'                    => 'rayslead-ecom-020',
		'name'                  => __( 'Black Friday Discovery Deal', 'rays-lead-capture' ),
		'description'           => __( 'Help shoppers discover worthwhile Black Friday products before claiming a clear discount.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'increase-sales',
				'promote-an-offer',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'black-friday' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'offer',
				'coupon',
				'countdown',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'BLACK FRIDAY FIND', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Found Something You Like?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Take 10% off a Black Friday find worth grabbing.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '10% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'BF10',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim 10% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible items only.', 'rays-lead-capture' ),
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
			'countdown',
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
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
);
