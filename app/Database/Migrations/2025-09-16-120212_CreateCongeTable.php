<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCongeTable extends Migration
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
            'employe_id' => [  // 🔹 Ajoute cette colonne
                'type'       => 'INT',
                'unsigned'   => true,
            ],
            'date_debut'  => [
                'type'           => 'DATE',
                'null'           => false,
            ],
            'date_fin'  => [
                'type'           => 'DATE',
                'null'           => false,
            ],
            'libelle'  => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',

            ],
             'type_conge_id' => [  // 🔹 Ajoute cette colonne
                'type'       => 'INT',
                'unsigned'   => true,
            ],

        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignkey('employe_id', 'employes','id', 'CASCADE', 'CASCADE');

         $this->forge->addForeignkey('type_conge_id', 'type_conges','id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('conges');
    }

    public function down()
    {
        //
        $this->forge->dropTable('conges');
    }
}
