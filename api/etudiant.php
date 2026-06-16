<?php
    include_once '../config/database.php';
    include_once '../class/classe_etudiant.php';
    $database = new Database();
    $db = $database->getConnexion();
    $etudiant = new Etudiant($db);
    
    $requestMethod = $_SERVER["REQUEST_METHOD"];
    switch($requestMethod) {
        case 'POST':
            // 1) On annonce que la réponse sera renvoyée au format JSON
            header('Content-Type: application/json; charset=utf-8');

            // 2) On récupère les données du formulaire (si absentes => chaîne vide)
            $nom    = isset($_POST['nom']) ? trim($_POST['nom']) : '';
            $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
            $email  = isset($_POST['email']) ? trim($_POST['email']) : '';
            $classe = isset($_POST['classe']) ? trim($_POST['classe']) : '';

            // 3) Validation : tous les champs sont obligatoires
            // TODO 1 : si un champ est vide, renvoyer 400 + message JSON, puis break
            if (empty ($nom) || empty ($prenom) || empty ($email) || empty ($classe)) {
                        http_response_code(400);
                        echo json_encode(array("success" => false, "message" => "Tous les champs sont obligatoires."));
                        break;
                    }

            // 4) Validation : email au bon format
            // TODO 2 : utiliser filter_var(..., FILTER_VALIDATE_EMAIL)
             if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(array("success" => false, "message"=> "L'email n'est pas valide."));
                break;
            }

            // 5) On alimente l'objet métier avec les setters
            // TODO 3 : setNom, setPrenom, setEmail, setClasse
            $etudiant->setNom($nom);
            $etudiant->setPrenom($prenom);
            $etudiant->setEmail($email);
            $etudiant->setClasse($classe);

            // 6) On tente l'insertion en base
            // TODO 4 : si succès => 201 + success true + message
            // TODO 5 : sinon => 500 + success false + message
            if ($etudiant->addEtudiant()) {
                http_response_code(201);
                echo json_encode(array("success" => true, "message" => "Etudiant ajoute avec succes."));
            } else {
                http_response_code(500);
                echo json_encode(array("success" => false, "message" => "Erreur lors de l'ajout de l'étudiant."));
            }
            break;
        case 'GET':
            // Appel de la méthode Etudiant::getEtudiant()
            // Appel de la méthode Etudiant::getUnEtudiant()
            // 2) Si un id est présent dans l'URL, on veut récupérer UN seul étudiant
           if (isset($_GET['id'])) {
 
               // TODO 1 : stocker l'id reçu dans l'objet $etudiant
               // Exemple attendu : méthode setter
                $etudiant->setId($_GET['id']);
 
               // TODO 2 : appeler la méthode qui récupère un seul étudiant
                $unEtudiant = $etudiant-> getUnEtudiant();
 
                   // 3) Si l'étudiant existe, on renvoie 200 + les données
                   if ($unEtudiant) {
                       // TODO 3 : code HTTP succès (lecture OK)
                        http_response_code(200);
 
                       // TODO 4 : renvoyer un JSON avec success=true et data
                        echo json_encode(array("success" => true, "data" => $unEtudiant), JSON_PRETTY_PRINT);
 
                   } else {
                       // 4) Sinon, on renvoie 404 (ressource non trouvée)
                       // TODO 5 : code HTTP non trouvé
                        http_response_code(404);
 
                       // TODO 6 : message d'erreur JSON
                        echo json_encode(array("success" => false, "message" => "Etudiant introuvable."));
                   }
 
               } else {
                   // 1) On annonce que la réponse sera au format JSON
                    header('Content-Type: application/json; charset=utf-8');
 
               // TODO 1 : appeler la méthode qui récupère tous les étudiants
                    $lesEtudiants = $etudiant->getEtudiants();
 
               // TODO 2 : code HTTP succès (lecture OK)
                    http_response_code(200);
 
               // TODO 3 : renvoyer un JSON avec success=true et les données
                    echo json_encode(array("succes" =>true, "data" => $lesEtudiants), JSON_PRETTY_PRINT);
               }
               break;
        case 'DELETE':
        // 1) On annonce que la réponse sera au format JSON
            header('Content-Type: application/json; charset=utf-8');
        
            // 2) Validation : l'id est obligatoire dans l'URL ($_GET)
            // TODO 1 : si l'id est absent ou vide → 400 + message JSON
            if (empty($_GET['id'])) {
                http_response_code(400);
                echo json_encode(array("success" => false, "message" => "L'id est obligatoire."));
            } else {
                    // TODO 2 : stocker l'id dans l'objet $etudiant via le setter
                $etudiant->setId($_GET['id']);
            }
        
                // TODO 3 : appeler la méthode qui supprime l'étudiant
                // Penser à tester si la suppression a bien eu lieu
            if ($etudiant->delEtudiant()) {    
                    // TODO 4 : code HTTP succès + message JSON
                http_response_code(200);
                echo json_encode(array("success" => true, "message" => "L'etudiant a été supprimé avec succès."));
        
                } else {
        
                    // TODO 5 : code HTTP non trouvé + message JSON
                    // (la suppression a échoué car l'id n'existe pas en base)
                    http_response_code(404);
                    echo json_encode(array("success" => false, "message" => "la suppression a échoué car l'id n'existe pas en base."));
        
                }
            break;  
        case 'PUT':
            // 1) On annonce que la réponse sera au format JSON
            header('Content-Type: application/json; charset=utf-8');
        
            // 2) Avec PUT il n'existe pas de $_PUT en PHP
            //    On récupère les données envoyées dans le flux d'entrée (php://input)
            //    et on les transforme en tableau associatif avec parse_str()
            // TODO 1 : lire php://input et stocker le résultat dans $_PUT
            parse_str(file_get_contents("php://input"), $_PUT);
        
            // 3) Validation : l'id est obligatoire dans l'URL ($_GET)
            // TODO 2 : si l'id est absent ou vide → 400 + message JSON, puis break
            if (empty($_GET['id'])) {
                http_response_code(400);
                echo json_encode(array("success" => false, "message" => "L'id est obligatoire."));
                break;
            }
        
            // 4) On récupère les champs du corps de la requête (depuis $_PUT)
            // TODO 3 : récupérer nom, prenom, email, classe (penser à trim)
            $nom = isset($_PUT['nom']) ? trim($_PUT['nom']) : '';
            $prenom = isset($_PUT['prenom']) ? trim($_PUT['prenom']) : '';            
            $email = isset($_PUT['email']) ? trim($_PUT['email']) : '';
            $classe = isset($_PUT['classe']) ? trim($_PUT['classe']) : '';
        
        
            // 5) Validation : tous les champs sont obligatoires
            // TODO 4 : si un champ est vide → 400 + message JSON, puis break
            if (empty ($nom) || empty ($prenom) || empty ($email) || empty ($classe)) { 
                http_response_code(400);
                echo json_encode(array("success" => false, "message" => "Tous les champs sont obligatoires."));
                break;
             }
        
            // 6) Validation : email au bon format
            // TODO 5 : utiliser filter_var(..., FILTER_VALIDATE_EMAIL)
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
                http_response_code(400);
                echo json_encode(array("success" => false, "message" => "L'email n'est pas valide."));
                break;

             }
        
            // 7) On alimente l'objet $etudiant avec les setters
            // TODO 6 : setId (depuis $_GET), setNom, setPrenom, setEmail, setClasse
            $etudiant->setId($_GET['id']);
            $etudiant->setNom($nom);
            $etudiant->setPrenom($prenom);
            $etudiant->setEmail($email);
            $etudiant->setClasse($classe);
            
            // 8) On tente la mise à jour en base
            // TODO 7 : si succès → 200 + message JSON
            if ($etudiant->updateEtudiant()) {
                http_response_code(200);
                echo json_encode(array("success" => true, "message" => "L'étudiant a été mis à jour avec succès."));

            
            }

            // TODO 8 : sinon → 500 + message JSON
            else{
                http_response_code(500);
                echo json_encode(array("success" => false, "message" => "Erreur lors de la mise à jour de l'étudiant."));
            }
           
            break;
    }
?>