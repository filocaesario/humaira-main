# TODO: Add Reviews, Ratings, Discounts, and Promotions

## 1. Database Migrations
- [x] Create migration for reviews table (product_id, user_id, rating, comment, timestamps)
- [x] Create migration for discounts table (name, type (percentage/fixed), value, start_date, end_date, product_id nullable, category_id nullable, active)
- [x] Create migration for promotions table (name, description, discount_id, start_date, end_date, active)

## 2. Models
- [x] Create Review model with relations to Product and User
- [x] Create Discount model with relations to Product/Category
- [x] Create Promotion model with relation to Discount
- [x] Update Product model: add reviews/discounts relations, averageRating/getActiveDiscount/getDiscountedPrice accessors
- [x] Update Order model: add discount relation if needed

## 3. Controllers
- [x] Create ReviewController (customer: store, admin: index/destroy)
- [x] Create DiscountController (admin CRUD)
- [x] Create PromotionController (admin CRUD)
- [ ] Update CartController: apply discounts/promotions
- [ ] Update OrderController: apply discounts/promotions, show reviews

## 4. Views
- [x] Update menu.blade.php: display average rating for products
- [ ] Update cart.blade.php: show applied discounts, promo codes
- [x] Update order_show.blade.php: add review form for completed orders
- [ ] Create admin views for discounts and promotions management

## 5. Routes
- [x] Add routes for reviews (customer store, admin manage)
- [x] Add routes for discounts and promotions (admin CRUD)

## 6. Testing and Seeding
- [x] Run migrations
- [x] Create seeders for sample reviews, discounts, promotions
- [ ] Test functionality: add review, apply discount, view ratings
