<?php
namespace App\Core;

abstract class BaseModel {
    protected $db;

    public function __construct() {
        // Lấy PDO connection instance từ Database
        $this->db = Database::getConnection();
    }

    // Hàm trả về tên table chuẩn xác định (VD có thể tích hợp prefix nếu muốn)
    public static function getRealTable($tableName) {
        return $tableName;
    }

    // Phải được implement bởi từng lớp cụ thể
    abstract public static function getTable();
    abstract protected function prepareData();

    // Map các cột từ database về properties của object (giống như $this->getDataByArray() ở hình)
    public function getDataByArray($row) {
        if (!is_array($row)) return;
        foreach ($row as $key => $value) {
            // Nạp dữ liệu vào các properties tương ứng
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

}
