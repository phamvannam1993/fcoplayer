<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MTeam extends CI_Model {

    public function getAllPlayers() {
        return $this->db->select('player_id, player_name')
                        ->from('player')
                        ->order_by('player_name','ASC')
                        ->get()->result_array();
    }

    public function createTeam($data) {
        $this->db->insert('team_color', $data);
        return $this->db->insert_id();
    }

    public function getTeam($teamId) {
        return $this->db->from('team_color')
                        ->where('team_color_id', (int)$teamId)
                        ->get()->row_array();
    }

    public function getTeamPlayersMap($teamId) {
        $rows = $this->db->select('player_id, ct_value')
                         ->from('team_color_player')
                         ->where('team_color_id', (int)$teamId)
                         ->get()->result_array();
        $map = [];
        foreach ($rows as $r) $map[(int)$r['player_id']] = $r['ct_value'];
        return $map;
    }

    public function addPlayersToTeam($teamId, $playersCT) {
        // $playersCT: [player_id => ct_value]
        $teamId = (int)$teamId;

        if (empty($playersCT)) return true;

        // Chống trùng input
        $playersCT = $this->dedupePlayersCT($playersCT);

        // Chống trùng DB: lấy danh sách đã có
        $existing = $this->db->select('player_id')
                             ->from('team_color_player')
                             ->where('team_color_id', $teamId)
                             ->where_in('player_id', array_keys($playersCT))
                             ->get()->result_array();
        $existSet = [];
        foreach ($existing as $e) $existSet[(int)$e['player_id']] = true;

        $batch = [];
        foreach ($playersCT as $pid => $ct) {
            $pid = (int)$pid;
            if (isset($existSet[$pid])) continue; // bỏ qua trùng
            $batch[] = [
                'team_color_id' => $teamId,
                'player_id'     => $pid,
                'ct_value'      => ($ct === '' ? null : (int)$ct),
            ];
        }

        if (!empty($batch)) {
            return $this->db->insert_batch('team_color_player', $batch);
        }
        return true;
    }

    public function updateTeam($teamId, $data) {
        return $this->db->where('team_color_id', (int)$teamId)
                        ->update('team_color', $data);
    }

    public function syncTeamPlayers($teamId, $playersCT) {
        // Đồng bộ: remove những player không còn, update ct_value, add player mới
        $teamId = (int)$teamId;

        $playersCT = $this->dedupePlayersCT($playersCT);
        $newIds = array_map('intval', array_keys($playersCT));

        // Xóa những cầu thủ bị bỏ chọn
        if (empty($newIds)) {
            $this->db->where('team_color_id', $teamId)->delete('team_color_player');
            return true;
        } else {
            $this->db->where('team_color_id', $teamId)
                     ->where_not_in('player_id', $newIds)
                     ->delete('team_color_player');
        }

        // Lấy existing để update/insert
        $existing = $this->db->select('player_id')
                             ->from('team_color_player')
                             ->where('team_color_id', $teamId)
                             ->where_in('player_id', $newIds)
                             ->get()->result_array();
        $existSet = [];
        foreach ($existing as $e) $existSet[(int)$e['player_id']] = true;

        // Update CT cho cái đã có
        foreach ($playersCT as $pid => $ct) {
            $pid = (int)$pid;
            if (isset($existSet[$pid])) {
                $this->db->where('team_color_id', $teamId)
                         ->where('player_id', $pid)
                         ->update('team_color_player', [
                             'ct_value' => ($ct === '' ? null : (int)$ct),
                         ]);
            }
        }

        // Insert cái mới
        $this->addPlayersToTeam($teamId, $playersCT);
        return true;
    }

    private function dedupePlayersCT($playersCT) {
        // Nếu input bị trùng key/giá trị, ưu tiên CT cuối
        // $playersCT có thể truyền từ JSON => key string
        $clean = [];
        foreach ($playersCT as $pid => $ct) {
            $pid = (int)$pid;
            if ($pid <= 0) continue;
            $clean[$pid] = $ct;
        }
        return $clean;
    }

    public function getActiveTeams($playerIds) {

        $this->db->select('
            tc.team_color_id,
            tc.team_name,
            tc.attributes_json,
            tc.min_players,
            COUNT(tcp.player_id) AS matched_players,
            GROUP_CONCAT(p.player_name SEPARATOR ", ") AS player_names
        ');
        $this->db->from('team_color tc');
        $this->db->join('team_color_player tcp', 'tc.team_color_id = tcp.team_color_id');
        $this->db->join('player p', 'p.player_id = tcp.player_id');
        $this->db->where_in('tcp.player_id', $playerIds);
        $this->db->group_by('tc.team_color_id');
        $this->db->having('matched_players >= tc.min_players');
    
        $query = $this->db->get();
        return $query->result_array();
    }
    
    private function getPlayersByTeam($teamColorId, $playerIds) {
        $this->db->select('p.player_id, p.player_name');
        $this->db->from('player p');
        $this->db->join('team_color_player tcp', 'p.player_id = tcp.player_id');
        $this->db->where('tcp.team_color_id', $teamColorId);
        $this->db->where_in('p.player_id', $playerIds);

        return $this->db->get()->result_array();
    }

        
    public function getTeamByPlayer($playerId) {
        $this->db->select('tc.team_name');
        $this->db->from('team_color tc');
        $this->db->join('team_color_player tcp', 'tc.team_color_id = tcp.team_color_id');
        $this->db->where('tcp.player_id', $playerId);

        return $this->db->get()->result_array();
    }
}
