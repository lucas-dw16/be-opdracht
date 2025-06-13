<?php

class Ufc extends BaseController
{
    private $ufcModel;

    public function __construct()
    {
        $this->ufcModel = $this->model('UfcModel');
    }

    public function index()
    {
        $result = $this->ufcModel->getAllUfc();

        $data = [
            'title' => 'Top 5 rijkste UFC-vechters ter wereld',
            'ufc' => $result
        ];

        $this->view('ufc/index', $data);
    }

    public function delete($Id)
    {
        $this->ufcModel->delete($Id);
        header('Location: ' . URLROOT . '/ufc/index');
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST")
        {
            $result = $this->ufcModel->create($_POST);

            if ($result)
            {
                echo "<div class='alert alert-success text-center' role='alert'>
                        <h5 class='text-success'>Het record is toegevoegd</h5>
                      </div>";
                header('Refresh: 2; url=' . URLROOT . '/ufc/index');
            }
        }

        $data = [
            'title' => "Voeg een nieuwe UFC-vechter toe"
        ];

        $this->view('ufc/create', $data);
    }

    public function update($Id = NULL)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $this->ufcModel->updateUfById($_POST);

            echo "<div class='alert alert-success' role='alert'>De wijziging is doorgevoerd</div>";
            header('Refresh: 3; url=' . URLROOT . '/ufc/index');
        }
        else
        {
            $result = $this->ufcModel->getUfById($Id);

            $data = [
                'title' => 'Wijzig UFC-vechter',
                'uf' => $result
            ];

            $this->view('ufc/update', $data);
        }
    }
}
