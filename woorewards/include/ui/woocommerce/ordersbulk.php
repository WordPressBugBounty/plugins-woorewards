<?php
namespace LWS\WOOREWARDS\Ui\Woocommerce;

// don't call the file directly
if( !defined( 'ABSPATH' ) ) exit();

require_once __DIR__ . '/pastorderscount.php';

/** Add an entry in Orders list bluk action.
 *  Allow massive points remove (reset processed flags).
 *  Allow massive points process (reset refund flags), after a confirmation screen
 *  that counts the selection and holds the loyalty mails unless the merchant ticks the box.
 */
class OrdersBulk
{
  const ACTION_PROCESS_POINTS = 'lws_wr_process_points';
  const ACTION_RESULT = 'lws_wr_bulk_counts';
  const CONFIRM_PAGE = 'wr-past-orders-confirm';
  const NONCE = 'lws_wr_past_orders_confirm';

  private $points = 0;
  private $processed = array();
  private $checked = 0;

	static function install()
	{
		$me = new self();
    $screens = array('woocommerce_page_wc-orders', 'edit-shop_order');
    foreach ($screens as $screen) {
      \add_filter('bulk_actions-' . $screen, array($me, 'addActions'), 900, 1);
      \add_filter('handle_bulk_actions-' . $screen, array($me, 'handleActions'), 10, 3);
    }
    \add_action('admin_notices', array($me, 'notice'));
    \add_action('admin_menu', array($me, 'registerConfirmPage'));
    \add_action('admin_init', array($me, 'handleConfirm'));
	}

  static function getLabel()
  {
    return \apply_filters('lws_woorewards_orderbulk_action_process_points_label', __("Process MyRewards Points", 'woorewards-lite'));
  }

  public function addActions($actions)
  {
    $actions[self::ACTION_PROCESS_POINTS] = self::getLabel();
    return $actions;
  }

  /** The bulk action only leads to the confirmation page, nothing is awarded here. */
  public function handleActions($redirectTo, $action, $postIds)
  {
    if (self::ACTION_PROCESS_POINTS !== $action)
      return $redirectTo;

    return \add_query_arg(array(
      'page'     => self::CONFIRM_PAGE,
      'ids'      => \implode(',', \array_filter(\array_map('\intval', (array)$postIds))),
      '_wpnonce' => \wp_create_nonce(self::NONCE),
    ), \admin_url('admin.php'));
  }

  /** The page has no menu entry. */
  public function registerConfirmPage()
  {
    $hook = \add_submenu_page(
      '',
      __("Give Points for Past orders", 'woorewards-lite'),
      '',
      \LWS\Adminpanel\Tools\Conveniences::getCapOnRole('manage_rewards'),
      self::CONFIRM_PAGE,
      array($this, 'renderConfirmPage')
    );
    // a page without menu entry gets no title from the menu: set it for the browser tab
    if ($hook)
      \add_action('load-' . $hook, array($this, 'setConfirmPageTitle'));
  }

  public function setConfirmPageTitle()
  {
    global $title;
    $title = __("Give Points for Past orders", 'woorewards-lite');
  }

  public function handleConfirm()
  {
    if ('POST' !== (isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : ''))
      return;
    if (!isset($_GET['page']) || self::CONFIRM_PAGE !== \sanitize_key(\wp_unslash($_GET['page']))) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the nonce is checked below
      return;
    if (!\current_user_can(\LWS\Adminpanel\Tools\Conveniences::getCapOnRole('manage_rewards')))
      \wp_die(\esc_html__("Sorry, you are not allowed to access this page.", 'woorewards-lite'), 403);
    \check_admin_referer(self::NONCE);

    $ids = $this->readIds(isset($_POST['ids']) ? \sanitize_text_field(\wp_unslash($_POST['ids'])) : '');
    \wp_safe_redirect($this->confirm($ids, !empty($_POST['send_mails'])));
    exit;
  }

  /** Process the orders, then return the URL to show the result.
   *  Unless $sendMails, nothing registered on 'lws_mail_send' is called until the end of the request,
   *  premium mails queued on 'shutdown' included. */
  public function confirm(array $ids, $sendMails)
  {
    if (!$sendMails)
      \remove_all_actions('lws_mail_send');
    return $this->process($ids);
  }

  public function renderConfirmPage()
  {
    if (!\current_user_can(\LWS\Adminpanel\Tools\Conveniences::getCapOnRole('manage_rewards')))
      \wp_die(\esc_html__("Sorry, you are not allowed to access this page.", 'woorewards-lite'), 403);
    if (!isset($_GET['_wpnonce']) || !\wp_verify_nonce(\sanitize_text_field(\wp_unslash($_GET['_wpnonce'])), self::NONCE))
      \wp_die(\esc_html__("The link has expired, please select the orders again.", 'woorewards-lite'), 403);

    $ids = $this->readIds(isset($_GET['ids']) ? \sanitize_text_field(\wp_unslash($_GET['ids'])) : '');
    echo $this->confirmHtml($ids); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in confirmHtml
  }

