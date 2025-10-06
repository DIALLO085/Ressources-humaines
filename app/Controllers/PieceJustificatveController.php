<?php

namespace App\Controllers;
use \App\Models\PieceJustificativeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class PiecejustificationController extends BaseController
{
   public function indexPiecejustificative()
{
    $PieceModel = new PieceJustificativeModel();

    // Récupérer toutes les pièces justificatives
    $pieces = $PieceModel->findAll();

    // Envoyer les données à la vue
    return view('pages/piecejustificative/index', ['pieces' => $pieces]);
}
 public function store()
{
    $PieceModel = new PieceJustificativeModel();

    $data = [
        'nom'         => $this->request->getPost('nom'),
        'description' => $this->request->getPost('description')
    ];

    // Insertion en base
    $PieceModel->insert($data);

    // Redirection après succès
    return redirect()->to('/piece')->with('success', 'Pièce justificative ajoutée avec succès');
}
public function show($id)
{
    $PieceModel = new PieceJustificativeModel();

    // Récupérer la pièce par son ID
    $piece = $PieceModel->find($id);

    if (!$piece) {
        return redirect()->to('/piece')->with('error', 'Pièce justificative introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('piece/show', ['piece' => $piece]);
}
public function update($id)
{
    $PieceModel = new PieceJustificativeModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),
        'ficher' => $this->request->getPost('ficher'),
            'date_ajout' => $this->request->getPost('date_ajout'),
    ];

    // Mise à jour en base
    $PieceModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/piece')->with('success', 'Pièce justificative modifiée avec succès');
}
public function delete($id)
{
    $PieceModel = new PieceJustificativeModel();

    // Vérifie si la pièce existe
    $piece = $PieceModel->find($id);

    if (!$piece) {
        return redirect()->to('/piece')->with('error', 'Pièce justificative introuvable');
    }

    // Suppression
    $PieceModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/piece')->with('success', 'Pièce justificative supprimée avec succès');
}

}
