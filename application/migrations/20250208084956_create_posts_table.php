<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_posts_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'title' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'slug' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'description' => array(
                'type' => 'text',
                'null' => TRUE,
            ),
            'number_view' => array(
                'type' => 'INT',
            ),
            'post_type' => array(
                'type' => 'INT',
            ),
            'star' => array(
                'type' => 'INT',
                'constraint' => '5',
            ),
            'text_search_google' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'image' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'content_2' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'image2' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'content_3' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'image3' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'content_4' => array(
                'type' => 'varchar',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'image4' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'video_url' => array(
                'type' => 'varchar',
                'constraint' => '255',
                'null' => TRUE,
            ),
            'category_id' => array(
                'type' => 'INT',
                'constraint' => '5',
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
        $this->dbforge->create_table('posts', TRUE);
    }

    public function down(){
        
    }
}