  /** @return string the page html, escaped. */
  public function confirmHtml(array $ids)
  {
    $orders = array();
    foreach ($ids as $id) {
      $order = \wc_get_order($id);
      if ($order)
        $orders[] = array('user_id' => (int)$order->get_customer_id(), 'email' => (string)$order->get_billing_email());
    }
    $nbOrders    = \count($orders);
    $nbCustomers = PastOrdersCount::customers($orders);

    $html = '<div class="wrap"><h1>' . \esc_html__("Give Points for Past orders", 'woorewards-lite') . '</h1>';
    /* translators: %d: number of orders selected in the Orders list */
    $html .= '<p>' . \esc_html(\sprintf(\_n('%d selected order', '%d selected orders', $nbOrders, 'woorewards-lite'), $nbOrders)) . '</p>';
    /* translators: %d: number of distinct customers among the selected orders */
    $html .= '<p>' . \esc_html(\sprintf(\_n('%d customer among the selected orders', '%d customers among the selected orders', $nbCustomers, 'woorewards-lite'), $nbCustomers)) . '</p>';

    $mails = $this->enabledMails();
    $html .= '<p>' . \esc_html__("Loyalty emails currently enabled:", 'woorewards-lite') . ' ';
    $html .= $mails ? \esc_html(\implode(', ', $mails)) : \esc_html__("none", 'woorewards-lite');
    $html .= '</p>';

    $action = \add_query_arg('page', self::CONFIRM_PAGE, \admin_url('admin.php'));
    $html .= '<form method="post" action="' . \esc_url($action) . '">';
    $html .= \wp_nonce_field(self::NONCE, '_wpnonce', true, false);
    $html .= '<input type="hidden" name="ids" value="' . \esc_attr(\implode(',', $ids)) . '">';
    $html .= '<p><label><input type="checkbox" name="send_mails" value="1"> ';
    $html .= \esc_html__("Send loyalty emails to these customers", 'woorewards-lite') . '</label></p>';
    $html .= '<p><button type="submit" class="button button-primary">' . \esc_html__("Confirm", 'woorewards-lite') . '</button> ';
    $html .= '<a class="button" href="' . \esc_url($this->ordersListUrl()) . '">' . \esc_html__("Cancel", 'woorewards-lite') . '</a></p>';
    $html .= '</form></div>';
    return $html;
  }

  /** @return array of labels of the loyalty mails set to on. */
  protected function enabledMails()
  {
    global $wpdb;
    $prefix = 'lws_woorewards_enabled_mail_';
    $rows = $wpdb->get_results($wpdb->prepare(
      "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value NOT IN ('', '0')",
      $wpdb->esc_like($prefix) . '%'
    ));
    $names = array(
      'wr_new_reward'            => __("New Reward", 'woorewards-lite'),
      'wr_achieved'              => __("Achievement", 'woorewards-lite'),
      'wr_available_unlockables' => __("Available rewards", 'woorewards-lite'),
    );
    $labels = array();
    foreach ((array)$rows as $row) {
      $slug = \substr($row->option_name, \strlen($prefix));
      $labels[] = isset($names[$slug]) ? $names[$slug] : \ucfirst(\str_replace('_', ' ', \preg_replace('/^wr_/', '', $slug)));
    }
    \sort($labels);
    return $labels;
  }

  protected function readIds($csv)
  {
    return \array_values(\array_unique(\array_filter(\array_map('\intval', \explode(',', (string)$csv)))));
  }

  protected function ordersListUrl()
  {
    if (\LWS\Adminpanel\Tools\Conveniences::isHPOS())
      return \add_query_arg('page', 'wc-orders', \admin_url('admin.php'));
    return \add_query_arg('post_type', 'shop_order', \admin_url('edit.php'));
  }

  /** @return string the Orders list URL carrying the result counts. */
  protected function process(array $postIds)
  {
    $this->resetCounters();
    // for stats
    \add_action('lws_woorewards_wc_order_trigger_order_done', array($this, 'addProcessed'), 10, 3);
    \add_filter('lws_woorewards_core_pool_point_add', array($this, 'addPoints'), 10, 2);
    // process past orders
    foreach ($postIds as $postId) {
      $order = \wc_get_order($postId);
      if ($order) {
        \do_action('lws_woorewards_pool_on_order_done', $postId, $order);
        $this->checked++;
      }
    }
    // for stats
    \remove_action('lws_woorewards_wc_order_trigger_order_done', array($this, 'addProcessed'), 10);
    \remove_filter('lws_woorewards_core_pool_point_add', array($this, 'addPoints'), 10);

    return \add_query_arg(array(
      self::ACTION_RESULT => \implode('_', array($this->checked, count($this->processed), $this->points)),
    ), $this->ordersListUrl());
  }

  public function addProcessed($action, $order, $pool)
  {
    $orderId = $order->get_id();
    $this->processed[$orderId] = true;
  }

  public function addPoints($value, $userId)
  {
    try{
    	$this->points += $value;
		} catch(\Exception $e){
			$this->points = PHP_INT_MAX ; // overflow
		}
    return $value;
  }

  protected function resetCounters()
  {
    $this->points    = 0;
    $this->processed = array();
    $this->checked   = 0;
  }

  public function notice()
  {
    $count_safe = isset($_REQUEST[self::ACTION_RESULT]) ? \sanitize_key(\wp_unslash($_REQUEST[self::ACTION_RESULT])) : false; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- result display after redirect
    if (false !== $count_safe) {
      $counts = \array_map('\intval', \explode('_', $count_safe));
      while (count($counts) < 3)
        $counts[] = 0;
      list($checked, $processed, $points) = $counts;

      if ($checked > 0) {
        /* translators: %1$d: orders checked, %2$d: orders processed, %3$d: points total */
        $content = sprintf(__('<b>%1$d</b> orders verified, including <b>%2$d</b> processed for a sum of <b>%3$d</b> points.', 'woorewards-lite'), $checked, $processed, $points);
        echo wp_kses_post("<div class='notice notice-success lws-wr-order-bulk-action'><p>{$content}</p></div>");
      }
    }
  }
}
