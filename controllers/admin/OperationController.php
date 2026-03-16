<?php

// Yêu cầu (require) các file cần thiết
// Đảm bảo file Guide.php chứa class Guide đã được tải
// require_once 'path/to/models/Guide.php'; 

class OperationController
{
    private $guideModel;

    /**
     * Khởi tạo Controller và tạo đối tượng Model
     */
    function __construct(){
        // Khởi tạo đối tượng Model để tương tác với DB
        // Giả định class Guide đã được định nghĩa và require
        $this->guideModel = new Guide(); 
    }

    // ------------------------------------------------------------------
    // HÀM 1: HIỂN THỊ DANH SÁCH HDV (Index)
    // ------------------------------------------------------------------
    public function index()
    {
        // Nhận tham số lọc (filter) từ query string nếu có
        $typeFilter = $_GET['type'] ?? ''; 
        
        // Lấy tất cả HDV
        $operations = $this->guideModel->all(); 

        // THÊM: Lấy tổng số lượng HDV
        $totalGuides = $this->guideModel->countAllGuides();

        // Cập nhật lịch sử tour theo filter nếu có (logic này dựa trên hàm getToursByGuide)
        if ($typeFilter) {
            foreach ($operations as &$op) {
                // Lấy các tour HDV này đã dẫn theo filter
                $op['history'] = $this->guideModel->getToursByGuide($op['id'], $typeFilter); 
            }
        }
        
        // Load View để hiển thị danh sách
        include_once PATH_VIEW . "Operation.php";
    }

    // ------------------------------------------------------------------
    // HÀM 2: XỬ LÝ THÊM HDV (Add Operation)
    // ------------------------------------------------------------------
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 1. Xử lý File Upload (Avatar)
            // Lấy avatar path, hoặc chuỗi rỗng nếu không có file hoặc lỗi nhỏ
            $avatar_path = $this->handleFileUpload($_FILES['avatar'] ?? null); 
            
            if ($avatar_path === false) {
                // Xử lý lỗi tải lên file lớn/nghiêm trọng
                $_SESSION['error'] = "Lỗi tải lên ảnh đại diện. Vui lòng kiểm tra kích thước/định dạng.";
                header("location: " . BASE_URL . "?c=operation-add");
                exit;
            }

            // 2. Chuẩn bị dữ liệu từ POST
            $data = $_POST;
            $data['avatar'] = $avatar_path;
            
            // Đảm bảo tất cả các key cần thiết cho Model.add() đều tồn tại
            $data['specialty'] = $data['specialty'] ?? '';
            $data['languages'] = $data['languages'] ?? ''; 
            $data['certificates'] = $data['certificates'] ?? '';
            $data['experience'] = $data['experience'] ?? '';
            $data['health_status'] = $data['health_status'] ?? 'Tốt';
            
            // 3. Gọi Model để thêm dữ liệu
            $isSuccess = $this->guideModel->add($data); 
            
            // 4. Xử lý kết quả và Chuyển hướng
            if ($isSuccess) {
                $_SESSION['success'] = "Thêm hướng dẫn viên **{$data['full_name']}** thành công.";
            } else {
                $_SESSION['error'] = "Thêm hướng dẫn viên thất bại, vui lòng kiểm tra lại dữ liệu.";
            }

            header("location: " . BASE_URL . "?c=operation");
            exit;
        }
        
        // Nếu không phải POST, hiển thị form thêm
        include_once PATH_VIEW . "Operations/add.php";
    }

    // ------------------------------------------------------------------
    // HÀM 3: XỬ LÝ XÓA HDV (Delete)
    // ------------------------------------------------------------------
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
             header("location: " . BASE_URL . '?c=operation');
             exit;
        }
        
        // Giả sử Model.delete trả về true/false hoặc xử lý ngoại lệ
        $isSuccess = $this->guideModel->delete($id); 
        
        if ($isSuccess) {
            $_SESSION['success'] = "Xóa hướng dẫn viên có ID: **{$id}** thành công.";
        } else {
            $_SESSION['error'] = "Xóa hướng dẫn viên thất bại. Có thể HDV đang được sử dụng.";
        }
        
        header("location: " . BASE_URL . '?c=operation');
        exit;
    }

    // ------------------------------------------------------------------
    // HÀM 4: XEM CHI TIẾT HDV (Detail)
    // ------------------------------------------------------------------
    public function detail()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
             // Chuyển hướng nếu không có ID
             header("location: " . BASE_URL . '?c=operation');
             exit;
        }

        // Gọi Model để lấy chi tiết HDV (hàm detail() trong Model đã được sửa để query guides)
        $operation = $this->guideModel->detail($id); 
        
        if (!$operation) {
             $_SESSION['error'] = "Không tìm thấy hướng dẫn viên có ID: {$id}.";
             header("location: " . BASE_URL . '?c=operation');
             exit;
        }
        
        require_once PATH_VIEW . 'Operations/detail.php';
    }
    
    // ------------------------------------------------------------------
    // HÀM HỖ TRỢ: Xử lý tải lên file
    // ------------------------------------------------------------------
    private function handleFileUpload($file)
    {
        // Kiểm tra xem file có được gửi lên và không bị lỗi không
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            // Trả về chuỗi rỗng nếu không có file hoặc lỗi nhỏ (không bắt buộc)
            return ''; 
        }
        
        $uploadDir = 'uploads/guides/'; // Đảm bảo thư mục này tồn tại và có quyền ghi (0777)
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Tạo tên file duy nhất để tránh trùng lặp
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $targetFilePath = $uploadDir . $fileName;
        
        // Di chuyển file tạm thời đến thư mục đích
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $targetFilePath; // Trả về đường dẫn đã lưu
        } else {
            return false; // Lỗi khi di chuyển file (ví dụ: không có quyền ghi)
        }
    }
}