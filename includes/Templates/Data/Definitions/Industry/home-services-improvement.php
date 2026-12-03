<?php
/**
 * Home Services & Improvement template definitions.
 *
 * Generated from the approved template content catalogue.
 *
 * @package RaysLead
 */

defined( 'ABSPATH' ) || exit;

return array(
	'rayslead-ind-home-001' => array(
		'id'                    => 'rayslead-ind-home-001',
		'name'                  => __( 'Service Need Selector', 'rays-lead-capture' ),
		'description'           => __( 'Choose the area, issue, or improvement you need help with to find the relevant service.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'What Needs Attention?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Start With the Job at Home', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Choose the area, issue, or improvement you need help with to find the relevant service.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Service Selector', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Find My Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Available services vary by provider.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Job Type', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Home Area', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Service Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Clear Starting Point', 'rays-lead-capture' ),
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
			'style' => 'cobalt-contractor-command',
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
		'production_note'       => __( 'Keep categories task-based rather than implying a diagnosis before inspection.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-002' => array(
		'id'                    => 'rayslead-ind-home-002',
		'name'                  => __( 'Repair Request', 'rays-lead-capture' ),
		'description'           => __( 'Tell us what is happening, where it is located, and when you first noticed it.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Something Not Working?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Repair Process Started', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Tell us what is happening, where it is located, and when you first noticed it.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Repair Request', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request a Repair', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Final scope requires assessment.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Issue Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Location Context', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Problem History', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Repair Routing', 'rays-lead-capture' ),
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
			'style' => 'marigold-handyman-workshop',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising a fix before the issue has been properly evaluated.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-003' => array(
		'id'                    => 'rayslead-ind-home-003',
		'name'                  => __( 'Emergency Service', 'rays-lead-capture' ),
		'description'           => __( 'Contact the provider for urgent household issues that fall within its actual emergency-service scope.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Needs Attention Now?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Check Available Emergency Home Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Contact the provider for urgent household issues that fall within its actual emergency-service scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Emergency Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Check Emergency Availability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Response times are not guaranteed.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Urgent Routing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Service Coverage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Current Availability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Priority Contact', 'rays-lead-capture' ),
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
			'style' => 'azure-plumbing-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Clearly separate true emergencies from routine service and advise appropriate emergency authorities when relevant.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-004' => array(
		'id'                    => 'rayslead-ind-home-004',
		'name'                  => __( 'Service Area Check', 'rays-lead-capture' ),
		'description'           => __( 'Enter the service location to see whether the provider currently works in your area.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Are We Nearby?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Check Whether Your Address Is Covered', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Enter the service location to see whether the provider currently works in your area.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Coverage Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Check My Area', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Boundaries may change.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Address Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Coverage Zone', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Travel Range', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Area Eligibility', 'rays-lead-capture' ),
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
			'style' => 'cobalt-contractor-command',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not imply service availability until the address is confirmed.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-005' => array(
		'id'                    => 'rayslead-ind-home-005',
		'name'                  => __( 'Home Project Inquiry', 'rays-lead-capture' ),
		'description'           => __( 'Share the room, goal, approximate scope, and preferred timing for your home improvement project.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Planning an Improvement?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Tell Us What You Want Changed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share the room, goal, approximate scope, and preferred timing for your home improvement project.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Inquiry', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Start My Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Scope and timing require confirmation.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Project Area', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Desired Change', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Approximate Scope', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Timing Preference', 'rays-lead-capture' ),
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
			'style' => 'copper-hearth-renovation',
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
		'production_note'       => __( 'Keep this about the physical home project, not generic consultancy discovery.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-006' => array(
		'id'                    => 'rayslead-ind-home-006',
		'name'                  => __( 'Site Visit', 'rays-lead-capture' ),
		'description'           => __( 'Schedule an eligible visit so the provider can inspect the relevant area and site conditions.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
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
				'value'    => __( 'See the Space First', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Arrange an On-Site Service Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Schedule an eligible visit so the provider can inspect the relevant area and site conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'On-Site Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Arrange a Site Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Visit fees may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Physical Inspection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Site Conditions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Access Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Job Context', 'rays-lead-capture' ),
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
			'style' => 'cobalt-contractor-command',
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
		'production_note'       => __( 'State any call-out or inspection charge before booking.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-007' => array(
		'id'                    => 'rayslead-ind-home-007',
		'name'                  => __( 'Photo-Based Precheck', 'rays-lead-capture' ),
		'description'           => __( 'Upload useful images of the area so the provider can understand the job before attending.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Show Us the Problem', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Send Photos Before the Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Upload useful images of the area so the provider can understand the job before attending.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Photo Precheck', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Send Job Photos', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Photos may not confirm full scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Visual Context', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Area Detail', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Visit Preparation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Better Job Brief', 'rays-lead-capture' ),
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
			'style' => 'copper-hearth-renovation',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Never replace required physical inspection with imagery alone where safety or hidden conditions matter.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-008' => array(
		'id'                    => 'rayslead-ind-home-008',
		'name'                  => __( 'Measurement Visit', 'rays-lead-capture' ),
		'description'           => __( 'Arrange accurate site measurements before ordering, cutting, fitting, or installing eligible home improvements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Measurements Matter', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Space Measured Properly', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange accurate site measurements before ordering, cutting, fitting, or installing eligible home improvements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Measurement Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Book Measurements', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Measurement services may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Site Dimensions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Fit Requirements', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Installation Planning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Order Accuracy', 'rays-lead-capture' ),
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
			'style' => 'saffron-craftsman-house',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Distinguish professional site measurements from customer estimates.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-009' => array(
		'id'                    => 'rayslead-ind-home-009',
		'name'                  => __( 'Project Estimate', 'rays-lead-capture' ),
		'description'           => __( 'Share enough project detail for the provider to prepare an appropriate preliminary cost estimate.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Want a Cost Range?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Request an Estimate for the Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Share enough project detail for the provider to prepare an appropriate preliminary cost estimate.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Estimate', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request an Estimate', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Final pricing may change after inspection.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Scope Inputs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Cost Range', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Work Assumptions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Estimate Basis', 'rays-lead-capture' ),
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
			'style' => 'copper-hearth-renovation',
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
		'production_note'       => __( 'Label estimates clearly and distinguish them from fixed quotations or contracts.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-010' => array(
		'id'                    => 'rayslead-ind-home-010',
		'name'                  => __( 'Fixed Quote', 'rays-lead-capture' ),
		'description'           => __( 'See the confirmed work description, inclusions, exclusions, materials, and quoted price before approval.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Ready for Defined Pricing?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Review the Quoted Scope and Price', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'See the confirmed work description, inclusions, exclusions, materials, and quoted price before approval.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Formal Quote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review My Quote', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Quote terms and validity apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Defined Scope', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Included Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Excluded Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Quote Validity', 'rays-lead-capture' ),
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
			'style' => 'saffron-craftsman-house',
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
		'production_note'       => __( 'Clearly show what may trigger variation charges.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-011' => array(
		'id'                    => 'rayslead-ind-home-011',
		'name'                  => __( 'Repair or Replace', 'rays-lead-capture' ),
		'description'           => __( 'Review the provider’s available repair and replacement options after the relevant issue has been assessed.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Repair or Replace?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Compare the Two Practical Paths', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review the provider’s available repair and replacement options after the relevant issue has been assessed.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Repair vs Replace', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Compare My Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Suitability depends on condition.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Existing Condition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Repair Scope', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Replacement Scope', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Practical Tradeoffs', 'rays-lead-capture' ),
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
			'style' => 'marigold-handyman-workshop',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid steering customers toward replacement solely to increase transaction value.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-012' => array(
		'id'                    => 'rayslead-ind-home-012',
		'name'                  => __( 'Plumbing Service', 'rays-lead-capture' ),
		'description'           => __( 'Request help with eligible leaks, fixtures, drains, water lines, or other plumbing work.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Water Where It Shouldn’t Be?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get Plumbing Issues Properly Assessed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request help with eligible leaks, fixtures, drains, water lines, or other plumbing work.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Plumbing Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request a Plumber', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Service scope varies by provider.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Leak Issues', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Fixture Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Drain Problems', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Water Lines', 'rays-lead-capture' ),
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
			'style' => 'azure-plumbing-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid guarantees about hidden leaks or repair duration before inspection.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-013' => array(
		'id'                    => 'rayslead-ind-home-013',
		'name'                  => __( 'Drain Service', 'rays-lead-capture' ),
		'description'           => __( 'Request appropriate help for eligible slow, blocked, or recurring drainage issues.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Drain Running Slowly?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Drain Problem Investigated', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request appropriate help for eligible slow, blocked, or recurring drainage issues.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Drain Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Drain Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Cause may require inspection.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Slow Drain', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Blockage Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Flow Problem', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Drain Access', 'rays-lead-capture' ),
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
			'style' => 'azure-plumbing-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid claiming every blockage can be cleared without further work.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-014' => array(
		'id'                    => 'rayslead-ind-home-014',
		'name'                  => __( 'Electrical Service', 'rays-lead-capture' ),
		'description'           => __( 'Request eligible electrical repairs, installations, upgrades, or fault investigation from qualified personnel.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Electrical Work Needed?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Bring in the Right Electrical Help', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request eligible electrical repairs, installations, upgrades, or fault investigation from qualified personnel.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Electrical Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request an Electrician', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Licensing requirements vary by jurisdiction.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Fault Investigation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Fixture Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Circuit Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Qualified Service', 'rays-lead-capture' ),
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
			'style' => 'electric-home-systems',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Never encourage unqualified DIY work on hazardous electrical systems.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-015' => array(
		'id'                    => 'rayslead-ind-home-015',
		'name'                  => __( 'Lighting Installation', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible installation or replacement of indoor or outdoor lighting fixtures.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Change the Light', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Install Lighting Where It Works Better', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible installation or replacement of indoor or outdoor lighting fixtures.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Lighting Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Lighting', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Electrical conditions may affect scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Fixture Placement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Light Coverage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Wiring Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Installation Fit', 'rays-lead-capture' ),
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
			'style' => 'electric-home-systems',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Confirm wiring, fixture compatibility, and licensing requirements where applicable.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-016' => array(
		'id'                    => 'rayslead-ind-home-016',
		'name'                  => __( 'Heating Service', 'rays-lead-capture' ),
		'description'           => __( 'Request service for eligible heating faults, maintenance, or system-performance concerns.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Not Warming Properly?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Heating System Checked', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request service for eligible heating faults, maintenance, or system-performance concerns.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Heating Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Heating Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Diagnosis requires proper assessment.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Heat Output', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'System Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Operating Issues', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Seasonal Readiness', 'rays-lead-capture' ),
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
			'style' => 'arctic-hvac-engineering',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid efficiency or energy-savings guarantees.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-017' => array(
		'id'                    => 'rayslead-ind-home-017',
		'name'                  => __( 'Cooling Service', 'rays-lead-capture' ),
		'description'           => __( 'Request eligible service for cooling problems, maintenance needs, or equipment concerns.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Not Cooling Properly?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Cooling System Assessed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request eligible service for cooling problems, maintenance needs, or equipment concerns.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Cooling Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Cooling Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'System condition affects service needs.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Cooling Output', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Airflow Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'System Condition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Comfort Support', 'rays-lead-capture' ),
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
			'style' => 'arctic-hvac-engineering',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising specific indoor temperatures or energy reductions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-018' => array(
		'id'                    => 'rayslead-ind-home-018',
		'name'                  => __( 'HVAC Maintenance', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible maintenance based on the provider’s recommended service scope and equipment requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
			'goals'      => array( 'increase-bookings-sign-ups' ),
			'use_cases'  => array( 'book-register' ),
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
				'form',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Keep the System Maintained', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Schedule Routine HVAC Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible maintenance based on the provider’s recommended service scope and equipment requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'HVAC Maintenance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Schedule HVAC Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Maintenance cannot prevent every failure.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'System Cleaning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Component Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Filter Review', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Operating Condition', 'rays-lead-capture' ),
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
			'form',
			'close-button',
		),
		'defaults'              => array(
			'style' => 'arctic-hvac-engineering',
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
		'production_note'       => __( 'Do not claim routine servicing guarantees breakdown prevention.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-019' => array(
		'id'                    => 'rayslead-ind-home-019',
		'name'                  => __( 'Roofing Inspection', 'rays-lead-capture' ),
		'description'           => __( 'Arrange an eligible roof inspection for visible damage, age-related concerns, or maintenance planning.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Concerned About the Roof?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Roof Condition Checked', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange an eligible roof inspection for visible damage, age-related concerns, or maintenance planning.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Roof Inspection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Roof Inspection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Hidden conditions may require further investigation.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Surface Condition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Flashing Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Visible Damage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Roof Access', 'rays-lead-capture' ),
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
			'style' => 'ember-roofing-reserve',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid declaring a roof safe or sound before proper inspection.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-020' => array(
		'id'                    => 'rayslead-ind-home-020',
		'name'                  => __( 'Roof Repair', 'rays-lead-capture' ),
		'description'           => __( 'Review the approved repair scope for eligible roofing defects identified during inspection.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'coupon',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Roof Problem Confirmed?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Move From Damage to Repair', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review the approved repair scope for eligible roofing defects identified during inspection.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Roof Repair', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review Repair Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Weather may affect scheduling.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Repair Area', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Material Match', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Weather Planning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Work Scope', 'rays-lead-capture' ),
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
			'style' => 'ember-roofing-reserve',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising permanent leak elimination without understanding underlying conditions.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-021' => array(
		'id'                    => 'rayslead-ind-home-021',
		'name'                  => __( 'Gutter Service', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible gutter cleaning, clearing, repair, or replacement based on the property’s needs.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Keep Water Moving Away', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give Gutters the Attention They Need', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible gutter cleaning, clearing, repair, or replacement based on the property’s needs.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Gutter Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Gutter Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Access and roof height may affect pricing.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Debris Removal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Flow Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Joint Repair', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Downpipe Condition', 'rays-lead-capture' ),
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
			'style' => 'ember-roofing-reserve',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not imply gutter service eliminates all moisture problems.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-022' => array(
		'id'                    => 'rayslead-ind-home-022',
		'name'                  => __( 'Window Installation', 'rays-lead-capture' ),
		'description'           => __( 'Review measurements, frame options, opening style, glazing, and installation requirements for eligible windows.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'coupon',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Time for New Windows?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Plan the Fit Before Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review measurements, frame options, opening style, glazing, and installation requirements for eligible windows.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Window Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Window Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Specifications and pricing vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Frame Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Opening Style', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Glazing Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Accurate Fit', 'rays-lead-capture' ),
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
			'style' => 'sapphire-window-glass',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid guaranteed energy savings or soundproofing claims unless substantiated.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-023' => array(
		'id'                    => 'rayslead-ind-home-023',
		'name'                  => __( 'Door Installation', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible door styles, dimensions, hardware, security features, and installation requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Change the Entry', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Choose a Door That Fits', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible door styles, dimensions, hardware, security features, and installation requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Door Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Door Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Final fit requires measurement.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Door Size', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Hardware Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Opening Direction', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Installation Fit', 'rays-lead-capture' ),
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
			'style' => 'bronze-garage-gate-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not claim enhanced security without evidence for the actual door and hardware.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-024' => array(
		'id'                    => 'rayslead-ind-home-024',
		'name'                  => __( 'Flooring Project', 'rays-lead-capture' ),
		'description'           => __( 'Compare eligible materials by room use, finish, maintenance needs, installation method, and budget range.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Change What’s Underfoot', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Find Flooring for the Space', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Compare eligible materials by room use, finish, maintenance needs, installation method, and budget range.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Flooring Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Flooring', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Subfloor conditions may affect scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Material Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Room Suitability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Finish Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Subfloor Needs', 'rays-lead-capture' ),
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
			'style' => 'garnet-flooring-atelier',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid durability guarantees beyond manufacturer specifications.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-025' => array(
		'id'                    => 'rayslead-ind-home-025',
		'name'                  => __( 'Painting Service', 'rays-lead-capture' ),
		'description'           => __( 'Plan eligible interior or exterior painting around surfaces, colors, preparation, and project size.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Ready for a New Finish?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Refresh the Space With Paint', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Plan eligible interior or exterior painting around surfaces, colors, preparation, and project size.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Painting Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Paint Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Surface condition may affect preparation.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Surface Prep', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Color Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Finish Type', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Coverage Area', 'rays-lead-capture' ),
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
			'style' => 'persimmon-painting-company',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Clearly distinguish paint labor, materials, repairs, and surface preparation.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-026' => array(
		'id'                    => 'rayslead-ind-home-026',
		'name'                  => __( 'Kitchen Improvement', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible changes to cabinetry, surfaces, fixtures, storage, layout, or finishes.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Rethink the Kitchen', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Improve How the Kitchen Works', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible changes to cabinetry, surfaces, fixtures, storage, layout, or finishes.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Kitchen Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Kitchen', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Structural changes may require additional approvals.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Cabinet Changes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Surface Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Storage Needs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Fixture Updates', 'rays-lead-capture' ),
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
			'style' => 'paprika-kitchen-remodel',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising a complete remodel within an unverified timeframe or budget.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-027' => array(
		'id'                    => 'rayslead-ind-home-027',
		'name'                  => __( 'Bathroom Improvement', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible changes to fixtures, surfaces, storage, ventilation, and bathroom layout.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Update the Bathroom', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Plan the Space Around Daily Use', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible changes to fixtures, surfaces, storage, ventilation, and bathroom layout.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Bathroom Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Bathroom', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Hidden water damage may affect scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Fixture Layout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Wet Areas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Storage Space', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Ventilation Needs', 'rays-lead-capture' ),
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
			'style' => 'aqua-pool-spa-engineering',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Flag plumbing, waterproofing, ventilation, and electrical requirements where relevant.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Badge / Seal / Tag', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-028' => array(
		'id'                    => 'rayslead-ind-home-028',
		'name'                  => __( 'Cabinet Refacing', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible refacing options when existing cabinet boxes are suitable for reuse.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Keep More, Change the Look', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Refresh Cabinets Without Full Replacement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible refacing options when existing cabinet boxes are suitable for reuse.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Cabinet Refacing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Refacing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Existing cabinet condition matters.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Existing Boxes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'New Fronts', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Hardware Update', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Finish Change', 'rays-lead-capture' ),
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
			'style' => 'mahogany-interior-guild',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not present refacing as suitable until cabinet structure is assessed.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-029' => array(
		'id'                    => 'rayslead-ind-home-029',
		'name'                  => __( 'Countertop Replacement', 'rays-lead-capture' ),
		'description'           => __( 'Compare eligible materials, edge profiles, measurements, cutouts, and installation requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Change the Work Surface', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Choose the Countertop Before the Cut', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Compare eligible materials, edge profiles, measurements, cutouts, and installation requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Countertop Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Countertops', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Final fabrication requires confirmed measurements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Surface Material', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Edge Profile', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Cutout Needs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Fabrication Fit', 'rays-lead-capture' ),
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
			'style' => 'paprika-kitchen-remodel',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid unsupported claims around stain, scratch, heat, or damage resistance.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-030' => array(
		'id'                    => 'rayslead-ind-home-030',
		'name'                  => __( 'Tile Installation', 'rays-lead-capture' ),
		'description'           => __( 'Explore tile size, pattern, surface suitability, grout, preparation, and installation requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Build the Surface Piece by Piece', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Plan Tile Around the Space', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore tile size, pattern, surface suitability, grout, preparation, and installation requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Tile Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Tile Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Substrate preparation may be required.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Tile Format', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Pattern Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Grout Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Surface Prep', 'rays-lead-capture' ),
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
			'style' => 'garnet-flooring-atelier',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not skip waterproofing or substrate requirements in wet areas.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Timeline / Journey', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-031' => array(
		'id'                    => 'rayslead-ind-home-031',
		'name'                  => __( 'Carpentry Service', 'rays-lead-capture' ),
		'description'           => __( 'Request eligible carpentry for built-ins, trim, repairs, framing, doors, or custom household features.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Need Something Built or Adjusted?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Bring the Woodwork Into Shape', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request eligible carpentry for built-ins, trim, repairs, framing, doors, or custom household features.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Carpentry Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Carpentry', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Scope depends on site conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Built-In Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Trim Details', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Wood Repairs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Custom Fit', 'rays-lead-capture' ),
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
			'style' => 'saffron-craftsman-house',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Clarify whether work is structural, decorative, or finish carpentry.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Announcement / Alert', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-032' => array(
		'id'                    => 'rayslead-ind-home-032',
		'name'                  => __( 'Handyman Visit', 'rays-lead-capture' ),
		'description'           => __( 'Combine eligible minor household repairs and installations into one practical service visit.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Several Small Jobs?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Group the Smaller Fixes Together', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Combine eligible minor household repairs and installations into one practical service visit.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Handyman Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Build My Job List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Trade-restricted work may be excluded.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Small Repairs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Minor Installs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Job List', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Single Visit', 'rays-lead-capture' ),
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
			'style' => 'marigold-handyman-workshop',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Clearly identify tasks requiring licensed specialists rather than handyman service.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-033' => array(
		'id'                    => 'rayslead-ind-home-033',
		'name'                  => __( 'Appliance Installation', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible appliance installation based on connections, dimensions, access, and manufacturer requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'New Appliance Arriving?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Installation Requirements Right', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible appliance installation based on connections, dimensions, access, and manufacturer requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Appliance Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Arrange Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Connection requirements may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Connection Type', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Space Dimensions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Access Route', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Manufacturer Guidance', 'rays-lead-capture' ),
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
			'style' => 'electric-home-systems',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Never imply gas, electrical, or plumbing connections can be handled without appropriate qualifications.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Countdown / Urgency', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-034' => array(
		'id'                    => 'rayslead-ind-home-034',
		'name'                  => __( 'Smart Home Installation', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible installation and configuration for compatible household smart devices and connected controls.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'product-listing',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Connect More Around Home', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Set Up Smart Home Devices Properly', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible installation and configuration for compatible household smart devices and connected controls.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Smart Home Setup', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Smart Home Setup', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Device compatibility varies.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Device Compatibility', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Physical Placement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Network Requirements', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Control Setup', 'rays-lead-capture' ),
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
			'style' => 'turquoise-smart-home-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike SaaS integrations, focus on physical device installation, wiring, placement, and household compatibility.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Product / Listing', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-035' => array(
		'id'                    => 'rayslead-ind-home-035',
		'name'                  => __( 'Home Security Installation', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible cameras, sensors, alarms, entry devices, and installation options for the property.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Add More Visibility at Home', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Plan the Security Setup by Property', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible cameras, sensors, alarms, entry devices, and installation options for the property.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Security Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Security Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'No system can prevent every incident.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Entry Coverage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Sensor Placement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Camera Locations', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Alarm Options', 'rays-lead-capture' ),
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
			'style' => 'ultraviolet-security-automation',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid guarantees of safety, crime prevention, or zero unauthorized access.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-036' => array(
		'id'                    => 'rayslead-ind-home-036',
		'name'                  => __( 'Insulation Project', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible insulation work based on accessible areas, existing materials, and building conditions.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Look Behind the Surfaces', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Review the Home’s Insulation Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible insulation work based on accessible areas, existing materials, and building conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Insulation Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Insulation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Performance depends on property conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Accessible Areas', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Material Options', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Existing Condition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Installation Method', 'rays-lead-capture' ),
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
			'style' => 'jade-solar-home-systems',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid guaranteed bill reductions or temperature outcomes.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-037' => array(
		'id'                    => 'rayslead-ind-home-037',
		'name'                  => __( 'Weatherproofing Service', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible sealing and weatherproofing work around doors, windows, joints, and exposed areas.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Keep the Outside Out', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Address Gaps Around the Home', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible sealing and weatherproofing work around doors, windows, joints, and exposed areas.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Weatherproofing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Explore Weatherproofing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Results depend on building condition.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Gap Sealing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Joint Protection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Opening Edges', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Exterior Exposure', 'rays-lead-capture' ),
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
			'style' => 'brick-brass-restoration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising elimination of all drafts, leaks, or energy loss.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-038' => array(
		'id'                    => 'rayslead-ind-home-038',
		'name'                  => __( 'Exterior Cleaning', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible exterior cleaning for suitable surfaces, paths, walls, roofs, or hardscape areas.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'coupon-offer',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Give the Exterior a Reset', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Clear Away Outdoor Build-Up', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible exterior cleaning for suitable surfaces, paths, walls, roofs, or hardscape areas.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Exterior Cleaning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Exterior Cleaning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Surface suitability must be checked.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Surface Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Build-Up Removal', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Cleaning Method', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Outdoor Areas', 'rays-lead-capture' ),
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
			'style' => 'aqua-pool-spa-engineering',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising stain removal or pressure-washing every material safely.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Coupon / Offer', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-039' => array(
		'id'                    => 'rayslead-ind-home-039',
		'name'                  => __( 'Garden Maintenance', 'rays-lead-capture' ),
		'description'           => __( 'Arrange eligible mowing, trimming, pruning, clearing, or general garden maintenance.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Keep the Outdoor Space Managed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Bring the Garden Back Into Order', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange eligible mowing, trimming, pruning, clearing, or general garden maintenance.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Garden Maintenance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Garden Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Seasonal conditions affect work.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Lawn Care', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Hedge Trimming', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Garden Clearing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Seasonal Upkeep', 'rays-lead-capture' ),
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
			'style' => 'emerald-landscape-exterior',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not imply specialist arborist or horticultural expertise unless provided.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-040' => array(
		'id'                    => 'rayslead-ind-home-040',
		'name'                  => __( 'Tree Service', 'rays-lead-capture' ),
		'description'           => __( 'Request qualified assessment for eligible pruning, removal, clearance, or tree-related property work.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Tree Work Needed?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Right Tree Work Assessed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Request qualified assessment for eligible pruning, removal, clearance, or tree-related property work.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Tree Service', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Request Tree Assessment', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Permits or specialist requirements may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Tree Condition', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Clearance Needs', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Access Constraints', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Qualified Work', 'rays-lead-capture' ),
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
			'style' => 'emerald-landscape-exterior',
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
		'production_note'       => __( 'High-risk tree work should route to appropriately qualified professionals.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-041' => array(
		'id'                    => 'rayslead-ind-home-041',
		'name'                  => __( 'Fence Project', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible fence materials, height, layout, access points, and installation requirements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'poster-hero',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Define the Outdoor Edge', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Plan the Fence Before Installation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible fence materials, height, layout, access points, and installation requirements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Fence Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Fence', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Local rules may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Fence Material', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Height Choice', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Gate Placement', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Boundary Layout', 'rays-lead-capture' ),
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
			'style' => 'bronze-garage-gate-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Flag boundary, permit, utility, and neighborhood requirements where relevant.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Poster / Hero', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-042' => array(
		'id'                    => 'rayslead-ind-home-042',
		'name'                  => __( 'Deck or Patio Project', 'rays-lead-capture' ),
		'description'           => __( 'Explore eligible deck or patio options around size, material, layout, access, and site conditions.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Use More of the Outdoors', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Shape an Outdoor Living Area', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Explore eligible deck or patio options around size, material, layout, access, and site conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Outdoor Living Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Plan My Outdoor Space', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Structural and permit requirements may apply.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Surface Material', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Outdoor Layout', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Access Points', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Site Conditions', 'rays-lead-capture' ),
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
			'style' => 'brick-brass-restoration',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid assuming every property can support the proposed structure without assessment.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Editorial / Brief', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-043' => array(
		'id'                    => 'rayslead-ind-home-043',
		'name'                  => __( 'Seasonal Home Maintenance', 'rays-lead-capture' ),
		'description'           => __( 'Review practical home-maintenance tasks suited to the coming season and the provider’s actual services.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'coupon',
				'features',
				'close-button',
			),
			'devices'    => array( 'desktop', 'tablet', 'mobile' ),
		),
		'content'               => array(
			'eyebrow'     => array(
				'value'    => __( 'Get the House Season-Ready', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Tackle the Jobs Before Conditions Change', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review practical home-maintenance tasks suited to the coming season and the provider’s actual services.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Seasonal Maintenance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Seasonal Services', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Needs vary by property and climate.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Exterior Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'System Readiness', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Weather Exposure', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Maintenance Timing', 'rays-lead-capture' ),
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
			'style' => 'jade-solar-home-systems',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike seasonal retail campaigns, this is preventive property upkeep rather than promotional timing.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-044' => array(
		'id'                    => 'rayslead-ind-home-044',
		'name'                  => __( 'Home Maintenance Visit', 'rays-lead-capture' ),
		'description'           => __( 'Arrange a general property-maintenance visit covering eligible household items within the provider’s service scope.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'form-lead-capture',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Keep Small Issues Visible', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Give the Home a Maintenance Pass', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Arrange a general property-maintenance visit covering eligible household items within the provider’s service scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Maintenance Visit', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => __( 'Editable', 'rays-lead-capture' ),
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Arrange Maintenance', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Specialist work may require separate trades.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Household Wear', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Minor Adjustments', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Serviceable Items', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Maintenance Notes', 'rays-lead-capture' ),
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
			'style' => 'persimmon-painting-company',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not represent a general maintenance visit as a formal building inspection.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Guide / Download', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-045' => array(
		'id'                    => 'rayslead-ind-home-045',
		'name'                  => __( 'Project Scheduling', 'rays-lead-capture' ),
		'description'           => __( 'Review available scheduling windows once scope, access, materials, and required approvals are sufficiently confirmed.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Ready to Put It on Calendar?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Choose the Project Start Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review available scheduling windows once scope, access, materials, and required approvals are sufficiently confirmed.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Scheduling', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Choose a Start Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Dates may shift due to project conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Start Window', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Trade Availability', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Material Timing', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Access Planning', 'rays-lead-capture' ),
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
			'style' => 'turquoise-smart-home-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Avoid promising exact completion dates when dependencies remain unresolved.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-046' => array(
		'id'                    => 'rayslead-ind-home-046',
		'name'                  => __( 'Access Preparation', 'rays-lead-capture' ),
		'description'           => __( 'Review provider instructions for clearing access, protecting belongings, pets, parking, and entry arrangements.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'card-panel',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Before the Trades Arrive', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Get the Work Area Ready', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review provider instructions for clearing access, protecting belongings, pets, parking, and entry arrangements.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Site Preparation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Access Instructions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Preparation varies by job.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Clear Access', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Belonging Protection', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Pet Planning', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Entry Details', 'rays-lead-capture' ),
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
			'style' => 'bronze-garage-gate-works',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Only request preparation genuinely necessary for the specific service.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Card / Panel', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-047' => array(
		'id'                    => 'rayslead-ind-home-047',
		'name'                  => __( 'Project Update', 'rays-lead-capture' ),
		'description'           => __( 'Review completed work, current activity, outstanding items, and any verified change affecting the project.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Here’s Where the Work Stands', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Check the Latest Project Status', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review completed work, current activity, outstanding items, and any verified change affecting the project.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Update', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'View Project Status', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Timing may change with conditions.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Work Completed', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Current Stage', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Outstanding Items', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Site Changes', 'rays-lead-capture' ),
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
			'style' => 'turquoise-smart-home-studio',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Unlike SaaS status messaging, this tracks physical work, trades, materials, and site dependencies.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-048' => array(
		'id'                    => 'rayslead-ind-home-048',
		'name'                  => __( 'Variation Approval', 'rays-lead-capture' ),
		'description'           => __( 'Approve or decline a documented change to scope, materials, cost, or timing before additional work proceeds.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Something Changed on Site', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Review the Change Before Work Continues', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Approve or decline a documented change to scope, materials, cost, or timing before additional work proceeds.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Project Variation', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review the Change', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Variation terms should be documented.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Scope Change', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Cost Difference', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Timing Impact', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Written Approval', 'rays-lead-capture' ),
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
			'style' => 'mahogany-interior-guild',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Never bury additional costs or rely on ambiguous verbal approval.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Editorial / Brief', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-049' => array(
		'id'                    => 'rayslead-ind-home-049',
		'name'                  => __( 'Final Walkthrough', 'rays-lead-capture' ),
		'description'           => __( 'Review finished work, outstanding items, operation details, and agreed handover information before project close.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'split-media-content',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'Work Nearly Finished', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Walk Through the Completed Project', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Review finished work, outstanding items, operation details, and agreed handover information before project close.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Final Walkthrough', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Review Completion', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Completion standards depend on contract scope.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Finished Work', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Outstanding Items', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Operation Notes', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Handover Details', 'rays-lead-capture' ),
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
			'style' => 'sapphire-window-glass',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not mark the project complete while agreed defects or outstanding work remain unresolved.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Split Media / Content', 'rays-lead-capture' ),
	),
	'rayslead-ind-home-050' => array(
		'id'                    => 'rayslead-ind-home-050',
		'name'                  => __( 'Workmanship Follow-Up', 'rays-lead-capture' ),
		'description'           => __( 'Invite the customer to report workmanship concerns or service questions after completed home-service work.', 'rays-lead-capture' ),
		'version'               => 1,
		'edition'               => 'free',
		'campaign_types'        => array(
			'popup',
			'inline',
		),
		'layout'                => 'checklist-list',
		'taxonomy'              => array(
			'industries' => array( 'home-services-improvement' ),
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
				'value'    => __( 'How Is the Work Holding Up?', 'rays-lead-capture' ),
				'editable' => true,
			),
			'headline'    => array(
				'value'    => __( 'Check In After the Job', 'rays-lead-capture' ),
				'editable' => true,
			),
			'body'        => array(
				'value'    => __( 'Invite the customer to report workmanship concerns or service questions after completed home-service work.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'offer_value' => array(
				'value'    => __( 'Post-Job Check', 'rays-lead-capture' ),
				'editable' => true,
			),
			'coupon_code' => array(
				'value'    => '',
				'editable' => true,
			),
			'primary_cta' => array(
				'value'    => __( 'Report a Concern', 'rays-lead-capture' ),
				'editable' => true,
			),
			'fine_print'  => array(
				'value'    => __( 'Warranty terms may vary.', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_1'   => array(
				'value'    => __( 'Workmanship Concerns', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_2'   => array(
				'value'    => __( 'Service Questions', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_3'   => array(
				'value'    => __( 'Warranty Reference', 'rays-lead-capture' ),
				'editable' => true,
			),
			'feature_4'   => array(
				'value'    => __( 'Post-Job Contact', 'rays-lead-capture' ),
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
			'style' => 'ultraviolet-security-automation',
			'media' => array(
				'image_id'  => 0,
				'image_alt' => '',
			),
			'form'  => array(
				'fields' => array(),
			),
		),
		'production_note'       => __( 'Do not imply warranty coverage beyond the provider’s written terms.', 'rays-lead-capture' ),
		'planned_layout_family' => __( 'Checklist / List', 'rays-lead-capture' ),
	),
);
