<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvenementTable extends Migration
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
            'titre'        => [
                'type'           => 'VARCHAR',
                'constraint'     => 150,
            ],
            'description'  => [
                'type'           => 'TEXT',
                'null'           => true,
            ],
            'date_debut'   => [
                'type'           => 'TEXT',
               'constraint'       =>50,
                'null'           => false,
            ],
            'date_fin'     => [
               'type'           => 'TEXT',
               'constraint'       =>50,
                'null'           => false,
            ],
            'type_evenement_id'         => [
                'type'           => 'INT', 
                'unsigned'       => true, 
            ],
           
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignkey('type_evenement_id','type_evenements','id','CASCADE','CASCADE');
        $this->forge->createTable('evenements');
    }

    public function down()
    {
        //
         $this->forge->dropTable('evenements');
    }
}
