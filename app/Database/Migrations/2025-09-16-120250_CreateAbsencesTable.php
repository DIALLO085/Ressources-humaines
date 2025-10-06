<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsencesTable extends Migration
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
            'employe_id'    => [
                'type'           => 'INT', 
                'unsigned'       => true,
            ],
            'date_debut'  => [
                'type'           => 'TEXT',
               'constraint'       =>50,
                'null'           => false,
                ],
            'date_fin'  => [
              'type'           => 'TEXT',
               'constraint'       =>50,
                'null'           => false,
           
            ],
            'rapports'     => [
                'type'           => 'BOOLEAN', 
                'default'        => false,  
            ],
             
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('employe_id', 'employes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('absences');
    }

    public function down()
    {
        //
         $this->forge->dropTable('absences');
    }
}
