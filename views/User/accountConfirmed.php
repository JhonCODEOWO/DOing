<main>
    <?php if(!$result) :?>
        <h2>La cuenta no se ha podido confirmar.</h2>
        <p>Probablemente ingresaste aquí por error o bien la cuenta ya está confirmada actualmente.</p>
        <a href="/login">Iniciar sesión</a>
    <?php endif ?>
    <?php if($result) :?>
        <h2>La cuenta ha sido confirmada correctamente.</h2>
        <p>Ya puedes utilizar esta cuenta, gracias por elegir utilizar DOing.</p>
        <a href="/login">Iniciar sesión</a>
    <?php endif ?>
</main>