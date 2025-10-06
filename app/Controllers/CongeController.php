<?php

namespace App\Controllers;
use App\Models\CongeModel;
use App\Models\TypeCongeModel;
use App\Models\EmployeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CongeController extends BaseController
{  
    public function indexConge()
{
    $CongeModel = new CongeModel();
    $TypeCongeModel = new TypeCongeModel();
      $EmployeModel = new  EmployeModel();
  
    // Récupérer tous les congés
    $conges = $CongeModel->findAll();
     // Récupérer tous les employes
    $employes = $EmployeModel->findAll();
    // Récupérer tous les type_conges
    $type_conges= $TypeCongeModel->findAll();
    $data = ['type_conges'=>$type_conges,'employes'=>$employes,'conges'=>$conges];
    // Envoyer les données à la vue
    return view('pages/conge/index',$data);
}
public function storeConge()
{
    $CongeModel = new CongeModel();

    $data = [
        'employe_id' => $this->request->getPost('employe_id'),
        'date_debut' => $this->request->getPost('date_debut'),
        'date_fin'   => $this->request->getPost('date_fin'),
        'libelle'       => $this->request->getPost('libelle'),
     'type_conge_id'      => $this->request->getPost('type_conge_id'),
    ];

    // Insertion en base
    $CongeModel->save($data);

    // Redirection après succès
    return redirect()->to('conge')->with('success', 'Congé ajouté avec succès');
}
public function update($id)
{
    $CongeModel = new CongeModel();

    $data = [
        'employe_id' => $this->request->getPost('id_employe'),
        'date_debut' => $this->request->getPost('date_debut'),
        'date_fin'   => $this->request->getPost('date_fin'),
        'libelle'     => $this->request->getPost('libelle'),
      'type_conge_id'=> $this->request->getPost('type_conge_id'),
    ];

    // Mise à jour en base
    $CongeModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/conge')->with('success', 'Congé modifié avec succès');
}

public function show($id)
{
    $CongeModel = new CongeModel();

    // Récupérer le congé par son ID
    $conge = $CongeModel->find($id);

    if (!$conge) {
        return redirect()->to('/conge')->with('error', 'Congé introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('conge/show', ['conge' => $conge]);
}
public function delete($id)
{
    $CongeModel = new CongeModel();

    // Vérifie si le congé existe
    $conge = $CongeModel->find($id);

    if (!$conge) {
        return redirect()->to('/conge')->with('error', 'Congé introuvable');
    }

    // Suppression
    $CongeModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/conge')->with('success', 'Congé supprimé avec succès');
}




}
