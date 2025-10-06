<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatepieceJustificativeTable extends Migration
{
    public function up()
    {
        //
                $this->forge->addField([
            'id'              => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
             'libelle'    => [
                'type'           => 'VARCHAR',
                'constraint'     => 100,
            ],
            'absence_id'      => [
                'type'           => 'INT', 
                'unsigned'       => true,
                'null'           => true,
          
            ],
            'fichier'     => [
                'type'           => 'VARCHAR',
                'constraint'     => 255,
            ],
             'date_ajout'     => [
                'type'           => 'TEXT',
               'constraint'       =>50,
                'null'        => true,
            ],
            
            
        ]);

        $this->forge->addPrimaryKey('id');

        // ⚡ Ajouter les clés étrangères
        $this->forge->addForeignKey('absence_id', 'absences', 'id', 'CASCADE', 'SET NULL');
          $this->forge->createTable('pieces_justificatives');

    }

    public function down()
    {
        //
          $this->forge->dropTable('pieces_justificatives');

    }
}
