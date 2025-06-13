<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
            <h3><?= $data['title']; ?></h3>
        </div>
        <div class="col-3"></div>
    </div>

    <!-- formulier voor updaten -->
    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
                
            <form action="<?= URLROOT; ?>/ufc/update" method="post">
                <div class="mb-3">
                    <label for="naam" class="form-label">Naam</label>
                    <input value="<?= $data['uf']->Naam; ?>" name="naam" type="text" class="form-control" id="naam" required>
                </div>
                <div class="mb-3">
                    <label for="ranglijstnummer" class="form-label">Ranglijstnummer</label>
                    <input value="<?= $data['uf']->RanglijstNummer; ?>" name="ranglijstnummer" type="number" class="form-control" id="ranglijstnummer" required>
                </div>
                <div class="mb-3">
                    <label for="lengte" class="form-label">Lengte</label>
                    <input value="<?= $data['uf']->Lengte; ?>" name="lengte" type="text" class="form-control" id="lengte" required>
                </div>
                <div class="mb-3">
                    <label for="gewicht" class="form-label">Gewicht</label>
                    <input value="<?= $data['uf']->Gewicht; ?>" name="gewicht" type="text" class="form-control" id="gewicht" required>
                </div>
                <div class="mb-3">
                    <label for="leeftijd" class="form-label">Leeftijd</label>
                    <input value="<?= $data['uf']->Leeftijd; ?>" name="leeftijd" type="number" min="0" max="130" class="form-control" id="leeftijd" required>
                </div>
                <div class="mb-3">
                    <label for="winstdoorknockout" class="form-label">Winst door Knock-out</label>
                    <input value="<?= $data['uf']->WinstDoorKnockout; ?>" name="winstdoorknockout" type="number" min="0" class="form-control" id="winstdoorknockout" required>
                </div>

                <input type="hidden" name="id" value="<?= $data['uf']->Id; ?>">

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Sla wijziging op</button>
                </div>
            </form>

        </div>
        <div class="col-3"></div>
    </div>

</div>

<?php require_once APPROOT . '/views/includes/footer.php'; ?>
