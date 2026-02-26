# InDrive Clone - API Documentation

## Base URL
```
http://your-domain.com/api
```

## Authentication
The API uses Laravel Sanctum for authentication. After login/register, you'll receive a bearer token that must be included in subsequent requests.

**Header Format:**
```
Authorization: Bearer YOUR_TOKEN_HERE
```

---

## Authentication Endpoints

### 1. Register User
**POST** `/register`

Register a new user (client or driver).

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "+1234567890",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "client",
  
  // Required only for drivers:
  "license_number": "DL123456",
  "license_expiry": "2025-12-31",
  "address": "123 Main St",
  "vehicle": {
    "make": "Toyota",
    "model": "Camry",
    "year": "2020",
    "color": "Black",
    "plate_number": "ABC123",
    "vehicle_type": "sedan"
  }
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "+1234567890",
      "role": "client",
      "is_active": true,
      "created_at": "2026-02-14T10:00:00.000000Z"
    },
    "token": "1|abcdefghijklmnopqrstuvwxyz"
  }
}
```

---

### 2. Login
**POST** `/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "client",
      "wallet": {
        "balance": 0,
        "total_earned": 0
      }
    },
    "token": "2|abcdefghijklmnopqrstuvwxyz"
  }
}
```

---

### 3. Get Current User
**GET** `/me`

**Headers:** Requires authentication

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+1234567890",
    "role": "client",
    "is_active": true,
    "created_at": "2026-02-14T10:00:00.000000Z"
  }
}
```

---

### 4. Logout
**POST** `/logout`

**Headers:** Requires authentication

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## Ride Endpoints (Client)

### 5. Create Ride Request
**POST** `/rides`

**Headers:** Requires authentication (Client role)

**Request Body:**
```json
{
  "pickup_latitude": 40.7128,
  "pickup_longitude": -74.0060,
  "pickup_address": "123 Main St, New York, NY",
  "dropoff_latitude": 40.7589,
  "dropoff_longitude": -73.9851,
  "dropoff_address": "456 Park Ave, New York, NY",
  "client_offered_price": 25.50,
  "distance_km": 5.2,
  "estimated_duration_minutes": 15
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Ride request created successfully",
  "data": {
    "id": 1,
    "client_id": 1,
    "driver_id": null,
    "pickup": {
      "latitude": 40.7128,
      "longitude": -74.0060,
      "address": "123 Main St, New York, NY"
    },
    "dropoff": {
      "latitude": 40.7589,
      "longitude": -73.9851,
      "address": "456 Park Ave, New York, NY"
    },
    "pricing": {
      "client_offered_price": 25.50,
      "final_price": null,
      "commission_amount": null,
      "commission_percentage": null
    },
    "status": "pending",
    "created_at": "2026-02-14T10:00:00.000000Z"
  }
}
```

---

## Ride Endpoints (Driver)

### 6. Get Available Rides
**GET** `/rides/available`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "pickup": {
        "latitude": 40.7128,
        "longitude": -74.0060,
        "address": "123 Main St, New York, NY"
      },
      "dropoff": {
        "latitude": 40.7589,
        "longitude": -73.9851,
        "address": "456 Park Ave, New York, NY"
      },
      "pricing": {
        "client_offered_price": 25.50
      },
      "status": "pending",
      "client": {
        "id": 1,
        "name": "John Doe",
        "phone": "+1234567890"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 20,
    "total": 1
  }
}
```

---

### 7. Accept Ride
**POST** `/rides/{ride_id}/accept`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Ride accepted successfully",
  "data": {
    "id": 1,
    "status": "accepted",
    "driver_id": 2,
    "accepted_at": "2026-02-14T10:05:00.000000Z"
  }
}
```

---

### 8. Start Ride
**POST** `/rides/{ride_id}/start`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Ride started successfully",
  "data": {
    "id": 1,
    "status": "started",
    "started_at": "2026-02-14T10:10:00.000000Z"
  }
}
```

---

### 9. Complete Ride
**POST** `/rides/{ride_id}/complete`

**Headers:** Requires authentication (Driver role)

**Request Body (optional):**
```json
{
  "final_price": 28.00
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Ride completed successfully",
  "data": {
    "id": 1,
    "status": "completed",
    "pricing": {
      "client_offered_price": 25.50,
      "final_price": 28.00,
      "commission_amount": 2.80,
      "commission_percentage": 10
    },
    "completed_at": "2026-02-14T10:30:00.000000Z"
  }
}
```

---

### 10. Cancel Ride
**POST** `/rides/{ride_id}/cancel`

**Headers:** Requires authentication

**Request Body:**
```json
{
  "reason": "Traffic jam, cannot proceed"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Ride cancelled successfully",
  "data": {
    "id": 1,
    "status": "cancelled",
    "cancellation_reason": "Traffic jam, cannot proceed",
    "cancelled_by": "driver",
    "cancelled_at": "2026-02-14T10:15:00.000000Z"
  }
}
```

---

### 11. Get Ride Details
**GET** `/rides/{ride_id}`

**Headers:** Requires authentication

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "client": {
      "id": 1,
      "name": "John Doe",
      "phone": "+1234567890"
    },
    "driver": {
      "id": 2,
      "name": "Jane Smith",
      "phone": "+0987654321"
    },
    "pickup": {
      "latitude": 40.7128,
      "longitude": -74.0060,
      "address": "123 Main St, New York, NY"
    },
    "dropoff": {
      "latitude": 40.7589,
      "longitude": -73.9851,
      "address": "456 Park Ave, New York, NY"
    },
    "pricing": {
      "client_offered_price": 25.50,
      "final_price": 28.00,
      "commission_amount": 2.80
    },
    "status": "completed",
    "created_at": "2026-02-14T10:00:00.000000Z",
    "completed_at": "2026-02-14T10:30:00.000000Z"
  }
}
```

