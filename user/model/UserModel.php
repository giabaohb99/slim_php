<?php
namespace User\Model;

use App\Core\BaseModel;
use App\Core\Database;
use PDO;
use Exception;
class UserModel extends BaseModel {
    public $id = 0;
    public $name = "";
    public $email = "";
    public $role = "user";

    // Hàm tạo như trong hình Customer:: __construct($id)
    public function __construct($id = 0) {
        parent::__construct();
        
        if ($id > 0) {
            $this->getData($id);
        }
    }

    public static function getTable() {
        return self::getRealTable('users');
    }

    // Tương tự hàm prepareData() ở tấm hình
    protected function prepareData() {
        return [
            'name' => (string)$this->name,
            'email' => (string)$this->email,
            'role' => (string)$this->role
        ];
    }

    // Lấy thông tin user (như ở hình)
    public function getData($id) {
        $id = (int)$id;
        $sql = 'SELECT * FROM ' . self::getTable() . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        
        if ($row) {
            $this->id = $id;
            $this->getDataByArray($row);
        }
    }

    // Lấy dữ liệu dạng array (như $myCustomer->getJsonData())
    public function getJsonData() {
        return [
            'id' => (int)$this->id,
            'name' => (string)$this->name,
            'email' => (string)$this->email,
            'role' => (string)$this->role
        ];
    }

    public static function getUserByEmail($email) {
        $user = new self();
        $db = Database::getConnection();
        $sql = 'SELECT * FROM ' . self::getTable() . ' WHERE email = :email';
        $stmt = $db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        
        if ($row) {
            $user->id = (int)$row['id'];
            $user->getDataByArray($row);
        }
        
        return $user;
    }


    // Logic nâng cấp thay thế giống ý hệt `updateData()` của User cho việc Add
    public function addData() {
        $sql = 'INSERT INTO ' . self::getTable() . ' 
        (name, 
        email, 
        role)
        VALUES (?, ?, ?)';
       
        try {
            $stmt = $this->db->prepare($sql);
            $res = $stmt->execute([
                (string)$this->name,
                (string)$this->email,
                (string)$this->role
            ]);
            if ($res) {
                // Gán lại ID ngay sau khi thêm
                $this->id = (int)$this->db->lastInsertId();
            } else {
                return false;
            }
            
        } catch (Exception $e) {
            // Có thể dùng để log lỗi sau này: throw new \Exception("error add: " . $e->getMessage());
            throw new Exception($e, 1);
        }
        return $this->id;
    }

    // Logic nâng cấp thay thế giống ý hệt `updateData()` của User cho việc Update
    public function updateData() {
        $sql = 'UPDATE ' . self::getTable() . ' SET 
                name = ?, 
                email = ?, 
                role = ? 
                WHERE id = ?';
                
        try {
            $stmt = $this->db->prepare($sql);
            $res = $stmt->execute([
                (string)$this->name,
                (string)$this->email,
                (string)$this->role,
                (int)$this->id
            ]);
            
            if ($res) {
                return true;
            } else {
                return false;
            }
        } catch (\Exception $e) {
            // Có thể dùng để log lỗi sau này: throw new \Exception("error update: " . $e->getMessage());
            return false;
        }
    }

    public function delete() {
        if ($this->id > 0) {
            $sql = 'DELETE FROM ' . self::getTable() . ' WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id' => $this->id]);
        }
        return false;
    }

    // Get danh sách user có hỗ trợ filter, sort, limit, paging (như hàm getCustomerAddresss hình mẫu)
    public static function getUsers($formData, $sortby, $sorttype, $limit = '', $isCount = false) {
        $db = Database::getConnection();
        
        $where = [];
        $params = [];
        
        // Filter theo keyword mẫu (Tìm kiếm theo name hoặc email)
        if (isset($formData['fkeyword']) && $formData['fkeyword'] !== '') {
            $where[] = "(name LIKE :keyword OR email LIKE :keyword)";
            $params['keyword'] = '%' . $formData['fkeyword'] . '%';
        }
        
        // Nối tham số WHERE
        $whereClause = !empty($where) ? " WHERE " . implode(" AND ", $where) : "";
        
        // Trả về COUNT tổng số dòng
        if ($isCount) {
            $sql = "SELECT COUNT(*) as total FROM " . self::getTable() . $whereClause;
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch();
            return (int)$row['total'];
        } 
        
        // Trả về dữ liệu object
        $allowedSorts = ['id', 'name', 'email', 'role'];
        $sortby = in_array(strtolower($sortby), $allowedSorts) ? $sortby : 'id';
        $sorttype = strtoupper($sorttype) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "SELECT * FROM " . self::getTable() . $whereClause . " ORDER BY $sortby $sorttype" . $limit;
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $user = new self();
            $user->id = (int)$row['id'];
            $user->getDataByArray($row);
            $items[] = $user;
        }
        
        return $items;
    }
}
