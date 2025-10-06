<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatetypeEvenementTable extends Migration
{
    public function up()
    {
        //
        
          $this->forge->addField([
            'id'           => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'libelle'          => [
                'type'           => 'VARCHAR',
                'constraint'     => 150,
            ], 
            
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('type_evenements');
    }

    public function down()
    {
        //
           $this->forge->dropTable('type_evenements');
    }
}
