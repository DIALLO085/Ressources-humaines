<?php

namespace App\Controllers;
use App\Models\ProfilModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProfilController extends BaseController
{
    public function indexProfil()
{
    $ProfilModel = new ProfilModel();
    // Récupérer tous les profils
    $profils = $ProfilModel->findAll();

    // Envoyer les données à la vue
    return view('pages/profil/index', ['profils' => $profils]);
}
public function storeProfil()
{
    $ProfilModel = new ProfilModel();

    $data = [
        'libelle'  => $this->request->getPost('libelle'),
       
    ];


    // Insertion en base
     $ProfilModel->insert($data);

    // Redirection après succès
    return redirect()->to('profil')->with('success', 'Profil ajouté avec succès');
}
public function show($id)
{
    $ProfilModel = new ProfilModel();

    // Récupérer le profil par son ID
    $profil = $ProfilModel->find($id);

    if (!$profil) {
        return redirect()->to('/profil')->with('error', 'Profil introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('profil/show', ['profil' => $profil]);
}
public function update($id)
{
    $ProfilModel = new ProfilModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle')
    ];

    // Mise à jour en base
    $ProfilModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/profil')->with('success', 'Profil modifié avec succès');
}
public function delete($id)
{
    $ProfilModel = new ProfilModel();

    // Vérifie si le profil existe
    $profil = $ProfilModel->find($id);

    if (!$profil) {
        return redirect()->to('/profil')->with('error', 'Profil introuvable');
    }

    // Suppression
    $ProfilModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/profil')->with('success', 'Profil supprimé avec succès');
}

}
