<?php

namespace App\Controllers;
use App\Models\DirectionModel;
use App\Models\GradeModel;
use App\Models\ProfilModel;
use App\Models\EmployeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeController extends BaseController
{
    public function indexEmploye()
{
    $EmployeModel = new EmployeModel();
    $DirectionModel = new DirectionModel();
    $gradeModel = new GradeModel();
    $profilModel = new ProfilModel();

    // Récupérer tous les employés
    $employes = $EmployeModel->findAll();
    // Récupérer tous les directions
    $directions = $DirectionModel->findAll();
    // Récupérer tous les grades
    $grades = $gradeModel->findAll();
    // Récupérer tous les profils
    $profils = $profilModel->findAll();
$data =['employes' => $employes,'directions' =>$directions,'grades' => $grades,'profils' => $profils];
    // Envoyer les données à la vue
    return view('pages/employe/index', $data);
}
public function storeEmploye()
{
    $EmployeModel = new EmployeModel();

    $data = [ 
              "nom" => $this->request->getPost('nom'),
              "prenom" => $this->request->getPost('prenom'),
              "date_naissance" => $this->request->getPost('date_naissance'),
              "email" => $this->request->getPost('email'),
              "adresse"=> $this->request->getPost('adresse'),
              "telephone" => $this->request->getPost('telephone'),
              "poste" => $this->request->getPost('poste'),
              "date_embauche" => $this->request->getPost('date_embauche'),
              "direction_id" => $this->request->getPost('direction_id'),
              "grade_id" =>  $this->request->getPost('grade_id'),
              "profil_id" =>  $this->request->getPost('profil_id'),
    ];

    // Insertion en base
    $EmployeModel->save($data);

    // Redirection après succès
    return redirect()->to('employe')->with('success', 'Employé ajouté avec succès');
}
public function show($id)
{
    $EmployeModel = new EmployeModel();

    // Récupérer l'employé par son ID
    $employe = $EmployeModel->find($id);

    if (!$employe) {
        return redirect()->to('employe')->with('error', 'Employé introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('pages/employe/show', ['employe' => $employe]);
}
public function update($id)
{
    $EmployeModel = new EmployeModel();

    $data = [
            'nom'    => $this->request->getPost('nom'),
           'prenom' => $this->request->getPost('prenom'),
           'email'  => $this->request->getPost('email'),
           'poste'  => $this->request->getPost('poste'),
           'telephone'  => $this->request->getPost('telephone'),
           "adresse"=> $this->request->getPost('adresse'),
            "date_naissance" => $this->request->getPost('date_naissance'),
            "date_embauche" => $this->request->getPost('date_embauche'),
            "direction_id" => $this->request->getPost('direction_id'),
            "grade_id" =>  $this->request->getPost('grade_id'),
            "profil_id" =>  $this->request->getPost('profil_id'),
   
    ];

    // Mise à jour en base
    $EmployeModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/employe')->with('success', 'Employé modifié avec succès');
}
public function delete($id)
{
    $EmployeModel = new EmployeModel();

    // Vérifie si l'employé existe
    $employe = $EmployeModel->find($id);

    if (!$employe) {
        return redirect()->to('/employe')->with('error', 'Employé introuvable');
    }

    // Suppression
    $EmployeModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/employe')->with('success', 'Employé supprimé avec succès');
}

}
