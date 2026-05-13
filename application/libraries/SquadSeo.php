<?php
class SquadSeo {

    private $player_entities = [
        "messi","ronaldo","gullit","pele","mbappe","neymar"
    ];

    private $team_entities = [
        "chelsea","real madrid","barcelona","mu","arsenal","liverpool"
    ];

    private $game_entities = [
        "meta","sơ đồ","chien thuat","4-2-3-1","4-3-3"
    ];

    public function generate_hash($players,$formation)
    {
        sort($players);
        $data = json_encode([
            "formation"=>$formation,
            "players"=>$players
        ]);

        return hash("sha256",$data);
    }

    public function spam_score($title,$desc)
    {
        $score = 0;

        if(strlen($title)<10)
            $score+=3;

        if(strlen($desc)<50)
            $score+=3;

        $text = strtolower($title." ".$desc);

        if(preg_match('/(.)\1{4,}/',$text))
            $score+=5;

        if(preg_match('/(123){2,}/',$text))
            $score+=5;

        if(preg_match('/[!@#$%^&*?]{5,}/',$text))
            $score+=3;

        if(!$this->has_entity($text))
            $score+=4;

        return $score;
    }

    private function has_entity($text)
    {
        $entities = array_merge(
            $this->player_entities,
            $this->team_entities,
            $this->game_entities
        );

        foreach($entities as $e)
        {
            if(strpos($text,$e)!==false)
                return true;
        }

        return false;
    }

    public function count_words($text)
    {
        $text = trim($text);
        return mb_strlen($text, 'UTF-8');
    }

    public function classify($spam,$word,$upgrade,$tactics)
    {
        if($spam>5)
        {
            if($upgrade || $tactics)
                return "custom";

            return "raw";
        }

        if($upgrade && $tactics && $word>300)
            return "hero";

        if($upgrade || $tactics)
            return "custom";

        return "raw";
    }

    public function slug($text)
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/','-',$text);
        return trim($text,'-');
    }

    public function generate_meta($data)
    {
        if($data['spam_score']>5)
        {
            return [
                "title"=>"Đội hình ".$data['team_color']." ".$data['formation']." | FCO Players",
                "description"=>"Tham khảo đội hình ".$data['team_color']." ".$data['formation']." mức lương ".$data['salary']." tại FCO Players."
            ];
        }

        return [
            "title"=>$data['title']." - Team ".$data['team_color']." | FCO Players",
            "description"=>substr($data['description'],0,150)
        ];
    }

    public function build_url($type,$hash,$user,$slug,$id)
    {
        if($type==3)
        {
            return [
                "url"=>"/squad-reviews/".$slug."-".$id,
                "canonical"=>"/squad-reviews/".$slug."-".$id
            ];
        }

        if($type==2)
        {
            return [
                "url"=>"/squad/".$user."-".$hash,
                "canonical"=>"/squad/master/".$hash
            ];
        }

        return [
            "url"=>"/squad/master/".$hash,
            "canonical"=>"/squad/master/".$hash
        ];
    }

}