=== WP Idoxxy ===
Contributors: Kamil Tonkowicz
Tags: idoxxy, durable medium, woocommerce, user registration, compliance, documents
Requires at least: 5.0
Tested up to: 6.0
Stable tag: 1.0.0
License: GPL-2.0+
License URI: http://www.gnu.org/licenses/gpl-2.0.txt

Integrates WordPress and WooCommerce with the Idoxxy durable medium service.

== Description ==

The WP Idoxxy plugin integrates your WordPress site with the Idoxxy.com durable medium service. Its main function is to automatically and manually manage the assignment of WordPress users to customer groups defined in your Idoxxy panel. This ensures that your users are assigned to the correct groups, which have access to specific documents (e.g., terms of service, contracts) on a durable medium.

**Core Features:**

*   **Automatic Group Assignment:** Automatically assign new users or WooCommerce customers to one or more Idoxxy groups based on flexible rules.
*   **Path-Based Rules:** Assign users to different groups depending on the registration form they used (e.g., newsletter signup vs. site registration).
*   **Manual Management:** Manage group assignments directly from the WordPress admin area.
*   **User Profile Integration:** View and edit the Idoxxy groups for any user directly on their profile page.
*   **Bulk Actions:** Add multiple users to an Idoxxy group at once from the WordPress users list.
*   **WooCommerce Integration:** Triggers group assignment when a customer completes a new order.

== Installation ==

1.  Upload the `wp-idoxxy` directory to the `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  Go to **Settings > WP Idoxxy** to configure the plugin.

== Configuration ==

After activating the plugin, navigate to its configuration panel at **Settings > WP Idoxxy**.

1.  **API Key:** This is the most important field. You must paste your API key generated from your Idoxxy.com panel. The plugin will not function without a valid key.
2.  **Path-Based Group Assignment:** This feature allows you to assign users to different groups based on which registration form they used. 
    *   **Configuration:** In the settings, find the "Path-Based Group Assignment" section. You can dynamically create rules using the "Add Mapping" button. Each rule consists of a "Path Key" (a unique text identifier, e.g., `newsletter`) and a multi-select list of Idoxxy groups.
    *   **Form Modification:** In the registration form the rule should apply to, you must add a hidden field named `idoxxy_path` with a value matching the key. Example: `<input type="hidden" name="idoxxy_path" value="newsletter">`.
3.  **Default Automatic Group Assignment (Fallback):** If a registration or order process does not include an `idoxxy_path` key, the plugin will use the default settings. You can select fallback groups for standard user registrations and for new WooCommerce orders.

== Changelog ==

= 1.0.0 =
* Initial release.

