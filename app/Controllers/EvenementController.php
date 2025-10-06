<?php

namespace App\Controllers;
use App\Models\EvenementModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class EvenementController extends BaseController
{
  public function index()
{
    $EvenementModel = new EvenementModel();

    // Récupérer tous les événements
    $evenements = $EvenementModel->findAll();

    // Envoyer les données à la vue
    return view('evenement/index', ['evenements' => $evenements]);
}
public function store()
{
    $EvenementModel = new EvenementModel();

    $data = [
        'titre'       => $this->request->getPost('titre'),
        'date'        => $this->request->getPost('date'),
        'description' => $this->request->getPost('description')
    ];

    // Insertion en base
    $EvenementModel->insert($data);

    // Redirection après succès
    return redirect()->to('/evenement')->with('success', 'Événement ajouté avec succès');
}
public function show($id)
{
    $EvenementModel = new EvenementModel();

    // Récupérer l'événement par son ID
    $evenement = $EvenementModel->find($id);

    if (!$evenement) {
        return redirect()->to('/evenement')->with('error', 'Événement introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('evenement/show', ['evenement' => $evenement]);
}
public function update($id)
{
    $EvenementModel = new EvenementModel();

    $data = [
        'titre'       => $this->request->getPost('titre'),
        'date'        => $this->request->getPost('date'),
        'description' => $this->request->getPost('description')
    ];

    // Mise à jour en base
    $EvenementModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/evenement')->with('success', 'Événement modifié avec succès');
}
public function delete($id)
{
    $EvenementModel = new EvenementModel();

    // Vérifie si l'événement existe
    $evenement = $EvenementModel->find($id);

    if (!$evenement) {
        return redirect()->to('/evenement')->with('error', 'Événement introuvable');
    }

    // Suppression
    $EvenementModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/evenement')->with('success', 'Événement supprimé avec succès');
}

}
