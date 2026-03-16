<?php
namespace User\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use User\Model\UserModel;
use App\Core\BaseController;
use Exception;

class UserController extends BaseController {

    // Method run() theo hình ảnh
    public function run() {
        $this->app->get('/users', [$this, 'index']);
        $this->app->post('/users', [$this, 'create']);
        $this->app->get('/users/{id}', [$this, 'show']);
        $this->app->put('/users/{id}', [$this, 'update']);
        $this->app->delete('/users/{id}', [$this, 'delete']);
    }

    // GET /users - Danh sách User
    public function index(Request $request, Response $response) {
        if ($this->init($request, $response)) {
            $queryData = $this->queryData; // Đã hỗ trợ bởi BaseController
            $formData = [];
            
            if (isset($queryData['keyword'])) {
                $formData['fkeyword'] = trim($queryData['keyword']);
            }

            // Sử dụng list() từ helper getPaging()
            list($sortby, $sorttype, $page, $limit) = $this->getPaging();
            
            // Tính tổng số lượng data theo điều kiện là tham số cuối (true)
            $total = (int)UserModel::getUsers($formData, $sortby, $sorttype, '', true);
            
            // Lấy item danh sách thực tế
            $items = UserModel::getUsers(
                $formData,
                $sortby,
                $sorttype,
                $this->getQueryLimit($page, $limit),
                false
            );
            
            $jsondata = array(
                'total' => $total,
                'currentpage' => $page,
                'limit' => $limit,
                'items' => array()
            );
            
            foreach ($items as $myUser) {
                // Render Array logic như getJsonData()
                $jsondata['items'][] = $myUser->getJsonData();
            }
            
            $this->renderJson($jsondata);
        }
        return $this->response;
    }

    // GET /users/{id} - Lấy chi tiết user
    public function show(Request $request, Response $response, array $args) {
        if ($this->init($request, $response)) {
            // Truyền ID vào Constructor để tự động lookup Database (Giống $myCustomer = new Customer($id))
            $myUser = new UserModel((int)$args['id']);
            
            if ($myUser->id > 0) {
                $jsonData = $myUser->getJsonData();
                $this->renderJson($jsonData);
            } else {
                $this->notfound();
            }
        }
        // Luôn trả về biến response đã thay đổi (giống return $this->response)
        return $this->response;
    }

    // POST /users - Tạo User
    public function create(Request $request, Response $response) {
        if ($this->init($request, $response)) {
            $error = [];
            try {
            $formData = $this->requestData;
            // validate data
            $this->validateAddUser($formData, $error);
            if(!empty($error)){
                throw new Exception("Error", 1);
            }
            
            // Theo style object gán thuộc tính riêng biệt (Giống $myAddress->fullname = ...)
            $myUser = new UserModel();
            $myUser->name = (string)($formData['name'] ?? '');
            $myUser->email = (string)($formData['email'] ?? '');
            $myUser->role = (string)($formData['role'] ?? 'user');
            
            if ($myUser->addData()) { // Hàm xử lý logic save
                $this->renderJson($myUser->getJsonData(), 201);
            } else {
                $this->error('Failed to create user', 500);
            }

            } catch (\Throwable $th) {
                $this->error($error, 422);
                // neeu dưới dev thì in message cũng được nhưng nếu sử dụng thì tắt message đi
                // echo $th->getMessage();
            }
           
        }
        return $this->response;
    }
    private function validateAddUser($formData , &$error) {
        if (empty($formData['name'])) {
            $error[] = 'Name is required.';
        }
        if (empty($formData['email'])) {
            $error[] = 'Email is required.';
        }else{
            if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
                $error[] = 'Email is invalid.';
            }
            $user = UserModel::getUserByEmail($formData['email']); 
            if($user->id > 0){
                $error[] = 'Email is already exists.';
            }
        }
    }



    // PUT /users/{id} - Cập nhật thông tin
    public function update(Request $request, Response $response, array $args) {
        if ($this->init($request, $response)) {
            // Lấy ID tự động lookup
            $myUser = new UserModel((int)$args['id']);
            
            if ($myUser->id > 0) {
                $formData = $this->requestData;
                
                // Trực tiếp gán các thuộc tính mới
                if (isset($formData['name'])) $myUser->name = (string)$formData['name'];
                if (isset($formData['email'])) $myUser->email = (string)$formData['email'];
                if (isset($formData['role'])) $myUser->role = (string)$formData['role'];
                
                if ($myUser->updateData()) {
                    $this->renderJson($myUser->getJsonData());
                } else {
                    $this->error('Failed to update data.', 500);
                }

            } else {
                $this->notfound();
            }
        }
        return $this->response;
    }

    // DELETE /users/{id} - Xóa User
    public function delete(Request $request, Response $response, array $args) {
        if ($this->init($request, $response)) {
            $myUser = new UserModel((int)$args['id']);
            
            if ($myUser->id > 0) {
                if ($myUser->delete()) {
                    $this->renderJson(['message' => 'User successully deleted']);
                } else {
                    $this->error('Failed delete.', 500);
                }
            } else {
                $this->notfound();
            }
        }
        return $this->response;
    }
}
