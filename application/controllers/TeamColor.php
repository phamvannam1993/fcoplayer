<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class TeamColor extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MPost', 'MCategory','Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/team_color/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            $content = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $post['content']);
            $post['content'] = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"countries");
                } else {
                    $this->Madmin->insert($post,'countries');
                }
                $this->sitemap();
                redirect('/admin/team_color');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "countries");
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
    public function index() {
        $data['title'] = "Danh sách Team Color";
        $data['list'] = $this->Madmin->query_sql("SELECT * FROM countries ORDER BY name ASC");
        $data['content'] = '/back-end/team_color/index';
        $this->load->view('admin/index', $data);
    }
    public function sitemap()
    {
        $sql = "SELECT * FROM countries group by slug ORDER BY id ASC ";
        $cate = $this->Madmin->query_sql($sql);
        $count = count($cate);
        $page = ceil($count / 400);
        for ($i = 1; $i <= $page; $i++) {
            $check_page = ($i - 1) * 400;
            $sql_limit = "SELECT * FROM countries group by slug ORDER BY id ASC  LIMIT {$check_page}, 400";
            $tag_limit = $this->Madmin->query_sql($sql_limit);
            $doc = new DOMDocument("1.0", "utf-8");
            $doc->formatOutput = true;
            $r = $doc->createElement("urlset");
            $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
            $doc->appendChild($r);
            foreach ($tag_limit as $val) {
                $url = $doc->createElement("url");
                $name = $doc->createElement("loc");
                $name->appendChild($doc->createTextNode(base_url(). $val['slug'].'.html'));
                $url->appendChild($name);
                $changefreq = $doc->createElement("changefreq");
                $changefreq->appendChild($doc->createTextNode('daily'));
                $url->appendChild($changefreq);
                $lastmod = $doc->createElement("lastmod");
                $lastmod->appendChild($doc->createTextNode(date('Y-m-d', strtotime($val['updated_at'])) . 'T07:24:06+00:00'));
                $url->appendChild($lastmod);
                $priority = $doc->createElement("priority");
                $priority->appendChild($doc->createTextNode('0.5'));
                $url->appendChild($priority);
                $r->appendChild($url);
            }
            $name = ($i == 1) ? '' : $i - 1;
            $name_file = 'team_color' . $name . ".xml";
            $doc->save($name_file);
            $date = date('Y-m-d', time());
            $sql_check = "SELECT * FROM sitemap  WHERE name = '$name_file' ";
            $row = $this->Madmin->query_sql_num($sql_check);
            if ($row == 0) {
                $data_insert = [
                    'name' => $name_file,
                    'time' => $date
                ];
                $insert = $this->Madmin->insert($data_insert, 'sitemap');
                //\/\/\/\/\/\/\/\\
                $sql = "SELECT * FROM sitemap";
                $sitemap = $this->Madmin->query_sql($sql);
                $doc = new DOMDocument("1.0", "utf-8");
                $doc->formatOutput = true;
                $doc->appendChild($doc->createProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="https://niicolabs.org/assets/css/css_sitemap.xsl"'));
                $r = $doc->createElement("sitemapindex");
                $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
                $doc->appendChild($r);
                foreach ($sitemap as $key => $val) {
                    $url = $doc->createElement("sitemap");
                    $name = $doc->createElement("loc");
                    $name->appendChild($doc->createTextNode(base_url() . $val['name']));
                    $url->appendChild($name);
                    $lastmod = $doc->createElement("lastmod");
                    $lastmod->appendChild($doc->createTextNode($val['time'] . 'T17:28:31+07:00'));
                    $url->appendChild($lastmod);
                    $r->appendChild($url);
                }
                $doc->save("sitemap.xml");
            }
        }
    }
}
