<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProfilTable extends Migration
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
             'libelle'    => [
                'type'           => 'VARCHAR',
                'constraint'     => 100,
             ],
            
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('profils');
    }

    public function down()
    {
        //
        
          $this->forge->dropTable('profils');
    }
}
