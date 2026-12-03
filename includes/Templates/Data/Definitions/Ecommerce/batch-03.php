<?php
/**
 * Ecommerce & Retail template definitions, batch 03.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-021' => array(
		'id'                    => 'rayslead-ecom-021',
		'name'                  => __( 'Black Friday Loyalty Deal', 'rays-lead-capture' ),
		'description'           => __( 'Reward engaged shoppers with a Black Friday discount that feels earned and timely.', 'rays-lead-capture' ),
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
				'promote-an-offer',
				'promote-products-services',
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
				'value'    => __( 'LOYALTY DEAL', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your 15% Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a Black Friday discount reserved for engaged shoppers.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '15% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'BF15',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Claim My Reward', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligibility rules may apply.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-022' => array(
		'id'                    => 'rayslead-ecom-022',
		'name'                  => __( 'Black Friday Exclusive Savings', 'rays-lead-capture' ),
		'description'           => __( 'Reduce hesitation with an exclusive Black Friday offer and clearly stated savings.', 'rays-lead-capture' ),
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
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'EXCLUSIVE BLACK FRIDAY', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Save 15% Today', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Unlock a private Black Friday offer on eligible purchases.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '15% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => 'BF15',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Unlock My Deal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Offer exclusions may apply.', 'rays-lead-capture' ),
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
	'rayslead-ecom-023' => array(
		'id'                    => 'rayslead-ecom-023',
		'name'                  => __( 'Black Friday Savings Checkout', 'rays-lead-capture' ),
		'description'           => __( 'Turn Black Friday value into action with a direct route from offer to checkout.', 'rays-lead-capture' ),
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
				'promote-seasonal-campaigns',
				'create-urgency',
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
				'value'    => __( 'BLACK FRIDAY SAVINGS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Ready to Check Out?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Take your Black Friday picks straight to checkout.', 'rays-lead-capture' ),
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
				'value'    => __( 'Start Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Prices may change.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-024' => array(
		'id'                    => 'rayslead-ecom-024',
		'name'                  => __( 'Black Friday Urgent Checkout', 'rays-lead-capture' ),
		'description'           => __( 'Bring abandoned shoppers back with a deadline-led Black Friday path to checkout.', 'rays-lead-capture' ),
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
				'recover-abandoned-purchases-leads',
				'promote-seasonal-campaigns',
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
				'value'    => __( 'BLACK FRIDAY ENDS SOON', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Don\'t Leave It Behind', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Finish your order before this Black Friday offer ends.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Ready to Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Finish Checkout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Offer subject to expiration.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-025' => array(
		'id'                    => 'rayslead-ecom-025',
		'name'                  => __( 'Black Friday Easy Gift', 'rays-lead-capture' ),
		'description'           => __( 'Offer a free Black Friday extra that is simple to understand and claim.', 'rays-lead-capture' ),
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
				'promote-products-services',
				'recover-abandoned-purchases-leads',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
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
				'value'    => __( 'BLACK FRIDAY GIFT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Free Extra for You', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Claim a complimentary extra with an eligible Black Friday order.', 'rays-lead-capture' ),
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
				'value'    => __( 'While supplies last.', 'rays-lead-capture' ),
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
			'style' => 'platinum-frost-black-friday-elegance',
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
	'rayslead-ecom-026' => array(
		'id'                    => 'rayslead-ecom-026',
		'name'                  => __( 'Black Friday Discovery Gift', 'rays-lead-capture' ),
		'description'           => __( 'Use a complimentary Black Friday extra to encourage shoppers to explore more products.', 'rays-lead-capture' ),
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
				'promote-an-offer',
				'promote-products-services',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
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
				'value'    => __( 'DISCOVER MORE', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Explore More, Get More', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Try a complimentary extra while exploring Black Friday picks.', 'rays-lead-capture' ),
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
			'style' => 'electric-magenta-cyber-pulse',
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
	'rayslead-ecom-027' => array(
		'id'                    => 'rayslead-ecom-027',
		'name'                  => __( 'Black Friday Loyalty Gift', 'rays-lead-capture' ),
		'description'           => __( 'Reward purchase intent with a free Black Friday extra that reinforces customer loyalty.', 'rays-lead-capture' ),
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
				'increase-sales',
				'promote-an-offer',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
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
				'value'    => __( 'LOYALTY FREEBIE', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Thank-You Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy a free extra for shopping with us this Black Friday.', 'rays-lead-capture' ),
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
				'value'    => __( 'Claim My Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One gift per eligible order.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ecom-028' => array(
		'id'                    => 'rayslead-ecom-028',
		'name'                  => __( 'Black Friday VIP Gift', 'rays-lead-capture' ),
		'description'           => __( 'Create urgency with an exclusive Black Friday free gift available for a limited time.', 'rays-lead-capture' ),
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
				'create-urgency',
				'increase-sales',
			),
			'use_cases'  => array(
				'claim-free-gift-sample',
				'get-pricing-view-plans',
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
				'value'    => __( 'BLACK FRIDAY VIP GIFT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Your Free Gift Awaits', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Unlock an exclusive complimentary extra before the offer ends.', 'rays-lead-capture' ),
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
				'value'    => __( 'Unlock My Gift', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-029' => array(
		'id'                    => 'rayslead-ecom-029',
		'name'                  => __( 'Cyber Monday Bonus Gift', 'rays-lead-capture' ),
		'description'           => __( 'Pair Cyber Monday savings with a complimentary extra that increases perceived order value.', 'rays-lead-capture' ),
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
				'claim-free-gift-sample',
				'get-pricing-view-plans',
			),
			'occasions'  => array( 'cyber-monday' ),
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
				'value'    => __( 'CYBER MONDAY BONUS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Add a Free Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Boost your Cyber Monday order with a complimentary bonus.', 'rays-lead-capture' ),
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
				'value'    => __( 'Claim My Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible orders only.', 'rays-lead-capture' ),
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
			'style' => 'violet-flash-deal-festival',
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
	'rayslead-ecom-030' => array(
		'id'                    => 'rayslead-ecom-030',
		'name'                  => __( 'Cyber Monday Stock Discovery', 'rays-lead-capture' ),
		'description'           => __( 'Help Cyber Monday shoppers discover when wanted products are available again.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		/* Current renderer layout used for the catalogue integration test. */
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'ecommerce-retail' ),
			'goals'      => array(
				'promote-an-offer',
				'promote-products-services',
			),
			'use_cases'  => array(
				'product-availability-back-in-stock',
				'donation-fundraising',
			),
			'occasions'  => array( 'cyber-monday' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'CYBER MONDAY RESTOCK', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Waiting for This?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get an alert when your Cyber Monday pick is available.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Notify Me', 'rays-lead-capture' ),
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
				'value'    => __( 'Alerts do not reserve inventory.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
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
					'email',
				),
			),
		),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
);
