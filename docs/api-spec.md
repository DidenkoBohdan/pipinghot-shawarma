# API Specification

Base local: `http://shawarma-cms.local/wp-json`
Base staging: `https://cms-staging.pipinghotshawarma.com/wp-json`
Base production: `https://cms.pipinghotshawarma.com/wp-json`
Namespace: `/shawarma/v1`

## GET /shawarma/v1/menu

Purpose: get public menu.

Response example:
```json
{
  "categories": [{ "id": 10, "name": "Shawarma", "slug": "shawarma" }],
  "dishes": [{
    "id": 101,
    "slug": "chicken-shawarma",
    "name": "Chicken Shawarma",
    "description": "Chicken, vegetables, garlic sauce",
    "price": 9.99,
    "currency": "USD",
    "image": "https://...",
    "categoryIds": [10],
    "available": true,
    "options": { "size": ["Regular", "Large"], "spice": ["Mild", "Medium", "Hot"] },
    "addons": [{ "id": "extra-meat", "label": "Extra meat", "price": 2.5 }]
  }]
}
```

## GET /shawarma/v1/slots

Request: `GET /wp-json/shawarma/v1/slots?date=2026-07-15`

Response:
```json
{
  "date": "2026-07-15",
  "slots": [
    { "time": "11:00", "available": true, "remaining": 4 },
    { "time": "12:00", "available": false, "remaining": 0 }
  ]
}
```

## POST /shawarma/v1/orders

Body:
```json
{
  "customer": { "name": "John Doe", "phone": "+15095551234", "email": "john@example.com" },
  "pickup": { "date": "2026-07-15", "time": "12:30" },
  "items": [{
    "dishId": 101,
    "quantity": 2,
    "options": { "size": "Large", "spice": "Hot" },
    "addons": ["extra-meat"],
    "notes": "No onions"
  }],
  "notes": "Please call when ready"
}
```

Success:
```json
{
  "orderId": 1234,
  "orderNumber": "PH-1234",
  "status": "new",
  "pickup": { "date": "2026-07-15", "time": "12:30" },
  "total": 24.48
}
```

Error:
```json
{ "code": "invalid_slot", "message": "Selected pickup time is no longer available." }
```

## GET /shawarma/v1/orders/{id}/status

Return only safe public status, not full customer data.

## Backend validation

Backend must check required fields, sanitize customer data, validate dish IDs, recalculate price from WordPress dish data, validate pickup date/time, reject unavailable dishes and invalid quantities.
