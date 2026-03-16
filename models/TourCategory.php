<?php

class TourCategory extends DB
{
    public function all()
    {
        $sql = "
            SELECT * FROM tour_categories 
        ";
        // Chuẩn bị câu lệnh sql
        $stmt = $this->conn->prepare($sql);
        // Thực thi câu lệnh sql
        $stmt->execute();
        // Lấy kết quả
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Trả về kết quả
        return $result;
    }
}
