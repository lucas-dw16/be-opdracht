<?php require_once APPROOT . '/views/includes/header.php'; ?>

<div class="container mt-3">

    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
            <h3 class="text-warning"><?= $data['title']; ?></h3>
        </div>
        <div class="col-3"></div>
    </div>

    <div class="row mb-3" style="display:<?= $data['message']; ?>;">
        <div class="col-3"></div>
        <div class="col-6">
            <div class="alert alert-success" role="alert">
                Het record is toegevoegd
            </div>
        </div>
        <div class="col-3"></div>
    </div>

       
   
    <div class="row mb-3">
        <div class="col-3"></div>
        <div class="col-6">
                
            <form action="<?= URLROOT; ?>/sneakers/create" method="post">
                <div class="mb-3">
                    <label for="Merk" class="form-label">Merk</label>
                    <input name="Merk" type="text" class="form-control" id="Merk" value="<?= $_POST['Merk'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="Model" class="form-label">Model</label>
                    <input name="Model" type="text" class="form-control" id="Model" value="<?= $_POST['Model'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="Type" class="form-label">Type</label>
                    <input name="Type" type="text" class="form-control" id="Type" value="<?= $_POST['Type'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="Prijs" class="form-label">Prijs</label>
                    <input name="Prijs" min="0" max="3000" type="Number" class="form-control" id="Prijs" value="<?= $_POST['Prijs'] ?? ''; ?>" required>
                </div>



                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Verstuur</button>
                </div>
                 <a class="btn btn-secondary mt-3" href="<?= URLROOT; ?>/Sneakers/index">← Terug naar overzicht</a>

            </form>

        </div>
        <div class="col-3"></div>
    </div>

<?php require_once APPROOT . '/views/includes/footer.php'; ?> 