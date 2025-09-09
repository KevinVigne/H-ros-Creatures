<?php
    require_once 'partials/head.php';
?>
<div class="container">
    <h1 class ="col-10 d-flex justify-content-center">Contact</h1>
    <form class="contact-form padding-x" action ="validForm.php" method="post">
        <div class="flex-column">
            <div class="form-item col-10 padding-x d-flex justify-content-center margin-y">
                <div class="form-group">
                    <label for="name">Prénom</label>
                    <input type="text" class="form-control" placeholder="Prénom" name ="name" required>
                </div>
            </div>
            <div class="form-item col-10 padding-x d-flex justify-content-center margin-y">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" placeholder="Email" name ="email" required>
                </div>
            </div>
        </div>
        <div class="form-item col-10 padding-x d-flex justify-content-center margin-y">
            <div class="form-group">
                <label for="message">Message</label>
                <textarea name="message" class="form-control resize-off" cols="30" rows="10" placeholder="Message"></textarea>
            </div>
        </div>
        <div class="form-item col-10 padding-x margin-y d-flex justify-content-center">
            <div class="form-group">
                <button type="submit" class="btn btn-outline-danger">Envoyer le Message</button>
            </div>
        </div>
</form>
</div>
<?php
    require_once 'partials/footer.php';
?>