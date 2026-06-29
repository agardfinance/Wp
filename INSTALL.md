# TemuShop — Installation Guide

## Quick Install (Recommended)

1. **Upload the theme**
   - Go to **Appearance → Themes → Add New → Upload Theme**
   - Choose `temushop.zip` and click **Install Now**
   - Click **Activate**

2. **The setup wizard launches automatically**
   - After activation you will be redirected to **Appearance → TemuShop Setup**
   - Follow the 4-step wizard:
     - **Step 1 – Welcome**: Overview of features
     - **Step 2 – Plugins**: Install WooCommerce (required) and optional plugins
     - **Step 3 – Demo Content**: One-click import of 50+ products, 8 categories, pages & menus
     - **Step 4 – Finish**: Links to Customizer, Products, and WooCommerce settings

3. **Done!** Visit your site to see the Temu-style storefront.

---

## Manual Install

If you prefer to skip the wizard:

### 1. Install WooCommerce
Plugins → Add New → search "WooCommerce" → Install & Activate

### 2. Create Required Pages
WooCommerce → Status → Tools → "Create default WooCommerce pages"

### 3. Set Homepage
Settings → Reading → set "Front page displays" to a **Static page** → choose **Home**

### 4. Import Demo Products (optional)
Go to **Appearance → TemuShop Setup → Demo Content** and click **Install Demo Content**

### 5. Configure Menus
Appearance → Menus → create a menu and assign it to the **Primary Menu** location

---

## Customization

Open **Appearance → Customize** to adjust:

| Setting | Location |
|---|---|
| Brand colors | TemuShop → Colors |
| Logo & site title | Site Identity |
| Header layout | TemuShop → Header |
| Flash sale timer | TemuShop → Flash Sale |
| Footer widgets | Widgets |
| Homepage sections | TemuShop → Homepage |

---

## Requirements

| Requirement | Version |
|---|---|
| WordPress | 5.8+ |
| WooCommerce | 3.0+ |
| PHP | 7.4+ |
| MySQL | 5.6+ |

---

## File Structure

```
temushop/
├── style.css                    # Theme header + all CSS
├── functions.php                # Theme setup, hooks, widgets
├── header.php                   # Sticky header, search, cart
├── footer.php                   # Footer, newsletter
├── sidebar.php                  # Shop filter sidebar
├── index.php                    # Fallback template
├── 404.php                      # 404 page
├── inc/
│   └── admin/
│       ├── class-setup-wizard.php   # Setup wizard UI
│       └── class-demo-importer.php  # Demo content importer
├── assets/
│   ├── css/
│   │   └── wizard.css           # Wizard styles
│   └── js/
│       ├── theme.js             # Main JS (timers, AJAX, etc.)
│       └── wizard.js            # Wizard JS
├── woocommerce/
│   ├── archive-product.php      # Shop grid page
│   ├── content-product.php      # Product card
│   ├── single-product.php       # Product detail page
│   ├── cart/cart.php            # Cart page
│   └── checkout/form-checkout.php  # Checkout page
├── template-parts/
│   ├── hero-banner.php          # Homepage hero
│   └── flash-sale.php          # Flash sale countdown section
└── page-templates/
    └── home.php                 # Full homepage template
```

---

## Support

For questions or issues, open an issue on GitHub or contact the theme author.
