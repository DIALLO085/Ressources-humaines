<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AbsenceModel;
use App\Models\EmployeModel;
use CodeIgniter\HTTP\ResponseInterface;

class AbsenceController extends BaseController
{
    public function indexAbsence()
{
    $AbsenceModel = new AbsenceModel();
   $employeModel = new EmployeModel();
    // Récupérer toutes les absences
    $absences = $AbsenceModel->findAll();
     // Récupérer toutes les employes
     $employes = $employeModel->findAll();
      $data = ['absences'=>$absences,'employes'=>$employes,];
    // Envoyer à la vue
    return view('pages/absence/index',$data);
}

    
    public function storeAbsence()
{
    $AbsenceModel = new AbsenceModel();

    $data = [
        'employe_id' => $this->request->getPost('employe_id'),
        'date_debut' => $this->request->getPost('date_debut'),
        'date_fin'   => $this->request->getPost('date_fin'),
        'rapports'      => $this->request->getPost('rapports'),
        
    ];

    // Insertion en base
    $AbsenceModel->save($data);

    // Redirection après succès
    return redirect()->to('absence')->with('success', 'Absence ajoutée avec succès');
}

      
     public function update($id)
{
    $AbsenceModel = new AbsenceModel();

    $data = [
        'employe_id' => $this->request->getPost('employe_id'),
        'date_debut' => $this->request->getPost('date_debut'),
        'date_fin'   => $this->request->getPost('date_fin'),
        'rapports'      => $this->request->getPost('rapports'),
       
    ];

    // Mise à jour en base
    $AbsenceModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/absence')->with('success', 'Absence modifiée avec succès');
}

    public function show($id)
{
    $AbsenceModel = new AbsenceModel();

    // On récupère l'absence par son id
    $absence = $AbsenceModel->find($id);

    if (!$absence) {
        // Si l'absence n'existe pas, on redirige avec un message d'erreur
        return redirect()->to('/absence')->with('error', 'Absence introuvable');
    }

    // On envoie les données à la vue "show"
    return view('absence/show', ['absence' => $absence]);
}
   public function delete($id)
{
    $AbsenceModel = new AbsenceModel();

    // Vérifie si l'absence existe
    $absence = $AbsenceModel->find($id);

    if (!$absence) {
        return redirect()->to('/absence')->with('error', 'Absence introuvable');
    }

    // Suppression
    $AbsenceModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/absence')->with('success', 'Absence supprimée avec succès');
}



}