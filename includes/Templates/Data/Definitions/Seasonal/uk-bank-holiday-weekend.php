<?php
/**
 * UK Bank Holiday Weekend template definitions.
 *
 * Generated from the approved template content catalogue.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ukbh-001' => array(
		'id'                    => 'rayslead-ukbh-001',
		'name'                  => __( 'Bank Holiday Weekend Main Sale', 'rays-lead-capture' ),
		'description'           => __( 'Save 20% on selected picks and give that extra day a little more potential.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'An Extra-Day Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make More of the Long Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Save 20% on selected picks and give that extra day a little more potential.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop the Long Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Limited-time offer.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Extra-Day Value', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Weekend Stretch', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Monday Bonus', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'More Time to Browse', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Lead with having more usable time rather than generic holiday-sale urgency.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-002' => array(
		'id'                    => 'rayslead-ukbh-002',
		'name'                  => __( 'Bank Holiday Premium Edit', 'rays-lead-capture' ),
		'description'           => __( 'Browse considered picks for customers with a little more time to choose something special.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Take Your Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'A Long Weekend Deserves Better Choices', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Browse considered picks for customers with a little more time to choose something special.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Edit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Browse at My Pace', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected items only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Considered Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Unhurried Browse', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Weekend Upgrade', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Time to Choose', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Premium psychology comes from unhurried consideration, not Winter indulgence.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-003' => array(
		'id'                    => 'rayslead-ukbh-003',
		'name'                  => __( 'Bank Holiday Picks Guide', 'rays-lead-capture' ),
		'description'           => __( 'Browse picks for making the bonus day useful, enjoyable, productive, or entirely your own.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Three Days. Plenty Possible.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What Will You Do With Monday?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Browse picks for making the bonus day useful, enjoyable, productive, or entirely your own.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Monday Pick', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Possibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Bonus-Day Ideas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Three-Day Thinking', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Time Put to Use', 'rays-lead-capture' ),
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
		'production_note'       => __( 'The third day itself becomes the merchandising device.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-004' => array(
		'id'                    => 'rayslead-ukbh-004',
		'name'                  => __( 'Bank Holiday Coupon', 'rays-lead-capture' ),
		'description'           => __( 'Use LONG20 on eligible purchases and add a saving to your Bank Holiday browsing.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Monday Has Perks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take 20% Off the Extra Day', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use LONG20 on eligible purchases and add a saving to your Bank Holiday browsing.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( '20% OFF', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'LONG20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Use LONG20', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligible purchases only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'LONG20 Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Weekend Price Drop', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Bonus-Day Benefit', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Editable code. Keep the promotion attached to the long-weekend occasion rather than generic value.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-005' => array(
		'id'                    => 'rayslead-ukbh-005',
		'name'                  => __( 'Bank Holiday Project Bundle', 'rays-lead-capture' ),
		'description'           => __( 'Bundle eligible essentials for the job you’ve been meaning to tackle when time finally allows.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Finally Got the Time?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give That Project Its Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Bundle eligible essentials for the job you’ve been meaning to tackle when time finally allows.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Bundle', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Start My Weekend Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected bundles only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Postponed Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Job Started', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Monday Momentum', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Time Finally Found', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Strong territory for home, garden, DIY, hobbies, beauty, creative and service merchants.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-006' => array(
		'id'                    => 'rayslead-ukbh-006',
		'name'                  => __( 'Bank Holiday Free Shipping', 'rays-lead-capture' ),
		'description'           => __( 'Get free shipping on qualifying purchases during the configured Bank Holiday promotion.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Weekend Delivery Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Browse Longer. Pay Less for Shipping.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get free shipping on qualifying purchases during the configured Bank Holiday promotion.', 'rays-lead-capture' ),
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
				'value'    => __( 'Shop With Free Shipping', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Shipping terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Shipping Saving', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Online Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Delivery Perk', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Basket Benefit', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Never imply Bank Holiday delivery or dispatch timing unless confirmed.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-007' => array(
		'id'                    => 'rayslead-ukbh-007',
		'name'                  => __( 'Bank Holiday Weekend Special', 'rays-lead-capture' ),
		'description'           => __( 'Enjoy the configured promotion across its genuine Bank Holiday Weekend campaign period.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Three-Day Special', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'The Weekend Got Longer. So Did Sale.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enjoy the configured promotion across its genuine Bank Holiday Weekend campaign period.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Special', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Shop the Extended Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Extended Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Third-Day Offer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Longer Promotion', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Monday Included', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Extension is the conceptual hook; only use if the offer genuinely spans the stated period.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-008' => array(
		'id'                    => 'rayslead-ukbh-008',
		'name'                  => __( 'Bank Holiday Final Day', 'rays-lead-capture' ),
		'description'           => __( 'Use the final Bank Holiday hours to enjoy the configured offer before normal week resumes.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Bonus Day, Final Call', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Monday Won’t Stay Monday Forever', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Use the final Bank Holiday hours to enjoy the configured offer before normal week resumes.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Final Day', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Use My Extra Day', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Ends at stated deadline.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Running Out', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Weekend Nearly Done', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Final Bonus Hours', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Tuesday Approaching', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Urgency comes from the temporary third day—not generic countdown language.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-009' => array(
		'id'                    => 'rayslead-ukbh-009',
		'name'                  => __( 'Bank Holiday Email Signup', 'rays-lead-capture' ),
		'description'           => __( 'Get future Bank Holiday offers, ideas, and useful reasons to do something with the bonus time.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'More for Long Weekends', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make the Next Extra Day Count', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get future Bank Holiday offers, ideas, and useful reasons to do something with the bonus time.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Updates', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Send Me Long-Weekend Ideas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Future Mondays', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Weekend Extras', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Bonus-Day Inspiration', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Next Break Ideas', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Subscriber hook is future long-weekend utility, not generic merchant news.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-010' => array(
		'id'                    => 'rayslead-ukbh-010',
		'name'                  => __( 'Bank Holiday Text Club', 'rays-lead-capture' ),
		'description'           => __( 'Get occasional offers and useful suggestions when another three-day weekend comes around.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Weekend Plans, Simplified', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Put Bank Holiday Ideas in Pocket', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Get occasional offers and useful suggestions when another three-day weekend comes around.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Texts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Text Me Weekend Extras', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Message and data rates may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Ideas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Pocket Offers', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Three-Day Extras', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Weekend Nudges', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Avoid Spring Break’s group-chat and spontaneous-plan territory.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-011' => array(
		'id'                    => 'rayslead-ukbh-011',
		'name'                  => __( 'Bank Holiday Project Finder', 'rays-lead-capture' ),
		'description'           => __( 'Answer a few questions and discover relevant options for something you’ve been putting off.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'One Extra Day', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What Could You Finally Get Done?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Answer a few questions and discover relevant options for something you’ve been putting off.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Finder', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Weekend Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Recommendations may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Deferred Task', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Project Identified', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Spare-Day Use', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Intention Activated', 'rays-lead-capture' ),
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
					'name',
					'email',
				),
			),
		),
		'production_note'       => __( 'This finder is based on deferred intention, unlike previous mood, fit, preparedness, or personality quizzes.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-012' => array(
		'id'                    => 'rayslead-ukbh-012',
		'name'                  => __( 'Bank Holiday Priority Poll', 'rays-lead-capture' ),
		'description'           => __( 'Vote for how you’d most like to use the Bank Holiday: doing, browsing, going out, or doing very little.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Your Monday, Your Rules', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'What Gets the Extra Day?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Vote for how you’d most like to use the Bank Holiday: doing, browsing, going out, or doing very little.', 'rays-lead-capture' ),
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
				'value'    => __( 'Choose My Monday', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'One response per visitor.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Get Things Done', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Browse Slowly', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Head Somewhere', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Do Very Little', 'rays-lead-capture' ),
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
		'production_note'       => __( 'The poll focuses on allocation of unexpected time.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-013' => array(
		'id'                    => 'rayslead-ukbh-013',
		'name'                  => __( 'Bank Holiday Appointment', 'rays-lead-capture' ),
		'description'           => __( 'Book an available appointment for something that’s harder to fit into an ordinary week.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Monday Is Available', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Use the Extra Day for Yourself', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Book an available appointment for something that’s harder to fit into an ordinary week.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bank Holiday Booking', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Book My Monday', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Weekday-Free Slot', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Personal Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Monday Opening', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Easier to Fit', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Particularly suitable for beauty, wellness, leisure and services genuinely operating on the Bank Holiday.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-014' => array(
		'id'                    => 'rayslead-ukbh-014',
		'name'                  => __( 'Bank Holiday Dining', 'rays-lead-capture' ),
		'description'           => __( 'Reserve an available table and enjoy a Bank Holiday meal without treating Monday like an ordinary Monday.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Monday Without the Rush', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take the Long Way Through Lunch', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Reserve an available table and enjoy a Bank Holiday meal without treating Monday like an ordinary Monday.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bank Holiday Dining', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Book a Longer Lunch', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Longer Lunch', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Slow Afternoon', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'No Monday Rush', 'rays-lead-capture' ),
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
			'style' => 'lavender-summer-daydream',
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
		'production_note'       => __( 'Leisurely pace distinguishes this from Winter’s warmth-focused dining.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-015' => array(
		'id'                    => 'rayslead-ukbh-015',
		'name'                  => __( 'Bank Holiday Home Project', 'rays-lead-capture' ),
		'description'           => __( 'Explore relevant products or services for finally moving that lingering home project forward.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'That Job You Mentioned', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Maybe This Is the Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore relevant products or services for finally moving that lingering home project forward.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Tackle That Job', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Lingering Job', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Home Improvement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Progress Made', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Project Weekend', 'rays-lead-capture' ),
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
			'style' => 'sunshine-lemonade-carnival',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promises that a project can actually be completed within one weekend.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-016' => array(
		'id'                    => 'rayslead-ukbh-016',
		'name'                  => __( 'Bank Holiday Garden Moment', 'rays-lead-capture' ),
		'description'           => __( 'Browse relevant garden picks for putting a little of the extra day into your outdoor space.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Give Outdoors an Hour', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'The Garden Has Monday Plans Too', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Browse relevant garden picks for putting a little of the extra day into your outdoor space.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Garden Picks', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Spend Time Outside', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Garden Hour', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Outdoor Tending', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Small Improvement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Extra-Day Gardening', 'rays-lead-capture' ),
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
			'style' => 'lavender-summer-daydream',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Weather-neutral wording keeps this usable across unpredictable UK Bank Holiday conditions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-017' => array(
		'id'                    => 'rayslead-ukbh-017',
		'name'                  => __( 'Bank Holiday Local Outing', 'rays-lead-capture' ),
		'description'           => __( 'Explore an available nearby experience for using the extra day without turning it into a full trip.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Go Somewhere Nearby', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Monday Doesn’t Need a Big Journey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore an available nearby experience for using the extra day without turning it into a full trip.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Day Out', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find a Nearby Outing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subject to availability.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Short Journey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Day Out', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Back by Evening', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Monday Change', 'rays-lead-capture' ),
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
			'style' => 'spring-meadow-bunny-festival',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid Summer escape and Spring Break adventure framing. “Nearby” should be used only when location relevance exists.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-018' => array(
		'id'                    => 'rayslead-ukbh-018',
		'name'                  => __( 'Bank Holiday Drop-In', 'rays-lead-capture' ),
		'description'           => __( 'Visit during available Bank Holiday hours for a more leisurely browse, service, or experience.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'No Weekday Rush', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Take Your Time and Drop By', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Visit during available Bank Holiday hours for a more leisurely browse, service, or experience.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bank Holiday Hours', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See Opening Times', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Check current opening hours.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Doors Open', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Leisurely Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Monday Browsing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Extra-Day Access', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Only use where genuine Bank Holiday opening hours are configured.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-019' => array(
		'id'                    => 'rayslead-ukbh-019',
		'name'                  => __( 'Bank Holiday Event', 'rays-lead-capture' ),
		'description'           => __( 'Join an available Bank Holiday event and put a focal point into the longer weekend.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Monday Has Something On', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give the Extra Day Somewhere to Go', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Join an available Bank Holiday event and put a focal point into the longer weekend.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bank Holiday Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'See What’s On', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Registration may be required.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Event', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Weekend Fixture', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Something On', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Calendar Filled', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Avoid Spring Break’s experience/adventure language; this is about filling the calendar’s bonus square.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-020' => array(
		'id'                    => 'rayslead-ukbh-020',
		'name'                  => __( 'Bank Holiday Treat', 'rays-lead-capture' ),
		'description'           => __( 'Choose something enjoyable simply because this Monday has a little more room than usual.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Because Monday’s Different', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give Yourself a Small Bank-Holiday Extra', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Choose something enjoyable simply because this Monday has a little more room than usual.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Treat', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Pick My Monday Treat', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Selected options only.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Monday Treat', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Small Indulgence', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Bonus-Day Pleasure', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Just-Because Pick', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Keep indulgence light; avoid Winter’s luxury/cozy territory.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-021' => array(
		'id'                    => 'rayslead-ukbh-021',
		'name'                  => __( 'Bank Holiday Return Visit', 'rays-lead-capture' ),
		'description'           => __( 'Eligible returning customers can use the configured Bank Holiday benefit for another visit or purchase.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Back for the Long Weekend?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Make Another Visit of It', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Eligible returning customers can use the configured Bank Holiday benefit for another visit or purchase.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Return Benefit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Come Back This Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Eligibility terms may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Weekend Return', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Another Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Familiar Stop', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Monday Revisit', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Repeat behavior is anchored specifically to the recurring long weekend.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-022' => array(
		'id'                    => 'rayslead-ukbh-022',
		'name'                  => __( 'Bank Holiday Cart Rescue', 'rays-lead-capture' ),
		'description'           => __( 'Revisit what caught your eye while there’s still a little more weekend to think it over.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Still Browsing?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Good Thing the Weekend Is Longer', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Revisit what caught your eye while there’s still a little more weekend to think it over.', 'rays-lead-capture' ),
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
				'value'    => __( 'Take Another Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Availability may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Thinking Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Longer Browse', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Decision Unhurried', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Another Look', 'rays-lead-capture' ),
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
			'style' => 'black-velvet-copper-prestige',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Recovery psychology is extra consideration time—not artificial urgency or added discount.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-023' => array(
		'id'                    => 'rayslead-ukbh-023',
		'name'                  => __( 'Bank Holiday Leisure Guide', 'rays-lead-capture' ),
		'description'           => __( 'Explore easy ways to enjoy the bonus day without turning it into another list of jobs.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Nothing Urgent', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Not Every Extra Hour Needs Productivity', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore easy ways to enjoy the bonus day without turning it into another list of jobs.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Take It Easy', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Enjoy the Extra Time', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Explore anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Unscheduled Hour', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Leisure Allowed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'No Agenda', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Time Left Open', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Counterbalances project/productivity templates and differentiates from Labor Day’s work-recovery framing.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-024' => array(
		'id'                    => 'rayslead-ukbh-024',
		'name'                  => __( 'Bank Holiday Weekend Survey', 'rays-lead-capture' ),
		'description'           => __( 'Tell us what you did with the Bank Holiday and which part you’d happily repeat.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'general' ),
			'goals'      => array( 'collect-feedback' ),
			'use_cases'  => array( 'submit-feedback' ),
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'How Did Monday Go?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Was the Extra Day Worth It?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us what you did with the Bank Holiday and which part you’d happily repeat.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weekend Survey', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Share My Monday', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Thanks for your feedback.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Time Used', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Monday Highlight', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Worth Repeating', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Weekend Verdict', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Feedback axis is use of bonus time, distinct from every prior Tier 3 survey.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ukbh-025' => array(
		'id'                    => 'rayslead-ukbh-025',
		'name'                  => __( 'Bank Holiday Future Reminder', 'rays-lead-capture' ),
		'description'           => __( 'Sign up for relevant offers and ideas ahead of future Bank Holiday weekends.', 'rays-lead-capture' ),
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
			'occasions'  => array( 'uk-bank-holiday-weekend' ),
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
				'value'    => __( 'Another One Will Come', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Don’t Waste the Next Extra Monday', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Sign up for relevant offers and ideas ahead of future Bank Holiday weekends.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Future Bank Holidays', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Remember the Next One', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Unsubscribe anytime.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Next Monday Off', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Future Weekend', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Advance Inspiration', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Extra Day Ahead', 'rays-lead-capture' ),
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
		'production_note'       => __( 'Useful evergreen acquisition mechanic; actual Bank Holiday dates should be dynamically configured by market.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
);
