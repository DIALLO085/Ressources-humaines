<?php

namespace App\Controllers;

use App\Models\EmployeFormationModel;

class EmployeFormationController extends BaseController
{
    // 🔹 Liste toutes les relations employé-formation
    public function index()
    {
        $EmployeFormationModel = new EmployeFormationModel();

        $employeformations = $EmployeFormationModel->findAll();

        return view('employeformation/index', ['employeformations' => $employeformations]);
    }

    // 🔹 Enregistre une nouvelle relation employé-formation
    public function store()
    {
        $EmployeFormationModel = new EmployeFormationModel();

        $data = [
            'employe_id'   => $this->request->getPost('employe_id'),
            'formation_id' => $this->request->getPost('formation_id'),
            'date_debut'   => $this->request->getPost('date_debut'),
            'date_fin'     => $this->request->getPost('date_fin'),
        ];

        $EmployeFormationModel->insert($data);

        return redirect()->to('/employeformation')->with('success', 'Relation employé-formation ajoutée avec succès');
    }

    // 🔹 Affiche une relation spécifique
    public function show($id)
    {
        $EmployeFormationModel = new EmployeFormationModel();

        $employeformation = $EmployeFormationModel->find($id);

        if (!$employeformation) {
            return redirect()->to('/employeformation')->with('error', 'Relation introuvable');
        }

        return view('employeformation/show', ['employeformation' => $employeformation]);
    }

    // 🔹 Met à jour une relation existante
    public function update($id)
    {
        $EmployeFormationModel = new EmployeFormationModel();

        $data = [
            'employe_id'   => $this->request->getPost('employe_id'),
            'formation_id' => $this->request->getPost('formation_id'),
            'date_debut'   => $this->request->getPost('date_debut'),
            'date_fin'     => $this->request->getPost('date_fin'),
        ];

        $EmployeFormationModel->update($id, $data);

        return redirect()->to('/employeformation')->with('success', 'Relation employé-formation mise à jour avec succès');
    }

    // 🔹 Supprime une relation
    public function delete($id)
    {
        $EmployeFormationModel = new EmployeFormationModel();

        $employeformation = $EmployeFormationModel->find($id);

        if (!$employeformation) {
            return redirect()->to('/employeformation')->with('error', 'Relation introuvable');
        }

        $EmployeFormationModel->delete($id);

        return redirect()->to('/employeformation')->with('success', 'Relation supprimée avec succès');
    }
}




