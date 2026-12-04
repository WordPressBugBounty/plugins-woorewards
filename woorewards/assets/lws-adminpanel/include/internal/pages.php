<?php
namespace LWS\Adminpanel\Internal;
if( !defined( 'ABSPATH' ) ) exit();


/** @brief Create admin pages and menus.
 *
 * Needs a description as array of pages array.
 * The first page is the main one, following page in the array are assumed to be submenu.
 * In commun way, you only need makePages static function.
 * @see makePages() to add pages
 * @see pageFormat() for array details
 *
 * Example:
 * @code
\lws_register_pages(
	array(
		array(
			'id' => "toto", // id of the page
			'title' => __("Toto va au marché"),
			'rights' => 'manage_options', // acces restriction to visit the page
			'dashicons' => 'dashicons-toto', // the css class which define content with icon
			'groups' => array(
				array(
					'id' => "poisson", // id of the group
					'title' => __("Marché aux poissons"),
					'text' => __("Il est frais!"), // optional
					'function' => 'any_callable', // optionnal, allows add free features, about callable see http://php.net/manual/fr/language.types.callable.php
					'fields' => array(
						array(
							'id' => "path", // this value can be get by get_option(id);
							'title' => __("Adresse"),
							'type' => 'URL'
						),
						array(
							'id' => "name",
							'title' => __("Nom"),
							'type' => 'text'
						)
					)
				)
			)
		),
		array(
			'id' => "aide",
			'title' => __("Aide"),
			'rights' => 'edit_posts',
			'text' => __("Pas besoin d'aide, Toto sait comment aller au marché.") // optional
		)
	)
);
 * @endcode */
class Pages
{
	public $doingAjax = false;
	public $pageInstances = array();
	public $pages = array();
	private static $rights = array();

	/** @return string|false the 'rights' declared by a registered page, false if no page has that id. */
	public static function getRights($pageId)
	{
		return isset(self::$rights[$pageId]) ? self::$rights[$pageId] : false;
	}

	/** Take an array to build a set of pages. */
	public static function makePages( $pagesArray )
	{
		if( !is_array($pagesArray) ) {
			if (defined('WP_DEBUG') && WP_DEBUG) error_log(__CLASS__ . ":" . __FUNCTION__ . "(Argument must be an array.)"); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return;
		}
		return new Pages($pagesArray);
	}

