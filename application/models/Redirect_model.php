<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Redirect_model extends CI_Model
{
    public function find_match($path)
    {
        $path = $this->normalize_path($path);

        // 1) Match exact trước (nhanh)
        $row = $this->db->where([
                'is_active' => 1,
                'is_regex'  => 0,
                'source'    => $path
            ])->get('redirects')->row_array();

        if ($row) return $row;

        // 2) Match regex (nếu dùng)
        $regexRows = $this->db->where([
                'is_active' => 1,
                'is_regex'  => 1
            ])->get('redirects')->result_array();

        foreach ($regexRows as $r) {
            $pattern = '#^' . $r['source'] . '$#i';
            if (@preg_match($pattern, $path, $m)) {

                // Cho phép thay $1, $2... giống WP
                $target = $r['target'];
                for ($i = 1; $i < count($m); $i++) {
                    $target = str_replace('$'.$i, $m[$i], $target);
                }

                $r['target'] = $target;
                return $r;
            }
        }

        return null;
    }

    public function bump_hit($id)
    {
        $this->db->set('hit_count', 'hit_count + 1', FALSE)
                 ->where('id', (int)$id)
                 ->update('redirects');
    }

    private function normalize_path($path)
    {
        // bỏ query string, chỉ lấy path
        $path = parse_url($path, PHP_URL_PATH) ?: $path;
        $path = '/' . ltrim($path, '/');
        $path = rtrim($path, '/');
        return $path === '' ? '/' : $path;
    }
}
