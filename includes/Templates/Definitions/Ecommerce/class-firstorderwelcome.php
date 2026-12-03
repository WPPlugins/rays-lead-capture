<?php
/**
 * First Order Welcome template definition.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates\Definitions\Ecommerce;

defined( 'ABSPATH' ) || exit;

/**
 * Provides the First Order Welcome master template definition.
 */
final class FirstOrderWelcome {

	/**
	 * Get the template definition.
	 *
	 * @return array<array-key, mixed>
	 */
	public static function get(): array {

		return array(
			'id'             => 'rayslead-ecom-001',
			'name'           => __(
				'First Order Welcome',
				'rays-lead-capture'
			),
			'description'    => __(
				'Welcome new shoppers with an email signup and first-order offer.',
				'rays-lead-capture'
			),
			'version'        => 1,
			'edition'        => 'free',

			'campaign_types' => array(
				'popup',
				'inline',
			),

			'layout'         => 'coupon-tear-off',

			'taxonomy'       => array(
				'industries' => array(
					'ecommerce-retail',
				),
				'goals'      => array(
					'grow-email-list',
					'increase-sales',
				),
				'use_cases'  => array(
					'discount-coupon',
				),
				'occasions'  => array(
					'evergreen',
				),
				'features'   => array(
					'lead-capture-form',
					'coupon',
					'image',
				),
				'devices'    => array(
					'desktop',
					'tablet',
					'mobile',
				),
			),

			'content'        => array(
				'eyebrow'     => array(
					'value'    => __(
						'A Little Welcome Gift',
						'rays-lead-capture'
					),
					'editable' => true,
				),
				'headline'    => array(
					'value'    => __(
						'Unlock 15% Off Your First Order',
						'rays-lead-capture'
					),
					'editable' => true,
				),
				'body'        => array(
					'value'    => __(
						'Join our list and make your first order a little better.',
						'rays-lead-capture'
					),
					'editable' => true,
				),
				'offer_value' => array(
					'value'    => __(
						'15% Off',
						'rays-lead-capture'
					),
					'editable' => true,
				),
				'coupon_code' => array(
					'value'    => 'WELCOME15',
					'editable' => true,
				),
				'primary_cta' => array(
					'value'    => __(
						'Get My Welcome Code',
						'rays-lead-capture'
					),
					'editable' => true,
				),
				'fine_print'  => array(
					'value'    => __(
						'New customers only. Terms may apply.',
						'rays-lead-capture'
					),
					'editable' => true,
				),
			),

			'components'     => array(
				'eyebrow',
				'headline',
				'body',
				'image',
				'offer',
				'coupon',
				'form',
				'primary-cta',
				'fine-print',
				'close-button',
			),

			'defaults'       => array(

				/*
				 * Default visual style for this template family.
				 *
				 * Campaigns may override this value without modifying the master template.
				 */
				'style' => 'mint-discovery-school',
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
		);
	}
}
