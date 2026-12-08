<main class="flex flex-col register login">
    <div class="doing">
        <h1>DOing</h1>
        <p>Crea y administra tus actividades.</p>
    </div>
    <form action="/login" method="post" class="w-full mt-5">
        <?php if(old('message')): ?>
            <p class="alert alert-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path fill="currentColor" fill-rule="evenodd" d="M12 1C5.925 1 1 5.925 1 12s4.925 11 11 11s11-4.925 11-11S18.075 1 12 1m-.5 5a1 1 0 1 0 0 2h.5a1 1 0 1 0 0-2zM10 10a1 1 0 1 0 0 2h1v3h-1a1 1 0 1 0 0 2h4a1 1 0 1 0 0-2h-1v-4a1 1 0 0 0-1-1z" clip-rule="evenodd" />
                </svg>
                <?php echo old("message") ?>
            </p>
        <?php endif ?>
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Correo electrónico</legend>
            <input type="text" name="email" class="input" placeholder="Tu correo electrónico" value="<?php echo old('email') ?>">
            <?php if(error('email')): ?>
                <p class="label text-error"><?php echo error('email') ?></p>
            <?php endif ?>
        </fieldset>
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Contraseña</legend>
            <input type="text" name="password" class="input" placeholder="Tu contraseña">
            <?php if(error('password')): ?>
                <p class="label text-error"><?php echo error('password') ?></p>
            <?php endif ?>
        </fieldset>

        <input type="submit" class="btn btn-info" value="Iniciar sesión">
    </form>

    <section class="flex justify-between text-info text-xs mt-3">
        <a href="/account/create">¿No tienes cuenta? Crea una aquí</a>
        <a href="/account/restorePassword">¿Olvidaste tu contraseña?</a>
    </section>
</main>