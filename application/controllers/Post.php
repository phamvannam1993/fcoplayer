<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Post extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MPost', 'MCategory']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function form($id = 0) {
        $data['time_post'] = time();
        $data['content'] = '/back-end/post/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        $data['categories'] = $this->MCategory->get([]);
        $data['types'] = $this->MPost->listType();
        if(!empty($post)) {
            if (isset($_FILES['image']) && $_FILES['image']['name'] !== "") {
                $folder = "assets/uploads/posts";
                $post["image"] = $this->putFile($_FILES["image"], $folder, "image");
            }
            if (isset($_FILES['video']) && $_FILES['video']['name'] !== "") {
                $folder = "assets/uploads/posts";
                $post["video_url"] = $this->putFile($_FILES["video"], $folder, "video");
            }
            if (isset($_FILES['image2']) && $_FILES['image2']['name'] !== "") {
                $folder = "assets/uploads/posts";
                $post["image2"] = $this->putFile($_FILES["image2"], $folder, "image2");
            }
            if (isset($_FILES['image3']) && $_FILES['image3']['name'] !== "") {
                $folder = "assets/uploads/posts";
                $post["image3"] = $this->putFile($_FILES["image3"], $folder, "image3");
            }
            if (isset($_FILES['image4']) && $_FILES['image4']['name'] !== "") {
                $folder = "assets/uploads/posts";
                $post["image4"] = $this->putFile($_FILES["image4"], $folder, "image4");
            }
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->MPost->update($id, $post);
                } else {
                    $this->MPost->insert($post);
                }
                redirect('/admin/post');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $post = $this->MPost->getOneByID($id);
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    function putFile($file, $folder, $name)
    {
        $time = time();
        if ($file['name'] !== "") {
            $ext = getExtensionFile($file['name']);
            if (empty($ext)) {
                return "";
            }
            $fileName = $time . $ext;
            $config['file_name'] = $fileName;
            $config['upload_path'] = $folder;
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($name)) {
                $error = array('error' => $this->upload->display_errors());
            }
            return $config['upload_path'] . '/' . $fileName;
        }
        return "";
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MPost->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function detail($slug) {
        $data['canonical'] = full_path();
        $post = $this->MPost->getOneBy(["slug" => $slug]);
        if(empty($post)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $list = $this->MPost->get([]);
        $data['title'] = $post->title;
        $data["description"] = $post->meta_des;
        $data["keyword"] = $post->keyword;
        $data['post'] = $post;
        $data['categories'] = $list;
        $this->load->view('front-end/post/detail', $data);
    }

    public function index() {
        $data['title'] = "Danh sách bài viết";
        $list = $this->MPost->get([]);
        $data['list'] = $list;
        $data['types'] = $this->MPost->listType();
        $data['content'] = '/back-end/post/index';
        $this->load->view('admin/index', $data);
    }
}
