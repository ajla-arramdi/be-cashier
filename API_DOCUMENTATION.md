# API Documentation - Warung Madura

## Authentication

### Login
- **URL**: `/api/login`
- **Method**: `POST`
- **Auth required**: No
- **Data constraints**:
  ```json
  {
    "email": "[valid email address]",
    "password": "[password in plain text]"
  }
  ```
- **Success Response**:
  ```json
  {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin",
      "email_verified_at": null,
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz",
    "token_type": "Bearer"
  }
  ```

### Logout
- **URL**: `/api/logout`
- **Method**: `POST`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  {
    "message": "Logged out successfully"
  }
  ```

### Get User Details
- **URL**: `/api/user`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "role": "admin",
    "email_verified_at": null,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
  ```

## Products

### Get All Products
- **URL**: `/api/produk`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  [
    {
      "id": 1,
      "nama": "Product 1",
      "kategori": "Category 1",
      "stok": 100,
      "harga": "15000.00",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  ]
  ```

### Get Product by ID
- **URL**: `/api/produk/{id}`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  {
    "id": 1,
    "nama": "Product 1",
    "kategori": "Category 1",
    "stok": 100,
    "harga": "15000.00",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
  ```

### Create Product (Admin only)
- **URL**: `/api/produk`
- **Method**: `POST`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Data constraints**:
  ```json
  {
    "nama": "[product name]",
    "kategori": "[category - optional]",
    "stok": "[stock quantity - integer]",
    "harga": "[price - decimal]"
  }
  ```
- **Success Response**:
  ```json
  {
    "message": "Produk berhasil ditambahkan",
    "data": {
      "nama": "New Product",
      "kategori": "Category 1",
      "stok": 50,
      "harga": "25000.00",
      "updated_at": "2023-01-01T00:00:00.000000Z",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "id": 2
    }
  }
  ```

### Update Product (Admin only)
- **URL**: `/api/produk/{id}`
- **Method**: `PUT`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Data constraints**:
  ```json
  {
    "nama": "[product name - optional]",
    "kategori": "[category - optional]",
    "stok": "[stock quantity - optional, integer]",
    "harga": "[price - optional, decimal]"
  }
  ```
- **Success Response**:
  ```json
  {
    "message": "Produk berhasil diperbarui",
    "data": {
      "id": 1,
      "nama": "Updated Product",
      "kategori": "Category 1",
      "stok": 75,
      "harga": "20000.00",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  }
  ```

### Delete Product (Admin only)
- **URL**: `/api/produk/{id}`
- **Method**: `DELETE`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Success Response**:
  ```json
  {
    "message": "Produk berhasil dihapus"
  }
  ```

## Transactions

### Get All Transactions
- **URL**: `/api/transaksi`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "total": "50000.00",
        "bayar": "100000.00",
        "kembalian": "50000.00",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z",
        "user": {
          "id": 1,
          "name": "Cashier User",
          "email": "cashier@example.com",
          "role": "kasir",
          "email_verified_at": null,
          "created_at": "2023-01-01T00:00:00.000000Z",
          "updated_at": "2023-01-01T00:00:00.000000Z"
        },
        "details": [
          {
            "id": 1,
            "transaksi_id": 1,
            "produk_id": 1,
            "jumlah": 2,
            "subtotal": "30000.00",
            "created_at": "2023-01-01T00:00:00.000000Z",
            "updated_at": "2023-01-01T00:00:00.000000Z",
            "produk": {
              "id": 1,
              "nama": "Product 1",
              "kategori": "Category 1",
              "stok": 98,
              "harga": "15000.00",
              "created_at": "2023-01-01T00:00:00.000000Z",
              "updated_at": "2023-01-01T00:00:00.000000Z"
            }
          }
        ]
      }
    ],
    "first_page_url": "http://localhost/api/transaksi?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost/api/transaksi?page=1",
    "links": [
      {
        "url": null,
        "label": "&laquo; Previous",
        "active": false
      },
      {
        "url": "http://localhost/api/transaksi?page=1",
        "label": "1",
        "active": true
      },
      {
        "url": null,
        "label": "Next &raquo;",
        "active": false
      }
    ],
    "next_page_url": null,
    "path": "http://localhost/api/transaksi",
    "per_page": 10,
    "prev_page_url": null,
    "to": 1,
    "total": 1
  }
  ```

### Create Transaction
- **URL**: `/api/transaksi`
- **Method**: `POST`
- **Auth required**: Yes (Bearer Token)
- **Data constraints**:
  ```json
  {
    "items": [
      {
        "produk_id": "[product id - integer]",
        "jumlah": "[quantity - integer]"
      }
    ],
    "bayar": "[amount paid - decimal]"
  }
  ```
- **Success Response**:
  ```json
  {
    "message": "Transaksi berhasil dibuat",
    "data": {
      "user_id": 1,
      "total": "30000.00",
      "bayar": "50000.00",
      "kembalian": "20000.00",
      "updated_at": "2023-01-01T00:00:00.000000Z",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "id": 1,
      "user": {
        "id": 1,
        "name": "Cashier User",
        "email": "cashier@example.com",
        "role": "kasir",
        "email_verified_at": null,
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z"
      },
      "details": [
        {
          "id": 1,
          "transaksi_id": 1,
          "produk_id": 1,
          "jumlah": 2,
          "subtotal": "30000.00",
          "created_at": "2023-01-01T00:00:00.000000Z",
          "updated_at": "2023-01-01T00:00:00.000000Z",
          "produk": {
            "id": 1,
            "nama": "Product 1",
            "kategori": "Category 1",
            "stok": 98,
            "harga": "15000.00",
            "created_at": "2023-01-01T00:00:00.000000Z",
            "updated_at": "2023-01-01T00:00:00.000000Z"
          }
        }
      ]
    }
  }
  ```

### Get Transaction by ID
- **URL**: `/api/transaksi/{id}`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token)
- **Success Response**:
  ```json
  {
    "id": 1,
    "user_id": 1,
    "total": "50000.00",
    "bayar": "100000.00",
    "kembalian": "50000.00",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z",
    "user": {
      "id": 1,
      "name": "Cashier User",
      "email": "cashier@example.com",
      "role": "kasir",
      "email_verified_at": null,
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    },
    "details": [
      {
        "id": 1,
        "transaksi_id": 1,
        "produk_id": 1,
        "jumlah": 2,
        "subtotal": "30000.00",
        "created_at": "2023-01-01T00:00:00.000000Z",
        "updated_at": "2023-01-01T00:00:00.000000Z",
        "produk": {
          "id": 1,
          "nama": "Product 1",
          "kategori": "Category 1",
          "stok": 98,
          "harga": "15000.00",
          "created_at": "2023-01-01T00:00:00.000000Z",
          "updated_at": "2023-01-01T00:00:00.000000Z"
        }
      }
    ]
  }
  ```

### Delete Transaction (Admin only)
- **URL**: `/api/transaksi/{id}`
- **Method**: `DELETE`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Success Response**:
  ```json
  {
    "message": "Transaksi berhasil dihapus"
  }
  ```

## Reports (Admin only)

### Transaction Report
- **URL**: `/api/report/transaction`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Query Parameters**:
  - `start_date`: Start date for report (optional)
  - `end_date`: End date for report (optional)
- **Success Response**:
  ```json
  {
    "total_transactions": 5,
    "total_revenue": "250000.00",
    "transactions": [
      // Array of transactions
    ]
  }
  ```

### Sales Report
- **URL**: `/api/report/sales`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Query Parameters**:
  - `start_date`: Start date for report (optional)
  - `end_date`: End date for report (optional)
- **Success Response**:
  ```json
  {
    "total_transactions": 5,
    "total_revenue": "250000.00",
    "total_items_sold": 25,
    "average_transaction_value": "50000.00"
  }
  ```

### Best Selling Products
- **URL**: `/api/report/best-selling`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Query Parameters**:
  - `limit`: Number of products to return (optional, default: 10)
  - `start_date`: Start date for report (optional)
  - `end_date`: End date for report (optional)
- **Success Response**:
  ```json
  [
    {
      "id": 1,
      "nama": "Product 1",
      "kategori": "Category 1",
      "stok": 75,
      "harga": "15000.00",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z",
      "total_sold": 15
    }
  ]
  ```

### Low Stock Products
- **URL**: `/api/report/low-stock`
- **Method**: `GET`
- **Auth required**: Yes (Bearer Token, Admin role)
- **Query Parameters**:
  - `threshold`: Stock threshold (optional, default: 10)
- **Success Response**:
  ```json
  [
    {
      "id": 2,
      "nama": "Product 2",
      "kategori": "Category 1",
      "stok": 5,
      "harga": "25000.00",
      "created_at": "2023-01-01T00:00:00.000000Z",
      "updated_at": "2023-01-01T00:00:00.000000Z"
    }
  ]
  ```