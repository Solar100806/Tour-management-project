<?php

session_start();
//require config
require_once __DIR__ . "/env.php";
require_once __DIR__ . "/helpers/helper.php";

//Models
require_once PATH_ROOT . "/models/DB.php";
require_once PATH_ROOT . "/models/Tour.php";
require_once PATH_ROOT . "/models/TourCategory.php";
require_once PATH_ROOT . "/models/Booking.php";
require_once PATH_ROOT . "/models/Assignment.php";
require_once PATH_ROOT . "/models/Guide.php";
require_once PATH_ROOT . "/models/Report.php";
require_once PATH_ROOT . "/models/User.php";
require_once PATH_ROOT . "/models/Review.php";
require_once PATH_ROOT . "/models/Customer.php";
require_once PATH_ROOT . "/models/dsk.php";


//Controller
require_once PATH_ROOT . "/controllers/HomeController.php";
require_once PATH_ROOT . "/controllers/admin/BookingController.php";
require_once PATH_ROOT . "/controllers/admin/TourController.php";
require_once PATH_ROOT . "/controllers/admin/DashboardController.php";
require_once PATH_ROOT . "/controllers/admin/OperationController.php";
require_once PATH_ROOT . "/controllers/admin/AssignmentController.php";
require_once PATH_ROOT . "/controllers/admin/ReportController.php";
require_once PATH_ROOT . "/controllers/admin/ReviewController.php";
require_once PATH_ROOT . "/controllers/admin/UserController.php";
require_once PATH_ROOT . "/controllers/admin/dskController.php";

$c = $_GET['c'] ?? '';

match ($c) {
    ''          => (new HomeController)->index(),
    'dashboard' => (new HomeController)->index(),

    // Quản lý tour
    'tour'          => (new TourController)->index(),
    'tour-add'      => (new TourController)->add(),
    'tour-edit'     => (new TourController)->edit(),
    'tour-delete'   => (new TourController)->delete(),
    'tour-detail'   => (new TourController)->detail(),

    // Booking
    'booking'           => (new BookingController)->index(),
    'booking-add'       => (new BookingController)->add(),
    'booking-edit'      => (new BookingController)->edit(),
    'booking-delete'    => (new BookingController)->delete(),
    'booking-detail'    => (new BookingController)->detail(),

    // Điều hành tour (Guide)
    'operation'         => (new OperationController)->index(),
    'operation-add'     => (new OperationController)->add(),
    'operation-edit'    => (new OperationController)->edit(),
    'operation-delete'  => (new OperationController)->delete(),
    'operation-detail'  => (new OperationController)->detail(),

    // Lịch khởi hành (Assignment)
    'Assignment'         => (new AssignmentController)->index(),
    'Assignment-add'     => (new AssignmentController)->add(),
    'Assignment-delete'  => (new AssignmentController)->delete(),
    'Assignment-detail'  => (new AssignmentController)->detail(),

    // Người dùng
    'user'          => (new UserController)->index(),
    'user-add'      => (new UserController)->add(),
    'user-edit'     => (new UserController)->edit(),
    'user-delete'   => (new UserController)->delete(),
    'dsk'          => (new dskController)->index(),

    // Review
    'review'        => (new ReviewController)->index(),
    'review-add'    => (new ReviewController)->add(),

    // Báo cáo
    'report'        => (new ReportController)->index(),

    default         => (new HomeController)->error404()
};

