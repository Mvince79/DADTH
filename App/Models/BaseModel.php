<?php

namespace App\Models;

use App\Interfaces\CrudInterface;
use Exception;
use PDO;

/**
 * ============================
 * BaseModel
 * ============================
 *
 * Đây là lớp Model cha (abstract) cho toàn bộ các Model trong hệ thống.
 * Các Model như Product, Order, User... sẽ kế thừa từ BaseModel này.
 *
 * Vai trò chính:
 * - Quản lý kết nối CSDL thông qua PDO
 * - Cung cấp các hàm CRUD cơ bản (Create, Read, Update, Delete)
 * - Giảm trùng lặp code giữa các Model
 *
 * Ý nghĩa khi báo cáo:
 * - Áp dụng nguyên lý OOP: Kế thừa (Inheritance)
 * - Tuân theo mô hình MVC
 * - Giúp code dễ bảo trì, mở rộng
 */
abstract class BaseModel implements CrudInterface
{
    /**
     * $_conn:
     * - Đối tượng Database (wrapper của PDO)
     * - Dùng để truy cập PDO thông qua $_conn->Pdo()
     */
    protected $_conn;

    /**
     * $table:
     * - Tên bảng trong database
     * - Được định nghĩa cụ thể ở class con (Product, Order...)
     */
    protected $table;

    /**
     * $id:
     * - Tên khóa chính (Primary Key) của bảng
     * - Ví dụ: id
     */
    protected $id;

    /**
     * Các hằng số trạng thái
     * - Dùng chung cho các bảng có cột status
     */
    const STATUS_ENABLE = 1;
    const STATUS_DISABLE = 0;

    /**
     * Constructor
     *
     * Khi khởi tạo Model:
     * - Tạo kết nối CSDL thông qua class Database
     */
    public function __construct()
    {
        $this->_conn = new Database();
    }

