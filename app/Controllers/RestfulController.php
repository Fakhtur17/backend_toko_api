<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class RestfulController extends ResourceController
{
    // Semua response default dalam bentuk JSON
    protected $format = 'json';

    /**
     * Fungsi helper untuk membungkus hasil response API
     *
     * @param int         $code   HTTP status code (200, 400, 404, dll)
     * @param string      $status 'success' / 'error' / dll
     * @param mixed|null  $data   data yang mau dikirim ke client
     */
    protected function responseHasil(int $code, string $status, $data = null)
    {
        return $this->respond([
            'code'   => $code,
            'status' => $status,
            'data'   => $data,
        ], $code);
    }
}
