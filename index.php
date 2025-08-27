<?php

use Dotenv\Dotenv;

require 'vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$ftp_server  = $_ENV['FTP_SERVER'];
$ftp_user    = $_ENV['FTP_USERNAME'];
$ftp_pass    = $_ENV['FTP_PASSWORD'];
$img_name    = $_GET['emp'] . ".jpg";
$remote_file = "/pic_emp/" . $img_name;

// เชื่อมต่อ FTP
$conn_id = ftp_ssl_connect($ftp_server) or die("ไม่สามารถเชื่อมต่อ FTP ได้");
if (! $conn_id) {
    die("ไม่สามารถเชื่อมต่อ FTPS ได้");
}

if (@ftp_login($conn_id, $ftp_user, $ftp_pass)) {
    ftp_pasv($conn_id, true); // เปิด Passive Mode
    $tempHandle = fopen('php://temp', 'r+');
    if (ftp_fget($conn_id, $tempHandle, $remote_file, FTP_BINARY, 0)) {
        rewind($tempHandle);
        header('Content-Type: image/jpeg');
        fpassthru($tempHandle);
    } else {
        echo "ไม่สามารถดึงไฟล์จาก FTP ได้";
    }
    fclose($tempHandle);
} else {
    echo "FTP login ล้มเหลว";
}

ftp_close($conn_id);
