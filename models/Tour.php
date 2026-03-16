<?php

class Tour extends DB
{
    public function all()
    {
        $sql = "
            SELECT tours.*, tour_categories.name AS category_name,
            tour_categories.type AS category_type FROM tours
            JOIN tour_categories ON tours.category_id = tour_categories.id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function add($data)
    {
        $sql = "
            INSERT INTO tours (category_id, name, code, description, duration_days, duration_nights,
            base_price_adult, base_price_child, policy, images, created_at, status)
            VALUES (:category_id, :name, :code, :description, :duration_days, :duration_nights,
            :base_price_adult, :base_price_child, :policy, :images, :created_at, :status)
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }

    public function find($id)
    {
        $sql = "
        SELECT tours.*, 
               tour_categories.name AS category_name,
               tour_categories.type AS category_type 
        FROM tours
        JOIN tour_categories 
              ON tours.category_id = tour_categories.id
        WHERE tours.id = :id
    ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function edit($id, $data)
    {
        $sql = "
        UPDATE tours
        SET
            category_id      = :category_id,
            name             = :name,
            code             = :code,
            description      = :description,
            duration_days    = :duration_days,
            duration_nights  = :duration_nights,
            base_price_adult = :base_price_adult,
            base_price_child = :base_price_child,
            policy           = :policy,
            images           = :images,
            created_at       = :created_at,
            status           = :status
        WHERE id = :id
    ";

        $stmt = $this->conn->prepare($sql);
        // Thêm id vào mảng data
        $data['id'] = $id;
        $stmt->execute($data);
    }


    public function delete($id)
    {
        $sql = "
            DELETE FROM tours WHERE id=:id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
