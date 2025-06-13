<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <h3><?= $data['title']; ?></h3>
        </div>
        <div class="col-1"></div>
    </div>

    <div class="row mt-3 mb-2">
        <div class="col-1"></div>
        <div class="col-10">
            <a class="btn btn-outline-danger" href="<?= URLROOT; ?>/torens/create" role="button">Nieuwe toren</a>
        </div>
        <div class="col-1"></div>
    </div>

    <!-- begin tabel smartphones -->
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Naam</th>
                        <th scope="col">Locatie</th>                       
                        <th scope="col">Hoogte</th>                       
                        <th scope="col">AantalVerdiepingen</th> 
                        <th scope="col">JaarVoltooid</th>                       
                      
                        <th></th>                      
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['torens'] as $toren) : ?>
                        <tr>
                            <td><?= $toren->Naam; ?></td>
                            <td><?= $toren->Locatie; ?></td>
                            <td><?= $toren->Hoogte; ?></td>
                            <td><?= $toren->AantalVerdiepingen; ?></td>
                            <td><?= $toren->JaarVoltooid; ?></td>
                            
                            <td>
                                <a href="<?= URLROOT; ?>/torens/delete/<?= $toren->Id; ?>">
                                    <i class="bi bi-trash3-fill text-danger"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="<?= URLROOT; ?>/homepages/index">home</a>
        </div>
        <div class="col-1"></div>
    </div>
    <!-- einde tabel smartphones -->

<?php require_once APPROOT . '/views/includes/footer.php'; ?> 