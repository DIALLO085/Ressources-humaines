<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDirectionTable extends Migration
{
    public function up()
    {
        //
        
        $this->forge->addField([
            'id'            => [
                'type'           => 'INT',

                'unsigned'       => true,
                'auto_increment' => true,
            ],
             'nom'    => [
                'type'           => 'VARCHAR',
                'constraint'     => 150,
             ],
            'description'     => [
                'type'           => 'TEXT',
                'null'        => false
            ],
             
        ]);

        $this->forge->addPrimaryKey('id' );
        $this->forge->createTable('directions');
    }

    public function down()
    {
        //
          $this->forge->dropTable('directions');
    }
}
