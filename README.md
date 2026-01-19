# Bulk Order Assignment System

A production-ready backend system in plain PHP and MySQL for managing bulk order assignments to couriers.

## Folder Structure
```
bulk-order-assignment/
├── database/
│   └── schema.sql
├── api/
│   ├── config.php
│   ├── fetch_unassigned_orders.php
│   ├── fetch_available_couriers.php
│   ├── bulk_assign_orders.php
│   └── assignment_results.php
├── logs/
│   └── assignment.log
└── README.md
```

## Database Design

### Tables
- **orders**: Stores order details. Indexed by status and location for fast queries.
- **couriers**: Stores courier details, including serviceable locations (comma-separated) and daily capacity.
- **order_assignments**: Tracks which courier is assigned to which order on which date. Prevents duplicate assignments per day.

### Constraints
- Primary keys on all tables.
- Foreign keys for referential integrity.
- Unique constraint to prevent duplicate assignments.
- Indexes for performance on frequent queries.

## REST APIs

### 1. Fetch Unassigned Orders
- **GET** `/api/fetch_unassigned_orders.php`
- Returns all orders with status `unassigned`.

### 2. Fetch Available Couriers
- **GET** `/api/fetch_available_couriers.php?location=LOCATION`
- Returns couriers who can deliver to the given location and have not reached their daily capacity.

### 3. Bulk Assign Orders
- **POST** `/api/bulk_assign_orders.php`
- Request: `{ "order_ids": [1,2,3], "assignment_date": "YYYY-MM-DD" }`
- Assigns orders to available couriers based on serviceable locations and capacity. Partial assignment supported.
- Returns assignment results and errors.

### 4. Assignment Results
- **GET** `/api/assignment_results.php?date=YYYY-MM-DD`
- Returns all assignments for the given date.

## Assignment Algorithm
- For each unassigned order, find couriers who:
  - Service the delivery location
  - Have not reached daily capacity
- Assign orders in batches using transactions and row-level locking
- Update courier's `current_assigned_count` atomically
- Rollback on failure, log errors
- Partial assignment: If not all orders can be assigned, assign as many as possible

## Edge Cases
- Orders with no available couriers remain unassigned
- Duplicate assignment attempts are prevented by unique constraints
- Handles concurrent assignment requests safely

## Scalability Considerations
- Indexes for fast lookups
- Batch processing for large order sets
- Row-level locking and transactions to avoid race conditions
- Logging for monitoring and debugging

## Setup
1. Import `database/schema.sql` into your MySQL server
2. Configure DB credentials in `api/config.php`
3. Deploy PHP files in `api/` to your web server
4. Ensure `logs/assignment.log` is writable by the web server

---

**Author:**
- Production-ready, clean, and well-commented PHP code
