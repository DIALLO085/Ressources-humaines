<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFormationTable extends Migration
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
            'libelle'        => [
                'type'           => 'VARCHAR',
                'constraint'     => 150,
            ],
            'statuts'         => [
                'type'           => 'INT', 
                 'default'       => 1,
                 'null'           => false,
            ], 
             
        ]);

        $this->forge->addPrimaryKey('id'); 
        $this->forge->createTable('formations');
    }

    public function down()
    {
        //
           $this->forge->dropTable('formations');
    }
}
