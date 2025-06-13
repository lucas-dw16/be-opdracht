<?php

class Sneakers extends BaseController
{
    private $Sneaker;

    public function __construct()
    {
        $this->Sneaker = $this->model('SneakersModel');
    }


    public function index()
    {
        $result = $this->Sneaker->GetAllSneakers();
        
        $data = [
            'title' => 'Overzicht Sneakers',
            'Sneakers' => $result
        ];

        $this->view('Sneakers/index', $data);
    }

    public function delete($Id)
    {
        $result = $this->Sneaker->deleteSneaker($Id);

        header("Location:". URLROOT. "/Sneakers/index");


        
    }
    public function create()
    {
        $data = [
            'title' => "Nieuwe sneaker toevoegen",
            'message' => 'none'
        ];

        // Check of er op de submit knop van het formulier is gedrukt
        if ($_SERVER['REQUEST_METHOD'] == "POST")
        {
            $result = $this->Sneaker->SneakerCreate($_POST);

            $data['message'] = 'flex';

            header('Refresh:3 ; url=' . URLROOT . '/Sneakers/index');

        }

        $this->view('Sneakers/create', $data);
    }
}