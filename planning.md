# WordPress/WooCommerce Idoxxy Integration Plugin

## 1. Project Overview

This document outlines the plan for creating a WordPress/WooCommerce plugin to integrate with the Idoxxy durable medium service. The plugin will send information about new users and customers to Idoxxy to ensure they receive necessary legal documents, such as terms of service and commercial terms.

## 2. Core Features

*   **New User Registration:** Automatically send new user data to Idoxxy upon registration.
*   **WooCommerce Order Creation:** Automatically send customer and order data to Idoxxy upon a new order.
*   **Admin Configuration:** Provide a settings page in the WordPress admin to configure Idoxxy API credentials and other settings.
*   **Logging:** Keep a log of all interactions with the Idoxxy API for debugging and auditing purposes.
*   **Error Handling:** Implement robust error handling to manage API connection issues and other potential problems.

## 3. Use Cases

### 3.1. New User Registration

*   **Scenario:** A new user registers for an account on the WordPress site.
*   **Action:**
    1.  The plugin captures the user's registration data (e.g., name, email).
    2.  The plugin makes an API call to the Idoxxy service, sending the user's data and specifying the required documents (e.g., "Terms of Service").
    3.  Idoxxy sends the documents to the user.
    4.  The plugin logs the transaction.

### 3.2. WooCommerce Guest Purchase

*   **Scenario:** A guest user makes a purchase through WooCommerce.
*   **Action:**
    1.  The plugin captures the customer's data from the order (e.g., name, email, items purchased).
    2.  The plugin makes an API call to Idoxxy, sending the customer's data and specifying the required documents (e.g., "Commercial Terms," "Terms of Sale").
    3.  Idoxxy sends the documents to the customer.
    4.  The plugin logs the transaction.

### 3.3. WooCommerce Registered User Purchase

*   **Scenario:** A registered user makes a purchase through WooCommerce.
*   **Action:**
    1.  The plugin captures the customer's data from the order.
    2.  The plugin checks if the user has already received the required documents.
    3.  If the user has not received the documents, the plugin makes an API call to Idoxxy.
    4.  Idoxxy sends the documents to the customer.
    5.  The plugin logs the transaction.

## 4. Development Steps

### Step 1: Project Scaffolding

*   Create the main plugin file (e.g., `wp-idoxxy.php`).
*   Create the directory structure for the plugin:
    *   `/includes` for core PHP files.
    *   `/admin` for admin-related files.
    *   `/languages` for translation files.

### Step 2: Idoxxy API Integration

*   Create a PHP class (`Idoxxy_API_Client`) to handle all communication with the Idoxxy API.
*   Implement methods for:
    *   Authenticating with the API.
    *   Sending user/customer data.
    *   Handling API responses and errors.
*   Use the provided Swagger documentation to define the API endpoints and data structures.

### Step 3: WooCommerce and WordPress Integration

*   Create a class (`Idoxxy_Integration`) to handle the integration logic.
*   Use WordPress hooks to trigger actions:
    *   `user_register` for new user registration.
    *   `woocommerce_new_order` for new WooCommerce orders.
*   In the hooked functions, gather the necessary data and call the `Idoxxy_API_Client` to send it to Idoxxy.

### Step 4: Admin Interface

*   Create a class (`Idoxxy_Admin`) to build the admin settings page.
*   Use the WordPress Settings API to create fields for:
    *   Idoxxy API Key
    *   Idoxxy API Secret
    *   Document IDs for different scenarios (e.g., new user, new order).
*   Sanitize and save the settings.

### Step 5: Logging and Error Handling

*   Implement a logging class (`Idoxxy_Logger`) to write logs to a custom log file or the WordPress debug log.
*   Wrap all API calls in `try...catch` blocks to handle exceptions gracefully.
*   Provide informative error messages to the admin.

### Step 6: Testing

*   **Unit Tests:** Use PHPUnit to test individual classes and methods (e.g., the `Idoxxy_API_Client`).
*   **Integration Tests:** Manually test the end-to-end workflow:
    1.  Register a new user.
    2.  Create a new order (guest and registered user).
    3.  Verify that the data is sent to Idoxxy and the documents are received.

### Step 7: Documentation

*   Create a `README.md` file with:
    *   Installation instructions.
    *   Configuration instructions.
    *   A description of the plugin's functionality.
    *   Information on how to view logs and troubleshoot issues.

## 5. Idoxxy API Swagger

*I will add the swagger documentation here once you provide it.*
