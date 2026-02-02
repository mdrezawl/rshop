# Affiliate System Implementation

## Overview
A comprehensive affiliate marketing system has been added to your Laravel e-commerce application. Affiliates can register, get unique product links, track their earnings, and request payouts.

## Features Implemented

### 1. Database Structure
- **affiliates** - Stores affiliate user information, commission rates, and earnings
- **affiliate_clicks** - Tracks when users click on affiliate links
- **affiliate_commissions** - Records commissions earned from orders
- **affiliate_payouts** - Manages payout requests and transactions
- **orders** - Updated with affiliate_id and affiliate_code columns

### 2. Models Created
- `Affiliate` - Main affiliate model with helper methods
- `AffiliateClick` - Tracks click events
- `AffiliateCommission` - Manages commission records
- `AffiliatePayout` - Handles payout requests

### 3. Controllers

#### Affiliate Dashboard Controller (`AffiliateDashboardController`)
**Routes:** `/affiliate/*`
- Registration: `/affiliate/register`
- Dashboard: `/affiliate/dashboard`
- Commissions: `/affiliate/commissions`
- Product Links: `/affiliate/links`
- Payouts: `/affiliate/payouts`
- Settings: `/affiliate/settings`

#### Admin Affiliate Controller (`AffiliateController`)
**Routes:** `/admin/affiliates/*`
- List affiliates: `/admin/affiliates`
- View affiliate details: `/admin/affiliates/{id}`
- Manage commissions: `/admin/affiliates/commissions/list`
- Process payouts: `/admin/affiliates/payouts/list`
- Settings: `/admin/affiliates/settings/edit`

### 4. Affiliate Service
`AffiliateService` handles:
- Processing order commissions
- Approving commissions when orders are confirmed
- Cancelling commissions when orders are cancelled

### 5. Middleware
`TrackAffiliateClick` - Automatically tracks affiliate clicks and stores affiliate code in session

## How It Works

### For Affiliates:

1. **Registration**
   - User registers as an affiliate at `/affiliate/register`
   - Gets a unique 8-character affiliate code (e.g., "ABC12XYZ")
   - Status is "pending" until admin approves

2. **Getting Affiliate Links**
   - Visit `/affiliate/links` to browse products
   - Each product has a unique affiliate link with their code
   - Example: `https://yoursite.com/product/product-slug?ref=ABC12XYZ`

3. **Tracking**
   - When someone clicks the link, a click is recorded
   - Affiliate code is stored in session for 30 days
   - If they make a purchase, commission is calculated

4. **Earnings**
   - Commission is calculated based on order total
   - Status: Pending → Approved → Paid
   - View all earnings in dashboard

5. **Payouts**
   - Request payout when balance reaches minimum ($50)
   - Admin processes the payout
   - Track payout history

### For Admin:

1. **Approve Affiliates**
   - View pending applications at `/admin/affiliates`
   - Approve or reject applications
   - Set custom commission rates per affiliate

2. **Manage Commissions**
   - View all commissions at `/admin/affiliates/commissions/list`
   - Approve or cancel commissions
   - Filter by status (pending, approved, paid, cancelled)

3. **Process Payouts**
   - View payout requests at `/admin/affiliates/payouts/list`
   - Process or reject payouts
   - Add transaction IDs for tracking

4. **Settings**
   - Set default commission rate
   - Set minimum payout amount
   - Configure cookie duration

## Commission Flow

1. **User clicks affiliate link** → Click is tracked
2. **User makes purchase** → Commission is created with "pending" status
3. **Order is confirmed/paid** → Commission is "approved" and added to affiliate earnings
4. **Affiliate requests payout** → Payout request is created
5. **Admin processes payout** → Commission status changes to "paid"

## Dashboard Features

### Affiliate Dashboard Shows:
- Total earnings
- Pending earnings (not yet paid)
- Paid earnings
- Total clicks
- Total conversions
- Conversion rate
- Monthly earnings chart
- Top performing products
- Recent commissions

### Admin Dashboard Shows:
- Total affiliates
- Active affiliates
- Pending applications
- Total commissions paid
- Pending payouts

## API Endpoints

