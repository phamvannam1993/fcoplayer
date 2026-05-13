<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_trait_person_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'trait_id' => array(
                'type' => 'INT',
            ),
            'person_id' => array(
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
        $this->dbforge->create_table('trait_persons', TRUE);
    }

    public function down(){
        
    }
}