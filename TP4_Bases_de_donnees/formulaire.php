<?php
// Champs du formulaire étudiant, partagés par ajouter.php et modifier.php
// Variables attendues : $etudiant (valeurs à afficher), $specialites, $erreurs
?>

<?php if (!empty($erreurs)) { ?>
    <div class="erreur">
        <?php foreach ($erreurs as $erreur) { ?>
            <?php echo htmlspecialchars($erreur); ?><br>
        <?php } ?>
    </div>
<?php } ?>

<label>Nom</label>
<input type="text" name="nom" value="<?php echo htmlspecialchars($etudiant["nom"]); ?>">

<label>Prénom</label>
<input type="text" name="prenom" value="<?php echo htmlspecialchars($etudiant["prenom"]); ?>">

<label>Email</label>
<input type="email" name="email" value="<?php echo htmlspecialchars($etudiant["email"]); ?>">

<label>Âge</label>
<input type="number" name="age" min="1" max="120" value="<?php echo htmlspecialchars($etudiant["age"]); ?>">

<label>Spécialité</label>
<select name="specialite">
    <option value="">-- Choisir --</option>
    <?php foreach ($specialites as $valeur => $libelle) { ?>
        <option value="<?php echo $valeur; ?>" <?php if ($etudiant["specialite"] == $valeur) { echo "selected"; } ?>>
            <?php echo $libelle; ?>
        </option>
    <?php } ?>
</select>
