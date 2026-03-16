<?php

class DB
{
    protected $conn;
    public function __construct()
    {

        try {
            //Kết nối đến database
            $this->conn = new PDO("mysql:host=" . HOST . ";" . "dbname=" . DBNAME . ";charset=utf8; port=" . PORT, USERNAME, PASSWORD);
            //Cấu hình cơ chế báo lỗi
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "Kết nối dữ liệu thành công";
        } catch (PDOException $e) {
            echo "Lỗi kết nối database: " . $e->getMessage();
        }
    }

    public function __destruct()
    {
        $this->conn = null; //Hủy kết nối khi không sử dụng
    }
}
