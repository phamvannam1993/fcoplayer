<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_person_info_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),

            'acceleration' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'aggression' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'agility' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'balance' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'ballcontrol' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'build_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'club_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'composure' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'crossing' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'curve' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'desc' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'dribbling' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'fame_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'finishing' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'foot_weak' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'freekickaccuracy' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'general_stats' => array(
                'type' => 'text',
                'null' => TRUE,
            ),
            'gkdiving' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'gkhandling' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'gkkicking' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'gkpositioning' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'gkreflexes' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'headingaccuracy' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'height' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'person_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),

            'interceptions' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'jumping' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'l_foot' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'longpassing' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'longshots' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'marking' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'number' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'ovr' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'pay' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'penalties' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'pos_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'positioning' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'properties' => array(
                'type' => 'text',
                'null' => TRUE,
            ),
            'r_foot' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'reactions' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'shortpassing' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'shotpower' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'skill' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'slidingtackle' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'sprintspeed' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'stamina' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'standingtackle' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'strength' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'viewed' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'vision' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'volleys' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'weight' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'wr_att_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'wr_def_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'created_at' => array(
                'type' => 'timestamp',
                'null' => TRUE,
            ),
            'updated_at' => array(
                'type' => 'timestamp',
                'null' => TRUE,
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('person_info', TRUE);
    }

    public function down(){
        
    }
}