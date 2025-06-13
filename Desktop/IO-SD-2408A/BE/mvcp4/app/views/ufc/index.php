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
            <a class="btn btn-outline-danger" href="<?= URLROOT; ?>/ufc/create" role="button">Nieuwe vechter</a>
        </div>
        <div class="col-1"></div>
    </div>

    <!-- begin tabel UFC -->
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Naam</th>
                        <th scope="col">Ranglijstnummer</th>                       
                        <th scope="col">Lengte</th>                       
                        <th scope="col">Gewicht</th>                       
                        <th scope="col">Leeftijd</th>
                        <th scope="col">Winst door KO</th>
                        <th></th> 
                        <th></th>                      
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['ufc'] as $uf) : ?>
                        <tr>
                            <td><?= $uf->Naam; ?></td>
                            <td><?= $uf->RanglijstNummer; ?></td>
                            <td><?= $uf->Lengte; ?></td>
                            <td><?= $uf->Gewicht; ?></td>
                            <td><?= $uf->Leeftijd; ?></td>
                            <td><?= $uf->WinstDoorKnockout; ?></td>
                            <td>
                                <a href="<?= URLROOT; ?>/ufc/update/<?= $uf->Id; ?>">
                                    <i class="bi bi-pencil-square text-success"></i>
                                </a>
                            </td>
                            <td>
                                <a href="<?= URLROOT; ?>/ufc/delete/<?= $uf->Id; ?>">
                                    <i class="bi bi-trash3-fill text-danger"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="<?= URLROOT; ?>/homepages/index">Home</a>
        </div>
        <div class="col-1"></div>
    </div>
    <!-- einde tabel UFC -->

</div>

<?php require_once APPROOT . '/views/includes/footer.php'; ?>
