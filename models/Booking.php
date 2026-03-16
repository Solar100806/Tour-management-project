<?php

class Booking extends DB
{

    public function all()
    {
        $sql = "
        SELECT 
            bookings.id AS booking_id,   
            bookings.*,
            tour_departures.*,
            tours.name AS tour_name,
            customers.full_name AS customer_name,
            tour_categories.name AS category_name,
            tour_categories.type AS category_type
        FROM bookings
        LEFT JOIN tour_departures 
            ON bookings.departure_id = tour_departures.id
        JOIN tours 
            ON bookings.tour_id = tours.id
        JOIN tour_categories
            ON tours.category_id = tour_categories.id
        JOIN customers 
            ON bookings.customer_id = customers.id
    ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($data)
    {
        $sql = "
        INSERT INTO bookings (
            customer_id,
            tour_id,
            departure_id,
            booking_date,
            departure_date,
            num_adults,
            num_children,
            status,
            total_price,
            special_notes) VALUES (
            :customer_id,
            :tour_id,
            :departure_id,
            :booking_date,
            :departure_date,
            :num_adults,
            :num_children,
            :status,
            :total_price,
            :special_notes)
            ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }

    public function find($id)
    {
        $sql = "SELECT * FROM bookings WHERE id = $id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public function edit($id, $data)
    {
        $sql = "
            UPDATE bookings SET 
                customer_id = :customer_id,
                tour_id = :tour_id,
                departure_id = :departure_id,
                booking_date = :booking_date,
                departure_date = :departure_date,
                num_adults = :num_adults,
                num_children = :num_children,
                status = :status,
                total_price = :total_price,
                special_notes = :special_notes,
                created_at = :created_at
            WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $data['id'] = $id;
        $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM bookings WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
