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
                     
            <form action="<?= URLROOT; ?>/torens/update" method="post">
                <div class="mb-3">
                    <label for="naam" class="form-label">Naam</label>
                    <input value="<?= $data['toren']->Naam; ?>" name="naam" type="text" class="form-control" id="naam">
                </div>
                <div class="mb-3">
                    <label for="locatie" class="form-label">Locatie</label>
                    <input value="<?= $data['toren']->Locatie; ?>" name="locatie" type="text" class="form-control" id="locatie">
                </div>
                <div class="mb-3">
                    <label for="hoogte" class="form-label">Hoogte (m)</label>
                    <input value="<?= $data['toren']->Hoogte; ?>" name="hoogte" type="number" class="form-control" id="hoogte">
                </div>
                <div class="mb-3">
                    <label for="aantalverdiepingen" class="form-label">AantalVerdiepingen</label>
                    <input value="<?= $data['toren']->AantalVerdiepingen; ?>" name="aantalverdiepingen" type="number" placeholder="+31 6 1234 12 13"  class="form-control" id="aantalverdiepingen">
                </div>
                <div class="mb-3">
                    <label for="jaarvoltooid" class="form-label">JaarVoltooid</label>
                    <input value="<?= $data['toren']->JaarVoltooid; ?>" name="jaarvoltooid" type="number" placeholder="+31 6 1234 12 13"  class="form-control" id="jaarvoltooid">
                </div>
        
                <input type="hidden" name="id" value="<?= $data['toren']->Id; ?>">

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Sla op</button>
                </div>
            </form>

        </div>
        <div class="col-3"></div>
    </div>

    <!-- einde tabel smartphones -->

<?php require_once APPROOT . '/views/includes/footer.php'; ?> 