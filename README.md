# 🧾 Laravel Payment API Test

## 📘 Overview
This project implements a single API endpoint to **mark an order as paid** and update the associated user's points in one transactional step.

It demonstrates:
- Validation
- Transaction safety
- Error handling
- Clean architecture (Controller → Service → Resource)

---

## ⚙️ Endpoint

**POST** `/payment/pay_order`

---

## Business Logic Summary

This endpoint performs the following:

1. Checks if the order status is `"pending"`, otherwise returns an error.
2. Marks the order as “paid”.
3. Adds points to the related user equal to the order’s total price.
4. If the order total ≥ **100**, adds **10 bonus points**.
5. Returns the updated order and user data.
6. The entire operation runs within a **database transaction** to ensure data consistency.


## Setup Instructions
1- Install dependencies
``` 
composer install
```
2- Copy environment file
``` 
cp .env.example .env
```
3- Run migrations (uses SQLite for simplicity)
``` 
php artisan migrate
```
4- Seed initial data
``` 
php artisan db:seed
```
 This seeds 2 users and 20 orders per user.

5- Start the local server
``` 
php artisan serve
```

## Testing the API
You can test the endpoint using Postman, cURL, or any REST client.

### Example cURL:
``` 
curl -X POST http://127.0.0.1:8000/payment/pay_order \
-H "Content-Type: application/json" \
-d '{"user_id":1,"order_id":1}'
```


### Payload :

```
{
  "user_id": 1,
  "order_id": 1
}
```

### Example Response :

```
{
 "order": {
    "id": 1,
    "user_id": 1,
    "total_price": 273,
    "status": "paid"
   },
 "user": {
    "id": 1,
    "name": "Pete Dietrich",
    "email": "vernon24@example.org",
    "points": 510
  }
}
```
