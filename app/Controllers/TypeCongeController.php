<?php

namespace App\Controllers;
use App\Models\TypeCongeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TypeCongeController extends BaseController
{
    public function indexTypeconge()
{
    $TypeCongeModel = new TypeCongeModel();

    // Récupérer tous les types de congés
    $types = $TypeCongeModel->findAll();

    // Envoyer les données à la vue
    return view('pages/typeconge/index', ['typeconges' => $types]);
}
public function storeTypeconge()
{
    $TypeCongeModel = new TypeCongeModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),
      
    ];

    // Insertion en base
    $TypeCongeModel->save($data);

    // Redirection après succès
    return redirect()->to("type_conge")->with('success', 'Type de congé ajouté avec succès');
}
public function show($id)
{
    $TypeCongeModel = new TypeCongeModel();

    // Récupérer le type de congé par son ID
    $type = $TypeCongeModel->find($id);

    if (!$type) {
        return redirect()->to('/typeconge')->with('error', 'Type de congé introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('typeconge/show', ['type' => $type]);
}
public function update($id)
{
    $TypeCongeModel = new TypeCongeModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),
    ];

    // Mise à jour en base
    $TypeCongeModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/typeconge')->with('success', 'Type de congé modifié avec succès');
}
public function delete($id)
{
    $TypeCongeModel = new TypeCongeModel();

    // Vérifie si le type de congé existe
    $type = $TypeCongeModel->find($id);

    if (!$type) {
        return redirect()->to('/typeconge')->with('error', 'Type de congé introuvable');
    }

    // Suppression
    $TypeCongeModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/typeconge')->with('success', 'Type de congé supprimé avec succès');
}

}
