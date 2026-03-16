<?php
namespace App\Core;

use Slim\App;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class BaseController {
    protected $app;
    protected $request;
    protected $response;
    protected $requestData = [];
    protected $queryData = [];

    public function __construct(App $app = null) {
        $this->app = $app;
    }

    // Tương tự phương thức init() trong hình
    public function init(
        Request $request,
        Response $response,
        $moduleToCheck = '',
        $roleToCheck = '',
        &$roleObjectIdList = array()
    ) {
        $this->request = $request;
        $this->response = $response;
        $this->requestData = $request->getParsedBody();
        $this->queryData = $request->getQueryParams();

        $cacheControlHeaders = $request->getHeader('Cache-Control');
        $cacheControlHeader = !empty($cacheControlHeaders) ? $cacheControlHeaders[0] : '';
        // $this->cacheConf = preg_match('/public/i', $cacheControlHeader) && !preg_match('/no-cache|no-store/i', $cacheControlHeader);

        $pass = true;
        try {
            // //To prevent race condition in webhook request (access trusted)
            // //We always force accesstrusted to master DB
            // if ($this->hasAccessTrusted()) {
            //     $this->forceMaster();
            // }

            // if ($moduleToCheck != '' && !$this->hasModule($moduleToCheck)) {
            //     $pass = false;

            //     //global assign notpermission if not pass license or role
            //     $this->renderJson(array(
            //         'error' => array('error_module_not_available'),
            //         'detail' => array(
            //             'module' => $moduleToCheck
            //         )
            //     ), 403);
            // }

            // if ($roleToCheck != '' && !$this->hasRole($roleToCheck, $roleObjectIdList)) {
            //     $pass = false;

            //     //global assign notpermission if not pass license or role
            //     $this->renderJson(array(
            //         'error' => array('error_role_not_available'),
            //         'detail' => array(
            //             'role' => $roleToCheck
            //         )
            //     ), 403);
            // }
        } catch (\Exception $ex) {
            $this->renderError(["code" => "error_from_init", "detail" => $ex->getMessage()], 500);
        }

        return $pass;
    }

    protected function renderJson($jsonData, $status = 200)
    {
        $this->response = $this->response->withStatus($status);
        $this->response = $this->response->withHeader('Content-Type', 'application/json');

        //For docker image inspect
        $withInspectCommitQueryParam = '__with_commit__';


        if (defined('BASE_DIR') && isset($this->queryData[$withInspectCommitQueryParam])) {
            $commitOfCore = 'empty';
            $commitOfSdk = 'empty';

            // //read BUILD_SHA from cp-core
            // $commitCorePath = BASE_DIR . '../internal/cp-core/BUILD_SHA';
            // if (file_exists($commitCorePath) && is_readable($commitCorePath)) {
            //     $commitOfCore = (string)file_get_contents($commitCorePath);
            // }

            // //read BUILD_SHA from cp-sdk
            // $commitSdkPath = BASE_DIR . '../internal/cp-sdk/BUILD_SHA';
            // if (file_exists($commitSdkPath) && is_readable($commitSdkPath)) {
            //     $commitOfSdk = (string)file_get_contents($commitSdkPath);
            // }

            $this->response = $this->response->withHeader('X-Commit-Core', $commitOfCore);
            $this->response = $this->response->withHeader('X-Commit-Sdk', $commitOfSdk);
        }

        $this->response->getBody()->write(json_encode($jsonData));
    }


    /**
     * Used to render error with status for all system error
     * @param int $status
     * @param mixed (string | array) $error
     */
    protected function renderError($error, $status = 404)
    {
        $errorList = array();

        if (is_array($error)) {
            $errorList = $error;
        } else {
            $errorList[] = $error;
        }

        if (in_array("unknown_error", $errorList)) {
            $status = 500;
        }

        $this->renderJson(array('error' => $errorList), $status);
    }

    protected function getPaging() {
        $sortby = $this->queryData['sortby'] ?? 'id';
        $sorttype = $this->queryData['sorttype'] ?? 'desc';
        $page = isset($this->queryData['page']) ? (int)$this->queryData['page'] : 1;
        $limit = isset($this->queryData['limit']) ? (int)$this->queryData['limit'] : 20;

        if ($page < 1) $page = 1;
        if ($limit < 1) $limit = 20;

        return [$sortby, $sorttype, $page, $limit];
    }

    protected function getQueryLimit($page, $limit) {
        $offset = ($page - 1) * $limit;
        return " LIMIT $limit OFFSET $offset";
    }

    // // Tương tự phương thức renderJson() trong hình
    // protected function renderJson($data, $status = 200) {
    //     $this->response->getBody()->write(json_encode($data));
    //     // Gán lại response với headers và status
    //     $this->response = $this->response
    //         ->withHeader('Content-Type', 'application/json')
    //         ->withStatus($status);
    // }

    // Tương tự phương thức notfound() trong hình
    protected function notfound() {
        $this->renderJson(['error' => 'Data not found'], 404);
    }
    
    // Phương thức báo lỗi chung
    protected function error($msg = 'Bad Request', $status = 400) {
        $this->renderJson(['error' => $msg], $status);
    }
    // public function hasModule($module)
    // {
    //     $pass = false;

    //     if ($this->hasAccessTrusted()) {
    //         $pass = true;
    //     } else {
    //         //for backward compatible
    //         $pass = true;
    //     }

    //     return $pass;
    // }

    // public function hasAccessTrusted()
    // {
    //     return isset($this->registry) && isset($this->registry->accesstrusted) && $this->registry->accesstrusted;
    // }

    // public function forceMaster()
    // {
    //     // Chức năng dự phòng
    // }

    // public function hasRole($roleToCheck, $roleObjectIdList = array())
    // {
    //     // Chức năng dự phòng cho role
    //     return true;
    // }
}
