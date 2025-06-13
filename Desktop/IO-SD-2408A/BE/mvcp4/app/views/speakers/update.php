<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
            <h3><?= $data['title']; ?></h3>
        </div>
        <div class="col-3"></div>
    </div>

       
    <!-- begin tabel smartphones -->
    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
                     
            <form action="<?= URLROOT; ?>/speakers/update" method="post">
                <div class="mb-3">
                    <label for="naam" class="form-label">Naam</label>
                    <input value="<?= $data['speaker']->Naam; ?>" name="naam" type="text" class="form-control" id="naam">
                </div>
                <div class="mb-3">
                    <label for="batterijduur" class="form-label">Batterijduur</label>
                    <input value="<?= $data['speaker']->Batterijduur; ?>" name="batterijduur" type="number" class="form-control" id="batterijduur">
                </div>
                <div class="mb-3">
                    <label for="waterbestendigheid" class="form-label">Waterbestendigheid</label>
                    <input value="<?= $data['speaker']->Waterbestendigheid; ?>" name="waterbestendigheid" type="text" class="form-control" id="waterbestendigheid">
                </div>
                <div class="mb-3">
                    <label for="connectiviteit" class="form-label">Connectiviteit</label>
                    <input value="<?= $data['speaker']->Connectiviteit; ?>" name="connectiviteit" type="text" placeholder="+31 6 1234 12 13"  class="form-control" id="connectiviteit">
                </div>
        
                <input type="hidden" name="id" value="<?= $data['speaker']->Id; ?>">

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Sla op</button>
                </div>
            </form>

        </div>
        <div class="col-3"></div>
    </div>

    <!-- einde tabel smartphones -->

<?php require_once APPROOT . '/views/includes/footer.php'; ?> 