<?php
/**
 * Plugin Name: LWS Admin Panel
 * Description: Provide an easy way to manage other plugin's settings.
 * Plugin URI: https://plugins.longwatchstudio.com
 * Author: Long Watch Studio
 * Author URI: https://longwatchstudio.com
 * Version: 5.7.9
 * Text Domain: lws-adminpanel
 *
 */

/*
 *
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston,
 * MA 02110-1301, USA.
 *
 *
 */

// don't call the file directly
if( !defined( 'ABSPATH' ) ) exit();

/** Instanciate the Admin with the greatest version. */
if( false === has_action('plugins_loaded', 'lws_adminpanel_init_v4') )
{
	function lws_adminpanel_init_v4()
	{
		$versions = apply_filters('lws_adminpanel_versions', array());
		uksort($versions, 'version_compare');
		$file = end($versions);
		require_once dirname($file).'/functions.php';
		require dirname($file).'/include/admin.php';
		$versions = array_keys($versions);
		\LWS\Adminpanel\Admin::instanciate(end($versions), $file);
	}
	add_action('plugins_loaded', 'lws_adminpanel_init_v4', -4);

	// backward compatibilty: prevent older version loading
	add_action('plugins_loaded', function(){
		\remove_action('plugins_loaded', 'lws_adminpanel_init', -1);
	}, -5);
}

add_filter('lws_adminpanel_versions', function($versions){
	$previous = $versions;
	$versions['5.7.9'] = __FILE__;

	if (defined('WP_DEBUG') && WP_DEBUG) {
		// same version declared by another copy: warn if their content differs
		$hash = function($main) {
			$dir = dirname($main);
			$files = array('functions.php' => $dir . '/functions.php');
			foreach (array('include', 'js') as $sub) {
				if (!is_dir($dir . '/' . $sub))
					continue;
				$it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir . '/' . $sub, \FilesystemIterator::SKIP_DOTS));
				foreach ($it as $f) {
					if (in_array(strtolower($f->getExtension()), array('php', 'js'), true))
						$files[str_replace('\\', '/', substr($f->getPathname(), strlen($dir) + 1))] = $f->getPathname();
				}
			}
			ksort($files);
			$ctx = hash_init('md5');
			foreach ($files as $rel => $path)
				hash_update($ctx, $rel . "\0" . str_replace("\r", '', (string)@file_get_contents($path)) . "\0");
			return hash_final($ctx);
		};
		foreach ($versions as $version => $file) {
			if (isset($previous[$version]) && $previous[$version] !== $file && $hash($previous[$version]) !== $hash($file)) {
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				error_log(sprintf('LWS Admin Panel %s is bundled with different content in %s and %s; the latter is used.', $version, $previous[$version], $file));
			}
		}
	}
	return $versions;
});
// Global functions come from the winning copy (lws_adminpanel_init_v4).
// Loaded after plugins_loaded (plugin activation), no arbitration will run: provide them now.
if (\did_action('plugins_loaded'))
	require_once dirname(__FILE__) . '/functions.php';