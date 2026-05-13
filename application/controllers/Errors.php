<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Errors extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Redirect_model');
        $this->load->helper('url');
        $this->load->database();
    }

    public function page_missing()
    {
        // Lấy path hiện tại
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (!$path) {
            $path = '/';
        }

        // Chuẩn hóa path
        $path = '/' . trim($path, '/');

        // Tìm redirect trong DB
        $match = $this->Redirect_model->find_match($path);

        if ($match) {

            // tăng hit
            $this->Redirect_model->bump_hit($match['id']);

            $target = $match['target'];
            $code   = (int)$match['code'];

            if (!$code) {
                $code = 301;
            }

            // nếu target là relative path
            if (!preg_match('#^https?://#i', $target)) {
                $target = site_url(ltrim($target, '/'));
            }

            redirect($target, 'location', $code);
            return;
        }

        // Không match -> log 404
        $this->db->insert('redirect_logs', [
            'path'       => $path,
            'referer'    => $this->input->server('HTTP_REFERER', true),
            'user_agent' => $this->input->server('HTTP_USER_AGENT', true),
            'ip'         => $this->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Set status header
        $this->output->set_status_header(404);

        // Load view 404
        $this->load->view('errors/html/error_404');
    }
}