<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Category extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MCategory','MAccount','MPost']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function form($id = 0) {
        $data['time_post'] = time();
        $data['content'] = '/back-end/category/form';
        $data['id'] = $id;
        $category = $this->input->post("category");
       
        if(!empty($category)) {
            if($id == 0) {
                $category['created_at'] = date('Y-m-d H:i:s');
            }
            $category['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->MCategory->update($id, $category);
                } else {
                    $this->MCategory->insert($category);
                }
                redirect('/admin/category');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $category = $this->MCategory->getOneByID($id);
            $data["category"] = $category;
        }
        $this->load->view('admin/index', $data);
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MCategory->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function detail($slug) {
        $data['canonical'] = full_path();
        $category = $this->MCategory->getOneBy(["slug" => $slug]);
        if(empty($category)) {
            if(empty($category)) {
                $post = $this->MPost->getOneBy(["slug" => $slug]);
                if(!$post) {
                    
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
                  return redirect('/');
                }
                redirect('/' . $slug . '-c'.sprintf("%02d",$post->id).'.html', 'location', 301);
            } 
        }
        $list = $this->MCategory->get([]);
        $data['title'] = $category->title;
        $data["description"] = $category->meta_des;
        $data["keyword"] = $category->keyword;
        $data['category'] = $category;
        $categories = $this->MCategory->get([]);
        $data['categories'] = $categories;
        $posts = $this->MPost->list(['category_id' =>$category->id],[]);
        $data['posts'] = $posts;
        $this->load->view('front-end/acc_games/index',$data);
    }

    public function index() {
        $data['title'] = "Danh sách danh mục";
        $list = $this->MCategory->get([]);
        $data['list'] = $list;
        $data['content'] = '/back-end/category/index';
        $this->load->view('admin/index', $data);
    }
}
