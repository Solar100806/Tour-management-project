<?php
class BookingController
{
    public function index()
    {
        // Lấy ra danh sách tất cả các tour
        $bookings = (new Booking)->all();
        // Thêm view hiển thị danh sách tour
        include_once PATH_VIEW . "Booking.php";
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            // Thêm vào database
            (new Booking)->add($data);
            header("location: " . BASE_URL . "?c=booking");
            exit;
        }
        $customers = (new Customer)->all();
        $tours = (new Tour)->all();
        include_once PATH_VIEW . "Bookings/add.php";
    }

    public function edit()
    {
        $id = $_GET['id'];
        $booking = (new Booking)->find($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            (new Booking)->edit($id, $data);
            header("location: " . BASE_URL . '?c=booking');
            exit;
        }
        $customer = (new Customer)->all();
        $tour = (new Tour)->all();
        include_once PATH_VIEW . "Bookings/edit.php";
    }

    public function delete()
    {
        $id = $_GET['id'];
        $booking = (new Booking)->delete($id);
        header("location: " . BASE_URL . '?c=booking');
        exit;
    }

    public function detail()
    {
        if (!isset($_GET['id'])) {
            header("Location: " . BASE_URL . "?c=booking");
            exit;
        }

        $id = (int)$_GET['id'];
        $booking = (new Booking())->find($id);

        require_once PATH_VIEW . 'Bookings/detail.php';
    }
}
