<?php

namespace App\Controllers;
use App\Models\FormationModel;
use App\Controllers\BaseController;

use CodeIgniter\HTTP\ResponseInterface;

class FormationController extends BaseController
{
    public function indexFormation()
{
    $FormationModel = new FormationModel();

    // Récupérer toutes les formations
    $data = $FormationModel->findAll();

    // Envoyer les données à la vue
    return view('pages/formation/index', ['formations' => $data]);
}
public function storeFormation()
{
    $FormationModel = new FormationModel();

    $data = [
        'libelle'  => $this->request->getPost('libelle'),
        'statuts' => $this->request->getPost('statuts'),
       
    ];

    // Insertion en base
    $FormationModel->save($data);

    // Redirection après succès
    return redirect()->to('formation')->with('success', 'Formation ajoutée avec succès');
}
public function show($id)
{
    $FormationModel = new FormationModel();

    // Récupérer la formation par son ID
    $formation = $FormationModel->find($id);

    if (!$formation) {
        return redirect()->to('/formation')->with('error', 'Formation introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('formation/show', ['formation' => $formation]);
}
public function update($id)
{
    $FormationModel = new FormationModel();

    $data = [
        'st'  => $this->request->getPost('intitule'),
    ];

    // Mise à jour en base
    $FormationModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/formation')->with('success', 'Formation modifiée avec succès');
}
public function delete($id)
{
    $FormationModel = new FormationModel();

    // Vérifie si la formation existe
    $formation = $FormationModel->find($id);

    if (!$formation) {
        return redirect()->to('/formation')->with('error', 'Formation introuvable');
    }

    // Suppression
    $FormationModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/formation')->with('success', 'Formation supprimée avec succès');
}

}
