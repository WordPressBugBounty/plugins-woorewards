<?php
namespace LWS\WOOREWARDS\Ui\Woocommerce;

// don't call the file directly
if( !defined( 'ABSPATH' ) ) exit();

/** Count the distinct customers of a selection of orders:
 *  a registered customer by user id, a guest by billing email. */
class PastOrdersCount
{
	/** @param $orders array of array('user_id' => int, 'email' => string)
	 *  @return int */
	public static function customers(array $orders)
	{
		$seen = array();
		foreach ($orders as $order) {
			$userId = isset($order['user_id']) ? (int)$order['user_id'] : 0;
			if ($userId > 0) {
				$seen['u' . $userId] = true;
			} else {
				$email = isset($order['email']) ? \strtolower(\trim((string)$order['email'])) : '';
				if ('' !== $email)
					$seen['e' . $email] = true;
			}
		}
		return \count($seen);
	}
}
