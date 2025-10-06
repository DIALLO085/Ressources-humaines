<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::homePage'); 
$routes->get('/get-formulaire-conge', 'Home::formulaireConge', ['as' => 'form.conge']);
$routes->get('/get-formulaire-absence', 'Home::formulaireAbsence', ['as' => 'form.absence']);
$routes->get('/get-formulaire-employe', 'Home::formulaireEmploye', ['as' => 'form.employe']);
$routes->get('/get-formulaire-direction', 'Home::formulaireDirection', ['as' => 'form.direction']);
$routes->get('/get-formulaire-formation', 'Home::formulaireFormation', ['as' => 'form.formation']);
$routes->get('/get-formulaire-evenement', 'Home::formulaireEvenement', ['as' => 'form.evenement']);
$routes->get('/get-formulaire-type_evenement', 'Home::formulaireType_evenement', ['as' => 'form.type_evenement']);
$routes->get('/get-formulaire-type_conge', 'Home::formulaireType_conge', ['as' => 'form.type_conge']);
$routes->get('/get-formulaire-profil', 'Home::formulaireProfil', ['as' => 'form.profil']);
$routes->get('/get-formulaire-grade', 'Home::formulaireGrade', ['as' => 'form.grade']);
$routes->get('/get-formulaire-piece_justificative', 'Home::formulairePiece_justificative', ['as' => 'form.piece_justificative']);

$routes->group('conge',  static function ($routes) {
    $routes->get('/', 'CongeController::indexConge', ['as' => 'conges.index']); 
    $routes->post('store', 'CongeController::storeConge', ['as' => 'conges.store']);
    $routes->put('update', 'CongeController::update', ['as' => 'conges.show.']);
    $routes->post('show', 'CongeController::showConge', ['as' => 'conges.show']);
    $routes->delete('delete', 'CongeController::delete', ['as' => 'conges.delete']);
});
$routes->group('absence',  static function ($routes) {
    $routes->get('/', 'AbsenceController::indexAbsence', ['as' => 'absences.index']);
    $routes->post('/store', 'AbsenceController::storeAbsence', ['as' => 'absences.store']);
    $routes->put('update', 'AbsenceController::update', ['as' => 'absences.show']);
    $routes->post('show', 'AbsenceController::show', ['as' => 'absences.show']);
    $routes->delete('delete', 'AbsenceController::delete', ['as' => 'absence.delete']);
});
$routes->group('direction',  static function ($routes) {
    $routes->get('/', 'DirectionController::indexDirection', ['as' => 'directions.index']);
    $routes->post('store', 'DirectionController::storeDirection', ['as' => 'directions.store']);
    $routes->put('update', 'DirectionController::update', ['as' => 'directions.show']);
    $routes->post('show', 'DirectionController::show', ['as' => 'directions.show']);
    $routes->delete('delete', 'DirectionController::delete', ['as' => 'directions.delete']);
});

