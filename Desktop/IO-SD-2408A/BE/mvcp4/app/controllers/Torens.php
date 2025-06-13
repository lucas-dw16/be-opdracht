
<?php

class Torens extends BaseController
{
    private $torensModel;

    public function __construct()
    {
        $this->torensModel = $this->model('TorensModel');
    }

    public function index()
    {
        $result = $this->torensModel->getAllTorens();
        
        $data = [
            'title' => 'Top 5 rijkste torens ter wereld',
            'torens' => $result
        ];

        $this->view('torens/index', $data);
    }

    public function delete($Id)
    {
        $this->torensModel->delete($Id);
        header('location: ' . URLROOT . '/torens/index');
    }

    public function create()
    {
        // Check of er op de submit knop van het formulier is gedrukt
        if ($_SERVER['REQUEST_METHOD'] == "POST")
        {
            $result = $this->torensModel->create($_POST);

            if ($result)
            {
                echo "<div class='alert alert-success text-center' role='alert'><h5 class='text-succes'>Het record is toegevoegd</h5></div>";
                header('Refresh: 2; url=' . URLROOT . '/torens/index');
            }

        }

        $data = [
            'title' => "Voeg een nieuwe toren toe"
        ];

        $this->view('torens/create', $data);
    }

    public function update($Id = NULL)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $this->torensModel->updateTorenById($_POST);

            echo "<div class='alert alert-success' role='alert'>De wijziging is doorgevoerd</div>";

            header('Refresh: 3; url=' . URLROOT . '/torens/index');
        } else {
            $result = $this->torensModel->getTorenById($Id);

            $data = [
                'title' => 'Wijzig toren',
                'toren' => $result
            ];

            $this->view('torens/update', $data);
        }

        
    }
} 