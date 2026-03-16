<?php

class TourController
{
    public function index()
    {
        // Lấy ra danh sách tất cả các tour
        $tours = (new Tour)->all();
        // Thêm view hiển thị danh sách tour
        include_once PATH_VIEW . "Tour.php";
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            // Thêm image vào mảng data
            $data['images'] = ''; //Trường hợp chưa có ảnh
            //Thêm ảnh 
            $file = $_FILES['images'];
            if ($file['size'] > 0) {
                $data['images'] = upload_file('Tours', $file);
            }
            // Thêm vào database
            (new Tour)->add($data);
            // Chuyển hưởng về trang danh sách tour
            header("location: " . BASE_URL . "?c=tour");
            exit;
        }
        $tourcategories = (new TourCategory)->all();
        include_once PATH_VIEW . "Tours/add.php";
    }

    public function edit()
    {
        // Lấy id trên trình duyệt
        $id = $_GET['id'];
        // Lấy ra bản ghi cần cập nhật
        $tour = (new Tour)->find($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            // Thêm image vào mảng data
            $data['images'] = $tour['images']; // Giữ nguyên ảnh cũ
            $file = $_FILES['images'];
            if ($file['size'] > 0) {
                $data['images'] = upload_file('Tours', $file);
            }
            (new Tour)->edit($id, $data);
            header("location: " . BASE_URL . '?c=tour');
            exit;
        }
        $tourcategories = (new TourCategory)->all();
        include_once PATH_VIEW . "Tours/edit.php";
    }

    public function delete()
    {
        $id = $_GET['id'];
        $tour = (new Tour)->delete($id);
        header("location: " . BASE_URL . '?c=tour');
        exit;
    }

    public function detail()
    {
        $id = $_GET['id'];
        $tour = (new Tour)->find($id);
        include_once PATH_VIEW . "Tours/detail.php";
    }
}
