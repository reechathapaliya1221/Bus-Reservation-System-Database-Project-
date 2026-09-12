
# 🚌 Bus Reservation System — Database Project

A relational database project that models and automates a bus ticket reservation system — covering bus schedules, routes, passengers, seat availability, and bookings.

## 📌 Overview

This project replaces manual, paper-based bus ticketing with a structured database system. It allows for:
- Checking seat availability for a given route and date
- Booking and cancelling tickets
- Managing bus schedules and routes
- Maintaining passenger records

## ✨ Features

- **Bus Management** — add/update bus details (bus number, type, capacity)
- **Route Management** — define source, destination, stops, and timings
- **Passenger Management** — store passenger details and booking history
- **Reservation System** — book, view, and cancel tickets
- **Seat Availability** — real-time check of open seats per bus/date
- **Reports/Queries** — sample SQL queries for common lookups (e.g., buses on a route, passengers on a bus, revenue per route)

## 🗂️ Database Design

### Entities
- **Bus** — bus_id, bus_number, type, total_seats
- **Route** — route_id, source, destination, distance, duration
- **Schedule** — schedule_id, bus_id, route_id, departure_time, arrival_time, date
- **Passenger** — passenger_id, name, contact, email
- **Reservation** — reservation_id, passenger_id, schedule_id, seat_number, booking_date, status


## 🛠️ Tech Stack

- **Database:** MySQL / Oracle / PostgreSQL *(update with the one you used)*
- **Query Language:** SQL / PL-SQL
- *(Add frontend/backend tech here if this isn't a database-only project)*

## ⚙️ Setup & Installation

1. Clone the repository
   ```bash
   git clone https://github.com/reechathapaliya1221/Bus-Reservation-System-Database-Project-.git
   ```
2. Open your database client (MySQL Workbench, pgAdmin, SQL*Plus, etc.)
3. Run the schema script to create tables
   ```bash
   source schema.sql
   ```
4. (Optional) Load sample data
   ```bash
   source sample_data.sql
   ```
5. Run queries from `queries.sql` to test functionality

## 📄 Sample Queries

```sql
-- Find available seats for a route on a given date
SELECT s.schedule_id, b.bus_number, s.departure_time, 
       (b.total_seats - COUNT(r.reservation_id)) AS available_seats
FROM Schedule s
JOIN Bus b ON s.bus_id = b.bus_id
LEFT JOIN Reservation r ON s.schedule_id = r.schedule_id AND r.status = 'Confirmed'
WHERE s.date = '2026-09-15'
GROUP BY s.schedule_id, b.bus_number, s.departure_time, b.total_seats;

-- List all reservations made by a passenger
SELECT * FROM Reservation WHERE passenger_id = 1;
```



## 🚀 Future Improvements

- Online payment integration
- Real-time seat locking during booking
- Admin dashboard for analytics
- Mobile app support



## 📜 License

This project is open for educational use. Feel free to fork and modify.
