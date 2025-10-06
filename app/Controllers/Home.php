<?php

namespace App\Controllers;
use App\Models\ProfilModel;
use App\Models\AbsenceModel;
use App\Models\CongeModel;
use App\Models\DirectionModel;
use App\Models\TypeEvenementModel;
use App\Models\GradeModel;
use App\Models\FormationModel;
use App\Models\TypeCongeModel;
class Home extends BaseController
{


      public function homePage()
    {
        return view('home');
    }


    public function index()
    {
        return view('pages/conge/index');
    }
     public function conge()
    {
        
        return view('templates/accueil_conge');
    }
      public function indexconge()
    {
        $conges =[];
        $data =[
            "conge" => $conges
        ];
        return view('pages/conge/index');
    }
  
     public function indexProfil()
   {
     $profilModel = new ProfilModel();
        $data['profils'] = $profilModel->findAll();

        return view('pages/profil/index',$data );
     }
     public function storeProfil()
     {
  $profilModel = new ProfilModel();  
   // validation des données
        $validation = $this->validate([
            'nom' => 'required|min_length[3]',
            'description' => 'permit_empty'
        ]);
        
        if (!$validation) {
            // Retourner au formulaire avec erreurs
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // récupération des données
        $data = [
            'nom'         => $this->request->getPost('nom'),
            'description' => $this->request->getPost('description')
        ];
                $profilModel->save($data);

        // Redirection vers la liste avec message
        return redirect()->to('get-formulaireProfil')->with('success', 'Profil ajouté avec succès');
     }
       
     

    public function formulaireProfil()
    {
      return view('formulaireProfil');

}
   public function indexTypeevenement()
    {
        return view('pages/typeevenement/index');
    } 
        
     public function storeTypeevenement()
    {
        
     $userModel = new TypeEvenementModel();
       // Récupérer les données du formulaire
       $data=[
            'libelle' => $this->request->getPost('libelle'),            
       ];
       // Sauvegarde en base de données
        $userModel->save($data);

        return redirect()->to('get-formulaireType_evenement')->with('success', 'Utilisateur enregistré !');
       
    }
      public function formulaireType_evenement()
      {
        return view('formulaireType_evenement');
      
  
    }
    public function indexGrade()
    {
      
        return view('pages/grade/index');
    } 
    public function storeGrade()
    {
     $userModel = new GradeModel();
       // Récupérer les données du formulaire
       $data=[
            'libelle' => $this->request->getPost('libelle'),
    
       ];
       // Sauvegarde en base de données
        $userModel->save($data);

        return redirect()->to('get-formulaireGrade')->with('success', 'Utilisateur enregistré !');
    } 
     

    public function formulaireGrade()
{
      return view('formulaireGrade');
    }
    
    public function indexFormation()
    {
      
        return view('pages/formation/index');
    } 
    public function storeFormation()
    {
     $userModel = new FormationModel();
       // Récupérer les données du formulaire
       $data=[
            'libelle' => $this->request->getPost('libelle'),
            'statuts' => $this->request->getPost('statuts'),
       ];
       // Sauvegarde en base de données
        $userModel->save($data);

        return redirect()->to('get-formulaireFormation')->with('success', 'Utilisateur enregistré !');
    } 
     

    public function formulaireFormation()
{
      return view('formulaireFormation');
}
  
    
    public function indexTypeconge()
    {
      
        return view('pages/typeconge/index');
    } 
    public function storeTypeconge()
    {
     $userModel = new TypeCongeModel();
       // Récupérer les données du formulaire
       $data=[
            'libelle' => $this->request->getPost('libelle'),
        
       ];
       // Sauvegarde en base de données
        $userModel->save($data);

        return redirect()->to('get-formulaireType_conge')->with('success', 'Utilisateur enregistré !');
    } 
     

    public function formulaireType_conge()
{
      return view('formulaireType_conge');
}


}

