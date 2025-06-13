<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
            <h3><?= $data['title']; ?></h3>
        </div>
        <div class="col-3"></div>
    </div>

    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
                
            <form action="<?= URLROOT; ?>/ufc/create" method="post">
                <div class="mb-3">
                    <label for="naam" class="form-label">Naam</label>
                    <input name="naam" type="text" class="form-control" id="naam" required>
                </div>
                <div class="mb-3">
                    <label for="ranglijstnummer" class="form-label">Ranglijstnummer</label>
                    <input name="ranglijstnummer" type="number" class="form-control" id="ranglijstnummer" required>
                </div>
                <div class="mb-3">
                    <label for="lengte" class="form-label">Lengte (bijv. 1.85 m)</label>
                    <input name="lengte" type="text" class="form-control" id="lengte" required>
                </div>
                <div class="mb-3">
                    <label for="gewicht" class="form-label">Gewicht (bijv. 77 kg)</label>
                    <input name="gewicht" type="text" class="form-control" id="gewicht" required>
                </div>
                <div class="mb-3">
                    <label for="leeftijd" class="form-label">Leeftijd</label>
                    <input name="leeftijd" type="number" min="0" max="130" class="form-control" id="leeftijd" required>
                </div>
                <div class="mb-3">
                    <label for="winstdoorknockout" class="form-label">Winst door Knock-out</label>
                    <input name="winstdoorknockout" type="number" min="0" class="form-control" id="winstdoorknockout" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Sla op</button>
                </div>
            </form>

        </div>
        <div class="col-3"></div>
    </div>

</div>

<?php require_once APPROOT . '/views/includes/footer.php'; ?>
