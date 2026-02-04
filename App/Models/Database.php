<?php

namespace App\Models;

use mysqli;
use PDO;
use PDOException;

class Database
{

    /**
     * Database
     *
     * Wrapper nhỏ cho PDO/MySQLi. Sử dụng phương thức `Pdo()` để lấy PDO connection
     * duy nhất (singleton) và thiết lập `PDO::ERRMODE_EXCEPTION` để dễ debug.
     *
     * Ghi chú bảo mật báo cáo: thông tin kết nối (host/username/password) hiện đang hard-coded,
     * nên cần chuyển sang biến môi trường (.env) cho production.
     */

    private $_host;
    private $_username;
    private $_password;
    private $_database;

    private $pdo_conn = null;   // <- giữ 1 PDO duy nhất!


    public function __construct()
    {
        $this->_host = "onehost-wphn092505.000nethost.com";
        $this->_username = "ujqwkfvkhosting_36";
        $this->_password = "vo_~:-[Vcc6r}mI";
        $this->_database = "ujqwkfvkhosting_Smart_blinds";


    }

    public function Pdo()
    {
        if ($this->pdo_conn === null) {
            $this->pdo_conn = new PDO(
                "mysql:host=$this->_host;dbname=$this->_database;charset=utf8mb4",
                $this->_username,
                $this->_password
            );
            $this->pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return $this->pdo_conn;
    }


    public function MySQLi()
    {
        $conn = new mysqli($this->_host, $this->_username, $this->_password, $this->_database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        return $conn;
    }
}