	protected function __construct( $pages )
	{
		$this->doingAjax = (defined('DOING_AJAX') && DOING_AJAX);
		$this->pageInstances = array();
		$this->pages = array();
		if( is_array($pages) && !empty($first = reset($pages)) )
		{
			if( isset($first['id']) && !empty($first['id']) )
				$pages = \apply_filters('lws_adminpanel_pages_'.$first['id'], $pages);
		}

		foreach( $pages as $page )
		{
			if( is_array($page) && isset($page['id']) && !empty($page['id']) )
			{
				$id = $page['id'];
				$this->pages[$id] = apply_filters('lws_adminpanel_make_page_' . $id, $page, self::isCurrentPage($id, $this->doingAjax));
				self::$rights[$id] = isset($this->pages[$id]['rights']) ? (string)$this->pages[$id]['rights'] : '';
			}
			else
			{
				if (defined('WP_DEBUG') && WP_DEBUG) { // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
					error_log(__CLASS__ . ": A page is set without ['id']"); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
					error_log("\nRead ===>\n" . print_r($pages, true)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
					error_log("\nExpect ===>\n" . print_r(\LWS\Adminpanel\Pages\Page::format(), true)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
				}
			}
		}

		if( $this->doingAjax )
		{
			add_action('wp_ajax_lws_adminpanel_field_button', array($this, 'ajaxButton'));
		}
		else if( is_admin() )
		{
			add_action('admin_menu', array($this, 'registerMenus'));
			add_action('admin_init', array($this, 'buildPage'));
			add_action('admin_enqueue_scripts', array($this, 'enqueueStyles'));
			add_action('admin_enqueue_scripts', array($this, 'enqueueScripts'));
			add_action('admin_head', array($this, 'submenuUpdate'));
		}
	}

	/** Remove entry point for singular edition script.
	 * Rename entry point for pages with subtitle. */
	function submenuUpdate()
	{
		if( !empty($this->pages) )
		{
			$keyIndex = 2;
			global $submenu;
			$mainKey = array_keys($this->pages)[0];

			if( isset($this->pages[$mainKey]['hidden']) && boolval($this->pages[$mainKey]['hidden']) )
			{
				\remove_menu_page($mainKey);
			}
			else if( isset($this->pages[$mainKey]['resume']) && boolval($this->pages[$mainKey]['resume']) )
			{
				// hide sub menu if first but keep parent menu entry
				if( isset($submenu[$mainKey]) && $submenu[$mainKey] )
				{
					$first = array_keys($submenu[$mainKey])[0];
					if( isset($submenu[$mainKey][$first][$keyIndex]) )
					{
						if( $submenu[$mainKey][$first][$keyIndex] == $this->pages[$mainKey]['id'] )
						{
							$class = 'lws-adm-resume-page';
							if( isset($submenu[$mainKey][$first][4]) )
								$class .= (' '.$submenu[$mainKey][$first][4]);
							$submenu[$mainKey][$first][4] = $class;
						}
					}
				}
			}
			else if( isset($submenu[$mainKey]) )
			{
				foreach( array_reverse(array_keys($submenu[$mainKey])) as $i ) // reverse walk since we could remove some.
				{
					if( count($submenu[$mainKey][$i]) > $keyIndex ) // WordPress does not change its mind.
					{
						$id = $submenu[$mainKey][$i][$keyIndex];

						if( isset($this->pages[$id]) )
						{
							// found the menu point, found the page. Should we update something?
							$values = $this->pages[$id];

							if( isset($values['hidden']) && boolval($values['hidden']) )
							{
								\remove_submenu_page($mainKey, $id);
							}
							else if( isset($values['subtitle']) && !empty($values['subtitle']) )
							{
								$submenu[$mainKey][$i][0] = $values['subtitle'];
							}
						}
					}
				}

				if( empty($submenu[$mainKey]) )
					unset($submenu[$mainKey]);
			}
		}
	}

	/** Insert our page menu entry in WordPress lateral admin menu.
	 * Hooked in 'admin_menu' */
	function registerMenus()
	{
		$first = null;
		foreach($this->pages as $id => $page)
		{
			if( $this->isOurPage($id) && self::test($page, \LWS\Adminpanel\Pages\Page::format(), $id) )
			{
				if( !isset($page['rights']) || current_user_can($page['rights']) )
				{
					$this->pageInstances[$id] = \LWS\Adminpanel\Pages\Page::create($id, $page, $first, true);
				}
			}

			if( empty($first) )
				$first = $id;
		}
	}

	/** Register fields (to options.php) for the active page if it belong to this.
	 * Hooked in 'admin_init' */
	function buildPage()
	{
		$id = $this->currentPage();
		if( $this->isOurPage($id) && isset($this->pageInstances[$id]) )
		{
			$page =& $this->pageInstances[$id];
			if( $page->currentUserCan() )
			{
				if( $page->isResume() )
					$page->setAllPagesData($this->pageInstances);

				$page->build();
				$page->setHead(new \LWS\Adminpanel\Pages\Head($page, $this->getResumePage(), $this->pageInstances));
			}
		}
	}

	function getResumePage($orFirstIfNoPrebuild=true)
	{
		foreach( $this->pageInstances as $id => &$page )
		{
			if( $page->isResume() )
				return $page;
		}

		if( $orFirstIfNoPrebuild )
		{
			foreach($this->pages as $def)
			{
				if( isset($def['prebuild']) && $def['prebuild'] )
					return false;
			}
			foreach( $this->pageInstances as $id => &$page )
			{
				return $page;
			}
		}
		return false;
	}

	/** test an array against a format.
	 * If an error is detected, it is sent to error_log().
	 * @return true if format is respeced.
	 * @param $array the array to test.
	 * @param $format an array of format array @see format().
	 * @param $id help indicated error source in log in case of error. */
	public static function test($array, $format, $id)
	{
		if( !is_array($array) )
		{
			if (defined('WP_DEBUG') && WP_DEBUG) error_log("Error near '$id' : expect an array"); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}

		if( isset($array['id']) ) $errId = "$id ... {$array['id']}";
		else if( isset($array['title']) ) $errId = "$id ... /{$array['title']}/";
		else $errId = $id;

		foreach($format as $k => $f)
		{
			if( isset($array[$k]) )
			{
				$error = false;
				$type = $f['type'];
				if( $type == 'string' ) $error = !is_string($array[$k]);
				else if( $type == 'int' ) $error = !is_numeric($array[$k]);
				else if( $type == 'bool' ) $error = !is_bool($array[$k]);
				else if( $type == 'array' ) $error = !is_array($array[$k]);
				else if( $type == 'callable' ) $error = !is_callable($array[$k]);
				else if( substr($type, 0, 6) == 'class:' ) $error = !is_a($array[$k], substr($type, 6));
				if( $error )
				{
					if (defined('WP_DEBUG') && WP_DEBUG) error_log("Error near '$errId' : wrong item type " . print_r($f, true)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
					return false;
				}
			}
			else if( !boolval($f['optional']) )
			{
				if (defined('WP_DEBUG') && WP_DEBUG) error_log(json_encode($array,  JSON_PRETTY_PRINT|JSON_PARTIAL_OUTPUT_ON_ERROR, 1)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				if (defined('WP_DEBUG') && WP_DEBUG) error_log("Error near '$errId' : missing item " . print_r($f, true)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
				return false;
			}
		}

		foreach($array as $k => $v)
		{
			if( !isset($format[$k]) )
			{
				if (defined('WP_DEBUG') && WP_DEBUG) error_log("Error near '$errId' : unknow item '$k'.\nExpect " . print_r($format, true)); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log, WordPress.PHP.DevelopmentFunctions.error_log_print_r
				return false;
			}
		}
		return true;
	}

	/** @return array well formated format subarray for test()
	 * @see test */
	public static function format($key, $optional, $type, $description, $children=null)
	{
		$ar = array(
			'key' => $key,
			'optional' => $optional,
			'type' => $type,
			'description' => $description
		);
		if( !empty($children) )
			$ar['children'] = $children;
		return $ar;
	}

	/** Try to find out the asking page and return if it is $pageId.
	 * Works only for AdminPanel pages.
	 * If it cannot be guessed, return $unknow */
	public static function isCurrentPage($pageId, $unknow=false)
	{
		$current = self::currentPage();
		if( !is_null($current) )
			return $current == $pageId;
		else
			return $unknow;
	}

	/** Try to find out the currently displayed admin page. */
	public static function currentPage()
	{
		static $lws_adminpanel_page = null;
		if( is_null($lws_adminpanel_page) )
		{
			if( isset($_GET['page']) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$lws_adminpanel_page = \sanitize_text_field(\wp_unslash($_GET['page'])); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			else if( isset($_POST['option_page']) ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
				$lws_adminpanel_page = \sanitize_text_field(\wp_unslash($_POST['option_page'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			else if( function_exists('\get_current_screen') && !empty($screen = \get_current_screen()) )
				$lws_adminpanel_page = $screen->id;
		}
		return $lws_adminpanel_page;
	}

	/** @return bool if the given pageId belong to this Pages. */
	protected function isOurPage($pageId)
	{
		if( !in_array($pageId, $this->wordPressPages()) && isset($this->pages[$pageId]) )
		{
			$page = $this->pages[$pageId];
			return !(isset($page['prebuild']) && boolval($page['prebuild']));
		}
		return false;
	}

	/** It is possible to insert subpage in WP official page by setting a faky one
	 *	as first page in the array with the wordpress ID of that page. */
	private function wordPressPages()
	{
		return array(
			'index.php',
			'index',
			'users.php',
			'users',
			'profile.php',
			'profile',
			'plugins.php',
			'plugins',
			'themes.php',
			'themes',
			'edit-comments.php',
			'edit-comments',
			'edit.php?post_type=page',
			'upload.php',
			'upload',
			'edit.php',
			'edit',
			'tools.php',
			'tools',
			'options-general.php',
			'options-general'
		);
	}

	public function enqueueStyles()
	{
		\wp_enqueue_style('lws-icons');
		\wp_enqueue_style('lws-adminpanel-css');

		if( $this->isOurPage(self::currentPage()) )
		{
			\wp_enqueue_style('wp-jquery-ui-dialog');
			\wp_enqueue_style('wp-color-picker');
			\wp_enqueue_style('lws-wp-override');
			\wp_enqueue_style('lws-admin-interface');
			\wp_enqueue_style('lws-admin-controls');
			\wp_enqueue_style('lws-editlist');
			\wp_enqueue_style('lws-adminpanel-wpcss', LWS_ADMIN_PANEL_CSS . '/wp.css', array('lws-icons'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_style('lws-adminpanel-pseudocss', LWS_ADMIN_PANEL_CSS . '/pseudocss.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			// DEPRECATED - But used by StyGen
			\wp_enqueue_style('lws-adminpanel-colorselector', LWS_ADMIN_PANEL_CSS . '/controls/colorselector.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_style('lws-adminpanel-colorpicker', LWS_ADMIN_PANEL_CSS . '/controls/colorpicker.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_style('lws-adminpanel-fontselector', LWS_ADMIN_PANEL_CSS . '/controls/fontselector.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_style('lws-adminpanel-stygen', LWS_ADMIN_PANEL_CSS . '/controls/stygen.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_style('lws-adminpanel-themer', LWS_ADMIN_PANEL_CSS . '/controls/themer.css', array('lws-adminpanel-css'), LWS_ADMIN_PANEL_VERSION);
			\wp_enqueue_media();

			\add_filter('admin_body_class', function($classes){return ($classes . ' lws-adminpanel-body');});
		}
	}

	/** @param $scriptFilters (array) empty means enqueue all or script, else enqueue only the one with the guid. */
	public function enqueueScripts()
	{
		if( $this->isOurPage(self::currentPage()) )
		{
			\wp_enqueue_script('jquery');
			\wp_enqueue_script('jquery-ui-core');
			\wp_enqueue_script('jquery-ui-widget');
			\wp_enqueue_script('jquery-ui-dialog');
			\wp_enqueue_script('jquery-effects-slide');
			\wp_enqueue_script('jquery-ui-selectmenu');
			\wp_enqueue_script('jquery-ui-tooltip');
			\wp_enqueue_script('jquery-ui-autocomplete');

			\wp_enqueue_script('wp-color-picker');
			\wp_enqueue_script('wp-color-picker-alpha', LWS_ADMIN_PANEL_JS . '/controls/wp-color-picker-alpha.js', array('jquery', 'wp-color-picker'), LWS_ADMIN_PANEL_VERSION, true);

			\wp_enqueue_script('lws-base64');
			\wp_enqueue_script('lws-tools');
			\wp_enqueue_script('lws-field-validation');

			\wp_enqueue_script('lws-admin-interface');
			\wp_enqueue_script('lws-adminpanel-admin',         LWS_ADMIN_PANEL_JS . '/interface/admin.js', array('jquery'), LWS_ADMIN_PANEL_VERSION, true);
			\wp_enqueue_script('lws-adminpanel-formfields',    LWS_ADMIN_PANEL_JS . '/interface/formfields.js', array('jquery'), LWS_ADMIN_PANEL_VERSION, true);
			\wp_enqueue_script('lws-adminpanel-fontselector',  LWS_ADMIN_PANEL_JS . '/controls/fontselector.js', array('lws-tools', 'jquery'), LWS_ADMIN_PANEL_VERSION, true);
			\wp_enqueue_script('lws-adminpanel-pseudocss',     LWS_ADMIN_PANEL_JS . '/pseudocss.js', array('lws-tools', 'jquery'), LWS_ADMIN_PANEL_VERSION, true);
			// DEPRECATED - But used by StyGen
			\wp_enqueue_script('lws-adminpanel-colorselector', LWS_ADMIN_PANEL_JS . '/controls/colorselector.js', array('jquery', 'jquery-ui-core', 'jquery-effects-slide'), LWS_ADMIN_PANEL_VERSION, true);

			\wp_register_script('lws-adminpanel-fields', LWS_ADMIN_PANEL_JS . '/fields.js', array('lws-tools', 'lws-base64', 'jquery', 'jquery-ui-autocomplete'), LWS_ADMIN_PANEL_VERSION, true);
			\wp_register_script('lws-adminpanel-autocomplete', LWS_ADMIN_PANEL_JS . '/controls/autocomplete.js', array('lws-tools', 'lws-base64', 'jquery','jquery-ui-tooltip','jquery-ui-autocomplete'), LWS_ADMIN_PANEL_VERSION, true);

			\wp_localize_script('lws-adminpanel-fields', 'lws_adminpanel', array(
				'confirmLeave' => __("Changes not commited.", 'lws-adminpanel'),
				'editlistOnHold' => __("Please confirm or cancel the active form before submit that page.", 'lws-adminpanel'),
				'confirmDel' => __("Do you really want to delete the line?", 'lws-adminpanel'),
				'updateAlert' => __("Update error, please check the values.", 'lws-adminpanel'),
				'triggerError' => __("An error occured, please try later.", 'lws-adminpanel'),
				'noSelection' => __("Please, select an item.", 'lws-adminpanel'),
				'fontPlaceHolder' => __("Select a font", 'lws-adminpanel'),
				'fontToggleMore' => _x("Show more", "Font list", 'lws-adminpanel'),
				'fontToggleLess' => _x("Show less", "Font list", 'lws-adminpanel'),
				'fontWeightTr' => array(
					'100' => _x("Thin", "Font weight", 'lws-adminpanel'),
					'200' => _x("Extra Light", "Font weight", 'lws-adminpanel'),
					'300' => _x("Light", "Font weight", 'lws-adminpanel'),
					'400' => _x("Normal", "Font weight", 'lws-adminpanel'),
					'regular' => _x("Normal", "Font weight", 'lws-adminpanel'),
					'500' => _x("Medium", "Font weight", 'lws-adminpanel'),
					'600' => _x("Semi Bold", "Font weight", 'lws-adminpanel'),
					'700' => _x("Bold", "Font weight", 'lws-adminpanel'),
					'800' => _x("Extra Bold", "Font weight", 'lws-adminpanel'),
					'900' => _x("Black", "Font weight", 'lws-adminpanel')
				)
			));

			\wp_localize_script('lws-adminpanel-autocomplete', 'lws_autocomplete_localize', array(
				'notMatch'=>__(" didn't match any items", 'lws-adminpanel'),
				'btnTitle'=>__("Show All Items", 'lws-adminpanel')
			));

			\wp_enqueue_script('lws-adminpanel-fields');
			\wp_enqueue_script('lws-adminpanel-autocomplete');
		}
	}

	public function ajaxButton()
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if( isset($_REQUEST['button']) && isset($_REQUEST['form']) )
		{
			$button = sanitize_key(wp_unslash($_REQUEST['button'])); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if( empty($button) )
				exit(0);
			if( empty($_REQUEST['form']) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				exit(0);
			$data = @base64_decode(sanitize_text_field(wp_unslash($_REQUEST['form']))); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if( $data === false )
				exit(0);
			$data = @json_decode( $data, true );
			if( $data === null )
				exit(0);

			$nonce = sanitize_text_field(wp_unslash($data['lws_adminpanel_triggerable_button_nonce'] ?? ''));
			if (!\wp_verify_nonce($nonce, 'lws_adminpanel_triggerable_button_nonce')) {
				\wp_send_json_error(__("Token expired. Please reload the page and retry.", 'lws-adminpanel'));
			}

			$response = $this->trigAjaxButton($this->pages, $button, $data);
			if( !is_null($response) )
			{
				wp_send_json($response);
				exit();
			}
		}
	}

	/** recursive function, trigger all known ajax user fields (as button). */
	private function trigAjaxButton($tree, $button, $data)
	{
		foreach( $tree as $node )
		{
			$rights = $node['rights'] ?? '';
			if ($rights && !\current_user_can($rights)) {
				continue;
			}

			if( is_array($node) )
			{
				if( isset($node['fields']) )
				{
					foreach($node['fields'] as $field)
					{
						if( isset($field['type']) && $field['type'] == 'button' && isset($field['id']) && $field['id'] == $button )
						{
							$response = array('status' => 0);
							$extra = (isset($field['extra']) && is_array($field['extra']) ? $field['extra'] : array());
							if( isset($extra['callback']) && is_callable($extra['callback']) )
							{
								$val = call_user_func( $extra['callback'], $button, $data );
								if( $val !== false )
								{
									$response['status'] = 1;
									if( is_string($val) )
										$response['data'] = $val;
								}
							}
							else
								$response['data'] = "No callback";
							return $response;
						}
					}
				}
				else
				{
					if( isset($node['groups']) )
					{
						if( !is_null($response = $this->trigAjaxButton($node['groups'], $button, $data)) )
							return $response;
					}
					if( isset($node['tabs']) )
					{
						if( !is_null($response = $this->trigAjaxButton($node['tabs'], $button, $data)) )
							return $response;
					}
				}
			}
		}
		return null;
	}
}