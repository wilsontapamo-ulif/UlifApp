<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ebook extends CI_Controller {

    public function serve()
    {
        // Charger le helper session CI
        $this->load->library('session');

        // Vérifier connexion — essayer les deux formats possibles
        $id_user = $this->session->userdata('id_user');
        if(empty($id_user))
            $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;

        if(empty($id_user))
        {
            http_response_code(403);
            exit('Accès refusé - session vide');
        }

        // Récupérer le nom du fichier
        $filename = $this->input->get('f');
        $filename = basename(preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $filename));

        if(empty($filename))
        {
            http_response_code(400);
            exit('Fichier manquant');
        }

        // Chemin réel sur le serveur
        $path = FCPATH . 'uploads/ebook/' . $filename;

        if(!file_exists($path))
        {
            http_response_code(404);
            exit('Fichier introuvable : ' . $filename);
        }

        // Servir le fichier
        header('Content-Type: application/epub+zip');
        header('Content-Disposition: inline; filename="livre.epub"');
        header('Cache-Control: no-store, no-cache');
        header('Content-Length: ' . filesize($path));

        readfile($path);
        exit;
    }
}