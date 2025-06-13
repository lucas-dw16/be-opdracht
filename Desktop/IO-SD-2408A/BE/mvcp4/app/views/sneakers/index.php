<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

  
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <h3 class="text-success"><?= $data['title']; ?></h3>
        </div>
        <div class="col-1"></div>
    </div>

  
    <div class="row mt-3 mb-2">
        <div class="col-1"></div>
        <div class="col-10 d-flex justify-content-between">
            <a class="btn btn-warning" href="<?= URLROOT; ?>/sneakers/create" role="button">Nieuwe sneaker</a>
          
        </div>
        <div class="col-1"></div>
    </div>

   
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Merk</th>
                        <th scope="col">Model</th>
                        <th scope="col">Type</th>
                        <th scope="col">Prijs</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>


                    <?php foreach ($data['Sneakers'] as $Sneaker) : ?>
                        <tr>
                            <td><?= $Sneaker->Merk; ?></td>
                            <td><?= $Sneaker->Model; ?></td>
                            <td><?= $Sneaker->Type; ?></td>
                            <td><?= $Sneaker->Prijs; ?></td>
                            <td>
                                <a href="<?= URLROOT; ?>/sneakers/delete/<?= $Sneaker->Id; ?>">
                                    <i class="bi bi-trash3-fill text-danger"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="col-1"></div>
    </div>

    

<?php require_once APPROOT . '/views/includes/footer.php'; ?>


 <div class="row mt-3 mb-2">
        <div class="col-1"></div>
        <div class="col-10 d-flex justify-content-between">
      <a class="btn btn-outline-secondary" href="<?= URLROOT; ?>/pages/index">← Terug naar homepagina</a>
        </div>
        <div class="col-1"></div>
    </div>
