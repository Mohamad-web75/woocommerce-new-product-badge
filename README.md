# WooCommerce New Product Badge

This snippet adds a **"New" badge** to WooCommerce products that were recently published.

If a product was created within the last **15 days**, a badge will appear on the shop page.

## Hook Used

woocommerce_before_shop_loop_item_title

However, this logic can be used in **any WordPress hook** depending on where you want to display the badge.

## Educational Point

This snippet demonstrates how developers can use **timestamps** to check:

- Product publish date
- Post publish date
- Product update date
- Post update date

By comparing the publish or update time with the current time (`time()`), we can dynamically add custom features to a website.

For example:

- Show "New Product" badges
- Highlight recently updated posts
- Show special labels for fresh content
- Add dynamic UI elements based on publish dates

This technique works for:

- WooCommerce products
- WordPress posts
- Custom post types

## Customization

You can change how long a product is considered new:

```php
$new_product_days = 15;
```

## Technologies

- WordPress
- WooCommerce
- PHP