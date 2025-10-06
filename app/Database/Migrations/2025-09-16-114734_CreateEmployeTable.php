<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use PHPUnit\Framework\Constraint\Constraint;

class CreateEmployeTable extends Migration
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
                'constraint'     => 100,
             ],
            'prenom'    => [
                'type'           => 'VARCHAR',
                'constraint'     => 100,
                 'null'           => true,
            ],
            'email'  => [
                'type'           => 'VARCHAR',
                  'constraint'     => '150',
                    'unique'           => true,
              ],  
              'adresse'  => [
                'type'           => 'VARCHAR',
                  'constraint'     => '200', 
              ],  
            'telephone'  => [
                'type'           => 'VARCHAR',
                 'constraint'     => '20',
                'null'           => true,
            ],
            'poste'         => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
                'null'     => 'true',
            ],
            'date_embauche'     => [
                'type'           => 'TEXT',
               'constraint'       =>50,
                'null'        => false
            ], 
            
            'date_naissance'     => [
                'type'           => 'TEXT',
               'constraint'       =>50,
                'null'        => true,
            ], 
            'direction_id'    => [
                'type'           => 'INT',
                'null'       => true,   // Autorise NULL 
                'unsigned'       => true,
            ],
            'profil_id'    => [
                'type'           => 'INT', 
                'unsigned'       => true,
            ],
            'grade_id'    => [
                'type'           => 'INT', 
                'unsigned'       => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('direction_id', 'directions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignkey('grade_id','grades','id','CASCADE','CASCADE');
        $this->forge->addForeignkey('profil_id','profils','id','CASCADE','CASCADE');
        $this->forge->createTable('employes');

    }

    public function down()
    {
        //
        $this->forge->dropTable('employes');
    }
}
