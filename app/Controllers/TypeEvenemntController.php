<?php

namespace App\Controllers;
use App\Models\TypeEvenementModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TypeEvenemntController extends BaseController
{
    public function indexTypeevenement()
{
    $TypeEvenementModel = new TypeEvenementModel();

    // Récupérer tous les types d’événements
    $types = $TypeEvenementModel->findAll();

    // Envoyer les données à la vue
    return view('pages/typeevenement/index', ['typeevenements' => $types]);
}
public function storeTypeevenement()
{
    $TypeEvenementModel = new TypeEvenementModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),
    ];

    // Insertion en base
    $TypeEvenementModel->insert($data);

    // Redirection après succès
    return redirect()->to("type_evenement")->with('success', 'Type d\'événement ajouté avec succès');
}
public function show($id)
{
    $TypeEvenementModel = new TypeEvenementModel();

    // Récupérer le type d'événement par son ID
    $type = $TypeEvenementModel->find($id);

    if (!$type) {
        return redirect()->to('/typeevenement')->with('error', 'Type d\'événement introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('typeevenement/show', ['type' => $type]);
}
public function update($id)
{
    $TypeEvenementModel = new TypeEvenementModel();

    $data = [
        'nom'         => $this->request->getPost('nom'),
        'description' => $this->request->getPost('description')
    ];

    // Mise à jour en base
    $TypeEvenementModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/typeevenement')->with('success', 'Type d\'événement modifié avec succès');
}
public function delete($id)
{
    $TypeEvenementModel = new TypeEvenementModel();

    // Vérifie si le type existe
    $type = $TypeEvenementModel->find($id);

    if (!$type) {
        return redirect()->to('/typeevenement')->with('error', 'Type d\'événement introuvable');
    }

    // Suppression
    $TypeEvenementModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/typeevenement')->with('success', 'Type d\'événement supprimé avec succès');
}

}
