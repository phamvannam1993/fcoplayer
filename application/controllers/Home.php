<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
  /**
   * Index Page for this controller.
   *
   * Maps to the following URL
   * 		http://example.com/index.php/welcome
   *	- or -
   * 		http://example.com/index.php/welcome/index
   *	- or -
   * Since this controller is set as the default controller in
   * config/routes.php, it's displayed at http://example.com/
   *
   * So any other public methods not prefixed with an underscore will
   * map to /index.php/welcome/<method_name>
   * @see https://codeigniter.com/userguide3/general/urls.html
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model(['MTournament', 'MSkill', 'MNation', 'MVisitor', 'MPlayer', 'MPageMeta', 'MPersonTournament', 'MLeague', 'MTraits','MPersonBlog', 'MTeam', 'MCountry', 'MPerson', 'Madmin']);
    $this->load->helper(['url', 'func_helper', 'images']);
  }

  public function index() {
    $pageMeta = $this->MPageMeta->getOneBy(['url' => '/']);
    $data["title"] = !empty($pageMeta) ? $pageMeta->meta_title : '';
    $data["description"] =  !empty($pageMeta) ? $pageMeta->meta_des : '';
    $data["title_content"] = !empty($pageMeta) ? $pageMeta->title_content : '';
    $data["content"] = !empty($pageMeta) ? $pageMeta->content : '';
    $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';
    $data["meta_image"] = 'https://cdn.fcoplayers.com/assets/images/fcoplayers-trang-chu.jpg';
    $persons = $this->MPersonTournament->get(['limit' => 14, 'offset' => 0, 'order_by' => 'is_used'], 'id, short_name, image_url, person_id, bt_day, bt_month, bt_year, class_id, slug, person_name, club_id, position, positions, nation_id, weight, height, pay');
    $personArr = [];
    foreach($persons as $person) {
      $person['pos_name'] = "";
      if(!empty($person['positions'])) {
        $properties = json_decode($person['positions'], true);
        if(isset($properties[0])) {
          $propertie = $properties[0]; // Giả sử properties là mảng PHP
        } else {
          $propertie = $properties;
        }
        $person['pos_name'] = isset($properties) ? MPersonBlog::getPosition($propertie['name']) : '';
      }
      $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
      $person['tournament'] = $tournament;
      $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
      if(!empty($country)) {
        $person['country_name'] = $country->name;
        $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
      }
      $icon_url = '';
      if (!empty($person['club_id'])) {
          $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
      } 
      $person['icon_clb'] = $icon_url;
      $personArr[] = $person;
    }
    $data['visitor_total'] = $this->MVisitor->count_all();
    $data['buildList'] = $this->MPersonTournament->buildList();
    $data["persons"] = $personArr;
    $tournaments = $this->MTournament->get(['status' => 1]);
    $data['total'] = count($tournaments);
    $data['tournamentNew'] = $this->MTournament->getOneNew();
    foreach ($tournaments as &$tournament) {
      $personDetail = $this->MPersonTournament->getOneOvr(['class_id' => $tournament['tournament_id']]);
      $tournament['ovr_min'] = $personDetail->ovr ?? 0;
    }
    unset($tournament);
    $data['tournaments'] = $tournaments;
    $data["keywords"] = '';
    // $data['tags'] = $this->extractTagsFromContent($seo['content']);
    $data["seo"] = "";
    $data['canonical'] = base_url();
    $data["tab"] = 0;
    $data["index"] = 1;
    $data['page_css'] = '/assets/css/home.css';
    $this->load->view('front-end/home', $data);
  }

  public function ajaxListPerson() {
    $search_name = $this->input->post('search_name');
    $persons = $this->MPersonBlog->get(['limit' => 16, 'offset' => 0, 'q' => $search_name]);
    $personArr = [];
    foreach($persons as $person) {
      $person['pos_name'] = "";
      if(!empty($person['properties'])) {
        $properties = json_decode($person['properties'], true);
        $propertie = $properties[0]; // Giả sử properties là mảng PHP
        $person['pos_name'] = MPersonBlog::getPosition($propertie['name']);
      }
      $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
      $person['tournament'] = $tournament;
      $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
      if(!empty($country)) {
        $person['country_name'] = $country->name;
        $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
      }
      if (!empty($person['club_id'])) {
          $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
      } else {
          $icon_url = "/assets/images/tournaments/" . $person['class_id'] . ".png";
      }
      $person['icon_clb'] = $icon_url;
      $personArr[] = $person;
    }
    $data["persons"] = $personArr;
    $this->load->view('front-end/ajax/show_person', $data);
  }

  public function ajaxSearchPerson() {
    $q = $this->input->post('q');
    $persons = $this->MPersonTournament->get(['limit' => 20, 'offset' => 0, 'q' => $q]);
    $personArr = [];
    foreach($persons as $person) {
      $person['pos_name'] = "";
     
      if(!empty($person['properties'])) {
        $properties = json_decode($person['properties'], true);
        if(!empty($properties)) {
          $propertie = $properties[0]; // Giả sử properties là mảng PHP
          $person['pos_name'] = MPersonBlog::getPosition($propertie['name']);
        }
      }
      $tournament = $this->MTournament->getOneBy(["tournament_id" => $person['class_id']]);
      $person['tournament'] = $tournament;
      $country = $this->MCountry->getOneBy(["country_id" => $person['nation_id']]);
      if(!empty($country)) {
        $person['country_name'] = $country->name;
        $person['country_icon'] = "/assets/images/country/".$person['nation_id'].".png";
      }
      if (!empty($person['club_id'])) {
          $icon_url = "/assets/images/country/" . $person['club_id'] . ".png";
      } else {
          $icon_url = "/assets/images/tournaments/" . $person['class_id'] . ".png";
      }
      $person['icon_clb'] = $icon_url;
      $personArr[] = $person;
    }
    $data["persons"] = $personArr;
    $this->load->view('front-end/ajax/view_search_person', $data);
  }

  function extractTagsFromContent($htmlContent) {
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
    libxml_clear_errors();

    $tags = [];
    $headings = ['h2'];
    $texts = [];
    foreach ($headings as $heading) {
      foreach ($dom->getElementsByTagName($heading) as $node) {
        $text = trim($node->textContent);
        if (!empty($text)) {
          $id = strtolower(str_replace(' ', '-', $text)); // Tạo ID duy nhất
          if(!in_array($texts, $texts)) {
            $tags[] = [
              'id' => $id,
              'title' => $text,
            ];
            $texts[] = $text;
          }
        }
      }
    }

    return $tags;
  }  

  public function detail($slug)
  {
    $page = $this->Madmin->query_sql_row("SELECT * FROM blogs WHERE type = 1 AND alias = '$slug' ");
    if (!$page) {

      set_status_header(410);
      return $this->load->view('errors/html/error_404');
      return redirect('/');
    }

    if($page['alias'] == 'download-auto-fco') {
      $data['html'] = $page['meta_des'];
      echo $data['html'];die;
    }
    $data['pages'] = $page;
    $data['canonical'] = base_url($page['alias']);
    $data['meta_image'] = $page['image'];
    $data['title'] = $page['meta_title'];
    $data['index'] = 1;
    $data['description'] = $page['meta_des'];
    $data['keywords'] = $page['meta_key'];
    $this->load->view('front-end/blogs/page', $data);
  }
  
  public function author($alias)
  {
    $author = $this->Madmin->get_by(['alias' => $alias], 'admin');
    if ($author == null) {
      set_status_header(410);
      return $this->load->view('errors/html/error_404');
    } else {
      if ($_SERVER['REQUEST_URI'] != '/author/' . $author['alias'] . '') {
        redirect('/author/' . $author['alias'] . '', 'location', 301);
      }
      $data['author'] = $author;
      $data['title'] = $author['title'];
      $data['description'] = $author['meta_des'];
      $data["schema"] = $author['schema'];
      $data['keywords'] = $author['name'];
      $data['meta_image'] = $author['image'];
      $data['index'] = 1;
      return $this->load->view('front-end/author/index', $data);
    }
  }

  public function createSiteMap()
  {
    $muaThe = $this->MTournament->get(['status' => 1]);
    $dataMuathe = [
      [
          "slug" => "mua-the",
          "priority" => '0.8',
          "changefreq" => "always",
          "lastmod" => "2026-02-13 14:10:00"
      ]
    ];

    $muaType1 = [];
    $muaType2 = [];
    $muaType3 = [];
    foreach($muaThe as $mua) {
      $dataMuathe[] = [
        "slug" => "mua-the/".$mua['slug'],
        "changefreq" => "always",
        "priority" => '0.7',
        "lastmod" => date('c', strtotime($mua['created_at']))
      ];
      if($mua['type'] == 1) {
        $muaType1[] = $mua['tournament_id'];
      }
      if($mua['type'] == 2) {
        $muaType2[] = $mua['tournament_id'];
      }
      if($mua['type'] == 3) {
        $muaType3[] = $mua['tournament_id'];
      }
    }

    $this->createSiteMapBy("sitemap_seasons_hub.xml", $dataMuathe);

    if(!empty($muaType1)) {
      $listPerson1 = $this->MPersonTournament->get(['class_ids' => $muaType1], 'id, slug, created_at, class_id');
      $dataPerson = [];
      foreach($listPerson1 as $person) {
        $slugMua = '';
        foreach($muaThe as $mua) { 
          if($mua['tournament_id'] == $person['class_id']) {
            $slugMua = $mua['slug'];
          }
        }
        $dataPerson[] = [
          "slug" => "players/".$person['slug']."-mua-".$slugMua,
          "changefreq" => "always",
          "priority" => '1.0',
          "lastmod" => date('c', strtotime($person['created_at']))
        ];
      }
      $this->createSiteMapBy("sitemap_god_tier.xml", $dataPerson);
    }

    if(!empty($muaType2)) {
      $listPerson2 = $this->MPersonTournament->get(['class_ids' => $muaType2], 'id, slug, created_at, class_id');
      $dataPerson = [];
      foreach($listPerson2 as $person) {
        $slugMua = '';
        foreach($muaThe as $mua) { 
          if($mua['tournament_id'] == $person['class_id']) {
            $slugMua = $mua['slug'];
          }
        }
        $dataPerson[] = [
          "slug" => "players/".$person['slug']."-mua-".$slugMua,
          "changefreq" => "always",
          "priority" => '0.9',
          "lastmod" => date('c', strtotime($person['created_at']))
        ];
      }
      $this->createSiteMapBy("sitemap_rising_stars.xml", $dataPerson);
    }

    if(!empty($muaType3)) {
      $listPerson3 = $this->MPersonTournament->get(['class_ids' => $muaType3], 'id, slug, created_at, class_id');
      $dataPerson = [];
      foreach($listPerson3 as $person) {
        $slugMua = '';
        foreach($muaThe as $mua) { 
          if($mua['tournament_id'] == $person['class_id']) {
            $slugMua = $mua['slug'];
          }
        }
        $dataPerson[] = [
          "slug" => "players/".$person['slug']."-mua-".$slugMua,
          "changefreq" => "always",
          "priority" => '0.1',
          "lastmod" => date('c', strtotime($person['created_at']))
        ];
      }
      $this->createSiteMapBy("sitemap_archive_deep.xml", $dataPerson);
    }
  }

  public function createSiteMapBy($name_file, $page ) {
    $doc = new DOMDocument("1.0", "utf-8");
    $doc->formatOutput = true;
    $r = $doc->createElement("urlset");
    $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
    $doc->appendChild($r);
    //sitemap trang chủ
    foreach ($page as $val) {
        $url = $doc->createElement("url");
        $name = $doc->createElement("loc");
        $name->appendChild($doc->createTextNode(base_url() . $val['slug'].''));
        $url->appendChild($name);
        $lastmod = $doc->createElement("lastmod");
        $lastmod->appendChild($doc->createTextNode($val['lastmod']));
        $url->appendChild($lastmod);
        $changefreq = $doc->createElement("changefreq");
        $changefreq->appendChild($doc->createTextNode($val['changefreq']));
        $url->appendChild($changefreq);
        $priority = $doc->createElement("priority");
        $priority->appendChild($doc->createTextNode($val['priority']));
        $url->appendChild($priority);
        $r->appendChild($url);
    }
    $doc->save($name_file);
  }

  public function blog() {
    $data = [];
    $data['title'] = "Blog FC Online - Tin Tức, Chiến Thuật & Review Cầu Thủ";
    $data['description'] = "Theo dõi tin tức nóng hổi về FC Online: Thông tin các bản cập nhật Roster Update, sự kiện mới, danh sách cầu thủ giới hạn và thay đổi chỉ số Meta game.";
    return $this->load->view('front-end/blogs/list', $data);
  }
}
