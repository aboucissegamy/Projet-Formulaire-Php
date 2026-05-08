<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <title>Formulaire Contact</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>FORMULAIRE</h1>

    <form action="traitement.php" method="POST">

        <input
            type="text"
            name="nom"
            placeholder="Nom"
            required>

        <input
            type="email"
            name="email"
            placeholder="Email"
            required>

        <textarea
            name="message"
            placeholder="Message"
            required></textarea>

        <button type="submit">
            Envoyer
        </button>

    </form>

</div>

</body>
</html>