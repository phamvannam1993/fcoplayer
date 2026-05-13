<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');

class Worker extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['MPost', 'MCategory', 'MCountry', 'MPerson', 'Madmin', 'MPersonTournament', 'MTournament']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function clone_user($id)
    {
        // Chỉ cho chạy CLI
        if (!$this->input->is_cli_request()) {
            exit("Only CLI");
        }
        $person_id = $id;
        $person =  $this->MPerson->getOneBy(['person_id' => $person_id], 'result');
        if($person['is_updated'] == 0) {
            $this->cloneByUser($person);
        }
    }

    public function cloneByUser($person) {
        $url = "https://fo4players.com/icontm-pele-p".$person['person_id'];

        $html = file_get_contents($url);

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        // Lấy <div class="d-flex align-items-center mb-2"> đầu tiên
        $node = $xpath->query("//div[contains(@class, 'align-items-center')]/b")->item(0);
        
        $birthday = $node ? trim($node->textContent) : null;
      

        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $rows = $xpath->query("//table//tr[position() > 1]"); // bỏ dòng th <th>
        $data = [];

        foreach ($rows as $row) {
            $cols = $row->getElementsByTagName("td");

            if ($cols->length < 2) continue;

            // YEAR
            $year = trim($cols->item(0)->textContent);
            if (!preg_match('/^\d{4}~(\d{4})?$/', $year)) {
                continue; // Không hợp lệ → bỏ
            }
            // CLUB NAME
            $clb = "";
            $span = $cols->item(1)->getElementsByTagName("span")->item(0);
            if ($span) {
                $clb = trim($span->textContent);
            } else {
                $clb = trim($cols->item(1)->textContent);
            }

            // IMG URL
            $img = $cols->item(1)->getElementsByTagName("img")->item(0);
            $img_url = "";

            if ($img) {
                $src = $img->getAttribute("src");

                // Lấy tên file clubXXX.png
                if (preg_match('/club(\d+)\.png/', $src, $m)) {
                    $img_url = "/assets/images/clubs/club" . $m[1] . ".png";
                }
            }

            // CHO MƯỢN
            $cho_muon = trim($cols->item(2)->textContent);

            // Tạo record
            $item = [
                "year" => $year,
                "clb" => $clb,
                "cho_muon" => "",
                "img_url" => $img_url
            ];

            // KEY để lọc trùng chính xác 100%
            $key = $year . "|" . $clb . "|" . $img_url;

            $data[$key] = $item; // tự loại trùng
        }
        $result = [];
        if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthday, $m)) {
            $result = [
                'bt_day'   => $m[1],
                'bt_month' => $m[2],
                'bt_year'  => $m[3],
            ];
        } 
        $data = array_values($data);
        
        // 🎯 Lấy chỉ số ẩn (traits)
        $traits = [];
        $traitImgs = $xpath->query("//div[contains(text(), 'Chỉ số ẩn')]/following-sibling::div//img");

        // Một số trang có cấu trúc hơi khác → fallback
        if ($traitImgs->length == 0) {
            $traitImgs = $xpath->query("//div[contains(@class, 'd-md-flex')]//img[contains(@src, '/client/img/traits/')]");
        }

        foreach ($traitImgs as $img) {
            $traits[] = [
                'ten' => trim($img->getAttribute('alt')),
                'anh' => trim($img->getAttribute('src')),
            ];
        }

        if(!empty($result)) {
            $result['clb_infos'] = json_encode($data);
            $result['is_updated'] = 1;
            $this->MPersonTournament->updateWhere($person['name'], $result);
        }
    }
}
