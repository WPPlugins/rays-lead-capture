<?php
/**
 * Ecommerce & Retail template definitions, batch 06.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ecom-051' => array(
		'id'                    => 'rayslead-ecom-051',
		'name'                  => __( 'Thanksgiving VIP Newsletter', 'rays-lead-capture' ),
		'description'           => __( 'Offer exclusive Thanksgiving updates and seasonal ideas through a concise newsletter signup.', 'rays-lead-capture' ),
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
				'grow-sms-whatsapp-list',
				'grow-social-audience',
			),
			'use_cases'  => array(
				'newsletter-email-signup',
				'content-subscription-premium-access',
			),
			'occasions'  => array( 'thanksgiving' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'THANKSGIVING VIP UPDATES', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Thanksgiving Offers First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join for seasonal deals, ideas, and Thanksgiving updates.', 'rays-lead-capture' ),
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
				'value'    => __( 'Join the List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'form',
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
		'planned_layout_family' => __( 'Card / Panel', 'rays-lead-capture' ),
	),
	'rayslead-ecom-052' => array(
		'id'                    => 'rayslead-ecom-052',
		'name'                  => __( 'Thanksgiving Shopping Alerts', 'rays-lead-capture' ),
		'description'           => __( 'Send convenient Thanksgiving shopping updates through SMS, WhatsApp, or another preferred channel.', 'rays-lead-capture' ),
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
				'grow-social-audience',
				'grow-email-list',
			),
			'use_cases'  => array(
				'sms-whatsapp-alternative-channel-signup',
				'newsletter-email-signup',
			),
			'occasions'  => array( 'thanksgiving' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'THANKSGIVING SHOPPING ALERTS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Stay Ahead of the Rush', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get Thanksgiving shopping updates on your preferred messaging channel.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Message rates may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'form',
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
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ecom-053' => array(
		'id'                    => 'rayslead-ecom-053',
		'name'                  => __( 'Thanksgiving Easy Newsletter', 'rays-lead-capture' ),
		'description'           => __( 'Make Thanksgiving email signup effortless with useful seasonal offers and shopping ideas.', 'rays-lead-capture' ),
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
				'grow-email-list',
				'grow-sms-whatsapp-list',
			),
			'use_cases'  => array(
				'newsletter-email-signup',
				'content-subscription-premium-access',
			),
			'occasions'  => array( 'thanksgiving' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'THANKSGIVING EMAIL UPDATES', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Thanksgiving Shopping Easier', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join for useful offers, ideas, and seasonal shopping reminders.', 'rays-lead-capture' ),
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
				'value'    => __( 'Join the List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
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
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ecom-054' => array(
		'id'                    => 'rayslead-ecom-054',
		'name'                  => __( 'Graduation Store Visit', 'rays-lead-capture' ),
		'description'           => __( 'Help graduation shoppers find your location and act on a relevant in-store offer.', 'rays-lead-capture' ),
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
				'visit-location-get-directions',
				'product-availability-back-in-stock',
			),
			'occasions'  => array( 'graduation' ),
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
				'value'    => __( 'GRADUATION SHOPPING', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find Graduation Gifts Nearby', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Visit us for graduation gift ideas and available picks.', 'rays-lead-capture' ),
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
					'email',
				),
			),
		),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
	'rayslead-ecom-055' => array(
		'id'                    => 'rayslead-ecom-055',
		'name'                  => __( 'Wedding Season Shopping Alerts', 'rays-lead-capture' ),
		'description'           => __( 'Keep wedding-season shoppers connected with timely product updates on their preferred channel.', 'rays-lead-capture' ),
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
				'promote-products-services',
				'recover-abandoned-purchases-leads',
			),
			'use_cases'  => array(
				'sms-whatsapp-alternative-channel-signup',
				'newsletter-email-signup',
			),
			'occasions'  => array( 'wedding-season' ),
			'features'   => array(
				'eyebrow',
				'headline',
				'body',
				'primary-cta',
				'image',
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'WEDDING SEASON ALERTS', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Stay Ready for Every Gift', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get wedding-season product updates on your preferred messaging channel.', 'rays-lead-capture' ),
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
				'value'    => __( 'Get Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Message rates may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
		),
		'components'            => array(
			'eyebrow',
			'headline',
			'body',
			'primary-cta',
			'image',
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'rose-quartz-beauty-atelier',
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
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
);