    /**
     * ============================
     * GET ALL
     * ============================
     * Lấy toàn bộ bản ghi trong bảng
     *
     * @return array
     */
    public function getAll()
    {
        try {
            /**
             * Câu SQL:
             * - SELECT * FROM table
             * - Lấy tất cả các cột và tất cả bản ghi
             */
            $sql = "SELECT * FROM {$this->table}";

            /**
             * query():
             * - Dùng khi KHÔNG có tham số truyền vào
             */
            $stmt = $this->_conn->Pdo()->query($sql);

            /**
             * FETCH_ASSOC:
             * - Trả về mảng kết hợp (key = tên cột)
             */
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            /**
             * Ghi log lỗi thay vì hiển thị trực tiếp ra frontend
             */
            error_log("getAll error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ============================
     * GET ONE BY ID
     * ============================
     * Lấy 1 bản ghi theo khóa chính
     *
     * @param int $id
     * @return array
     */
    public function getOne(int $id)
    {
        try {
            /**
             * Dùng prepared statement
             * - Dấu ? là placeholder
             * - Giúp chống SQL Injection
             */
            $sql = "SELECT * FROM {$this->table} WHERE {$this->id} = ?";

            $stmt = $this->_conn->Pdo()->prepare($sql);

            /**
             * execute([$id]):
             * - Bind giá trị $id vào dấu ?
             */
            $stmt->execute([$id]);

            /**
             * fetch():
             * - Vì chỉ lấy 1 bản ghi
             */
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getOne error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ============================
     * GET PDO ERROR INFO
     * ============================
     * Lấy thông tin lỗi từ PDO
     * Chủ yếu dùng để debug
     */
    public function getPdoErrorInfo()
    {
        return $this->_conn->Pdo()->errorInfo();
    }

    /**
     * ============================
     * CREATE (INSERT)
     * ============================
     * Thêm mới một bản ghi
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data)
    {
        try {
            /**
             * Lấy danh sách cột từ key của mảng $data
             * Ví dụ: ['title', 'price', 'status']
             */
            $keys = array_keys($data);

            /**
             * Ghép thành chuỗi cột:
             * title, price, status
             */
            $columns = implode(", ", $keys);

            /**
             * Tạo placeholder:
             * ?, ?, ?
             */
            $placeholders = implode(", ", array_fill(0, count($keys), "?"));

            /**
             * Câu SQL INSERT động
             */
            $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

            /**
             * Chuẩn bị câu lệnh
             */
            $stmt = $this->_conn->Pdo()->prepare($sql);

            /**
             * execute với giá trị tương ứng
             */
            $stmt->execute(array_values($data));

            /**
             * Thành công trả về true
             * ID có thể lấy bằng lastInsertId()
             */
            return true;

        } catch (Exception $e) {
            error_log("create error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * ============================
     * UPDATE
     * ============================
     * Cập nhật bản ghi theo ID
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data)
    {
        try {
            /**
             * Build chuỗi SET động
             * Ví dụ:
             * title = ?, price = ?, status = ?
             */
            $set = "";
            foreach ($data as $key => $value) {
                $set .= "$key = ?, ";
            }
            $set = rtrim($set, ", ");

            /**
             * Câu SQL UPDATE
             */
            $sql = "UPDATE {$this->table} SET $set WHERE {$this->id} = ?";

            $stmt = $this->_conn->Pdo()->prepare($sql);

            /**
             * Gộp giá trị data + id
             */
            $values = array_values($data);
            $values[] = $id;

            return $stmt->execute($values);
        } catch (Exception $e) {
            error_log("update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * ============================
     * DELETE
     * ============================
     * Xóa bản ghi theo ID
     */
    public function delete(int $id): bool
    {
        try {
            $sql = "DELETE FROM {$this->table} WHERE {$this->id} = ?";
            $stmt = $this->_conn->Pdo()->prepare($sql);
            $stmt->execute([$id]);

            /**
             * rowCount:
             * - Trả về số dòng bị ảnh hưởng
             */
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("delete error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * ============================
     * GET ALL BY STATUS
     * ============================
     * Lấy danh sách bản ghi có status = ENABLE
     */
    public function getAllByStatus()
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE status = ?";
            $stmt = $this->_conn->Pdo()->prepare($sql);
            $stmt->execute([self::STATUS_ENABLE]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getAllByStatus error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ============================
     * GET ONE BY NAME
     * ============================
     * Lấy bản ghi theo title
     */
    public function getOneByName($name)
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE title = ?";
            $stmt = $this->_conn->Pdo()->prepare($sql);
            $stmt->execute([$name]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getOneByName error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ============================
     * GET WHERE
     * ============================
     * Lấy dữ liệu theo nhiều điều kiện
     *
     * @param array $conditions
     */
    public function getWhere(array $conditions)
    {
        try {
            /**
             * Build điều kiện WHERE động
             * Ví dụ: status = ? AND category_id = ?
             */
            $keys = array_keys($conditions);
            $where = implode(" AND ", array_map(fn($k) => "$k = ?", $keys));
            $values = array_values($conditions);

            $sql = "SELECT * FROM {$this->table} WHERE $where";
            $stmt = $this->_conn->Pdo()->prepare($sql);
            $stmt->execute($values);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("getWhere error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * ============================
     * QUERY
     * ============================
     * Thực thi câu SELECT tùy ý
     */
    public function query($sql, $params = [])
    {
        $stmt = $this->_conn->Pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * QUERY ONE
     */
    public function queryOne($sql, $params = [])
    {
        $stmt = $this->_conn->Pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * EXECUTE
     * Dùng cho INSERT / UPDATE / DELETE
     */
    public function execute($sql, $params = [])
    {
        $stmt = $this->_conn->Pdo()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Lấy ID vừa insert
     */
    public function lastInsertId()
    {
        return $this->_conn->Pdo()->lastInsertId();
    }

    /**
     * Alias của getOne()
     */
    public function find($id)
    {
        return $this->getOne($id);
    }
}
