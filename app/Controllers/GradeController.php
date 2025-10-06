<?php

namespace App\Controllers;
use App\Models\GradeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GradeController extends BaseController
{
    public function indexGrade()
{
    $GradeModel = new GradeModel();

    // Récupérer tous les grades
    $grades = $GradeModel->findAll();

    // Envoyer les données à la vue
    return view('pages/grade/index', ['grades' => $grades]);
}
public function storeGrade()
{
    $GradeModel = new GradeModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),

    ];

    // Insertion en base
    $GradeModel->save($data);

    // Redirection après succès
    return redirect()->to('grade')->with('success', 'Grade ajouté avec succès');
}
public function show($id)
{
    $GradeModel = new GradeModel();

    // Récupérer le grade par son ID
    $grade = $GradeModel->find($id);

    if (!$grade) {
        return redirect()->to('/grade')->with('error', 'Grade introuvable');
    }

    // Envoyer les données à la vue "show"
    return view('grade/show', ['grade' => $grade]);
}
public function update($id)
{
    $GradeModel = new GradeModel();

    $data = [
        'libelle'         => $this->request->getPost('libelle'),
    ];

    // Mise à jour en base
    $GradeModel->update($id, $data);

    // Redirection après modification
    return redirect()->to('/grade')->with('success', 'Grade modifié avec succès');
}
public function delete($id)
{
    $GradeModel = new GradeModel();

    // Vérifie si le grade existe
    $grade = $GradeModel->find($id);

    if (!$grade) {
        return redirect()->to('/grade')->with('error', 'Grade introuvable');
    }

    // Suppression
    $GradeModel->delete($id);

    // Redirection après suppression
    return redirect()->to('/grade')->with('success', 'Grade supprimé avec succès');
}

}