---

### 12. Get My Rides History
**GET** `/rides/my-rides`

**Headers:** Requires authentication

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "status": "completed",
      "pricing": {
        "final_price": 28.00
      },
      "created_at": "2026-02-14T10:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 20,
    "total": 1
  }
}
```

---

### 13. Get Active Ride (Driver)
**GET** `/rides/active-ride`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "status": "started",
    "client": {
      "id": 1,
      "name": "John Doe",
      "phone": "+1234567890"
    }
  }
}
```

---

## Driver Endpoints

### 14. Toggle Online Status
**POST** `/driver/toggle-online`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "message": "You are now online",
  "data": {
    "id": 1,
    "is_online": true,
    "status": "approved"
  }
}
```

---

### 15. Get Driver Profile
**GET** `/driver/profile`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 2,
    "license_number": "DL123456",
    "status": "approved",
    "is_online": true,
    "rating": 4.75,
    "total_rides": 50,
    "vehicles": [
      {
        "id": 1,
        "make": "Toyota",
        "model": "Camry",
        "year": "2020",
        "plate_number": "ABC123"
      }
    ]
  }
}
```

---

### 16. Update Driver Profile
**PUT** `/driver/profile`

**Headers:** Requires authentication (Driver role)

**Request Body:**
```json
{
  "address": "789 New St, New York, NY",
  "license_expiry": "2026-12-31"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {
    "id": 1,
    "address": "789 New St, New York, NY",
    "license_expiry": "2026-12-31"
  }
}
```

---

### 17. Get Driver Statistics
**GET** `/driver/statistics`

**Headers:** Requires authentication (Driver role)

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "total_rides": 50,
    "completed_rides": 45,
    "cancelled_rides": 5,
    "rating": 4.75,
    "total_earnings": 1250.00,
    "current_balance": 850.50,
    "is_online": true,
    "status": "approved"
  }
}
```

---

## Wallet Endpoints

### 18. Get Wallet
**GET** `/wallet`

**Headers:** Requires authentication

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 2,
    "balance": 850.50,
    "total_earned": 1250.00,
    "total_withdrawn": 399.50
  }
}
```

---

### 19. Get Transaction History
**GET** `/wallet/transactions`

**Headers:** Requires authentication

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 20)

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "type": "credit",
      "amount": 25.20,
      "balance_before": 825.30,
      "balance_after": 850.50,
      "description": "Earnings from ride #1",
      "created_at": "2026-02-14T10:30:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 20,
    "total": 1
  }
}
```

---

### 20. Request Withdrawal
**POST** `/wallet/withdraw`

**Headers:** Requires authentication

**Request Body:**
```json
{
  "amount": 100.00
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Withdrawal request processed successfully",
  "data": {
    "id": 2,
    "type": "withdrawal",
    "amount": 100.00,
    "balance_after": 750.50
  }
}
```

---

## Error Responses

All error responses follow this format:

```json
{
  "success": false,
  "message": "Error message here",
  "error": "Detailed error (when available)"
}
```

**Common HTTP Status Codes:**
- `200 OK`: Request successful
- `201 Created`: Resource created successfully
- `401 Unauthorized`: Authentication required or token invalid
- `403 Forbidden`: User doesn't have permission
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation error
- `500 Internal Server Error`: Server error

---

## Ride Status Flow

```
pending → accepted → started → completed
  ↓
cancelled (can be cancelled from pending, accepted, or started)
```

---

## Driver Status Flow

```
pending → approved → active (online/offline)
  ↓
rejected
  ↓
suspended
```

---

## Testing Credentials

After running migrations and seeders:

**Admin Panel:**
- Email: `admin@indrive.com`
- Password: `password123`
- Access: `http://your-domain.com/admin/dashboard`

---

## Notes

1. All timestamps are in ISO 8601 format
2. All monetary values are in USD with 2 decimal places
3. Coordinates use standard latitude/longitude format
4. Phone numbers should include country code
5. Commission is calculated server-side and cannot be manipulated by clients

---

## Future Enhancements

The system is designed to support:
- Real-time ride updates via WebSockets
- Push notifications
- Payment gateway integration
- Ratings and reviews system
- Chat between driver and client
- Ride history with receipts
- Geolocation-based driver search
- Multiple payment methods

---

**Version:** 1.0  
**Last Updated:** February 14, 2026
