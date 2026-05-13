<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Compare extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MPerson', 'MQuestion', 'MTournament', 'Squad_model', 'MPlayer', 'MPageMeta', 'MPersonTournament', 'MPersonBlog', 'MPersonInfo', 'MTraits', 'MTraitPerson', 'MCountry', 'MNation', 'MTeam', 'MSkill', 'MLeague', 'Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->helper('cookie');
    }

    public function index($id1, $id2) {
        $data = [];
        $person1 = $this->MPersonTournament->getOneByID($id1);
        $person1->tournament = $this->MTournament->getOneBy(['tournament_id' => $person1->class_id]);
        $person1->country = $this->MCountry->getOneBy(["country_id" => $person1->nation_id]);
        if(!empty($person1->country)) {
            $person1->country_name = $person1->country->name;
            $person1->country_icon = "/assets/images/country/".$person1->nation_id.".png";
        }
        $traitPersons = $this->MTraitPerson->get(["person_id" =>  $person1->person_id]);
        $traitPersonNews = [];
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersonNews[$traitPersons[$i]["trait_id"]] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $traitPersons = [];
        foreach($traitPersonNews as $traitPersonNew) {
            $traitPersons[] = $traitPersonNew;
        }
        $person1->traitPersons = $traitPersons;
        $person2 = $this->MPersonTournament->getOneByID($id2);
        $person2->tournament = $this->MTournament->getOneBy(['tournament_id' => $person2->class_id]);
        $person2->country = $this->MCountry->getOneBy(["country_id" => $person2->nation_id]);
        if(!empty($person2->country)) {
            $person2->country_name = $person2->country->name;
            $person2->country_icon = "/assets/images/country/".$person2->nation_id.".png";
        }

        $traitPersons = $this->MTraitPerson->get(["person_id" =>  $person2->person_id]);
        $traitPersonNews = [];
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersonNews[$traitPersons[$i]["trait_id"]] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $traitPersons = [];
        foreach($traitPersonNews as $traitPersonNew) {
            $traitPersons[] = $traitPersonNew;
        }
        $person2->traitPersons = $traitPersons;

        $data['person1'] = $person1;
        $data['person2'] = $person2;
        $data['attr_names'] = $this->attr_names();
        $this->load->view('front-end/person/compare', $data);
    }

    function attr_names() {
        return [
            'sprintspeed' => 'Tốc độ',
            'acceleration' => 'Tăng tốc',
            'finishing' => 'Dứt điểm',
            'shotpower' => 'Lực sút',
            'longshots' => 'Sút xa',
            'positioning' => 'Chọn vị trí',
            'volleys' => 'Vô lê',
            'penalties' => 'Penalty',
            'shortpassing' => 'Chuyền ngắn',
            'vision' => 'Tầm nhìn',
            'crossing' => 'Tạt bóng',
            'longpassing' => 'Chuyền dài',
            'freekickaccuracy' => 'Đá phạt',
            'curve' => 'Sút xoáy',
            'dribbling' => 'Rê bóng',
            'ballcontrol' => 'Giữ bóng',
            'agility' => 'Khéo léo',
            'balance' => 'Thăng bằng',
            'reactions' => 'Phản ứng',
            'marking' => 'Kèm người',
            'standingtackle' => 'Lấy bóng',
            'interceptions' => 'Cắt bóng',
            'headingaccuracy' => 'Đánh đầu',
            'slidingtackle' => 'Xoạc bóng',
            'strength' => 'Sức mạnh',
            'stamina' => 'Thể lực',
            'aggression' => 'Quyết đoán',
            'jumping' => 'Nhảy',
            'composure' => 'Bình tĩnh',
            'gkdiving' => 'TM đổ người',
            'gkhandling' => 'TM bắt bóng',
            'gkkicking' => 'TM phát bóng',
            'gkreflexes' => 'TM phản xạ',
            'gkpositioning' => 'TM chọn vị trí'
        ];
    }
}