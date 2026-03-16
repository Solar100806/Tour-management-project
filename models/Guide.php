<?php
$guide = new Guide(); 
    $totalGuides = $guide->countAllGuides(); 

require_once __DIR__ . '/DB.php';

class Guide extends DB
{

    
    public function all()
    {
        $sql = "
            SELECT id, full_name, birth_date, phone, email, avatar, specialty, languages, certificates, experience, health_status, group_type, created_at
            FROM guides
            ORDER BY full_name ASC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $sql = "SELECT * FROM guides WHERE id = $id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public function add($data)
    {
        // 1. Xử lý các trường đặc biệt trước khi INSERT
        
        // Chuẩn bị languages thành chuỗi JSON (từ chuỗi "Vi, En, Hàn" -> JSON array)
        // Nếu languages không phải dạng mảng, cần xử lý từ chuỗi thành mảng
        if (isset($data['languages'])) {
            // Giả định dữ liệu gửi từ form là chuỗi, ta tách bằng dấu phẩy và encode thành JSON
            $languagesArray = array_map('trim', explode(',', $data['languages']));
            $data['languages'] = json_encode($languagesArray);
        } else {
            $data['languages'] = json_encode([]); // Mặc định là mảng rỗng
        }

        // Đặt giá trị mặc định cho specialty nếu không có trong form
        $data['specialty'] = $data['specialty'] ?? '';
        
        // created_at sẽ được xử lý trong Model thay vì lấy từ POST
        $data['created_at'] = date('Y-m-d H:i:s');
        
        // Xóa các key không cần thiết hoặc đã được chuẩn bị lại
        // (Ví dụ: Nếu trong $data có các key không có trong cột DB)

        $sql = "
            INSERT INTO guides (
                full_name, birth_date, phone, email, avatar, specialty, languages, certificates, 
                experience, health_status, group_type, created_at
            ) VALUES (
                :full_name, :birth_date, :phone, :email, :avatar, :specialty, :languages, 
                :certificates, :experience, :health_status, :group_type, :created_at
            )
        ";
        
        $stmt = $this->conn->prepare($sql);
        
        // Thực thi câu lệnh, sử dụng $data đã được chuẩn bị
        // Lưu ý: Đảm bảo tất cả các key trong $data khớp với các placeholder (:key) trong SQL
        // Nếu có trường nào thiếu trong $data, sẽ xảy ra lỗi.
        return $stmt->execute($data); // Trả về true/false để Controller xử lý
    }

    // ... (Các hàm khác)
    
    // Sửa hàm detail: đang query bảng 'users', cần sửa thành 'guides'
    public function detail($id)
    {
        // Cần sửa lại để query bảng `guides`
        $sql = "SELECT * FROM guides WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);
        $guide = $stmt->fetch(PDO::FETCH_ASSOC);
        return $guide;
    }

    public function delete($id)
    {
        $sql = "DELETE FROM guides WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    // Lấy tour theo HDV, có thể lọc type
public function getToursByGuide($guide_id, $type = '') {
    $sql = "SELECT * FROM tours WHERE guide_id = ?";
    $params = [$guide_id];

    if ($type) {
        $sql .= " AND type = ?";
        $params[] = $type;
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function countAllGuides()
{
    // Giả định $this->conn là đối tượng kết nối DB (PDO)
    $sql = "SELECT COUNT(id) AS total FROM guides";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    
    // Lấy kết quả và trả về giá trị 'total'
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}
    

}