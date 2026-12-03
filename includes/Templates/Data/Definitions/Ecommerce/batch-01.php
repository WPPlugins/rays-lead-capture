<?php
/**
 * Ecommerce & Retail template definitions, batch 01.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-001' => array(
		'id'                    => 'rayslead-ecom-001',
		'name'                  => __( 'Holiday Free Gift', 'rays-lead-capture' ),
		'description'           => __( 'Offer shoppers a complimentary holiday extra that feels exclusive and easy to claim.', 'rays-lead-capture' ),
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
				'grow-social-audience',
				'grow-email-list',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'HOLIDAY FREE GIFT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Little Extra for You', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Claim a complimentary holiday gift with your next purchase.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Free Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'While supplies last. Terms may apply.', 'rays-lead-capture' ),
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
			'style' => 'sunrise-learning-studio',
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
	'rayslead-ecom-002' => array(
		'id'                    => 'rayslead-ecom-002',
		'name'                  => __( 'Holiday Savings Discovery', 'rays-lead-capture' ),
		'description'           => __( 'Turn seasonal browsing into signups with a clear discount and an easy next step.', 'rays-lead-capture' ),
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
				'grow-email-list',
				'grow-sms-whatsapp-list',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'HOLIDAY SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Save 15% This Holiday', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a simple seasonal discount on something you already want.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '15% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'HOLIDAY15',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Coupon', 'rays-lead-capture' ),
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
			'style' => 'aqua-crystal-christmas-snowglobe',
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
	'rayslead-ecom-003' => array(
		'id'                    => 'rayslead-ecom-003',
		'name'                  => __( 'Holiday Loyalty Gift', 'rays-lead-capture' ),
		'description'           => __( 'Reward returning shoppers with a free holiday extra and convenient message updates.', 'rays-lead-capture' ),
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
				'grow-sms-whatsapp-list',
				'grow-social-audience',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'FOR RETURNING SHOPPERS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Gift for Coming Back', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a complimentary holiday extra as a thank-you for returning.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Free Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Available while supplies last.', 'rays-lead-capture' ),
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
			'style' => 'tangerine-sunrise-new-year',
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
	'rayslead-ecom-004' => array(
		'id'                    => 'rayslead-ecom-004',
		'name'                  => __( 'Holiday VIP Savings', 'rays-lead-capture' ),
		'description'           => __( 'Make holiday savings feel exclusive while encouraging shoppers to join your email list.', 'rays-lead-capture' ),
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
				'grow-email-list',
				'grow-sms-whatsapp-list',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'VIP HOLIDAY SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Unlock 20% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join the list and enjoy an exclusive holiday discount.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'HOLIDAY20',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Unlock My Coupon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Offer terms and exclusions may apply.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-005' => array(
		'id'                    => 'rayslead-ecom-005',
		'name'                  => __( 'Holiday Bonus Gift', 'rays-lead-capture' ),
		'description'           => __( 'Celebrate the season with a free extra that gives shoppers another reason to engage.', 'rays-lead-capture' ),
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
				'grow-social-audience',
				'grow-email-list',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'HOLIDAY BONUS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Holiday Extra Is Here', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Add a complimentary seasonal bonus to your next order.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Complimentary Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Available for eligible orders only.', 'rays-lead-capture' ),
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
			'style' => 'champagne-holiday-celebration',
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
	'rayslead-ecom-006' => array(
		'id'                    => 'rayslead-ecom-006',
		'name'                  => __( 'Holiday Checkout Reward', 'rays-lead-capture' ),
		'description'           => __( 'Reward ready-to-buy shoppers with a simple holiday path from choice to checkout.', 'rays-lead-capture' ),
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
				'grow-sms-whatsapp-list',
				'grow-social-audience',
			),
			'use_cases'  => array(
				'buy-now-start-checkout',
				'claim-free-gift-sample',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'HOLIDAY CHECKOUT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Ready When You Are', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Complete your holiday order while your picks are still available.', 'rays-lead-capture' ),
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
				'value'    => __( 'Availability may change.', 'rays-lead-capture' ),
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
			'style' => 'platinum-insight-partners',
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
	'rayslead-ecom-007' => array(
		'id'                    => 'rayslead-ecom-007',
		'name'                  => __( 'Holiday Email Gift', 'rays-lead-capture' ),
		'description'           => __( 'Offer a convenient free extra in exchange for staying connected by email.', 'rays-lead-capture' ),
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
				'grow-email-list',
				'grow-sms-whatsapp-list',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'holiday' ),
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
				'value'    => __( 'EMAIL EXCLUSIVE', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Join and Get a Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Sign up by email and claim a complimentary holiday extra.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Free Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Join & Claim', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One offer per eligible subscriber.', 'rays-lead-capture' ),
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
			'style' => 'aqua-crystal-new-year-splash',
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
	'rayslead-ecom-008' => array(
		'id'                    => 'rayslead-ecom-008',
		'name'                  => __( 'Christmas Checkout Rush', 'rays-lead-capture' ),
		'description'           => __( 'Help Christmas shoppers move from consideration to checkout while seasonal urgency is high.', 'rays-lead-capture' ),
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
				'generate-leads',
				'generate-inquiries',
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
				'countdown',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CHRISTMAS SHOPPING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Finish Your Christmas List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Shop your Christmas picks before popular items disappear.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Shop Now', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop Christmas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Stock may be limited.', 'rays-lead-capture' ),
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
			'countdown',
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
					'name',
					'email',
				),
			),
		),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-009' => array(
		'id'                    => 'rayslead-ecom-009',
		'name'                  => __( 'Christmas Loyalty Gift', 'rays-lead-capture' ),
		'description'           => __( 'Give Christmas shoppers a useful free extra that strengthens familiarity with your brand.', 'rays-lead-capture' ),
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
				'countdown',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CHRISTMAS THANK-YOU', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Gift for Loyal Shoppers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Celebrate Christmas with a complimentary extra for returning customers.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Complimentary Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Available while supplies last.', 'rays-lead-capture' ),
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
			'countdown',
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
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-010' => array(
		'id'                    => 'rayslead-ecom-010',
		'name'                  => __( 'Christmas Easy Savings', 'rays-lead-capture' ),
		'description'           => __( 'Introduce new Christmas shoppers to a straightforward discount with minimal purchase friction.', 'rays-lead-capture' ),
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
				'reach-new-audiences',
				'drive-website-traffic',
			),
			'use_cases'  => array(
				'discount-coupon',
				'buy-now-start-checkout',
			),
			'occasions'  => array( 'christmas' ),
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
				'value'    => __( 'CHRISTMAS SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take 25% Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Save on your Christmas order with one easy coupon.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '25% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'XMAS25',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get My Coupon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Terms and exclusions may apply.', 'rays-lead-capture' ),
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
			'style' => 'midnight-crimson-doorbuster',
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
