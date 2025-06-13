<?php

class Speakers extends BaseController
{
    private $speakersModel;

    public function __construct()
    {
        $this->speakersModel = $this->model('SpeakersModel');
    }

    public function index()
    {
        $result = $this->speakersModel->getAllSpeakers();
        
        $data = [
            'title' => 'Top 5 rijkste speakers ter wereld',
            'speakers' => $result
        ];

        $this->view('speakers/index', $data);
    }

    public function delete($Id)
    {
        $this->speakersModel->delete($Id);
        header('location: ' . URLROOT . '/speakers/index');
    }

    public function create()
    {
        
        if ($_SERVER['REQUEST_METHOD'] == "POST")
        {
            $result = $this->speakersModel->create($_POST);

            if ($result)
            {
                echo "<div class='alert alert-success text-center' role='alert'><h5 class='text-succes'>Het record is toegevoegd</h5></div>";
                header('Refresh: 2; url=' . URLROOT . '/speakers/index');
            }

        }

        $data = [
            'title' => "Voeg een nieuwe speaker toe"
        ];

        $this->view('speakers/create', $data);
    }

    public function update($Id = NULL)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $this->speakersModel->updateSpeakerById($_POST);

            echo "<div class='alert alert-success' role='alert'>De wijziging is doorgevoerd</div>";

            header('Refresh: 3; url=' . URLROOT . '/speakers/index');
        } else {
            $result = $this->speakersModel->getSpeakerById($Id);

            $data = [
                'title' => 'Wijzig speaker',
                'speaker' => $result
            ];

            $this->view('speakers/update', $data);
        }

        
    }
} 