# API Documentation

## Authentication

### Login
**POST** `/api/login`
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "role": "admin",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  },
  "token": "1|abcdefghijklmnopqrstuvwxyz",
  "token_type": "Bearer"
}
```

### Logout
**POST** `/api/logout`
*Requires authentication*

**Response:**
```json
{
  "message": "Logged out successfully"
}
```

### Get User
**GET** `/api/user`
*Requires authentication*

**Response:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "user@example.com",
  "role": "admin",
  "created_at": "2023-01-01T00:00:00.000000Z",
  "updated_at": "2023-01-01T00:00:00.000000Z"
}
```

## Products

### Get All Products
**GET** `/api/produk`

**Response:**
```json
[
  {
    "id": 1,
    "nama": "Product Name",
    "kategori": "Category",
    "stok": 100,
    "harga": "15000.00",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
]
```

### Create Product
**POST** `/api/produk`
*Admin only*

**Request:**
```json
{
  "nama": "Product Name",
  "kategori": "Category",
  "stok": 100,
  "harga": 15000
}
```

### Get Product
**GET** `/api/produk/{id}`

### Update Product
**PUT** `/api/produk/{id}`
*Admin only*

### Delete Product
**DELETE** `/api/produk/{id}`
*Admin only*

## Transactions

### Get All Transactions
**GET** `/api/transaksi`

**Response:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "total": "150000.00",
      "bayar": "200000.00",
      "kembalian": "50000.00",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z",
      "user": {
        "id": 1,
        "name": "Cashier Name",
        "email": "cashier@example.com",
        "role": "kasir"
      },
      "details": [
        {
          "id": 1,
          "transaksi_id": 1,
          "produk_id": 1,
          "jumlah": 10,
          "subtotal": "150000.00",
          "created_at": "2023-01-01T00:00:00.000000Z",
          "updated_at": "2023-01-01T00:00:00.000000Z",
          "produk": {
            "id": 1,
            "nama": "Product Name",
            "kategori": "Category",
            "stok": 90,
            "harga": "15000.00"
          }
        }
      ]
    }
  ],
  "first_page_url": "...",
  "from": 1,
  "last_page": 1,
  "last_page_url": "...",
  "links": [...],
  "next_page_url": null,
  "path": "...",
  "per_page": 10,
  "prev_page_url": null,
  "to": 1,
  "total": 1
}
```

### Create Transaction
**POST** `/api/transaksi`

**Request:**
```json
{
  "items": [
    {
      "produk_id": 1,
      "jumlah": 2
    }
  ],
  "bayar": 50000
}
```

### Get Transaction
**GET** `/api/transaksi/{id}`

### Delete Transaction
**DELETE** `/api/transaksi/{id}`
*Admin only*

## Reports
*Admin only*

### Transaction Report
**GET** `/api/report/transaction?start_date=2023-01-01&end_date=2023-12-31`

### Sales Report
**GET** `/api/report/sales?start_date=2023-01-01&end_date=2023-12-31`

### Best Selling Products
**GET** `/api/report/best-selling?limit=10&start_date=2023-01-01&end_date=2023-12-31`

### Low Stock Products
**GET** `/api/report/low-stock?threshold=10`