$routes->group('employe',  static function ($routes) {
    $routes->get('/', 'EmployeController::indexEmploye', ['as' => 'employes.index']);
    $routes->post('store', 'EmployeController::storeEmploye', ['as' => 'employes.store']);
    $routes->put('update', 'EmployeController::update', ['as' => 'employes.show']);
    $routes->post('show', 'EmployeController::showEmploye', ['as' => 'employes.show']);
    $routes->delete('delete', 'EmployeController::deleteEmploye', ['as' => 'employes.delete']);
});
$routes->group('formation',  static function ($routes) {
    $routes->get('/', 'FormationController::indexFormation', ['as' => 'formations.index']);
    $routes->post('store', 'FormationController::storeFormation', ['as' => 'formations.store']);
    $routes->put('update', 'FormationController::update', ['as' => 'formations.show']);
    $routes->post('show', 'FormationController::show', ['as' => 'formations.show']);
    $routes->delete('delete', 'FormationController::delete', ['as' => 'formations.delete']);
});
$routes->group('evenement',  static function ($routes) {
    $routes->get('/', 'EvenementController::index', ['as' => 'evenements.index']);
    $routes->post('store', 'EvenementController::store', ['as' => 'evenements.store']);
    $routes->put('update', 'EvenementController::update', ['as' => 'evenements.show']);
    $routes->post('show', 'EvenementController::show', ['as' => 'evenements.show']);
    $routes->delete('delete', 'EvenementController::delete', ['as' => 'evenements.delete']);
});
$routes->group('grade',  static function ($routes) {
    $routes->get('/', 'GradeController::indexGrade', ['as' => 'grades.index']);
    $routes->post('store', 'GradeController::storeGrade', ['as' => 'grades.store']);
    $routes->put('update', 'GradeController::update', ['as' => 'grades.show']);
    $routes->post('show', 'GradeController::showGrade', ['as' => 'grades.show']);
    $routes->delete('delete', 'GradeController::deleteGrade', ['as' => 'grades.delete']);
});
$routes->group('profil',  static function ($routes) {
    $routes->get('/', 'ProfilController::indexProfil', ['as' => 'profils.index']);
    $routes->post('store', 'ProfilController::storeProfil', ['as' => 'profils.store']);
    $routes->put('update', 'ProfilController::update', ['as' => 'profils.show']);
    $routes->post('show', 'ProfilController::show', ['as' => 'profils.show']);
    $routes->delete('delete', 'ProfilController::delete', ['as' => 'profils.delete']);
});
$routes->group('piece_justificative',  static function ($routes) {
    $routes->get('/', 'PieceJustificatveController::indexPiecejustificative', ['as' => 'piece_justificatives.index']);
    $routes->post('store', 'PieceJustificatveController::store', ['as' => 'piece_justificatives.store']);
    $routes->put('update', 'PieceJustificatveController::update', ['as' => 'piece_justificatives.show']);
    $routes->post('show', 'PiecejustificationController::show', ['as' => 'piece_justificatives.show']);
    $routes->delete('delete', 'PiecejustificationController::delete', ['as' => 'piece_justificatives.delete']);
});
$routes->group('type_conge',  static function ($routes) {
    $routes->get('/', 'TypeCongeController::indexTypeconge', ['as' => 'type_conges.index']);
    $routes->post('store', 'TypeCongeController::storeTypeconge', ['as' => 'type_conges.store']);
    $routes->put('update', 'TypeCongeController::update', ['as' => 'type_conges.show']);
    $routes->post('show', 'TypeCongeController::show', ['as' => 'type_conges.show']);
    $routes->delete('delete', 'TypeCongeController::delete', ['as' => 'type_conges.delete']);
});
$routes->group('type_evenement',  static function ($routes) {
    $routes->get('/', 'TypeEvenemntController::indexTypeevenement', ['as' => 'type_evenements.index']);
    $routes->post('store', 'TypeEvenemntController::storeTypeevenement', ['as' => 'type_evenements.store']);
    $routes->put('update', 'TypeEvenemntController::update', ['as' => 'type_evenements.show']);
    $routes->post('show', 'TypeEvenemntController::show', ['as' => 'type_evenements.show']);
    $routes->delete('delete', 'TypeEvenemntController::delete', ['as' => 'type_evenements.delete']);
});
$routes->group('employe_formation',  static function ($routes) {
    $routes->get('/', 'EmployeformationController::index', ['as' => 'employe_formations.index']);
    $routes->post('store', 'EmployeformationController::store', ['as' => 'employe_formations.store']);
    $routes->put('update', 'EmployeformationController::update', ['as' => 'employe_formations.show']);
    $routes->post('show', 'EmployeformationController::show', ['as' => 'employe_formations.show']);
    $routes->delete('delete', 'EmployeformationController::delete', ['as' => 'employe_formations.delete']);
});