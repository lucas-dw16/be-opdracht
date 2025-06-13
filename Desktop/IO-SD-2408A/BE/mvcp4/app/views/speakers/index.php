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
            <a class="btn btn-outline-danger" href="<?= URLROOT; ?>/speakers/create" role="button">Nieuwe speaker</a>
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
                        <th scope="col">Batterijduur</th>                       
                        <th scope="col">Waterbestendigheid</th>                       
                        <th scope="col">Connectiviteit</th>                       
                        <th></th> 
                        <th></th>                      
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['speakers'] as $speaker) : ?>
                        <tr>
                            <td><?= $speaker->Naam; ?></td>
                            <td><?= $speaker->Batterijduur; ?></td>
                            <td><?= $speaker->Waterbestendigheid; ?></td>
                            <td><?= $speaker->Connectiviteit; ?></td>
                            <td>
                                <a href="<?= URLROOT; ?>/speakers/update/<?= $speaker->Id; ?>">
                                    <i class="bi bi-pencil-square text-success"></i>
                                </a>
                            </td>
                            <td>
                                <a href="<?= URLROOT; ?>/speakers/delete/<?= $speaker->Id; ?>">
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