=== MyRewards - Loyalty Points and Rewards for WooCommerce ===
Contributors: lwsdevelopers
Tags: points and rewards, loyalty program, woocommerce loyalty, reward points, referral
Requires at least: 5.3
Tested up to: 7.2
Requires PHP: 7.3.0
Stable tag: 5.7.14
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WooCommerce loyalty program: reward orders, referrals and product reviews with points, redeemed as cart discounts or WooCommerce coupons.

== Description ==

**MyRewards is a loyalty points and rewards plugin for WooCommerce.** Your customers earn points when they order, refer a friend or review a product, and spend them as a discount on the cart or as WooCommerce coupons.

A WooCommerce loyalty program brings customers back: they return to use the points they earned, and they bring their friends with them. MyRewards lets you set up that points and rewards program in a few minutes, and adjust every rule afterwards.

[Documentation](https://plugins.longwatchstudio.com/kbtopic/wr/) | [Premium version](https://plugins.longwatchstudio.com/product/woorewards/)

= Free points and rewards features for WooCommerce =

**Ways to earn loyalty points**

* **Points for money spent** - Set the points earned for the amount spent on each WooCommerce order
* **Points on first order** - Welcome new customers with points on their first order
* **Points on every order** - Give points for each order placed
* **Referral points** - Give points when customers refer their friends
* **Points for product reviews** - Reward customers who review a product on your store
* **Points for past orders** - Give points for orders placed before you installed MyRewards

**Rewards: ways to spend points**

* **Points on cart** - Set the value of a point and let customers use their points for an immediate discount on the cart
* **WooCommerce coupons** - Automatically convert points into WooCommerce discount coupons

**Run your points and rewards program**

* **Customer management** - See the points history of every customer, add or subtract points
* **Points balance** - Show customers the points they have
* **Cart and checkout** - Show the content you want on the cart and checkout pages
* **New reward email** - Send a customizable email when a customer unlocks a new reward
* **WPML compatible** and delivered with several translations
* **Ultimate Member compatible** - Display loyalty information on public profiles
* **WooCommerce HPOS compatible** (High-Performance Order Storage)

= No intrusive ads =

When you install MyRewards, you are not asked for information about your business, and you do not see repeated ads for the premium version. You get a lightweight WooCommerce rewards plugin that does its job.

= MyRewards Premium: a complete WooCommerce loyalty program =

**You can test the premium version free for 30 days.**

* **20+ ways to earn points** - purchases, registration, birthday, referrals, product reviews, recurrent visits, social shares, newsletter subscription
* **10+ reward types** - cart discounts, WooCommerce coupons, free products, free shipping, user roles
* **Unlimited loyalty programs**, working together or apart, for different purposes or different customers
* **Levels and memberships** - Advanced leveling and tiered loyalty systems
* **Ambassador and referral system** - Reward customers for each new customer they bring, with a tracking interface
* **Points expiration** - By inactivity, periodical or transactional
* **Events** - Timed loyalty programs for Christmas, Easter, your store's anniversary
* **Badges and achievements**
* **Name your points**, or use an image instead of a name
* **WooCommerce integration** - Loyalty information on product pages, my account, cart, checkout and WooCommerce emails
* **WooCommerce Subscriptions compatible** - Points for initial subscriptions and renewals
* **Multi currency** - Give points differently depending on the currency
* **Order refunds** - Remove earned points when an order is cancelled or refunded
* **Points import and export**, including from other loyalty plugins
* **7 customizable emails, 10+ widgets, 20+ shortcodes, REST API**
* **Support** by the team that builds the plugin

[More about MyRewards Premium](https://plugins.longwatchstudio.com/product/woorewards/)

= Do you like MyRewards? =

A review on wordpress.org helps other store owners find it: [leave a review](https://wordpress.org/support/plugin/woorewards/reviews/#new-post). Thank you.

== Installation ==

This section describes how to install the plugin and get it working.


1. Upload the plugin files to the `/wp-content/plugins/woorewards` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Use the MyRewards screen to configure the plugin


== Frequently Asked Questions ==

= Is MyRewards free? =

Yes. The features listed under "Free points and rewards features for WooCommerce" are free, with no limit in time. A premium version adds more ways to earn points, more reward types, levels, referral tracking and more. You can test it free for 30 days.

= How do customers earn loyalty points? =

In the free version: for the money they spend, on their first order, on each order, when they refer a friend and when they review a product. You set the number of points for each.

= How do customers use their points? =

Two ways. With "points on cart", you set the value of a point and customers use their points as an immediate discount on the cart. Or MyRewards converts points into WooCommerce discount coupons automatically.

= Can I give points for orders placed before I installed MyRewards? =

Yes. MyRewards can give points for past orders.

= Can customers see their points balance? =

Yes. You can show customers the points they have, and show loyalty content on the cart and checkout pages.

= Can I add or remove points by hand? =

Yes. The customer management screen shows the points history of every customer and lets you add or subtract points.

= Does MyRewards work with WooCommerce HPOS? =

Yes, High-Performance Order Storage is supported.

= Is MyRewards translated? Does it work with WPML? =

MyRewards is compatible with WPML and is delivered with several translations.

= Does it work with WooCommerce Subscriptions? =

With the premium version: points for initial subscriptions and for renewals.

= I use another points and rewards plugin. Can I switch? =

The premium version includes a points import and export, including from other loyalty plugins.

= Can I set an expiration date on points? =

With the premium version: by inactivity, periodical or transactional.

= Where do I get help? =

On the wordpress.org support forum of the plugin, and in the [documentation](https://plugins.longwatchstudio.com/kbtopic/wr/).

= Can I customize WooRewards translations =

Yes. WooRewards includes several languages, but you can adapt them to your needs or add new languages.

For static sentences, WooRewards uses the translation system built into WordPress. Translation files can be easily edited using tools such as LocoTranslate.

Custom sentences can be translated using any plugin compatible with the WPML interface, such as Polylang or, of course, WPML itself.
See the (compatibility report)[https://wpml.org/plugin/woorewards/] by WPML.

== Screenshots ==

1. Points and Rewards System
2. Customers management
3. Points on Cart tool
4. Email configuration
5. Styling options

== Changelog ==

= 5.7.14 =
* Fix - Store API checkout requests without an "extensions" object were refused
* Fix - WooRewards emails prefer last order stored language since WPML fallback to default language without letting us know

= 5.7.13 =
* Fix - A reward's custom description remained in the default WPML language in the coupon
* Improvement - If user did not select a WPML preferred language, try to git from his last order
* MyRewards Pro :
    * Fix - Several missing WPML translations
    * Improvement - Customers list : each customer shows how many points expire next and when
    * Fix - The points expiry dates shown to customers now match the day the points actually expire
    * Fix - A points balance could become negative when transactional expiry followed an inactivity reset

= 5.7.12 - 2026-12-07 =
* Improvement - Block cart and checkout : the content set for the cart and checkout pages now shows under the order totals
* Improvement - Block cart and checkout : available reward coupons show as order summary rows with an Apply button
* MyRewards Pro :
    * Features - Block checkout : birthday field when a customer creates an account
    * Improvement - Block cart and checkout : the points the order will earn show as a totals line and follow every cart change
    * Fix - Block checkout : the birthday field asks for day and month on WooCommerce versions older than 11.2

= 5.7.11 - 2026-11-30 =
* Tag - WordPress tested up to 7.2
* Tag - WooCommerce tested up to 11.3
* Improvement - Improve onboarding and wizards
* Improvement - Giving points for past orders now asks for confirmation, shows how many customers are concerned, and sends no email unless you tick the option
* Fix - Points on cart : the Apply button now reacts to every change of the amount, not only to typing
* MyRewards Pro :
    * Features - On first launch, a prefilled Standard loyalty program wizard opens and tells you when the program is live
    * Improvement - The Loyalty and Rewards tab of My Account shows the points history, with an empty state for new customers
    * Improvement - Rewards created by the wizard get a customer-facing title
    * Fix - The Loyalty and Rewards tab of My Account no longer answers 404 after MyRewards Pro is reactivated
    * Fix - Free product popup on block cart and checkout : the Cancel and Apply buttons show their own labels instead of the popup title
    * Fix - REST API : the capability to read other customers' points is now honoured

= 5.7.10 =
* Improvement - less ajax query on admin pages
* Fix - CSS name conflict with third party plugins or themes

= 5.7.9 =
* Tag - WordPress tested up to 7.1
* Tag - WooCommerce 11.2
* MyRewards Pro :
    * Features - Offer free shipping per shipping method

= 5.7.8 =
* Tag - WooCommerce 10.9
* Improvement - Show points expiration conflicts in loyalty system edition UI

= 5.7.7 =
* Tag - WooCommerce 10.8
* Fix - inline mail content styling - emogrifier assets lookup
* Improvement - increase the points amount reference for small points value ratio on Points-on-cart display

= 5.7.6 =
* Tag - WordPress tested up to 7.0
* Fix - Coupon expiration dates in emails didn't use the local timezone.

= 5.7.5 =
* Tag - WooCommerce 10.7
* Fix - Point import
* Fix - Coupon reward edition missing field
* MyRewards Pro :
    * Features - Add product brand support for events, coupons, and point discounts

= 5.7.4 =
* Fix - Vulnerability ad9d6479-7107-4663-994c-4a07b91e0d99 — Arbitrary Content Deletion in MyRewards

= 5.7.3.1 =
* Tag - WooCommerce 10.6

= 5.7.3 =
* MyRewards Pro :
    * Feature - WooCommerce — My Account pages supports Elementor edition again
    * Feature - Extends points display options

= 5.7.2 =
* Feature - Reward description accept html
* Fix - Legacy cart page text inserts accept html

= 5.7.1 =
* Tag - WooCommerce 10.5
* Fix - Missing translations

= 5.7.0 =
* Fix - Vulnerability: Arbitrary Loyalty Rule Modification
* Dev - Full code review

= 5.6.1 =
* Fix - CusRev comments support
* Fix - Fix point history values to preserve thousand separator
* Update - User points history is more responsive
* Feature - Implements the French plural rule for formatting points based on the current locale

= 5.6.0 =
* Update - Embedded styling tool supports media query
* Feature - Add paging to User points history shortcode
* Dev - Add filter to force arbitrary price on free product
* Fix - Auto-apply coupon case sensitivity
* Fix - Edit WC React cart failed with points on cart
* Fix - Points-on-cart Coupon duplication in Order edition page after a status update

= 5.5.3 =
* Tag - WooCommerce 10.3
* Fix - Duplication Points-on-cart coupon on order edition

= 5.5.2 =
* Fix - supports php7.3 again

= 5.5.1 =
* Tag - WooCommerce 10.2
* Fix - Sponsorship origin with first order event
* MyRewards Pro :
	* Feature - new alternative to free product pricing to support plugin conflicts
	* Fix - Free product selector with Block version of wc cart/checkout

= 5.5.0 =
* Fix - Patchstack PSID 9ac113201d6c minor XSS vulnerability
* Fix - Referral link copy button on iOS
* Fix - Expiration due to inactivity on multisite

= 5.4.14 =
* Tag - Require PHP 7.3
* Tag - WooCommerce 9.9
* Fix - Duration: a const method modifies the value of the argument.
* Fix - Point discount block may display wrong
* Dev - PHP 8.4 support
* Dev - new filter 'lws_woorewards_order_sponsored_by'
* Tweak - responsive for Storefront theme

= 5.4.13.1 =
* Update - translation templates
* Improvement - dynamic order status list to test purchased product

= 5.4.13 =
* Tag - WordPress 6.8
* Tag - WooCommerce 9.8
* Fix - Order note translation
* Dev - new points changes hook
* MyRewards Pro :
	* Feature - New coupon edition tab about generation information
	* Fix - Delay reward redeem since wc needs more time to initialize now

= 5.4.12 =
* MyRewards Pro :
	* Fix - unlock reward popup redirection

= 5.4.11 =
* Dev - new hook
* MyRewards Pro :
	* Fix - Free product duplicated without discount on order again
	* Update - Facebook share URL for mobile
	* Feature - Show generated coupon code in reward popup

= 5.4.10 =
* Fix - language loading path

= 5.4.9 =
* Tag - WooCommerce 9.7
* Feature - new attributes for wr_available_coupons shortcode

= 5.4.8 =
* MyRewards Pro :
	* Fix - single free product reward with WC new cart bloc

= 5.4.7 =
* Tag - WooCommerce 9.6
* Update - translations
* Tweak - wc notice override for Points on cart
* MyRewards Pro :
	* Feature - new attributes for wr_available_rewards shortcode

= 5.4.6 =
* Fix - WordPress 6.7 Delay translation time

= 5.4.5 =
* Tag - WordPress 6.7
* Tag - WooCommerce 9.4

= 5.4.4 =
* Tweak - support third party plugin weak code
* Update - translations

= 5.4.3 =
* Dev - project managment
* Dev - language loading order
* MyRewards Pro :
	* Fix - add loyalty system buttons

= 5.4.2 =
* Fix - support of pending payment order status
* Dev - php8.2 - deprecated dynamic property

= 5.4.1 =
* Tag - WooCommerce 9.3
* Tweak - Support new WC Block UI checkout flow
* Dev - Fix some PHP 8.3 deprecated logs
* Fix - Cart API Schema

= 5.4.0 =
* Tag - WooCommerce 9.1
* Feature - Use Blocks UI for points on cart with the new WooCommerce Blocks cart/checkout
* MyRewards Pro :
	* Improvement - inline documentation
	* Fix - points reserve selector loading
	* Fix - Best level only unlocked with role rewards
	* Fix - point history display with custom point format
	* Dev - new package process
	* Tweak - test cart exists before testing coupon enable (third party support)

= 5.3.5.1 =
* Dev - Update asset AdminPanel 5.5.6

= 5.3.5 =
* Tag - WordPress 6.6

= 5.3.4 =
* Tag - WooCommerce 9.0
* Fix - Hidden option: referral backlink
* Fix - Cast errors depending on some php setup
* Update - Translations
* Fix - Event Cooldown rolling period bad datetime format
* Tweak - WooCommerce Cart/Checkout new Bloc layout inline documentation

= 5.3.3 =
* Tag - WooCommerce 8.9
* Tag - WordPress 6.5
* Tweak - Workaround for double points due to poorly coded HPOS support in third party plugins
* Update - Embed the new translation PHP file format

= 5.3.2 =
* Tag - WooCommerce 8.7
* Fix - Ignore malformed date of birth

= 5.3.1 =
* Tag - WooCommerce 8.6
* Fix - Broken Access Control vulnerability
* Tweak - PHP 8.2 deprecated
* Feature - Point earning method can include order fees in calculation
* Feature - attribute to show pointsoncart widget only if points
* MyRewards Pro :
	* Feature - Add new placeholders in points formulas

= 5.3.0 =
* Tag - WooCommerce 8.5
* Feature - Add customer origin option for First Order action
* Dev - Includes new user status on new sponsorship hook
* Dev - Support javascript strict mode for checklist controls
* MyRewards Pro :
	* Feature - Add new placeholders in points formulas

= 5.2.9 =
* MyRewards:
	* Tag - WooCommerce 8.4
	* Fix - points rounding on money spending
	* Fix - set blog id on points import, transactional expiry support
	* Fix - support for no order status selected for points earning
	* Improvement - points on cart more resilient to poor third party plugin
* MyRewards Pro :
	* Fix - wr_order_points_preview shortcode out of cart context
	* Improvement - documentation

= 5.2.8 =
* MyRewards:
	* Quality of life - Support <wbr> tag added by some content editors into shortcodes
	* Tweak - Support no order status to trigger order computing
* MyRewards Pro :
	* Feature - new API routes for badge data
	* Fix - cart point preview update when placed multiple times into a same page
	* Feature - new option to set if free products give points or not
	* Fix - Reading of wr_next_level_points shortcode currency attribute
	* Fix - point formating bug on currency singular/plural switch

= 5.2.7 =
* MyRewards Pro :
	* Fix - Bug on loyalty system copy action

= 5.2.6 =
* MyRewards :
	* Tag - WordPress 6.4
	* Tag - WooCommerce 8.3
	* Feature - HPOS Order bulk action list - force points computing action
	* Fix - Use WooRewards without WooCommerce
	* Tweak - shortcode attribute example
	* Improvement - Foldable shortcode attributes descriptions
* MyRewards Pro :
	* Feature - HPOS Order bulk action list - add points removing action
	* Improvement - More detailed style in new reward email

= 5.2.5 =
* MyRewards :
	* Feature - Restrict points on cart to product categories
	* Feature - Support for `Individual Use Solver for WooCommerce Coupons` plugin
	* Feature - New option `showcurrency` for `pointsbalance` shortcode
	* Feature - New option `layout` for `wr_referral_link` shortcode
	* Fix - let add points on cart buttons enabled if no discount applied
* MyRewards Pro :
	* Fix - Singular point display name saving
	* Fix - Shortcode `wr_order_points_preview` bug when several free product coupons on cart
	* Dev - refactor user birthday event

= 5.2.4 =
* MyRewards :
	* Tag - WooCommerce 8.1
* MyRewards Pro :
	* Feature - Display points as a float value by shifting digits
	* Fix - WooCommerce only accept plain text on thanks page

= 5.2.3 =
* Fix - User point history sort with some date format
* Fix - Loyalty System Order notes metabox update
* Fix - German translation
* Feature - WCML Support

= 5.2.2.1 =
* Fix - scalar/array issue on order refund

= 5.2.2 =
* MyRewards :
	* Tag - WordPress 6.3
	* Tag - WooCommerce 8.0
	* Feature - Process past order in WooCommerce order page bulk action
* MyRewards Pro :
	* Improvement - add a link between email sponsorship styling and settings in UI

= 5.2.1 =
* MyRewards :
	* Optimization - User's order count request
	* Feature - log time as tooltip over user history date cell in admin part.
* MyRewards Pro :
	* Feature - Custom reward new options
	* Fix - Remove WooCommerce logs about feature enabled for unknown plugin
	* Fix - Missing table wp_lws_wr_tinyurls

= 5.2.0 =
* Upgrades - WooCommerce HPOS supported.

= 5.1.0 =
* MyRewards Pro :
	* Feature - Generated coupon usage limit field
	* Tweak - rename permanent setting to exclusive reward

= 5.0.12 =
* Features - Allow apply coupon button from outside the cart
* Fix - Prevent losing my-account page if rules are re-written from a user without role

= 5.0.11 =
* Fix - No round up of points when threshold effect off
* Tweak - Dokan support, generate coupon with `Enable for all vendors` 'On' by default

= 5.0.10 =
* Tag - WooCommerce 7.8
* MyRewards :
	* Features - Set reason for points import
* MyRewards Pro :
	* Features - Select different image sizes for reward thumbnails
	* Features - Button label option in shortcode 'wr_available_rewards'

= 5.0.9.2 =
* Fix - Social share button styling
* Fix - Import Loyalty system choice loading

= 5.0.9 =
* MyRewards :
	* Features - Import/Export points moved to free version
	* Features - Support for 'Coupon Individual-use Solver for WooCommerce' plugin
	* Upgrades - New documentation links
	* Fix - Loyalty mode not switched in wizard
	* Fix - price format for Points on cart display
	* Fix - Default user points column mix-up
* MyRewards Pro :
	* Features - Order count filtered by order status in events
	* Fix - Cooldown settings hidden in achievement
	* Upgrades - New documentation links

= 5.0.8 =
* MyRewards :
	* Tag - WordPress 6.2
	* Tag - WooCommerce 7.6
	* Fix - Bug on get points with cache protect (raised by addon: points-sync)
* MyRewards Pro :
	* Tweak - translations and naming, sponsor becomes referral
	* Features - REST API permissions per user capabilities

= 5.0.7 =
* MyRewards Pro :
	* Minor fix - Referral wizard, points on referral first order

= 5.0.6 =
* MyRewards :
	* Tag - WooCommerce 7.5
* MyRewards Pro :
	* Feature - Permanent-coupon override can be limited to the points and rewards systems it belongs to
	* Feature - Free product coupon can be permanent
	* Feature - Free product coupon can grant free shipping
	* Improvement - Shortcode Style [wr_available_rewards], [wr_available_coupons]

= 5.0.5 =
* Fix - border style option pattern control

= 5.0.4 =
* Fix - hide order note from comments
* Improve - New styling options

= 5.0.3 =
* Fix - wp_redirect called too soon

= 5.0.2 =
* Improvement - move loyalty system order notes in its own metabox
* Fix - Points Export button not working
* Tag - WooCommerce 7.4

= 5.0.1 =
* Quick fix - undefined wp_cache_flush_group

= 5.0.0 =
* MyRewards :
	* New administration interface
	* New starting page with documentation
	* New feature - give points for referral orders
	* New feature - give points for money spent by referees
	* New feature - Referral Link display
	* New feature - Styling options for front-end display
	* New feature - List to display existing referrals
	* Tag - WooCommerce 7.3
	* Reworked Wizard
* MyRewards Pro :
	* New administration interface
	* UX improvements and better page organization
	* New feature - Styling options for front-end display
	* New feature - Display custom content on products archives
	* New feature - Display custom content on product pages
	* New feature - Place an order : Add max order amount restriction
	* Improvement - Reworked Wizard
	* Improvement - Achievements interface reworked
	* Improvement - Add order notes regarding points earned
	* Improvement - Free product reward : Use custom description if set
	* Improvement - Achievements : Possibility to create badges directly
	* Improvement - Delete user data : Also deletes referral information
	* Bugfix - Repeated clicks on unlock buttons leading to extra reward generation
	* Bugfix - Transactional points expiration shortcode
	* Dev - Referrals event type name changed

== Upgrade Notice ==

= 5.7.13 =
MyRewards Pro shows the real points expiry dates to customers and in the customers list, and no longer lets a balance go negative after an inactivity reset.

= 5.7.12 =
MyRewards content, reward coupons and points preview now show in the WooCommerce block cart and checkout.

= 5.7.11 =
Giving points for past orders now asks for confirmation and sends no email by default.

= 4.0 =
New backend

= 3.0 =
Totally reworked plugin

= 2.3 =
New feature : Attribute points on orders