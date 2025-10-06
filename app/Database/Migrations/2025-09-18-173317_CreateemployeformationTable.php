<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateemployeformationTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'employe_id' => [
                'type'       => 'INT',
                'constrainte' =>11,
                'unsigned'   => true,
            ],
            'formation_id' => [
                'type'       => 'INT', 
                 'constrainte' =>11,
                'unsigned'   => true,
            ], 
             
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('employe_id', 'employes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('formation_id', 'formations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('employe_formations');
    }

    public function down()
    {
        $this->forge->dropTable('employe_formations');
    }
}

