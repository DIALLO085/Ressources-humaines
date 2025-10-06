<?php

namespace App\Controllers;
use App\Models\DirectionModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DirectionController extends BaseController
{
    public function indexDirection()
{
    $DirectionModel = new DirectionModel();

    // Récupérer toutes les directions
    $directions = $DirectionModel->findAll();

    // Envoyer les données à la vue
    return view('pages/direction/index', ['directions' => $directions]);
}
public function storeDirection()
{
    $DirectionModel = new DirectionModel();

    $data = [
        'nom'        => $this->request->getPost('libelle'),
    ];

    // Insertion en base
    $DirectionModel->save($data);

    // Redirection après succès
    return redirect()->to('direction')->with('success', 'Direction ajoutée avec succès');
}
public function show($id)
{
    $DirectionModel = new DirectionModel();

    // Récupérer la direction par son ID
    $direction = $DirectionModel->find($id);

    if (!$direction) {
        return redirect()->to('/direction')->with('error', 'Direction introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('direction/show', ['direction' => $direction]);
}
public function update($id)
{
    $DirectionModel = new DirectionModel();

    $data = [
        'nom'         => $this->request->getPost('nom'),
        'responsable' => $this->request->getPost('responsable')
    ];

    // Mise à jour en base
    $DirectionModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/direction')->with('success', 'Direction modifiée avec succès');
}
public function delete($id)
{
    $DirectionModel = new DirectionModel();

    // Vérifie si la direction existe
    $direction = $DirectionModel->find($id);

    if (!$direction) {
        return redirect()->to('/direction')->with('error', 'Direction introuvable');
    }

    // Suppression
    $DirectionModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/direction')->with('success', 'Direction supprimée avec succès');
}

}
