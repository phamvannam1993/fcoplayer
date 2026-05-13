<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_persons_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'profile_id' => array(
                'type' => 'INT',
            ),
            'person_id' => array(
                'type' => 'INT',
            ),
            'name' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'name_sort' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'thumb' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'icon' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'slug' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'class_id' => array(
                'type' => 'INT',
            ),
            'nation_id' => array(
                'type' => 'INT',
            ),
            'club_id' => array(
                'type' => 'INT',
            ),
            'is_nation_team' => array(
                'type' => 'INT',
            ),
            'properties' => array(
                'type' => 'TEXT',
            ),
            'position' => array(
                'type' => 'TEXT',
            ),
            'clubs' => array(
                'type' => 'TEXT',
            ),
            'pay' => array(
                'type' => 'INT',
            ),
            'ovr' => array(
                'type' => 'INT',
            ),
            'price_vn' => array(
                'type' => 'INT',
            ),
            'price_kr' => array(
                'type' => 'INT',
            ),
            'height' => array(
                'type' => 'INT',
            ),
            'col1' => array(
                'type' => 'INT',
            ),
            'col2' => array(
                'type' => 'INT',
            ),
            'col3' => array(
                'type' => 'INT',
            ),
            'l_foot' => array(
                'type' => 'INT',
            ),
            'r_foot' => array(
                'type' => 'INT',
            ),
            'foot_weak' => array(
                'type' => 'INT',
            ),
            'lv' => array(
                'type' => 'INT',
            ),
            'created_at' => array(
                'type'      => 'timestamp',
                'null' => TRUE,
            ),
            'updated_at' => array(
                'type'      => 'timestamp',
                'null' => TRUE,
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('persons', TRUE);
    }

    public function down(){
        
    }
}