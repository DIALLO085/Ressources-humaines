<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatetypeCongeTable extends Migration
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
            'libelle'          => [
                'type'           => 'VARCHAR',
                'constraint'     => 100,
                'null'           => false,
            ], 
              
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('type_conges');
    
    }

    public function down()
    {
        //
           $this->forge->dropTable('type_conges');
    }
}
