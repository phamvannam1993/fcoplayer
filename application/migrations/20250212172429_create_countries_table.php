<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_countries_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'name' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'icon' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'country_id' => array(
                'type' => 'INT',
            ),
            'nation_id' => array(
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
        $this->dbforge->create_table('countries', TRUE);
    }

    public function down(){
        
    }
}