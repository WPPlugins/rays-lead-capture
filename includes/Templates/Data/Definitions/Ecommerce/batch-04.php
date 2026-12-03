<?php
/**
 * Ecommerce & Retail template definitions, batch 04.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-031' => array(
		'id'                    => 'rayslead-ecom-031',
		'name'                  => __( 'Cyber Monday Urgent Stock Alert', 'rays-lead-capture' ),
		'description'           => __( 'Use urgency to notify shoppers when Cyber Monday stock becomes available.', 'rays-lead-capture' ),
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
				'value'    => __( 'RESTOCK ALERT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Back in Stock Soon?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Be notified fast when this Cyber Monday item returns.', 'rays-lead-capture' ),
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
				'value'    => __( 'Send Me an Alert', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability can change quickly.', 'rays-lead-capture' ),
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
			'style' => 'royal-amethyst-black-friday-gala',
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
		'planned_layout_family' => __( 'Announcement / Alert', 'rays-lead-capture' ),
	),
	'rayslead-ecom-032' => array(
		'id'                    => 'rayslead-ecom-032',
		'name'                  => __( 'Cyber Monday Savings Preview', 'rays-lead-capture' ),
		'description'           => __( 'Show Cyber Monday pricing clearly so shoppers can evaluate the offer quickly.', 'rays-lead-capture' ),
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
				'get-pricing-view-plans',
				'seasonal-promotion',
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
				'value'    => __( 'CYBER MONDAY PRICING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See Today\'s Best Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Compare Cyber Monday pricing before choosing your next purchase.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Pricing & Plans', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Pricing may change.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-033' => array(
		'id'                    => 'rayslead-ecom-033',
		'name'                  => __( 'Cyber Monday Loyalty Pricing', 'rays-lead-capture' ),
		'description'           => __( 'Reward loyal shoppers with clear Cyber Monday pricing and a stronger reason to buy.', 'rays-lead-capture' ),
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
				'get-pricing-view-plans',
				'seasonal-promotion',
			),
			'occasions'  => array( 'cyber-monday' ),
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
				'value'    => __( 'LOYALTY PRICING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'See Your Cyber Monday Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review pricing created for returning and engaged shoppers.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Plan Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligibility may vary.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ecom-034' => array(
		'id'                    => 'rayslead-ecom-034',
		'name'                  => __( 'Cyber Monday VIP Pricing', 'rays-lead-capture' ),
		'description'           => __( 'Use exclusive Cyber Monday pricing to bring interested shoppers back into consideration.', 'rays-lead-capture' ),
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
				'recover-abandoned-purchases-leads',
				'promote-seasonal-campaigns',
			),
			'use_cases'  => array(
				'get-pricing-view-plans',
				'seasonal-promotion',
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
				'value'    => __( 'VIP CYBER MONDAY', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Unlock VIP Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'See exclusive Cyber Monday pricing before making your choice.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Plan Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See VIP Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'VIP terms may apply.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ecom-035' => array(
		'id'                    => 'rayslead-ecom-035',
		'name'                  => __( 'Cyber Monday Pricing Discovery', 'rays-lead-capture' ),
		'description'           => __( 'Make Cyber Monday pricing easy to explore before shoppers commit to a purchase.', 'rays-lead-capture' ),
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
				'promote-an-offer',
				'promote-products-services',
			),
			'use_cases'  => array(
				'get-pricing-view-plans',
				'seasonal-promotion',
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
				'value'    => __( 'CYBER MONDAY VALUE', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Compare Before You Buy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'See Cyber Monday pricing clearly before you commit.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'See Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Pricing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Prices subject to change.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-036' => array(
		'id'                    => 'rayslead-ecom-036',
		'name'                  => __( 'Cyber Monday Fast Stock Alert', 'rays-lead-capture' ),
		'description'           => __( 'Create urgency around Cyber Monday availability so shoppers can act before stock changes.', 'rays-lead-capture' ),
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
				'promote-products-services',
				'recover-abandoned-purchases-leads',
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
				'image',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'FAST RESTOCK ALERT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Know the Moment It\'s Back', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get a quick Cyber Monday alert when stock returns.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Restock Notice', 'rays-lead-capture' ),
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
				'value'    => __( 'Alerts do not guarantee availability.', 'rays-lead-capture' ),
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
			'style' => 'violet-flash-deal-festival',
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
	'rayslead-ecom-037' => array(
		'id'                    => 'rayslead-ecom-037',
		'name'                  => __( 'Cyber Monday Easy Stock Alert', 'rays-lead-capture' ),
		'description'           => __( 'Make product availability easy to check while guiding Cyber Monday shoppers toward purchase.', 'rays-lead-capture' ),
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
				'increase-sales',
				'promote-an-offer',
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
				'image',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'EASY STOCK ALERT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'We\'ll Let You Know', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get notified when your Cyber Monday item becomes available.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get Stock Alert', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Inventory may sell quickly.', 'rays-lead-capture' ),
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
			'style' => 'platinum-retail-grid',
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
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-038' => array(
		'id'                    => 'rayslead-ecom-038',
		'name'                  => __( 'Cyber Monday Seasonal Rush', 'rays-lead-capture' ),
		'description'           => __( 'Highlight a time-sensitive Cyber Monday promotion with one clear action before it ends.', 'rays-lead-capture' ),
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
				'create-urgency',
				'increase-sales',
			),
			'use_cases'  => array(
				'seasonal-promotion',
				'limited-time-offer',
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
				'value'    => __( 'CYBER MONDAY LIMITED TIME', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Catch the Seasonal Deal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Shop this Cyber Monday promotion before the offer closes.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Seasonal Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See the Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Limited-time offer.', 'rays-lead-capture' ),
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
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ecom-039' => array(
		'id'                    => 'rayslead-ecom-039',
		'name'                  => __( 'Father\'s Day Store Discovery', 'rays-lead-capture' ),
		'description'           => __( 'Guide Father\'s Day shoppers to your location while helping them discover suitable gifts.', 'rays-lead-capture' ),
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
				'increase-donations',
				'recruit-volunteers-supporters',
			),
			'use_cases'  => array(
				'visit-location-get-directions',
				'product-availability-back-in-stock',
			),
			'occasions'  => array( 'fathers-day' ),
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
				'value'    => __( 'FATHER\'S DAY SHOPPING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find the Right Gift Nearby', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Visit us for Father\'s Day gift ideas and available picks.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => '',
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get Directions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Store hours may vary.', 'rays-lead-capture' ),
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
			'style' => 'copper-merchant-house',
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
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-040' => array(
		'id'                    => 'rayslead-ecom-040',
		'name'                  => __( 'Father\'s Day Trusted Store Visit', 'rays-lead-capture' ),
		'description'           => __( 'Build confidence with clear location details that make Father\'s Day shopping easier.', 'rays-lead-capture' ),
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
				'increase-engagement',
				'collect-feedback',
			),
			'use_cases'  => array(
				'visit-location-get-directions',
				'product-availability-back-in-stock',
			),
			'occasions'  => array( 'fathers-day' ),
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
				'value'    => __( 'FATHER\'S DAY STORE VISIT', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Shop Father\'s Day in Person', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Find gifts locally and see what\'s available before you visit.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => '',
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Get Directions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability varies by location.', 'rays-lead-capture' ),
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
			'style' => 'platinum-insight-partners',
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
);