### Affiliate Routes
```
GET  /affiliate/register          - Show registration form
POST /affiliate/register          - Submit registration
GET  /affiliate/dashboard         - View dashboard
GET  /affiliate/commissions       - View commissions
GET  /affiliate/links             - Browse products for links
GET  /affiliate/payouts           - View payouts
POST /affiliate/payouts/request   - Request payout
GET  /affiliate/settings          - View settings
PUT  /affiliate/settings          - Update settings
```

### Admin Routes
```
GET  /admin/affiliates                      - List all affiliates
GET  /admin/affiliates/{id}                 - View affiliate details
POST /admin/affiliates/{id}/status          - Update affiliate status
POST /admin/affiliates/{id}/commission-rate - Update commission rate
GET  /admin/affiliates/commissions/list     - List all commissions
POST /admin/affiliates/commissions/{id}/approve - Approve commission
POST /admin/affiliates/commissions/{id}/cancel  - Cancel commission
GET  /admin/affiliates/payouts/list         - List all payouts
POST /admin/affiliates/payouts/{id}/process - Process payout
POST /admin/affiliates/payouts/{id}/reject  - Reject payout
GET  /admin/affiliates/settings/edit        - View settings
POST /admin/affiliates/settings             - Update settings
```

## Configuration

### Default Settings
- Default commission rate: 10%
- Minimum payout amount: $50
- Cookie duration: 30 days
- Affiliate code length: 8 characters

### Customization
You can customize these settings in the admin panel at `/admin/affiliates/settings/edit`

## Next Steps

### Views to Create
You'll need to create Blade templates for:
1. `/resources/views/affiliate/register.blade.php`
2. `/resources/views/affiliate/dashboard.blade.php`
3. `/resources/views/affiliate/commissions.blade.php`
4. `/resources/views/affiliate/links.blade.php`
5. `/resources/views/affiliate/payouts.blade.php`
6. `/resources/views/affiliate/settings.blade.php`
7. `/resources/views/admin/affiliates/index.blade.php`
8. `/resources/views/admin/affiliates/show.blade.php`
9. `/resources/views/admin/affiliates/commissions.blade.php`
10. `/resources/views/admin/affiliates/payouts.blade.php`
11. `/resources/views/admin/affiliates/settings.blade.php`

### Additional Features You Can Add
- Email notifications for affiliate approval
- Email notifications for commission approval
- Email notifications for payout processing
- Affiliate referral links for the homepage
- Affiliate marketing materials (banners, images)
- Tiered commission rates based on performance
- Recurring commissions for subscription products
- Affiliate leaderboard
- Custom affiliate landing pages

## Testing

To test the affiliate system:
1. Register a new user account
2. Apply to become an affiliate at `/affiliate/register`
3. Login as admin and approve the affiliate
4. Get your affiliate link from `/affiliate/links`
5. Open the link in an incognito window
6. Make a test purchase
7. Check the affiliate dashboard to see the commission

## Database Migrations

All migrations have been run successfully:
- ✅ create_affiliates_table
- ✅ create_affiliate_clicks_table
- ✅ create_affiliate_commissions_table
- ✅ create_affiliate_payouts_table
- ✅ add_affiliate_to_orders_table

## Files Created

### Models
- app/Models/Affiliate.php
- app/Models/AffiliateClick.php
- app/Models/AffiliateCommission.php
- app/Models/AffiliatePayout.php

### Controllers
- app/Http/Controllers/Affiliate/AffiliateDashboardController.php
- app/Http/Controllers/Admin/AffiliateController.php

### Services
- app/Services/AffiliateService.php

### Middleware
- app/Http/Middleware/TrackAffiliateClick.php

### Routes
- routes/affiliate.php

### Migrations
- database/migrations/2026_02_01_000001_create_affiliates_table.php
- database/migrations/2026_02_01_000002_create_affiliate_clicks_table.php
- database/migrations/2026_02_01_000003_create_affiliate_commissions_table.php
- database/migrations/2026_02_01_000004_create_affiliate_payouts_table.php
- database/migrations/2026_02_01_000005_add_affiliate_to_orders_table.php

## Modified Files
- app/Models/User.php - Added affiliate relationship
- app/Http/Controllers/CheckoutController.php - Added affiliate tracking
- app/Http/Kernel.php - Added TrackAffiliateClick middleware
- routes/web.php - Added affiliate routes include

---

**Status:** ✅ Backend implementation complete. Views need to be created for the frontend.
